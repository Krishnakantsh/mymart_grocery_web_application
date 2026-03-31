<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function getAll()
    {
        $addresses = Address::where('user_id', Auth::id())->get();

        return response()->json([
            'success' => true,
            'data' => $addresses
        ]);
    }



    public function store(Request $request)
    {
        $request->validate([
            'type' => 'nullable|string|max:50',
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'pincode' => 'required|string|max:10',
            'landmark' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:100',
        ]);

        $address = Address::create([
            'user_id' => Auth::id(),
            'type' => $request->type,
            'address_line1' => $request->address_line1,
            'address_line2' => $request->address_line2,
            'city' => $request->city,
            'state' => $request->state,
            'pincode' => $request->pincode,
            'landmark' => $request->landmark,
            'country' => $request->country ?? 'India',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Address added successfully',
            'data' => $address
        ]);
    }



    public function update(Request $request, $id)
    {
        $request->validate([
            'type' => 'nullable|string|max:50',
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'pincode' => 'required|string|max:10',
            'landmark' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:100',
        ]);

        $address = Address::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $address->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Address updated successfully',
            'data' => $address
        ]);
    }




    public function destroy($id)
    {
        $address = Address::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $address->delete();

        return response()->json([
            'success' => true,
            'message' => 'Address deleted successfully'
        ]);
    }


    public function show($id)
{
    $address = Address::find($id);

    if (!$address) {
        return response()->json(['success' => false, 'message' => 'Address not found'], 404);
    }

    return response()->json(['success' => true, 'data' => $address]);
}
}
