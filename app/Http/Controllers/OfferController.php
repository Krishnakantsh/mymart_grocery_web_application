<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OfferController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        return view('backend/pages/offers/viewAll');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        return view('backend/pages/offers/createOffer');
    }

    public function getAll()
    {
        $data = Offer::latest()->get();

        return response()->json([
            'success' => true,
            'data'    => $data
        ]);
    }


    // 🔹 Store Offer
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'coupon_code' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'offer_type' => 'required|in:product,category,all',
            'offer_value' => 'nullable|numeric',
            'offer_percentage' => 'nullable|numeric',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        if ($request->hasFile('image')) {
            $image     = $request->file('image');
            $fileName  = time() . '.' . $image->getClientOriginalName();
            $image->move(public_path('uploads/offers'), $fileName);
            $data['image'] = 'uploads/offers/' . $fileName;
        }

        $data['is_active'] = $request->has('is_active');

        $offer = Offer::create($data);

        return response()->json(['message' => 'Offer created successfully!', 'offer' => $offer]);
    }



    public function edit(Offer $offer)
    {

        return view('backend/pages/offers/createOffer', compact('offer'));
    }

    public function getOfferData(Offer $offer)
    {
        
        return response()->json($offer);
    }

    public function update(Request $request, Offer $offer)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'coupon_code' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'offer_type' => 'required|in:product,category,all',
            'offer_value' => 'nullable|numeric',
            'offer_percentage' => 'nullable|numeric',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        if ($request->hasFile('image')) {

            if ($offer->image && file_exists(public_path($offer->image))) {
                unlink(public_path($offer->image));
            }
            $image    = $request->file('image');
            $fileName = time() . '.' . $image->getClientOriginalName();

            $image->move(public_path('uploads/offers'), $fileName);

            $data['image'] = 'uploads/offers/' . $fileName;
        }


        $data['is_active'] = $request->has('is_active');

        $offer->update($data);

        return response()->json(['message' => 'Offer updated successfully!', 'offer' => $offer]);
    }




    public function toggleStatus(Offer $offer)
    {
        $offer->is_active = !$offer->is_active;
        $offer->save();

        return response()->json([
            'success' => true,
            'message' => 'Offer status updated successfully.',
            'data'    => $offer
        ]);
    }


    public function apiDestroy(Offer $offer)
    {
        if ($offer->image && Storage::disk('public')->exists($offer->image)) {
            Storage::disk('public')->delete($offer->image);
        }

        $offer->delete();

        return response()->json([
            'success' => true,
            'message' => 'Offer deleted successfully!'
        ]);
    }
}
