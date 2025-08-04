<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorBooking extends Model
{
    protected $fillable = ['language','sector','email','name','phone_number','booking_date','booking_time'];
}
