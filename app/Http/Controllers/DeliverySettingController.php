<?php

namespace App\Http\Controllers;

use App\Models\DeliverySetting;
use Illuminate\Http\Request;

class DeliverySettingController extends Controller
{
  public function calculateDeliveryCharge($orderAmount, $paymentMethod)
{
    $settings = DeliverySetting::first(); 

    $deliveryCharge = $settings->base_charge;

   
    if ($orderAmount >= $settings->free_delivery_min_amount) {
        $deliveryCharge = 0;
    }


    if ($paymentMethod === 'cod') {
        $deliveryCharge += $settings->cod_extra_charge;
    }

    return $deliveryCharge;
}
}
