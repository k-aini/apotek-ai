<!-- latest jquery-->
<script src="{{  asset('/theme/cuba/assets/js/jquery-3.5.1.min.js') }}"></script>
<!-- Bootstrap js-->
<script src="{{  asset('/theme/cuba/assets/js/bootstrap/bootstrap.bundle.min.js') }}"></script>
<!-- feather icon js-->
<script src="{{  asset('/theme/cuba/assets/js/icons/feather-icon/feather.min.js') }}"></script>
<script src="{{  asset('/theme/cuba/assets/js/icons/feather-icon/feather-icon.js') }}"></script>
<!-- scrollbar js-->
<script src="{{  asset('/theme/cuba/assets/js/scrollbar/simplebar.js') }}"></script>
<script src="{{  asset('/theme/cuba/assets/js/scrollbar/custom.js') }}"></script>
<!-- Sidebar jquery-->
<script src="{{  asset('/theme/cuba/assets/js/config.js') }}"></script>
<!-- Plugins JS start-->
<script src="{{  asset('/theme/cuba/assets/js/sidebar-menu.js') }}"></script>

<!-- <script src="{{  asset('/theme/cuba/assets/js/tooltip-init.js') }}"></script> -->

<!-- Plugins JS Ends-->
<!-- Theme js-->
<script src="{{  asset('/theme/cuba/assets/js/script.js') }}"></script>
<!-- login js-->
<!-- Plugin used-->
<script src="{{  asset('/theme/cuba/assets/js/select2/select2.full.min.js') }}"></script>
<script src="{{  asset('/theme/cuba/assets/js/sweet-alert/sweetalert.min.js') }}"></script>
<script src="{{  asset('/theme/cuba/assets/js/datepicker/date-picker/datepicker.js') }}"></script>
<script src="{{  asset('/theme/cuba/assets/js/datepicker/date-picker/datepicker.custom.js') }}"></script>
<script src="{{  asset('/theme/cuba/assets/js/lightbox.min.js') }}"></script>

<script src="{{  asset('/plugins/jquery-form/jquery.form.min.js')}}"></script>
<script src="{{  asset('/plugins/numeraljs/min/numeral.min.js')}}"></script>
<script src="{{  asset('/plugins/numeraljs/min/locales.min.js')}}"></script>
<script src="{{  asset('/plugins/inputmask/jquery.inputmask.min.js')}}"></script>
<script src="{{  asset('/plugins/moment-js/moment-with-locales.js')}}"></script>
<script src="{{  asset('/plugins/jquery-timeout/jquery.inactivityTimeout.min.js')}}"></script>

<script src="{{  asset('/plugins/summernote/summernote.min.js')}}"></script>
<script src="{{  asset('/plugins/qrcode/qrcode.js')}}"></script>

<script src="{{  asset('/plugins/toastr/toastr.min.js')}}"></script>

<script src="{{  asset('/js/app.js?v=') . rand(1,9) }}"></script>
<script src="{{  asset('/js/application.js?v=') . rand(1,9) }}"></script>




<script>
    base_url = function(param) {

        // var public_url = "{{ url('https://simksh.si') }}";
         var public_url = "{{ env('APP_URL', '') }}";
        // var public_url = "{{ url('http://localhost:8000') }}";
       //var public_url = "{{ env('APP_URL', 'https://kshsemarang.kshgroup.co.id') }}";//window.location.origin;

        // var public_url = "{{ url('https://53.2.0.1') }}";
       //var public_url = "{{ env('APP_URL', 'https://kshsemarang.kshgroup.co.id') }}";//window.location.origin;

        // console.log(public_url);

        var base_url = public_url + "/" + param;
        return base_url;
    }


    moment.locale('id');

    setInterval(function() {
        var tanggal = moment().format('dddd, DD MMMM YYYY, H:mm:ss');
        $(".date-time").html(tanggal);
    }, 1000);

    const idleTime = 60 * 60 * 1000; // 5 menit
    let timer;

    function resetTimer() {
        clearTimeout(timer);
        timer = setTimeout(refreshPage, idleTime);
    }

    function refreshPage() {
        $.ajax({
            url: base_url('refresh'),
            method: 'GET',
            success: function(response) {
                if(response.status == 200){
                    swal({
                    icon: "info",
                    title: "Demi Keamanan Data",
                    text: "Sistem akan reload otomatis!",
                }).then(function() {
                    setTimeout(function() {
                        window.location.reload();
                    }, 100); // Menunggu 100 milidetik (opsional)
                });
                }
            },
            error: function(xhr, status, error) {
                console.error(error);
            }
        });
    }

    $(document).ready(function() {
        $(this).mousemove(resetTimer);
        $(this).keypress(resetTimer);
        resetTimer();
    });

    // $(document).ready(function() {
    //     $(document).inactivityTimeout({
    //         inactivityWait: (60 * 60) * 12, // Dalam detik
    //         dialogWait: 120, // Dalam detik
    //         // logoutUrl: base_url('access/logout'),
    //         logoutUrl: base_url('logout'),
    //         dialogMessage: 'Untuk alasan keamanan, Aplikasi akan otomatis di tutup pada %s detik.' +
    //             '&nbsp;&nbsp;<a href="#" style="color: #FFF;"><strong>Klik di sini untuk melanjutkan</strong></a>',
    //     })
    // })
</script>
@stack('script-default')