
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - {{ $collection->receipt_number }}</title>

    <style>
        * {
            box-sizing: border-box;
        }

     body {
    margin: 0;
    font-family: Arial, sans-serif;
    color: #222;
    background: white;
}

.page {
    max-width: 700px;
    margin: 20px auto;
    padding: 10px;
}

.receipt {
    background: white;
    padding: 20px;
    border: 1px solid #ddd;
}

.header {
    text-align: center;
    border-bottom: 1px solid #ddd;
    padding-bottom: 12px;
    margin-bottom: 15px;
}

.header h1 {
    font-size: 22px;
    margin: 0;
}

.header p {
    margin: 5px 0 0;
    color: #666;
}

.info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px 20px;
    margin-bottom: 15px;
}

.info-item {
    padding: 4px 0;
    border: none;
    background: none;
}

.label {
    font-size: 12px;
    color: #666;
    margin-bottom: 3px;
}

.value {
    font-size: 14px;
    font-weight: 600;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 15px;
}

th, td {
    padding: 8px 6px;
    border: 1px solid #ddd;
    text-align: left;
    font-size: 13px;
}

th {
    background: #f5f5f5;
}

.text-right {
    text-align: right;
}

.total-box {
    background: none;
    border: none;
    padding: 10px 0;
    border-top: 1px solid #ddd;
    border-bottom: 1px solid #ddd;
    border-radius: 0;
    margin-bottom: 10px;
    text-align: right;
}

.total-label {
    color: #333;
    font-size: 14px;
}

.total-amount {
    color: #111;
    font-size: 23px;
    font-weight: bold;
    margin-top: 4px;
}

.note {
    padding: 8px 0;
    background: none;
    border-radius: 0;
    margin-bottom: 10px;
}

.footer {
    text-align: center;
    border-top: 1px solid #ddd;
    padding-top: 12px;
    color: #666;
}

@media print {
    body {
        background: white;
    }

    .page {
        max-width: none;
        margin: 0;
        padding: 0;
    }

    .toolbar {
        display: none !important;
    }

    .receipt {
        border: none;
        padding: 0;
    }

    @page {
        margin: 10mm;
    }
}

      
        .toolbar {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .btn {
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-back {
            background: #e5e7eb;
            color: #111827;
        }

        .btn-print {
            background: #2563eb;
            color: white;
        }

 
      

        .badge {
            display: inline-block;
            background: #dcfce7;
            color: #166534;
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: bold;
            margin-top: 12px;
        }

 
        .table-wrap {
            overflow-x: auto;
            margin-bottom: 25px;
        }

         

        
    </style>
</head>

<body>

<div class="page">

    <div class="toolbar">

        <a href="{{ route('owner.customer-due.index') }}"
           class="btn btn-back">
            ← Back
        </a>

        <button onclick="window.print()"
                class="btn btn-print">
            Print Receipt
        </button>

    </div>

    <div class="receipt" id="printReceipt">

        <div class="header">

            <h1>Payment Receipt</h1>

            <p>Customer Due Collection</p>

            <div class="badge">
                PAYMENT RECEIVED
            </div>

        </div>

        <div class="info-grid">

            <div class="info-item">

                <div class="label">Receipt Number</div>

                <div class="value">
                    {{ $collection->receipt_number }}
                </div>

            </div>

            <div class="info-item">

                <div class="label">Collection Date</div>

                <div class="value">
                    {{ $collection->created_at->format('d M Y, h:i A') }}
                </div>

            </div>

            <div class="info-item">

                <div class="label">Customer Name</div>

                <div class="value">
                    {{ $collection->customer->name }}
                </div>

            </div>

            <div class="info-item">

                <div class="label">Phone</div>

                <div class="value">
                    {{ $collection->customer->phone ?? '—' }}
                </div>

            </div>

            <div class="info-item">

                <div class="label">Payment Method</div>

                <div class="value">
                    {{ ucfirst($collection->payment_method) }}
                </div>

            </div>

            <div class="info-item">

                <div class="label">Received By</div>

                <div class="value">
                    {{ $collection->receiver?->name ?? '—' }}
                </div>

            </div>

        </div>

        <div class="table-wrap">

            <table>

                <thead>

                    <tr>
                        <th>Invoice</th>
                        <th>Date</th>
                        <th class="text-right">Collected Amount</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach($collection->payments as $payment)

                        <tr>

                            <td>
                                {{ $payment->sale?->invoice_number ?? '—' }}
                            </td>

                            <td>
                                {{ $payment->sale?->created_at?->format('d M Y') ?? '—' }}
                            </td>

                            <td class="text-right">
                                ৳{{ number_format($payment->amount, 2) }}
                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <div class="total-box">

            <div class="total-label">
                Total Payment Collected
            </div>

            <div class="total-amount">
                ৳{{ number_format($collection->amount, 2) }}
            </div>

        </div>
<div style="border-bottom:1px solid #ddd; padding:10px 0; text-align:right;">

    <div style="font-size:13px; color:#666;">
        Remaining Customer Due After Collection
    </div>

    <div style="font-size:20px; font-weight:bold; color:#c0392b; margin-top:4px;">
        ৳{{ number_format($collection->due_after, 2) }}
    </div>

</div>

        @if($collection->note)

            <div class="note">

                <div class="label">Note</div>

                <div class="value">
                    {{ $collection->note }}
                </div>

            </div>

        @endif

        <div class="footer">

            <strong>Thank you for your payment.</strong>

            <p>
                This receipt confirms the payment received.
            </p>

        </div>

    </div>

</div>

</body>
</html>
