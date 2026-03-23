<?php

namespace App\Services;

use App\Exceptions\InvoiceException;
use App\Helpers\CommonResponseHelper;
use App\Helpers\PaginationResponseHelper;
use App\Http\Resources\InvoiceResource;
use App\Models\Invoice;
use Illuminate\Support\Facades\DB;

class InvoiceService
{
    use CommonResponseHelper, PaginationResponseHelper;
    /**
     * Get an invoice by its ID.
     *
     * @param int $id
     * @return Invoice
     * @throws InvoiceException
     */
    public function getInvoiceById($id)
    {
        $invoice = Invoice::find($id);
        throw_if(!$invoice, new InvoiceException('Invoice not found'));
        return $invoice;
    }

    public function getDataBySearch($query, $searchValue)
    {
        return $query->where(function ($q) use ($searchValue) {
            $q->where('customer_name', 'like', '%' . $searchValue . '%')
                ->orWhere('crm_reference_no', 'like', '%' . $searchValue . '%')
                ->orWhere('pvd_no', 'like', '%' . $searchValue . '%')
                ->orWhere('solar_company', 'like', '%' . $searchValue . '%')
                ->orWhere('status', 'like', '%' . $searchValue . '%');
        });
    }


    public function getInvoices($request)
    {
        $query = Invoice::query();
        list(
            $totalRecords,
            $request,
            $draw,
            $row,
            $rowPerPage,
            $columnName,
            $columnSortOrder,
            $searchValue
        ) = $this->getAjaxSetup($query, $request);
        // Fallback to a safe default if column name is empty (e.g. checkbox/action columns)
        if (empty($columnName)) {
            $columnName = 'id';
        }

        $query  = $searchValue != '' ? $this->getDataBySearch($query, $searchValue) : $query;
        // Filter by status if provided
        if (!empty($request['status_filter'])) {
            $query->where('status', $request['status_filter']);
        }

        // Total number of record with filtering
        $totalRecordwithFilter = $query->count();

        $query = $query->orderBy($columnName, $columnSortOrder)->offset($row)->limit($rowPerPage)->get();

        $data = InvoiceResource::collection($query);

        return $this->getAjaxResponse(
            $draw,
            $totalRecords,
            $totalRecordwithFilter,
            $data
        );
    }

    /**
     * Update an invoice with the given data.
     * @param int $id
     * @param array $data
     * @return Invoice
     * @throws Throwable
     */
    public function updateInvoiceData($id, $data)
    {
        try {
            DB::beginTransaction();
            $invoice = $this->getInvoiceById($id);
            $invoice->update($data);

            DB::commit();
            return $invoice;
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }
}
