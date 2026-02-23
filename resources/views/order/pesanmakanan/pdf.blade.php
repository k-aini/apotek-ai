<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - {{ $data[0]->invoicenu }}</title>
    <style>
        .receipt-container {
            width: 210mm; /* Atur lebar sesuai kebutuhan Anda */
            margin: 0 auto;
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.5;
        }

        .receipt-header, .receipt-footer {
            text-align: center;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .receipt-line {
            border-bottom: 1px dashed #000;
            margin: 10px 0;
        }

        .receipt-body {
            margin-bottom: 10px;
        }

        .receipt-body p {
            margin: 0; /* Menghilangkan margin default pada paragraf */
        }

        .receipt-body table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px; /* Tambahkan margin atas untuk jarak dengan elemen sebelumnya */
        }

        .receipt-body table th, .receipt-body table td {
            text-align: left;
            padding: 5px;
        }

        .receipt-body table th {
            font-weight: bold;
            border-bottom: 1px solid #000;
        }

        .receipt-body table td:last-child {
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="receipt-container">
        <div class="receipt-header">
            ===========================================<br>
            STRUK PEMESANAN<br>
            ===========================================
        </div>

        <div class="receipt-body">
            <p>
                Nama Pemesan  : <span>{{ $data[0]->namapasien }}</span><br>
                Nomor Telpon  : <span>{{ $data[0]->nomortelp }}</span><br>
                Kamar         : <span>{{ $data[0]->nomorruang }}</span><br>
                Invoice       : <span>{{ $data[0]->invoicenu }}</span>
            </p>

            <div class="receipt-line"></div>

            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                        <tr>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="receipt-footer">
            -------------------------------------------<br>
            Total Pembayaran: <span>{{ number_format($totalBayar, 0, ',', '.') }}</span><br>
            -------------------------------------------
        </div>
    </div>
</body>
</html>