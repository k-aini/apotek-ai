$(function () {
    var checkall = document.getElementById('checkAll');
    
    checkall.addEventListener('change', function() {
        var boxes = document.querySelectorAll('input[type="checkbox"]');
        
        boxes.forEach(function(checkbox) {
            checkbox.checked = checkall.checked;
        });
    });

    $(".btn-submit").click(function () {
        Submit();
    });
});

function Submit(){
    var table = document.getElementById('tableImport');
    var checkboxes = table.querySelectorAll('input[type="checkbox"]:checked');
    var data = [];
    checkboxes.forEach(function(checkbox) {
        if(checkbox.value != 'on'){
            data.push(checkbox.value);            
        }
    });
    
    if(data){
        $.ajax({
            type: "POST",
            url: base_url('explorer/importData'),
            data: {
                "data": data
                , "stat": "import"
                , '_token': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (obj) {
                if (obj.metadata.code === 200) {
                    toastbs(obj.metadata.message, 'Berhasil', 'success');
                    $(".btn-refresh").click();
                } else {
                    toastbs(obj.metadata.message, 'Kesalahan', 'error');
                }
            },
            error: function (event, textStatus, errorThrown) {
                pharseError(event, errorThrown);
            }
        });
    }
}

function getDataStudies() {
    $.ajax({
        type: "POST",
        url: base_url('explorer/tableImportStudies'),
        data: {
            "stat": "importdata", 
            '_token': $('meta[name="csrf-token"]').attr('content'),
            'studies_date': $('#studies_date').val(),
        },
        beforeSend: function (result) {
            disabled();
        },
        success: function (res) {
            enabled();
            let html = '';
            let data = res.metadata.data;

            if (data.length > 0) {
                data.forEach(function(d) {
                        html += `
                            <tr>
                                <td>${d.patid}</td>
                                <td>${d.name}</td>
                                <td>${d.date}</td>
                                <td>${d.desc}</td>
                                <td>${d.moda}</td>
                                <td style="text-align: center;">
                                    <input class="form-check-input" id="studId" type="checkbox" value="${d.studid}">
                                </td>
                            </tr>
                        `;
                    });
            } else {
                html = '<tr><td colspan="6" class="font-danger" style="text-align: center"><i class="icofont icofont-warning-alt"></i> Data Tidak Ditemukan</td></tr>';
            }

            $('#tableImport tbody').html(html);
        },
        error: function (event, textStatus, errorThrown) {
            enabled();
            pharseError(event, errorThrown);
        }
    });
}