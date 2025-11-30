<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ServiceArea; // Your service areas model
use App\Models\PostalCode; // Your postal codes model

class PostalCodeController extends Controller
{

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->get('search', '');
            $postalCodes = PostalCode::search($search)
                ->orderBy('postal_code')
                ->get()
                ->pluck('postal_code');

            return response()->json($postalCodes);
        }

        return view('admin.postalcodes.index');
    }

    public function store(Request $request) {
        // Validate input
        $request->validate([
            'postal_codes' => 'required|string',
        ]);

        // Convert comma or space-separated string into an array
        $postalCodesInput = $request->input('postal_codes');
        $postalCodes = preg_split('/[\s,]+/', $postalCodesInput, -1, PREG_SPLIT_NO_EMPTY);

        // Remove duplicates from input itself
        $postalCodes = array_unique($postalCodes);

        $addedCodes = [];
        $duplicateCodes = [];
        $invalidCodes = [];
        
        foreach ($postalCodes as $code) {
            // Clean and validate the code
            $cleanCode = strtoupper(trim(str_replace(' ', '', $code)));

            // Check if valid: exactly 3 alphabetic characters
            if (strlen($cleanCode) === 3 ) {
                
                try {
                    $postalCode = PostalCode::firstOrCreate(['postal_code' => $cleanCode]);

                    if ($postalCode->wasRecentlyCreated) {
                        $addedCodes[] = $cleanCode;
                    } else {
                        $duplicateCodes[] = $cleanCode;
                    }
                } catch (\Exception $e) {
                    // Skip database errors silently
                    continue;
                }
            } else {
                $invalidCodes[] = $code;
            }
        }

        // Prepare response
        $response = [];

        if (!empty($addedCodes)) {
            $response['success'] = 'Postal codes added: ' . implode(', ', $addedCodes);
        }

        if (!empty($duplicateCodes)) {
            $response['warning'] = 'Duplicate codes skipped: ' . implode(', ', $duplicateCodes);
        }

        if (!empty($invalidCodes)) {
            $response['error'] = 'Invalid codes ignored: ' . implode(', ', $invalidCodes);
        }

        if (empty($addedCodes) && empty($duplicateCodes) && empty($invalidCodes)) {
            $response['error'] = 'No valid 3-character postal codes found. Please enter codes like ABC, XYZ, etc.';
        }

        return response()->json($response);
    }

    public function destroy(Request $request, $postalCode)
    {
        try {
            $code = PostalCode::where('postal_code', strtoupper($postalCode))->firstOrFail();
            $code->delete();

            return response()->json(['success' => 'Postal code deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Postal code not found.'], 404);
        }
    }

    // Get all postal codes for Select2
    public function getPostalCodes(Request $request)
    {
        $search = $request->get('q', '');
        
        $postalCodes = PostalCode::search($search)
            ->orderBy('postal_code')
            ->get()
            ->map(function ($code) {
                return [
                    'id' => $code->postal_code,
                    'text' => $code->postal_code
                ];
            });

        return response()->json([
            'results' => $postalCodes
        ]);
    }
    
    public function validatePostalCode(Request $request)
    {
        $request->validate([
            'postal_code' => 'required|string',
            'field_type' => 'required|string'
        ]);

        $postalCode = strtoupper(trim($request->postal_code));
        $prefix = substr($postalCode, 0, 3); // take first 3 characters
        $serviceArea = PostalCode::where('postal_code', 'LIKE', $prefix . '%')->first();


        if (!$serviceArea) {
            return response()->json([
                'success' => false,
                'message' => "Sorry, we don't currently service this {$request->field_type} postal code. Please contact support for assistance.",
                'service_available' => false
            ]);
        }

        // Get location data for auto-fill
        //$locationData = PostalCode::where('code', $postalCode)->first();

        return response()->json([
            'success' => true,
            'message' => 'Service available for this location',
            'service_available' => true
        ]);
    }
}