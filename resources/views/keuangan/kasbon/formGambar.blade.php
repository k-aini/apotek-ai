<form name="form_add" id="form_add" autocomplete="off" method="POST" action="" enctype="multipart/form-data">
    @csrf
    <div id="image-container">
        <img src="{{ !empty($data->bukti_nota) ? asset("storage/kasbon/$data->bukti_nota") : asset("storage/image/image-14.png") }}" 
        border="0" class="img-rounded" style="width: 100%;" alt="Image" />
    </div>
   
</form>

<script src="{{ asset('/js/kasbon-form.js?v=') . rand(1,9) }}"></script>




