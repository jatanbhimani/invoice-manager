<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Invoice</title>
    <link rel="stylesheet" href="{{ asset('assets/css/print.css')}}">
</head>

<body onload="window.print()">

    <div class="container">

        <!-- HEADER -->
        <div class="header">
            <img src="{{ asset('assets/images/logo.png') }}">

            <div class="header-right">
                <div><span>RCTI No.</span> &nbsp; <strong>{{ $invoice->id }}</strong></div>
                <div><span>Date</span> &nbsp; <strong>{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d-m-Y') }}</strong></div>
                <div><span>Currency</span> &nbsp; <strong>AUD</strong></div>
            </div>
        </div>

        <!-- CARD -->
        <div class="card">

            <!-- Supplier / Recipient -->
            <div class="row">
                <div class="col">
                    <div class="title">Supplier</div>
                    <div class="bold">GADI ELECTRICAL</div>
                    <div class="muted">30,Carnation,CR,Calamvale,<br>Queensland - 4116</div>

                    <div class="info-row"><span>ABN</span><strong>69640090550</strong></div>
                    <div class="info-row"><span>Email</span><strong>mhg26@hotmail.com</strong></div>
                    <div class="info-row"><span>Phone</span><strong>0403444999</strong></div>
                    <div class="info-row"><span>Bank Account Name</span><strong></strong></div>
                    <div class="info-row"><span>BSB</span><strong></strong></div>
                    <div class="info-row"><span>Account No.</span><strong></strong></div>
                </div>

                <div class="col">
                    <div class="title">Recipient</div>
                    <div class="bold">TECHNO FORM</div>
                    <div class="muted">9,Montserrat,PL,Forest Lake,<br>Queensland - 4078</div>

                    <div class="info-row"><span>ABN</span><strong>88635997241</strong></div>
                    <div class="info-row"><span>Email</span><strong>stc.technoforms@gmail.com</strong></div>
                    <div class="info-row"><span>Phone</span><strong>0412120808</strong></div>
                </div>
            </div>

            <!-- TABLE -->
            <table>
                <thead>
                    <tr>
                        <th>JOB</th>
                        <th>QUANTITY(STCs)</th>
                        <th>UNIT PRICE</th>
                        <th>GST</th>
                        <th>AMOUNT</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <strong>{{ $invoice->pvd_no }}</strong><br>
                            <span class="muted">Provision of Services</span>
                        </td>
                        <td>{{ $invoice->quantity }}</td>
                        <td>${{ number_format($invoice->unit_price, 2) }}</td>
                        <td>{{ config('custom.gst_rate') > 0 ? config('custom.gst_rate') . '%' : 'N/A' }}</td>
                        <td>${{ number_format($invoice->total_amount, 2) }}</td>
                    </tr>
                </tbody>
            </table>

            <!-- SUMMARY -->
            <div class="summary">
                @php
                    $subtotal = $invoice->quantity * $invoice->unit_price;
                    $gst = $invoice->total_amount - $subtotal;
                @endphp
                <div><span>Amount Excluding GST</span><span>${{ number_format($subtotal, 2) }}</span></div>
                <div><span>GST</span><span>${{ number_format($gst, 2) }}</span></div>
                <div><strong>TOTAL INCLUDING GST</strong><strong>${{ number_format($invoice->total_amount, 2) }}</strong></div>
            </div>

            <p style="margin-top:15px; margin-bottom: 0;font-weight: bold;">Thanks for the business.</p>
        </div>

        <!-- FOOTER -->
        <div class="footer">
            <strong>Note:</strong>
            <ul>
                <li>No payment required</li>
                <li>The GST amount above is the GST liability of: <strong>GADI ELECTRICAL</strong></li>
                <li>The Total including GST amount above will be paid by <strong>TECHNO FORMS to GADI ELECTRICAL</strong></li>
            </ul>

            <strong>Terms & Conditions</strong>
            <p>
                In accordance with Technoforms Portal & App Terms of Use, the recipient and supplier confirm the
                recipient
                created tax invoice agreement applies to the supplies to which this tax invoice relates.
            </p>

            <p>
                Both parties acknowledges they are registered for GST and will notify the other part if it ceases to be
                registered for GST.
            </p>

            <p>
                If the RCTI provisions are not met, the supplier must issue a valid tax invoice to the recipient for the
                supplies it has made.
            </p>
        </div>

    </div>

</body>

</html>
