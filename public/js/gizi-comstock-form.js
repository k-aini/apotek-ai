
$(function () {


    
    $(".btn-submit").click(function () {
        submit();
    });
   
    



});






function submit() {
    $("#form_add").ajaxForm({
        type: "POST",
        url: $("#form_add").attr('action'),
        data: {
            "request": true
        },
        beforeSend: function (result) {
            disabled();
        },
        success: function (obj) {
            enabled();
            if (obj.metadata.code === 200) {
                toastbs(obj.metadata.message, 'Berhasil', 'success');
                tableMain.ajax.reload();
                $('#form-modal').modal("hide");
                
            } else {
                toastbs(obj.metadata.message, 'Kesalahan', 'error');
            }
            setMoney();
        },
        error: function (event, textStatus, errorThrown) {
            enabled();
            pharseError(event, errorThrown);
        }
    });
}

document.addEventListener('DOMContentLoaded', function () {
    toggleTables();
});


function toggleTables() {
    var bentukDietValue = document.getElementById('bentuk_diet').value;
    var table1 = document.getElementById('table1');
    var table2 = document.getElementById('table2');

    if (bentukDietValue === 'Cair Susu') {
        table1.style.display = 'none';
        table2.style.display = 'table'; 
    } else {
        table1.style.display = 'table'; 
        table2.style.display = 'none';
    }
}




    

 

