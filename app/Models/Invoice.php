<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'customer_name',
        'crm_reference_no',
        'pvd_no',
        'solar_company',
        'quantity',
        'unit_price',
        'total_amount',
        'status',
        'invoice_date',
    ];

    const STATUS_CREATED = 'created';
    const STATUS_CONFIRMED = 'confirmed';
    const STATUS_PAID = 'paid';
    const STATUS_UNPAID = 'unpaid';
    const STATUS_PARTIAL = 'partial';
}
