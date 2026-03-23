<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'invoice_date'     => $this->invoice_date,
            'customer_name'    => $this->customer_name,
            'crm_reference_no' => $this->crm_reference_no,
            'pvd_no'           => $this->pvd_no,
            'solar_company'    => $this->solar_company,
            'quantity'         => $this->quantity,
            'unit_price'       => $this->unit_price,
            'total_amount'     => $this->total_amount,
            'status'           => $this->status,
            'created_at'       => $this->created_at?->format('d-m-Y'),
            'updated_at'       => $this->updated_at?->format('d-m-Y'),
        ];
    }
}
