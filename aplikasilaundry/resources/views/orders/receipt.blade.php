<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Laundry #{{ $order->order_code }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            color: #111;
            background: #fff;
            display: flex;
            justify-content: center;
            padding: 20px;
        }

        .receipt {
            width: 300px;
            background: #fff;
        }

        /* ── HEADER ── */
        .header {
            text-align: center;
            border-bottom: 2px dashed #111;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }

        .header .brand {
            font-size: 20px;
            font-weight: 900;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .header .tagline {
            font-size: 10px;
            color: #555;
            margin-top: 2px;
            letter-spacing: 1px;
        }

        .header .order-code {
            margin-top: 8px;
            font-size: 16px;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .header .date {
            font-size: 10px;
            color: #555;
            margin-top: 3px;
        }

        /* ── SECTION ── */
        .section {
            margin-bottom: 10px;
        }

        .section-title {
            font-size: 9px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #888;
            border-bottom: 1px dashed #ccc;
            padding-bottom: 3px;
            margin-bottom: 6px;
        }

        /* ── ROW ── */
        .row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 4px;
        }

        .row .label {
            color: #555;
            flex-shrink: 0;
            padding-right: 8px;
            max-width: 55%;
        }

        .row .value {
            font-weight: 700;
            text-align: right;
            flex: 1;
        }

        /* ── TABLE PAKAIAN ── */
        .item-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 4px;
        }

        .item-table th {
            font-size: 9px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #888;
            text-align: left;
            padding: 2px 0;
            border-bottom: 1px solid #ddd;
        }

        .item-table th.right {
            text-align: right;
        }

        .item-table td {
            padding: 3px 0;
            font-size: 11px;
            border-bottom: 1px dotted #eee;
        }

        .item-table td.right {
            text-align: right;
            font-weight: 700;
        }

        .item-table .total-row td {
            border-top: 1px dashed #aaa;
            border-bottom: none;
            font-weight: 900;
            padding-top: 5px;
        }

        /* ── SEPARATOR ── */
        .separator {
            border: none;
            border-top: 2px dashed #111;
            margin: 10px 0;
        }

        .separator-light {
            border: none;
            border-top: 1px dashed #ccc;
            margin: 8px 0;
        }

        /* ── TOTAL TAGIHAN ── */
        .total-bill {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 6px 0;
        }

        .total-bill .label-big {
            font-size: 13px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .total-bill .value-big {
            font-size: 16px;
            font-weight: 900;
        }

        /* ── STATUS BADGES ── */
        .badge {
            display: inline-block;
            font-size: 9px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1px;
            border: 1px solid #111;
            padding: 1px 6px;
            border-radius: 2px;
        }

        /* ── FOOTER ── */
        .footer {
            text-align: center;
            border-top: 2px dashed #111;
            padding-top: 10px;
            margin-top: 10px;
        }

        .footer p {
            font-size: 10px;
            color: #555;
            margin-bottom: 3px;
            letter-spacing: 0.5px;
        }

        .footer .thankyou {
            font-size: 13px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 4px;
        }

        /* ── PRINT BUTTON (hidden on print) ── */
        .print-actions {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-bottom: 24px;
        }

        .btn-print {
            background: #111;
            color: #fff;
            border: none;
            padding: 10px 28px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 900;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            border-radius: 4px;
        }

        .btn-print:hover {
            background: #333;
        }

        .btn-back {
            background: #fff;
            color: #111;
            border: 1px solid #ccc;
            padding: 10px 20px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 900;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            border-radius: 4px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        @media print {
            body {
                padding: 0;
            }

            .print-actions {
                display: none !important;
            }

            .receipt {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    {{-- Print action buttons (hidden on print) --}}
    <div class="print-actions no-print">
        <a href="{{ url()->previous() }}" class="btn-back">← Kembali</a>
        <button class="btn-print" onclick="window.print()">🖨 Cetak Struk</button>
    </div>

    <div class="receipt">

        {{-- ── HEADER ── --}}
        <div class="header">
            <div class="brand">🧺 LaundryKu</div>
            <div class="tagline">Bersih · Rapi · Tepat Waktu</div>
            <hr class="separator-light" style="margin: 8px 0;">
            <div class="order-code">#{{ $order->order_code }}</div>
            <div class="date">{{ $order->created_at->format('d F Y, H:i') }} WIB</div>
        </div>

        {{-- ── DATA CUSTOMER ── --}}
        <div class="section">
            <div class="section-title">Data Pelanggan</div>
            <div class="row">
                <span class="label">Nama</span>
                <span class="value">{{ $order->customer->user->name }}</span>
            </div>
            @if($order->customer->user->phone)
            <div class="row">
                <span class="label">Telepon</span>
                <span class="value">{{ $order->customer->user->phone }}</span>
            </div>
            @endif
            <div class="row">
                <span class="label">Alamat</span>
                <span class="value">{{ $order->address }}</span>
            </div>
            <div class="row">
                <span class="label">Tgl. Jemput</span>
                <span class="value">{{ $order->pickup_date ? $order->pickup_date->format('d M Y') : '-' }}</span>
            </div>
        </div>

        <hr class="separator-light">

        {{-- ── DATA LAUNDRY ── --}}
        <div class="section">
            <div class="section-title">Data Laundry</div>
            <div class="row">
                <span class="label">Layanan</span>
                <span class="value">{{ $order->service->service_name }}</span>
            </div>
            <div class="row">
                <span class="label">Berat Cucian</span>
                <span class="value">{{ $order->weight }} Kg</span>
            </div>
            <div class="row">
                <span class="label">Total Pieces</span>
                <span class="value" style="font-size: 14px; font-weight: 900;">
                    {{ $order->total_pieces ?? ($order->items ? $order->items->sum('quantity') : 0) }} pcs
                </span>
            </div>
            <div class="row">
                <span class="label">Est. Selesai</span>
                <span class="value">{{ $order->service->estimated_days }} Hari</span>
            </div>
            <div class="row">
                <span class="label">Tipe Bayar</span>
                <span class="value">{{ strtoupper($order->payment_type) }}</span>
            </div>
        </div>

        {{-- ── DAFTAR PAKAIAN ── --}}
        @if($order->items && $order->items->count() > 0)
        <hr class="separator-light">
        <div class="section">
            <div class="section-title">Daftar Pakaian</div>
            <table class="item-table">
                <thead>
                    <tr>
                        <th>Jenis Pakaian</th>
                        <th class="right">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->item_name }}</td>
                        <td class="right">{{ $item->quantity }} pcs</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="total-row">
                        <td>Total Pieces</td>
                        <td class="right">{{ $order->items->sum('quantity') }} pcs</td>
                    </tr>
                </tfoot>
            </table>
        </div>
        @endif

        {{-- ── CATATAN ── --}}
        @if($order->note)
        <hr class="separator-light">
        <div class="section">
            <div class="section-title">Catatan</div>
            <p style="font-size: 11px; color: #555; font-style: italic;">"{{ $order->note }}"</p>
        </div>
        @endif

        <hr class="separator">

        {{-- ── RINCIAN BIAYA ── --}}
        <div class="section">
            <div class="section-title">Rincian Biaya</div>
            <div class="row">
                <span class="label">{{ $order->service->service_name }} × {{ $order->weight }} Kg</span>
                <span class="value">Rp{{ number_format($order->subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="row">
                <span class="label">Biaya Antar-Jemput</span>
                <span class="value">
                    @if($order->delivery_fee > 0)
                        Rp{{ number_format($order->delivery_fee, 0, ',', '.') }}
                    @else
                        Gratis
                    @endif
                </span>
            </div>
        </div>

        <hr class="separator">

        <div class="total-bill">
            <span class="label-big">Total Tagihan</span>
            <span class="value-big">Rp{{ number_format($order->total, 0, ',', '.') }}</span>
        </div>

        <hr class="separator-light">

        {{-- ── STATUS PEMBAYARAN ── --}}
        <div class="section">
            <div class="row">
                <span class="label">Status Bayar</span>
                <span class="value">
                    @php
                        $payMap = ['unpaid' => 'BELUM BAYAR', 'pending' => 'MENUNGGU', 'paid' => 'LUNAS', 'failed' => 'DITOLAK'];
                    @endphp
                    <span class="badge">{{ $payMap[$order->payment_status] ?? strtoupper($order->payment_status) }}</span>
                </span>
            </div>
            @if($order->payment)
            <div class="row">
                <span class="label">Metode</span>
                <span class="value">{{ strtoupper(str_replace('_', ' ', $order->payment->payment_method)) }}</span>
            </div>
            @endif
        </div>

        {{-- ── FOOTER ── --}}
        <div class="footer">
            <p class="thankyou">Terima Kasih!</p>
            <p>Simpan struk ini sebagai bukti pesanan.</p>
            <p>Pertanyaan? Hubungi kami via WhatsApp.</p>
            <p style="margin-top: 8px; font-size: 9px; color: #bbb;">
                Dicetak: {{ now()->format('d M Y H:i') }} WIB
            </p>
        </div>

    </div>

</body>
</html>
