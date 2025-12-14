<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $transaction->invoice_number }}</title>
    <style>
        /* Thermal printer styles - 80mm width */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            width: 80mm;
            margin: 0 auto;
            padding: 5mm;
        }
        .center {
            text-align: center;
        }
        .right {
            text-align: right;
        }
        .bold {
            font-weight: bold;
        }
        .line {
            border-top: 1px dashed #000;
            margin: 5px 0;
        }
        .double-line {
            border-top: 2px solid #000;
            margin: 5px 0;
        }
        .header {
            margin-bottom: 10px;
        }
        .header h1 {
            font-size: 16px;
            margin-bottom: 3px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 2px 0;
        }
        .item {
            margin: 5px 0;
        }
        .item-name {
            font-weight: bold;
        }
        .item-detail {
            display: flex;
            justify-content: space-between;
            padding-left: 10px;
        }
        .total-section {
            margin-top: 10px;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            margin: 3px 0;
        }
        .grand-total {
            font-size: 14px;
            font-weight: bold;
        }
        .footer {
            margin-top: 15px;
            text-align: center;
            font-size: 11px;
        }
        @media print {
            body {
                width: 80mm;
            }
            @page {
                margin: 0;
                size: 80mm auto;
            }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="header center">
        <h1>{{ config('app.name', 'BENGKEL MOTOR') }}</h1>
        <p>Jl. Contoh No. 123</p>
        <p>Telp: 021-12345678</p>
    </div>

    <div class="line"></div>

    <div class="info-row">
        <span>No:</span>
        <span class="bold">{{ $transaction->invoice_number }}</span>
    </div>
    <div class="info-row">
        <span>Tgl:</span>
        <span>{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
    </div>
    <div class="info-row">
        <span>Kasir:</span>
        <span>{{ $transaction->user->name }}</span>
    </div>

    @if($transaction->customer)
    <div class="info-row">
        <span>Customer:</span>
        <span>{{ $transaction->customer->name }}</span>
    </div>
    @endif

    @if($transaction->vehicle)
    <div class="info-row">
        <span>Kendaraan:</span>
        <span>{{ $transaction->vehicle->license_plate }}</span>
    </div>
    @endif

    @if($transaction->mechanic)
    <div class="info-row">
        <span>Mekanik:</span>
        <span>{{ $transaction->mechanic->name }}</span>
    </div>
    @endif

    <div class="double-line"></div>

    @foreach($transaction->items as $item)
    <div class="item">
        <div class="item-name">[{{ $item->item_type === 'product' ? 'P' : 'J' }}] {{ $item->item_name }}</div>
        <div class="item-detail">
            <span>{{ $item->quantity }} x {{ number_format($item->unit_price, 0, ',', '.') }}</span>
            <span>{{ number_format($item->subtotal, 0, ',', '.') }}</span>
        </div>
    </div>
    @endforeach

    <div class="double-line"></div>

    <div class="total-section">
        <div class="total-row">
            <span>Subtotal</span>
            <span>{{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
        </div>
        @if($transaction->discount > 0)
        <div class="total-row">
            <span>Diskon</span>
            <span>-{{ number_format($transaction->discount, 0, ',', '.') }}</span>
        </div>
        @endif
        <div class="line"></div>
        <div class="total-row grand-total">
            <span>TOTAL</span>
            <span>Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
        </div>
        <div class="total-row">
            <span>Bayar</span>
            <span>{{ number_format($transaction->paid_amount, 0, ',', '.') }}</span>
        </div>
        <div class="total-row">
            <span>Kembali</span>
            <span>{{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="line"></div>

    <div class="footer">
        <p>Terima kasih atas kunjungan Anda!</p>
        <p>Simpan struk ini sebagai bukti transaksi</p>
        <p>---</p>
        <p>{{ $transaction->created_at->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>
