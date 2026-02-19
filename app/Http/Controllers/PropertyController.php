<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function search(Request $request): JsonResponse
    {
        $query = Property::query();

        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->input('name') . '%');
        }

        if ($request->filled('bedrooms')) {
            $query->where('bedrooms', (int) $request->input('bedrooms'));
        }

        if ($request->filled('bathrooms')) {
            $query->where('bathrooms', (int) $request->input('bathrooms'));
        }

        if ($request->filled('storeys')) {
            $query->where('storeys', (int) $request->input('storeys'));
        }

        if ($request->filled('garages')) {
            $query->where('garages', (int) $request->input('garages'));
        }

        if ($request->filled('price_min')) {
            $query->where('price', '>=', (int) $request->input('price_min'));
        }

        if ($request->filled('price_max')) {
            $query->where('price', '<=', (int) $request->input('price_max'));
        }

        return response()->json($query->get());
    }
}
