@extends('layouts.main')

@push('style-default')
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">Grafik Pengeluaran aset </div>
            <div class="card-body">
                <div id="grafik"></div>
            </div>
        </div>
    </div>
</div>


<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>
<script type="text/javascript">
    var harga=<?php echo json_encode($harga)?>;

    console.log(harga);

    var bulan=<?php echo json_encode($bulan)?>;
    
    Highcharts.chart('grafik',{
        title :{
            text:'grafik pengeluran Bulanan'
        },
        xAxis :{
            categories:bulan
        },
        yAxis :{
            title :{
                text : 'Nominal Pengeluaran Bulanan',
            }
        },
        plotOptions:{
            series:{
                allowPointSelect:true
            }
        },
        series:[
            {
                name:'Nominal Pengeluaran',
                data:harga
            }
        ]
    });
</script>
@endsection

