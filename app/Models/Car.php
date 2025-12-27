<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{

    use HasFactory;
     protected $fillable = [
      'chassis_number', 'license_plate_number', 'license_number', 'color', 'model', 'type', 'date'
    ];
}
