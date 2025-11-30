<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Order;
use Carbon\Carbon;

class PDFController extends Controller
{
    public function generatePDF()
    {
        $today = Carbon::today()->toDateString();
        $orders = Order::whereNotIn('status', ['delivered', 'completed'])->get();
        if ($orders->isEmpty()) {
            return response()->json(['message' => 'No orders found for today.']);
        }

        $extractPostal = function ($address) {
            if (!$address) return 'Unknown';
            $parts = explode(',', trim($address));
            $last = trim(end($parts));
            return $last ?: 'Unknown';
        };

        $sendersGrouped = $orders->groupBy(function ($order) use ($extractPostal) {
            return $extractPostal($order->sending_from);
        });
        $receiversGrouped = $orders->groupBy(function ($order) use ($extractPostal) {
            return $extractPostal($order->destination);
        });

        $data = [
            'title' => 'Daily Orders Report (Postal-wise) - ' . now()->format('F d, Y'),
            'date' => now()->format('d M Y'),
            'sendersGrouped' => $sendersGrouped,
            'receiversGrouped' => $receiversGrouped,
        ];

        $pdf = Pdf::loadView('admin.orders.pdf.orderpdf', $data)
                  ->setPaper('A4', 'portrait');

        return $pdf->stream('orders_postalwise_' . $today . '.pdf');
    }
}