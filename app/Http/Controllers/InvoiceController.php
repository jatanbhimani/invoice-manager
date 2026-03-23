<?php

namespace App\Http\Controllers;

use App\Exceptions\InvoiceException;
use App\Models\Invoice;
use App\Services\InvoiceService;
use Exception;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{

    public function __construct(public InvoiceService $invoiceService) {}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $page_title = 'Invoice List';

        $statusList = [
            \App\Models\Invoice::STATUS_CREATED,
            \App\Models\Invoice::STATUS_CONFIRMED,
            \App\Models\Invoice::STATUS_PAID,
            \App\Models\Invoice::STATUS_UNPAID,
            \App\Models\Invoice::STATUS_PARTIAL,
        ];


        return view('invoice.index', compact('page_title', 'statusList'));
    }

    public function getInvoices(Request $request)
    {
        try {
            $invoices = $this->invoiceService->getInvoices($request);
            return response()->json($invoices);
        } catch (InvoiceException $th) {
            return $this->invoiceService->sendError($th->getMessage());
        } catch (Exception $th) {
            return $this->invoiceService->sendException($th->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Invoice $invoice)
    {
        try {
            return $this->invoiceService->sendResponse('Invoice retrieved', new \App\Http\Resources\InvoiceResource($invoice));
        } catch (InvoiceException $th) {
            return $this->invoiceService->sendError($th->getMessage());
        } catch (Exception $th) {
            return $this->invoiceService->sendException($th->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Invoice $invoice)
    {
        try {
            $validated = $request->validate([
                'customer_name'    => 'required|string|max:255',
                'crm_reference_no' => 'nullable|string|max:255',
                'pvd_no'           => 'nullable|string|max:255',
                'solar_company'    => 'nullable|string|max:255',
                'quantity'         => 'required|numeric|min:0',
                'unit_price'       => 'required|numeric|min:0',
                'status'           => 'required|in:created,confirmed,paid,unpaid,partial',
                'invoice_date'     => 'nullable|date',
            ]);

            $gstRate = config('custom.gst_rate') / 100;
            $subtotal = $validated['quantity'] * $validated['unit_price'];
            $validated['total_amount'] = round($subtotal + ($subtotal * $gstRate), 2);

            $invoice = $this->invoiceService->updateInvoiceData($invoice->id, $validated);
            return $this->invoiceService->sendResponse('Invoice updated successfully', new \App\Http\Resources\InvoiceResource($invoice));
        } catch (InvoiceException $th) {
            return $this->invoiceService->sendError($th->getMessage());
        } catch (Exception $th) {
            return $this->invoiceService->sendException($th->getMessage());
        }
    }

    public function download($id)
    {
        $invoice = Invoice::findOrFail($id);
        return view('invoice.print', compact('invoice'))->render(); // For demonstration, rendering the view as a string. In production, you would generate a PDF file and return it as a download response.
        // Logic to generate and return the invoice PDF
    }
}
