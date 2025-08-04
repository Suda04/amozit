<?php

namespace App\Http\Controllers;

use App\Mail\Vendor_Booking_Admin_Mail;
use Illuminate\Http\Request;
use App\Models\VendorBooking;
use Illuminate\Support\Facades\Mail;
use App\Mail\Vendor_Booking_User_Mail;

class VendorBookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $validatedata = $request->validate([
            'language' => 'required|in:1,2',
            'sector' => 'required|string',
            'email' => 'required|email',
            'name' => 'required|string',
            'phone_number' => 'required|string|max:10',
            'booking_date' => 'required|date',
            'booking_time' => 'required|string',

        ]);

        $vendor = VendorBooking::create($validatedata);

        Mail::to($validatedata['email'])->send(new Vendor_Booking_User_Mail($validatedata));
        Mail::to('sudastanapata@gmail.com')->send(new Vendor_Booking_Admin_Mail($validatedata));

        return response()->json([
            'status' => true,
            'message' => 'Vendor Booking submitted successfully.',
            'data' => $vendor
        ]);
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(VendorBooking $vendorBooking)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(VendorBooking $vendorBooking)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, VendorBooking $vendorBooking)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VendorBooking $vendorBooking)
    {
        //
    }
}
