<?php

namespace Database\Seeders;

use App\Models\Invoice;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Validation\Rules\In;

class InvoiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $invoiceData = [
            [
                'customer_name' => 'John Doe',
                'crm_reference_no' => 'CRM12345',
                'pvd_no' => 'PVD67890',
                'solar_company' => 'SolarTech Inc.',
                'quantity' => 10,
                'unit_price' => 100.00,
                'total_amount' => 1000.00,
                'status' => Invoice::STATUS_CREATED,
                'invoice_date' => now()->subDays(5),
            ],
            [
                'customer_name' => 'Jane Smith',
                'crm_reference_no' => 'CRM54321',
                'pvd_no' => 'PVD09876',
                'solar_company' => 'Green Energy Co.',
                'quantity' => 5,
                'unit_price' => 150.00,
                'total_amount' => 750.00,
                'status' => Invoice::STATUS_CONFIRMED,
                'invoice_date' => now()->subDays(10),
            ],
            [
                'customer_name' => 'Acme Corporation',
                'crm_reference_no' => 'CRM67890',
                'pvd_no' => 'PVD12345',
                'solar_company' => 'SunPower Solutions',
                'quantity' => 20,
                'unit_price' => 80.00,
                'total_amount' => 1600.00,
                'status' => Invoice::STATUS_PAID,
                'invoice_date' => now()->subDays(15),
            ],
            [
                'customer_name' => 'Global Industries',
                'crm_reference_no' => 'CRM98765',
                'pvd_no' => 'PVD54321',
                'solar_company' => 'EcoSolar Ltd.',
                'quantity' => 15,
                'unit_price' => 120.00,
                'total_amount' => 1800.00,
                'status' => Invoice::STATUS_UNPAID,
                'invoice_date' => now()->subDays(20),
            ],
            [
                'customer_name' => 'Tech Innovators',
                'crm_reference_no' => 'CRM24680',
                'pvd_no' => 'PVD13579',
                'solar_company' => 'Bright Future Solar',
                'quantity' => 8,
                'unit_price' => 110.00,
                'total_amount' => 880.00,
                'status' => Invoice::STATUS_CREATED,
                'invoice_date' => now()->subDays(3),
            ]
        ];

        foreach ($invoiceData as $data) {
            Invoice::create($data);
        }

    }
}
