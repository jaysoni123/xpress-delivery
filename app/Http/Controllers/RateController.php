<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\Facades\DataTables;
use App\Models\DeliveryRate;

class RateController extends Controller
{

     private $validationRules = [
        'weight_category' => 'required|string|max:255',
        'item_type' => 'nullable|string|max:255',
        'service_type' => 'required|string|max:255',
        'price' => 'required|numeric|min:0',
        'pickup_day' => 'nullable|string|max:255',
        'delivery_day' => 'nullable|string|max:255',
        'special_condition' => 'nullable|string|max:255',
    ];

   private $formOptions = [
        'service_types' => [
            'Same Day Delivery' => 'Same Day Delivery',
            'Next Day Delivery' => 'Next Day Delivery',
            'Standard Delivery' => 'Standard Delivery',
            'Express Delivery' => 'Express Delivery',
        ],
    ];


   public function calculateRates(Request $request): JsonResponse
    {
        try {
            // ✅ Validate input
            $validated = $request->validate([
                'item_type' => 'required|string|in:package,document',
                'weight' => 'required|numeric|min:0.1',
            ]);
    
            $weight = floatval($request->weight);
            $itemType = $request->item_type;
    
            // ✅ Get the matching weight category record dynamically
            $weightRecord = $this->getWeightCategory($weight, 'LB');
    
            if (!$weightRecord) {
                return response()->json([
                    'success' => false,
                    'message' => 'No matching weight category found.',
                ], 404);
            }
    
            // ✅ Fetch delivery rate list dynamically from DB
            $rates = $this->getDeliveryRates($weightRecord->weight_category, $itemType);
    
            return response()->json([
                'success' => true,
                'data' => $rates
            ]);
    
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

private function getWeightCategory(float $weight, string $unit): ?DeliveryRate
{
    // Convert to pounds if needed
    $weightInLbs = $unit === 'kg' ? $weight * 2.20462 : $weight;

    // Get all distinct weight categories from DB, ordered ascending
    $categories = DeliveryRate::select('weight_category')
        ->distinct()
        ->orderBy('weight_category', 'asc')
        ->pluck('weight_category');

    // Find the first category that matches the weight
    foreach ($categories as $category) {
        if ($weightInLbs <= $category) {
            return DeliveryRate::where('weight_category', $category)->first();
        }
    }

    // If none match, return the largest category (over X lb)
    return DeliveryRate::orderByDesc('weight_category')->first();
}


    private function getDeliveryRates(string $weightCategory, string $itemType): array
    {
    $dbWeightCategory = $this->getDbWeightCategory($weightCategory);
    $rates = DeliveryRate::where('weight_category', $dbWeightCategory)->get();

    $today      = now();
    $todayName  = strtolower($today->format('l'));
    $tomorrow   = $today->copy()->addDay()->format('l');

    $deliveryRates = [];
    $sameDayPrice = null;

    // Get Same Day Price first
    foreach ($rates as $rate) {
        if (strtolower($rate->service_type) === 'same day delivery') {
            $sameDayPrice = $rate->price;
        }
    }

    foreach ($rates as $rate) {

        $serviceTypeLower = strtolower($rate->service_type);

        // RULE: Sunday → Disable same day
        if ($todayName === 'sunday' && $serviceTypeLower === 'same day delivery') {
            continue;
        }

        $serviceData = [
            'service_type' => $rate->service_type,
            'pickup_day'   => ucfirst($todayName),
            'price'        => number_format($rate->price, 2),
        ];

        // SAME DAY DELIVERY
        if ($serviceTypeLower === 'same day delivery') {

            $finalPrice = $rate->price;

            // Saturday surcharge +4
            if ($todayName === 'saturday') {
                $finalPrice += 4;
            }

            $serviceData['price'] = number_format($finalPrice, 2);
            $serviceData['delivery_day'] = ucfirst($todayName);
            $serviceData['special_condition'] = 'Order before 8 AM for same day delivery';
        }

        // NEXT DAY DELIVERY
        else if ($serviceTypeLower === 'next day delivery') {

            if ($todayName === 'saturday' && $sameDayPrice !== null) {

                // NEW RULE → Saturday: Next Day price = sameDayPrice + 4
                $finalPrice = $sameDayPrice + 4;

                $serviceData['price'] = number_format($finalPrice, 2);
                $serviceData['delivery_day'] = ucfirst($todayName); // following your previous weekend logic
                $serviceData['special_condition'] = 'Saturday policy: charged as same day + weekend surcharge';

            } else if ($todayName === 'friday' && $sameDayPrice !== null) {

                // Friday old policy (same as before)
                $serviceData['price'] = number_format($sameDayPrice, 2);
                $serviceData['delivery_day'] = ucfirst($todayName);
                $serviceData['special_condition'] = 'Next day treated as same day due to weekend policy';

            } else {
                // Normal
                $serviceData['delivery_day'] = ucfirst($tomorrow);
                $serviceData['special_condition'] = $rate->special_condition ?? '';
            }
        }

        // OTHER SERVICES
        else {
            $serviceData['delivery_day'] = ucfirst($tomorrow);
            $serviceData['special_condition'] = $rate->special_condition ?? '';
        }

        $deliveryRates[] = $serviceData;
    }

    return $deliveryRates;
}


    private function getDbWeightCategory(string $weightCategory): string {
        // Get all unique weight categories from database
        $dbWeights = DeliveryRate::distinct()
            ->pluck('weight_category')
            ->sort()
            ->values();
        
        // Build dynamic mapping
        $mapping = [];
        foreach ($dbWeights as $weight) {
            if (is_numeric($weight)) {
                $mapping["less_than_{$weight}lb"] = $weight;
            }
        }
        
        return $mapping[$weightCategory] ?? $weightCategory;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->getDataTable($request);
        }
        
        // Pass the options to the view
        return view('admin.delivery_rates.index', [
            'serviceTypes' => $this->formOptions['service_types']
        ]);
    }

    public function create()
    {
        return view('admin.delivery_rates.create', [
            'serviceTypes' => $this->formOptions['service_types']
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->validationRules);
        DeliveryRate::create($validated);

        return response()->json(['success' => 'Delivery Rate created successfully.']);
    }

    public function edit(DeliveryRate $deliveryRate)
    {
        return response()->json($deliveryRate);
    }

    public function update(Request $request, DeliveryRate $deliveryRate)
    {
        $validated = $request->validate($this->validationRules);
        $deliveryRate->update($validated);

        return response()->json(['success' => 'Delivery Rate updated successfully.']);
    }

    public function destroy(DeliveryRate $deliveryRate)
    {
        $deliveryRate->delete();
        return response()->json(['success' => 'Delivery Rate deleted successfully.']);
    }

    public function show(DeliveryRate $deliveryRate)
    {
        return response()->json($deliveryRate);
    }

    private function getDataTable($request)
    {
        $query = DeliveryRate::query()->latest();

        return datatables()->of($query)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                return view('admin.delivery_rates.partials.action-buttons', compact('row'))->render();
            })
            ->editColumn('weight_category', function ($row) {
                return $row->weight_category.'LB';
            })
            ->editColumn('price', function ($row) {
                return '$' . number_format($row->price, 2);
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function weightData(Request $request)
    {
        // Get all unique weight categories from database
        $weightCategories = DeliveryRate::select('weight_category')
            ->distinct()
            ->orderBy('weight_category')
            ->get()
            ->map(function ($item) {
                $weight = (int) $item->weight_category;
                
                // Generate dynamic label based on weight
                $weightLb = $weight * 2; // Convert KG to LB (approximate)
                $label = "Less Than {$weightLb}lb (Less Than {$weight}KG)";
                
                return [
                    'value' => $weight,
                    'label' => $label,
                    'form_id' => "weight{$weight}lb"
                ];
            });

        return view('index', compact('weightCategories'));
    }
}