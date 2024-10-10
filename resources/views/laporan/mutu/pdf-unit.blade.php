<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DATA MUTU UNIT</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #808080;
            color: white;
        }
    </style>
</head>
<body>
    <h3><center>DATA LAPORAN UNIT</center></h3>

                            <div class="table-responsive">
                                <table id="tableMain" class="display">
                                    <thead>
                                        <tr>
                                        <th>NO</th>
                                        <th>NAMA INDIKATOR MUTU</th>
                                        <th>JENIS INDIKATOR MUTU</th>
                                        <th>UNIT</th> 
                                        <th>BULAN</th>
                                        <th>TAHUN</th>
                                        <th>TOTAL NUM</th>
                                        <th>TOTAL DENUM</th>
                                        <th>CAPAIAN</th>
                                        <th>AKSI</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                        <th>NO</th>
                                        <th>NAMA INDIKATOR MUTU</th>
                                        <th>JENIS INDIKATOR MUTU</th>
                                        <th>UNIT</th> 
                                        <th>BULAN</th>
                                        <th>TAHUN</th>
                                        <th>TOTAL NUM</th>
                                        <th>TOTAL DENUM</th>
                                        <th>CAPAIAN</th>
                                        <th>AKSI</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                    </tbody> 
                                </table>
                            </div>
</body>



</html>
@push('script-default')

<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{  asset('/js/rptmutu.js?v='.rand(1,9)) }}"></script>
@endpush
