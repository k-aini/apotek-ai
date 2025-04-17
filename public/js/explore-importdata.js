$(function () {
    var checkall = document.getElementById('checkAll');
    var boxes    = document.querySelectorAll('input[type="checkbox"]');

    checkall.addEventListener('change', function() {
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
