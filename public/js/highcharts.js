var chartBarPengeluaran;
var chartBarPengeluaranLogistik;
var chartBarTrouble;

$(document).ready(function () {
    barPengeluaran();
    
    barPengeluaranLogistik();

    barTrouble();
});

function barTrouble(tahun){
    $.ajax({
        type: "GET",
        url: base_url('home/barTrouble'),
        data: {
            '_token': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(resp){ 
            var arr_chart3 = [];
            var obj = jQuery.parseJSON(resp);
            $.each(obj, function(key, data){
                arr_chart3.push(data);
            });                        
            chart4 = new Highcharts.Chart({
                chart: {
                        renderTo: 'TunaiKredit',
                        plotBackgroundColor: null,
                        plotBorderWidth: null,
                        plotShadow: true
                         }, 
                title: {
                    text: 'Combination chart'
                },
                xAxis: {
                    categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']
                },
                labels: {
                    items: [{
                        html: 'Total debit kredit',
                        style: {
                            left: '50px',
                            top: '18px',
                            color: (Highcharts.theme && Highcharts.theme.textColor) || 'black'
                        }
                    }]
                },series: arr_chart3
            });	
        },
        error:function(event, textStatus, errorThrown) {
            console.log("Error !", 'Error Message: ' + textStatus + ' , HTTP Error: ' + errorThrown, "error");
        }
    });
}