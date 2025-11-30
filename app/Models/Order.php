<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'service_type',
        'calculated_price',
        'sending_from',
        'sending_postal',
        'destination',
        'destination_postal',
        'sending_to',
        'item_type',
        'weight',
        'weight_unit',
        'dimensions',
        'dimension_unit',
        'envelope_type',
        'pickup_day',
        'delivery_day',
        'special_conditions',
        'status',
        'customer_id',
        'order_date',
        'payment_status',
        'receiver_phone_number',
        'receiver_fullname',
        'stripe_payment_intent_id',
    ];

    protected $casts = [
        'dimensions' => 'array',
        'weight' => 'decimal:2',
        'actual_weight' => 'decimal:2',
        'order_date' => 'date',
        'pickup_date' => 'date',
        'dropoff_date' => 'date',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public static function getStatusOptions()
    {
        return [
            'pending' => 'Pending',
            'pending_payment' => 'Pending Payment',
            'confirmed' => 'Confirmed',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            'in_transit' => 'In Transit',
            'delivered' => 'Delivered',
            'cancelled' => 'Cancelled'
        ];
    }

    public static function getPaymentStatusOptions()
    {
        return [
            'pending' => 'Pending',
            'paid' => 'Paid',
            'failed' => 'Failed',
            'refunded' => 'Refunded'
        ];
    }
}