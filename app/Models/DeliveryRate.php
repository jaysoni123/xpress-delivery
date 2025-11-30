<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryRate extends Model
{
    use HasFactory;

    protected $fillable = [
        'weight_category',
        'item_type',
        'service_type',
        'price',
        'pickup_day',
        'delivery_day',
        'special_condition',
    ];
}
