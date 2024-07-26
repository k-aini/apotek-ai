<form name="form_add" id="form_add" autocomplete="off" method="POST" action="" enctype="multipart/form-data">
    @csrf
    <div id="image-container">
        @if(!empty($images))
            @foreach($images as $image)
                <img src="{{ asset("storage/ido/$image") }}" border="0" class="img-rounded" style="width: 100%; margin-bottom: 10px;" alt="Image" />
            @endforeach
        @else
            <img src="{{ asset("storage/image/image-14.png") }}" border="0" class="img-rounded" style="width: 100%;" alt="Image" />
        @endif
    </div>
</form>
