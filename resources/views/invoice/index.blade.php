@extends('layout.app')

@section('content')
    <div class="container-fluid py-4">

        <!-- Filters -->
        <div class="filter-bar d-flex gap-3 mb-3 flex-wrap">
            <input type="text" id="searchInput" class="form-control w-auto" placeholder="Search...">
            <div class="dropdown">
                <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown" id="statusDropdownBtn">
                    <i class="bi bi-funnel"></i> Status
                </button>
                <ul class="dropdown-menu shadow-sm">
                    <li><a class="dropdown-item status-filter active" href="#" data-value="">All</a></li>
                    <li><a class="dropdown-item status-filter" href="#" data-value="created">Created</a></li>
                    <li><a class="dropdown-item status-filter" href="#" data-value="confirmed">Confirmed</a></li>
                    <li><a class="dropdown-item status-filter" href="#" data-value="paid">Paid</a></li>
                    <li><a class="dropdown-item status-filter" href="#" data-value="unpaid">Unpaid</a></li>
                    <li><a class="dropdown-item status-filter" href="#" data-value="partial">Partial</a></li>
                </ul>
            </div>
        </div>

        <!-- Table -->
        <div class="table-container">
            <table id="invoiceTable" class="table align-middle">
                <thead>
                    <tr>
                        <th style="width:36px"><input type="checkbox" id="selectAll" class="checkbox"></th>
                        <th style="width:110px">Invoice Date</th>
                        <th style="width:140px">Customer Name</th>
                        <th style="width:120px">CRM REF No</th>
                        <th>PVD Number</th>
                        <th style="width:140px">Solar Company</th>
                        <th style="width:90px">No of STC</th>
                        <th style="width:90px">Amount</th>
                        <th style="width:100px">Status</th>
                        <th style="width:100px">Actions</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>

    </div>

    <!-- Drawer Overlay -->
    <div class="drawer-overlay" id="drawerOverlay"></div>

    <!-- Drawer -->
    <div class="drawer" id="invoiceDrawer">

        <!-- Header -->
        <div class="drawer-header d-flex justify-content-between align-items-center">
            <div>
                <h6 class="mb-1 fw-semibold" id="drawer-invoice-no"></h6>
                <small class="text-muted" id="drawer-qty"></small>
                <span id="drawer-status-badge"></span>
                <div class="small text-muted mt-1" id="drawer-dates"></div>
            </div>
            <div class="d-flex gap-2 align-items-center">
                <a href="#" id="drawer-download-btn" class="btn btn-light btn-sm" title="Download Invoice">
                    <i class="bi bi-download"></i>
                </a>
                <button type="button" class="btn btn-light btn-sm" onclick="closeDrawer()">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        </div>

        <!-- Drawer Body -->
        <div class="drawer-body" id="drawerBody">
            <form id="editInvoiceForm" novalidate>
                <input type="hidden" id="edit-id">

                <!-- Alert -->
                <div id="form-alert" class="alert alert-danger d-none small py-2 mb-3"></div>
                <div id="form-success" class="alert alert-success d-none small py-2 mb-3"></div>

                <div class="card custom-card mb-3">
                    <div class="card-header">
                        <i class="bi bi-card-list me-2"></i> Details
                    </div>
                    <div class="card-body">
                        <!-- Static supplier / recipient -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h6 class="section-title">Supplier</h6>
                                <p class="mb-1 fw-semibold">GADI ELECTRICAL</p>
                                <p class="text-muted small mb-2">30, Carnation, CR, Calamvale, Queensland-4116</p>
                                <div class="info-row"><span>ABN:</span> 69640090550</div>
                                <div class="info-row"><span>Email</span> mgh26@hotmail.com</div>
                                <div class="info-row"><span>Phone</span> 0403444999</div>
                                <div class="info-row"><span>Bank Account Name</span> XYZ</div>
                                <div class="info-row"><span>BSB</span> XYZ</div>
                                <div class="info-row"><span>Account Number</span> 1234567890</div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="section-title">Recipient</h6>
                                <p class="mb-1 fw-semibold">TECHNO SOLAR</p>
                                <p class="text-muted small mb-2">9, Montserrat, PL, Forest Lake, Queensland-4078</p>
                                <div class="info-row"><span>ABN:</span> 88635997241</div>
                                <div class="info-row"><span>Email</span> stc.technoforms</div>
                                <div class="info-row"><span>Phone</span> 0412120808</div>
                            </div>
                        </div>

                        {{-- <hr class="my-2"> --}}

                        <!-- Editable fields -->
                        <div class="row g-2 mt-1 d-none">
                            <div class="col-md-6">
                                <label class="form-label small mb-1">Customer Name <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" id="edit-customer-name"
                                    required>
                                <div class="invalid-feedback">Required</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small mb-1">Solar Company</label>
                                <input type="text" class="form-control form-control-sm" id="edit-solar-company">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small mb-1">CRM Reference No</label>
                                <input type="text" class="form-control form-control-sm" id="edit-crm-ref">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small mb-1">PVD Number</label>
                                <input type="text" class="form-control form-control-sm" id="edit-pvd-no">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small mb-1">Invoice Date</label>
                                <input type="date" class="form-control form-control-sm" id="edit-invoice-date">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small mb-1">Status <span class="text-danger">*</span></label>
                                <select class="form-select form-select-sm" id="edit-status" required>
                                    <option value="created">Created</option>
                                    <option value="confirmed">Confirmed</option>
                                    <option value="paid">Paid</option>
                                    <option value="unpaid">Unpaid</option>
                                    <option value="partial">Partial</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="table-responsive mb-3">
                    <table class="table custom-table">
                        <thead>
                            <tr>
                                <th>Job Id</th>
                                <th>Description</th>
                                <th>Quantity</th>
                                <th>Unit Price</th>
                                <th>GST %</th>
                                <th>Total Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td id="drawer-job-id">-</td>
                                <td>Provision of services</td>
                                <td>
                                    <input type="number" class="form-control form-control-sm" id="edit-quantity"
                                        style="width:75px" min="0" step="1" required>
                                </td>
                                <td>
                                    <input type="number" step="0.01" class="form-control form-control-sm"
                                        id="edit-unit-price" style="width:95px" min="0" required>
                                </td>
                                <td id="drawer-gst-pct">-</td>
                                <td id="drawer-total-value">-</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Summary -->
                <div class="summary-box">
                    <div class="summary-row">
                        <span>AMOUNT EXCLUDING GST</span>
                        <input type="text" id="drawer-excl-gst" style="background: #eee" readonly>
                    </div>
                    <div class="summary-row">
                        <span>GST</span>
                        <input type="text" id="drawer-gst-amt" style="background: #eee" readonly>
                    </div>
                    <div class="summary-row">
                        <span>TOTAL INCLUDING GST</span>
                        <input type="text" id="drawer-incl-gst" style="background: #eee" readonly>
                    </div>
                </div>

                <div class="d-flex gap-2 justify-content-end mt-3">
                    <button type="button" class="btn btn-sm btn-outline-secondary"
                        onclick="closeDrawer()">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-dark" id="btn-save">
                        <span id="btn-save-text">Save Changes</span>
                        <span id="btn-save-spinner" class="spinner-border spinner-border-sm d-none ms-1"></span>
                    </button>
                </div>
            </form>
        </div>

    </div>
@endsection

@section('scripts')
    {{-- Blade-processed variables --}}
    <script>
        const ROUTES = {
            getInvoices: '{{ route('invoices.getInvoices') }}',
            update: (id) => '{{ route('invoices.update', ':id') }}'.replace(':id', id),
            download: (id) => '{{ route('invoices.download', ':id') }}'.replace(':id', id),
        };
        const CSRF = '{{ csrf_token() }}';
        const GST_RATE = {{ config('custom.gst_rate') }} / 100;
    </script>

    @verbatim
        <script>
            function statusBadge(status) {
                const map = {
                    created: 'bg-primary-subtle text-primary border border-primary',
                    confirmed: 'bg-warning-subtle text-warning border border-warning',
                    paid: 'bg-success-subtle text-success border border-success',
                    unpaid: 'bg-danger-subtle text-danger border border-danger',
                    partial: 'bg-orange-subtle text-orange border border-warning',
                };
                const cls = map[status] || 'bg-secondary-subtle text-secondary';
                return '<span class="badge rounded-pill px-2 py-1 ' + cls +
                    '" style="font-size:.7rem;text-transform:capitalize">' + status + '</span>';
            }

            let activeStatusFilter = '';
            let table;

            $(function() {

                // ── DataTable ──────────────────────────────────────────────
                table = $('#invoiceTable').DataTable({
                    processing: true,
                    serverSide: true,
                    searching: false,
                    lengthChange: false,
                    info: false,
                    pageLength: 10,
                    order: [
                        [1, 'desc']
                    ],
                    ajax: {
                        url: ROUTES.getInvoices,
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': CSRF
                        },
                        data: function(d) {
                            d.search_value = $('#searchInput').val();
                            d.status_filter = activeStatusFilter;
                        },
                        dataSrc: 'aaData',
                    },
                    columns: [{
                            data: null,
                            orderable: false,
                            searchable: false,
                            render: () => '<input type="checkbox" class="row-check">'
                        },
                        {
                            data: 'invoice_date',
                            defaultContent: '-'
                        },
                        {
                            data: 'customer_name',
                            defaultContent: '-'
                        },
                        {
                            data: 'crm_reference_no',
                            defaultContent: '-'
                        },
                        {
                            data: 'pvd_no',
                            defaultContent: '-'
                        },
                        {
                            data: 'solar_company',
                            defaultContent: '-'
                        },
                        {
                            data: 'quantity',
                            defaultContent: '-'
                        },
                        {
                            data: 'total_amount',
                            defaultContent: '-',
                            render: v => v ? '$' + parseFloat(v).toFixed(2) : '-'
                        },
                        {
                            data: 'status',
                            render: statusBadge
                        },
                        {
                            data: null,
                            orderable: false,
                            searchable: false,
                            render: (_, __, row) =>
                                '<div class="d-flex gap-1">' +
                                '<button class="btn btn-sm btn-light btn-view" data-id="' + row.id +
                                '" title="View"><i class="bi bi-eye"></i></button>' +
                                '<button class="btn btn-sm btn-light btn-edit" data-id="' + row.id +
                                '" title="Edit"><i class="bi bi-pencil"></i></button>' +
                                '<button class="btn btn-sm btn-light btn-share" title="Share"><i class="bi bi-share"></i></button>' +
                                '</div>'
                        },
                    ]
                });

                // ── Search ─────────────────────────────────────────────────
                let searchTimer;
                $('#searchInput').on('input', function() {
                    clearTimeout(searchTimer);
                    searchTimer = setTimeout(() => table.ajax.reload(), 400);
                });

                // ── Status filter ──────────────────────────────────────────
                $(document).on('click', '.status-filter', function(e) {
                    e.preventDefault();
                    activeStatusFilter = $(this).data('value');
                    $('.status-filter').removeClass('active');
                    $(this).addClass('active');
                    const label = activeStatusFilter ? $(this).text().trim() : 'Status';
                    $('#statusDropdownBtn').html('<i class="bi bi-funnel"></i> ' + label);
                    table.ajax.reload();
                });

                // ── Select all ─────────────────────────────────────────────
                $('#selectAll').on('change', function() {
                    $('.row-check').prop('checked', this.checked);
                });

                // ── Open drawer (view & edit use same drawer) ──────────────
                $(document).on('click', '.btn-view, .btn-edit', function() {
                    const id = $(this).data('id');
                    const row = table.rows().data().toArray().find(r => r.id == id);
                    if (row) loadDrawer(row);
                });

                // ── Close on overlay click ─────────────────────────────────
                $('#drawerOverlay').on('click', closeDrawer);

                // ── Live recalc ────────────────────────────────────────────
                $(document).on('input', '#edit-quantity, #edit-unit-price', recalcSummary);

                // ── Save ───────────────────────────────────────────────────
                $(document).on('submit', '#editInvoiceForm', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    // Client-side validation
                    const customerNameEl = $('#edit-customer-name');

                    if (customerNameEl.length === 0) {
                        console.error('Customer name input not found');
                        return;
                    }

                    const customerName = (customerNameEl.val() ?? '').toString().trim();
                    const quantity = parseFloat($('#edit-quantity').val() || 0);
                    const unitPrice = parseFloat($('#edit-unit-price').val() || 0);

                    if (!customerName) {
                        showFormError('Customer Name is required.');
                        $('#edit-customer-name').addClass('is-invalid').focus();
                        return;
                    }
                    if (isNaN(quantity) || quantity < 0) {
                        showFormError('Quantity must be a valid non-negative number.');
                        $('#edit-quantity').addClass('is-invalid').focus();
                        return;
                    }
                    if (isNaN(unitPrice) || unitPrice < 0) {
                        showFormError('Unit Price must be a valid non-negative number.');
                        $('#edit-unit-price').addClass('is-invalid').focus();
                        return;
                    }

                    clearFormMessages();
                    setLoading(true);

                    const id = $('#edit-id').val();
                    const subtotal = quantity * unitPrice;
                    const total = subtotal + subtotal * GST_RATE;

                    $.ajax({
                        url: ROUTES.update(id),
                        method: 'PUT',
                        headers: {
                            'X-CSRF-TOKEN': CSRF
                        },
                        data: {
                            customer_name: customerName,
                            crm_reference_no: $('#edit-crm-ref').val(),
                            pvd_no: $('#edit-pvd-no').val(),
                            solar_company: $('#edit-solar-company').val(),
                            quantity: quantity,
                            unit_price: unitPrice,
                            total_amount: total.toFixed(2),
                            status: $('#edit-status').val(),
                            invoice_date: $('#edit-invoice-date').val(),
                        },
                        success: function(res) {
                            setLoading(false);
                            showFormSuccess('Invoice updated successfully.');
                            // Update header badge
                            $('#drawer-status-badge').html(statusBadge($('#edit-status').val()));
                            table.ajax.reload(null, false);
                        },
                        error: function(xhr) {
                            setLoading(false);
                            const msg = xhr.responseJSON?.message ??
                                (xhr.responseJSON?.errors ? Object.values(xhr.responseJSON.errors)
                                    .flat().join(' ') : 'Update failed.');
                            showFormError(msg);
                        }
                    });
                });

                // Clear is-invalid on input
                $(document).on('input', '#editInvoiceForm input, #editInvoiceForm select', function() {
                    $(this).removeClass('is-invalid');
                    clearFormMessages();
                });
            });

            // ── Drawer helpers ─────────────────────────────────────────────
            function loadDrawer(row) {
                clearFormMessages();
                $('#editInvoiceForm')[0].reset();
                $('.is-invalid').removeClass('is-invalid');

                // Header
                $('#drawer-invoice-no').text(row.crm_reference_no || '');
                $('#drawer-qty').text(row.quantity || '');
                $('#drawer-status-badge').html(statusBadge(row.status));
                $('#drawer-dates').html(
                    'Created ' + (row.created_at || '-') + ' &nbsp;|&nbsp; Paid ' + (row.invoice_date || '-')
                );
                $('#drawer-download-btn').attr('href', ROUTES.download(row.id));

                // Form fields
                $('#edit-id').val(row.id);
                $('#edit-customer-name').val(row.customer_name);
                $('#edit-crm-ref').val(row.crm_reference_no);
                $('#edit-pvd-no').val(row.pvd_no);
                $('#edit-solar-company').val(row.solar_company);
                $('#edit-quantity').val(row.quantity);
                $('#edit-unit-price').val(row.unit_price);
                $('#edit-status').val(row.status);
                $('#edit-invoice-date').val(row.invoice_date ? row.invoice_date.substring(0, 10) : '');

                $('#drawer-job-id').text(row.id);

                recalcSummary();
                openDrawer();
            }

            // total = qty * unit_price + (qty * unit_price * GST_RATE)
            function recalcSummary() {
                const qty = parseFloat($('#edit-quantity').val()) || 0;
                const unitPrice = parseFloat($('#edit-unit-price').val()) || 0;
                const subtotal = qty * unitPrice;
                const gstAmt = subtotal * GST_RATE;
                const total = subtotal + gstAmt;
                const gstPct = (GST_RATE * 100).toFixed(0) + '%';

                $('#drawer-gst-pct').text(gstPct);
                $('#drawer-total-value').text('$' + total.toFixed(2));
                $('#drawer-excl-gst').val('$' + subtotal.toFixed(2));
                $('#drawer-gst-amt').val('$' + gstAmt.toFixed(2));
                $('#drawer-incl-gst').val('$' + total.toFixed(2));
                $('#drawer-discount').val('$0.00');
            }

            function showFormError(msg) {
                $('#form-alert').text(msg).removeClass('d-none');
                $('#form-success').addClass('d-none');
            }

            function showFormSuccess(msg) {
                $('#form-success').text(msg).removeClass('d-none');
                $('#form-alert').addClass('d-none');
            }

            function clearFormMessages() {
                $('#form-alert').addClass('d-none');
                $('#form-success').addClass('d-none');
            }

            function setLoading(state) {
                $('#btn-save').prop('disabled', state);
                $('#btn-save-text').text(state ? 'Saving...' : 'Save Changes');
                $('#btn-save-spinner').toggleClass('d-none', !state);
            }

            function openDrawer() {
                document.getElementById('invoiceDrawer').classList.add('active');
                document.getElementById('drawerOverlay').classList.add('active');
            }

            function closeDrawer() {
                document.getElementById('invoiceDrawer').classList.remove('active');
                document.getElementById('drawerOverlay').classList.remove('active');
                clearFormMessages();
            }
        </script>
    @endverbatim
@endsection
