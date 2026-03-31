<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cashback extends Model
{
    protected $guarded = [];




    public function user(){
           return $this->belongTo(User::class);
    }

}

