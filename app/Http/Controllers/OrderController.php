<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $orders = Order::with('customer')->select('orders.*');
            
            // Apply filters
            $orders = $this->applyFilters($orders, $request);
            
            return DataTables::of($orders)
                ->addColumn('action', function($order) {
                    return view('components.order-actions', compact('order'))->render();
                })
                ->addColumn('customer_name', function($order) {
                    return $order->customer ? $order->customer->name : 'Guest';
                })
                ->editColumn('status', function($order) {
                    $statusClass = $this->getStatusClass($order->status);
                    $cleanStatus = ucwords(str_replace('_', ' ', $order->status));
                    return '<span class="geex-content__calendar__sidebar__meeting__single__tag__item ' . $statusClass . '">' . $cleanStatus . '</span>';
                })
                ->editColumn('payment_status', function($order) {
                    $paymentClass = $this->getPaymentStatusClass($order->payment_status);
                    return '<span class="geex-content__calendar__sidebar__meeting__single__tag__item '.$paymentClass.'">'.ucfirst($order->payment_status).'</span>';
                })
                ->editColumn('created_at', function($order) {
                    return $order->created_at->format('M d, Y H:i');
                })
                ->filterColumn('customer_name', function($query, $keyword) {
                    $query->whereHas('customer', function($q) use ($keyword) {
                        $q->where('name', 'like', "%{$keyword}%");
                    });
                })
                ->rawColumns(['action', 'status', 'payment_status'])
                ->make(true);
        }

        return view('admin.orders.index');
    }

    private function applyFilters($query, Request $request)
    {
        // Status filter
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        // Payment status filter
        if ($request->has('payment_status') && !empty($request->payment_status)) {
            $query->where('payment_status', $request->payment_status);
        }

        // Service type filter
        if ($request->has('service_type') && !empty($request->service_type)) {
            $query->where('service_type', $request->service_type);
        }

        // Date range filter
        if ($request->has('date_range') && !empty($request->date_range)) {
            $query = $this->applyDateRangeFilter($query, $request->date_range, $request->start_date, $request->end_date);
        }

        // Search filter (order number, customer name)
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('order_number', 'like', "%{$searchTerm}%")
                  ->orWhereHas('customer', function($customerQuery) use ($searchTerm) {
                      $customerQuery->where('name', 'like', "%{$searchTerm}%")
                                   ->orWhere('email', 'like', "%{$searchTerm}%");
                  });
            });
        }

        return $query;
    }

    private function applyDateRangeFilter($query, $dateRange, $startDate = null, $endDate = null)
    {
        $today = Carbon::today();
        
        switch ($dateRange) {
            case 'today':
                $query->whereDate('created_at', $today);
                break;
                
            case 'yesterday':
                $query->whereDate('created_at', $today->subDay());
                break;
                
            case 'this_week':
                $query->whereBetween('created_at', [
                    $today->startOfWeek(),
                    $today->endOfWeek()
                ]);
                break;
                
            case 'last_week':
                $query->whereBetween('created_at', [
                    $today->subWeek()->startOfWeek(),
                    $today->subWeek()->endOfWeek()
                ]);
                break;
                
            case 'this_month':
                $query->whereBetween('created_at', [
                    $today->startOfMonth(),
                    $today->endOfMonth()
                ]);
                break;
                
            case 'last_month':
                $query->whereBetween('created_at', [
                    $today->subMonth()->startOfMonth(),
                    $today->subMonth()->endOfMonth()
                ]);
                break;
                
            case 'custom':
                if ($startDate && $endDate) {
                    $query->whereBetween('created_at', [
                        Carbon::parse($startDate)->startOfDay(),
                        Carbon::parse($endDate)->endOfDay()
                    ]);
                }
                break;
        }

        return $query;
    }
    
    public function ordersPendding(Request $request){
        if ($request->ajax()) {
            $orders = Order::with('customer')->select('orders.*')->whereNotIn('status', ['delivered', 'completed']);
            
            return DataTables::of($orders)
                ->addColumn('action', function($order) {
                    return view('components.order-actions', compact('order'))->render();
                })
                ->addColumn('customer_name', function($order) {
                    return $order->customer ? $order->customer->name : 'Guest';
                })
                ->editColumn('status', function($order) {
                    $statusClass = $this->getStatusClass($order->status);
                    $cleanStatus = ucwords(str_replace('_', ' ', $order->status));
                    return '<span class="geex-content__calendar__sidebar__meeting__single__tag__item ' . $statusClass . '">' . $cleanStatus . '</span>';
                })
                ->editColumn('payment_status', function($order) {
                    $paymentClass = $this->getPaymentStatusClass($order->payment_status);
                    return '<span class="geex-content__calendar__sidebar__meeting__single__tag__item '.$paymentClass.'">'.ucfirst($order->payment_status).'</span>';
                })
                ->editColumn('created_at', function($order) {
                    return $order->created_at->format('M d, Y H:i');
                })
                ->filterColumn('customer_name', function($query, $keyword) {
                    $query->whereHas('customer', function($q) use ($keyword) {
                        $q->where('name', 'like', "%{$keyword}%");
                    });
                })
                ->rawColumns(['action', 'status', 'payment_status'])
                ->make(true);
        }

        return view('admin.orders.pending-orders');
    }

    public function details(Order $order)
    {
        // Eager load the customer relationship
        $order->load('customer');
        
        $html = view('admin.orders.partials.order-details', compact('order'))->render();
        
        return response()->json([
            'success' => true,
            'html' => $html
        ]);
    }

    public function approve(Order $order)
    {
        $order->update(['status' => 'approved']);
        
        return response()->json([
            'success' => true,
            'message' => 'Order approved successfully!'
        ]);
    }

    public function reject(Order $order)
    {
        $order->update(['status' => 'rejected']);
        
        return response()->json([
            'success' => true,
            'message' => 'Order rejected successfully!'
        ]);
    }

    public function getStatusClass($status)
    {
        $classes = [
            'pending' => 'warning',
            'pending_payment' => 'info',
            'confirmed' => 'primary',
            'approved' => 'success',
            'rejected' => 'danger',
            'in_transit' => 'info',
            'delivered' => 'success',
            'cancelled' => 'secondary'
        ];

        return $classes[$status] ?? 'secondary';
    }

    public function getPaymentStatusClass($status)
    {
        $classes = [
            'pending' => 'warning',
            'paid' => 'success',
            'failed' => 'danger',
            'refunded' => 'info'
        ];

        return $classes[$status] ?? 'secondary';
    }

    public function createOrder(Request $request): JsonResponse
    {
        
        try{
            Log::info('Order Create Request Received', [
                'user_id' => Auth::id(),
                'request_data' => $request->all()
            ]);
        
            $validated = $request->validate([
                'service_type' => 'required|string',
                'price' => 'required|numeric',
                'sending_from' => 'required|string',
                'destination' => 'required|string',
                'sending_to' => 'required|string',
                'item_type' => 'required|string',
                'weight' => 'required|numeric',
            ]);

            Log::info('Order Validated Data', [
                'validated_data' => $validated
            ]);

            // Generate unique order number
            $orderNumber = 'ORD' . date('YmdHis') . rand(100, 999);

            $user_id = ( Auth::id() ) ? Auth::id() : '';
            
            // Create order
            $order = Order::create([
                'order_number' => $orderNumber,
                'service_type' => $request->service_type,
                'calculated_price' => $request->price,
                'sending_from' => $request->sending_from,
                'destination' => $request->destination,
                'sending_to' => $request->sending_to,
                'item_type' => $request->item_type,
                'weight' => $request->weight,
                'weight_unit' => $request->weight_unit,
                'dimensions' => $request->dimensions ? json_encode($request->dimensions) : null,
                'dimension_unit' => $request->dimension_unit,
                'envelope_type' => $request->envelope_type,
                'pickup_day' => $request->pickup_day,
                'delivery_day' => $request->delivery_day,
                'special_conditions' => $request->special_conditions,
                'order_date' => now()->toDateString(),
                'status' => 'pending_payment',
                'payment_status' => 'pending',
                'customer_id' => Auth::id(),
                'receiver_fullname' => $request->receiver_fullname,
                'receiver_phone_number' => $request->receiver_phone_number,
                'sending_postal' => $request->sending_from_postal_code,
                'destination_postal' => $request->destination_postal_code
                // Note: customer_id can be set when user is logged in
            ]);
            
            // Log Created Order Data
        Log::info('Order Created Successfully', [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'price' => $order->calculated_price,
            'customer_id' => Auth::id()
        ]);
            
            return response()->json([
                'success' => true,
                'order' => [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'price' => $order->calculated_price
                ],
                'message' => 'Order created successfully'
            ]);

        } catch (\Exception $e) {
            
            Log::error('Order Creation Error', [
                'error_message' => $e->getMessage(),
                'stack_trace' => $e->getTraceAsString(),
                'user_id' => Auth::id(),
                'request_data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function updateOrderStatus(Request $request): JsonResponse
    {
        try {
            $order = Order::find($request->order_id);
            
            if ($order) {
                $order->update([
                    'payment_status' => 'paid',
                    'status' => 'pending',
                    'stripe_payment_intent_id' => $request->payment_intent_id
                ]);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Order status updated successfully'
                ]);
            }
            
            return response()->json([
                'success' => false,
                'message' => 'Order not found'
            ], 404);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function orderConfirmation($encryptedOrderId)
    {
        try {
            // Decrypt the order ID
            //$orderId = base64_decode($encryptedOrderId);
            $order = Order::findOrFail($encryptedOrderId);
            
            return view('order.confirmation', compact('order'));
            
        } catch (\Exception $e) {
            abort(404, 'Order not found');
        }
    }

    public function markInTransit(Order $order)
    {
        try {
            $order->update(['status' => 'in_transit']);
            return response()->json([
                'success' => true,
                'message' => 'Order marked as in transit!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating order status!'
            ], 500);
        }
    }

    public function markDelivered(Order $order)
    {
        try {
            $order->update(['status' => 'delivered']);
            return response()->json([
                'success' => true,
                'message' => 'Order marked as delivered!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating order status!'
            ], 500);
        }
    }

    public function thankYou($encryptedOrderId)
    {
        try {
            // Decrypt the order ID
            $orderId = base64_decode($encryptedOrderId);
            $order = Order::findOrFail($orderId);
            
            return view('order.thank-you', compact('order'));
            
        } catch (\Exception $e) {
            abort(404, 'Order not found');
        }
    }

    public function encryptOrderId($orderId)
    {
        return base64_encode($orderId);
    }

    public function decryptOrderId($encryptedOrderId)
    {
        return base64_decode($encryptedOrderId);
    }

    public function myDeliveries(Request $request){
        $user = auth()->user();
        
        $pastDeliveries = Order::with('customer')
            ->where('customer_id', $user->id)
            ->where('status', 'delivered')
            ->orderBy('delivery_day', 'desc')
            ->get();

        $upcomingDeliveries = Order::with('customer')
            ->where('customer_id', $user->id)
            ->where('status', '!=', 'delivered')
            ->where('status', '!=', 'cancelled')
            ->where('payment_status', '!=', 'failed')
            ->orderBy('delivery_day', 'asc')
            ->get();

        $failedPaymentDeliveries = Order::with('customer')
            ->where('customer_id', $user->id)
            ->where('payment_status', 'failed')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.my-deliveries', [
            'pastDeliveries' => $pastDeliveries,
            'upcomingDeliveries' => $upcomingDeliveries,
            'failedPaymentDeliveries' => $failedPaymentDeliveries
        ]);
    }
    
    public function bulkUpdateStatus(Request $request)
    {
        $request->validate([
            'order_ids' => 'required|array',
            'status' => 'required|string'
        ]);

        try {
            Order::whereIn('id', $request->order_ids)->update(['status' => $request->status]);
            
            return response()->json([
                'success' => true,
                'message' => 'Orders status updated successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating orders: ' . $e->getMessage()
            ], 500);
        }
    }
}