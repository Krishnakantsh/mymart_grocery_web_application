<?php

namespace App\Http\Controllers;

use App\Models\ClientEnquiry;
use Illuminate\Http\Request;

class ClientEnquiryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'sendername' => 'required|string|max:255',
            'emailaddress' => 'required|string|max:255',
            'sendersubject' => 'required|string|max:255',
            'sendermessage' => 'required|string|max:255',
            'contactno'   =>  'required|numeric',
        ]);


        $res = ClientEnquiry::create($validatedData);

        if ($res) {
            return response()->json([
                'success' => true,
                'message' => 'Your Enquiry Form submitted successfully !!',
                'redirect' => '/contact',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Something went wrong !! ',
            'redirect' => '/contact',
        ]);
    }


    public function show(ClientEnquiry $clientEnquiry)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ClientEnquiry $clientEnquiry)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ClientEnquiry $clientEnquiry)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ClientEnquiry $clientEnquiry)
    {
        //
    }
}
