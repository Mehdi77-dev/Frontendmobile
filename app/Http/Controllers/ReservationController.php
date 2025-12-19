<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Product;
use Carbon\Carbon;
use App\Http\Resources\ReservationResource;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        return ReservationResource::collection($request->user()->reservations()->with('product')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
        ]);

        $product = Product::find($validated['product_id']);

        if (! $product->availability) {
            return response()->json(['message' => 'Product is not available.'], 422);
        }

        // Check for overlaps
        $exists = Reservation::where('product_id', $product->id)
            ->where('status', '!=', 'cancelled')
            ->where(function ($query) use ($validated) {
                $query->whereBetween('start_date', [$validated['start_date'], $validated['end_date']])
                    ->orWhereBetween('end_date', [$validated['start_date'], $validated['end_date']])
                    ->orWhere(function ($q) use ($validated) {
                        $q->where('start_date', '<', $validated['start_date'])
                            ->where('end_date', '>', $validated['end_date']);
                    });
            })
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'Product is already reserved for these dates.'], 422);
        }

        // Calculate price
        $start = Carbon::parse($validated['start_date']);
        $end = Carbon::parse($validated['end_date']);
        $days = $start->diffInDays($end);
        $days = $days ?: 1; // Minimum 1 day if logic requires, but diffInDays for same day is 0? Requirement said start < end, so at least 1 day.

        $totalPrice = $product->price_per_day * $days;

        $reservation = $request->user()->reservations()->create([
            'product_id' => $product->id,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        return new ReservationResource($reservation);
    }
}
