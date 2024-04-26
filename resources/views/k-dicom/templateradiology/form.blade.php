<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="id" id="id" value="{{ isset($data['idTemp']) ? $data['idTemp'] : '' }}">
    <input type="hidden" name="template_hidden" id="template_hidden" value="{{ isset($data['template']) ? $data['template'] : '' }}">
    @if($editable == 0)
    <div class="row">
        <div class="col-sm-6">
            <div class="form-group mb-3">
            <label class="form-label">PILIH PRODUK</label>
                <div id="treeBasic">
                    <ul>
                        <li>
                            RADIOLOGI
                            @foreach($parent as $p)
                                <ul>
                                    <li data-jstree="{&quot;opened&quot;:false}" data-value1="{{$p->FMKKLAS_ID}}" data-value2="{{$p->FMKJENISTARIP}}">
                                        {{$p->FMKKLASN}}
                                        @if(isset($p->sub1))
                                            <ul>
                                                @foreach($p->sub1 as $s1)
                                                    <li data-jstree="{&quot;opened&quot;:false}" data-value1="{{$s1->FMKKLAS_ID}}" data-value2="{{$s1->FMKJENISTARIP}}">
                                                        {{ \Illuminate\Support\Str::limit($s1->FMKKLASN, 35, $end='...') }}
                                                        @if(isset($s1->sub2))
                                                            <ul>
                                                                @foreach($s1->sub2 as $s2)
                                                                    <li data-jstree="{&quot;opened&quot;:false}" data-value1="{{$s2->FMKKLAS_ID}}" data-value2="{{$s2->FMKJENISTARIP}}">
                                                                        {{ \Illuminate\Support\Str::limit($s2->FMKKLASN, 35, $end='...') }}
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </li>
                                </ul>
                            @endforeach
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">TABEL PRODUK</label>
                <div class="table-responsive">
                    <input class="form-control" type="hidden" name="klasid" id="klasid">
                    <input class="form-control" type="hidden" name="taripjns" id="taripjns">
                    <table id="tableProduct" class="display">
                        <thead>
                            <tr>
                                <th>KODE PRODUK</th>
                                <th>KODE KLAS</th>
                                <th>NAMA PRODUK</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>KODE PRODUK</th>
                                <th>KODE KLAS</th>
                                <th>NAMA PRODUK</th>
                            </tr>
                        </tfoot>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <br>
    @endif
    <div class="row">
        <div class="col-sm-4">
            <div class="form-group mb-3">
                <label class="form-label">KODE PRODUK</label>
                <input type="text" class="form-control" name="kdProduk" id="kdProduk" value="{{ isset($data['kdProduk']) ? $data['kdProduk'] : '' }}" @if($editable == 0 || $editable == 3) readonly @endif />
            </div>
        </div>
        <div class="col-sm-4">
            <div class="form-group mb-3">
                <label class="form-label">KODE KLAS</label>
                <input type="text" class="form-control" name="kdKlass" id="kdKlass" value="{{ isset($data['kdKlass']) ? $data['kdKlass'] : '' }}" @if($editable == 0 || $editable == 3) readonly @endif />
            </div>
        </div>
        <div class="col-sm-4">
            <div class="form-group mb-3">
                <label class="form-label">NAMA PRODUK</label>
                <input type="text" class="form-control" name="nmProduk" id="nmProduk" value="{{ isset($data['nmProduk']) ? $data['nmProduk'] : '' }}" @if($editable == 0 || $editable == 3) readonly @endif  />
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Template</label> 

                <textarea rows="20" name="template" id="template" class="ckeditor-textarea" placeholder="TEMPLATE RADIOLOGI"></textarea>
            </div>
        </div>
    </div>
    <br>
    @if($editable == 1 || $editable == 0)
    <div class="form-group">
        <button type="submit" class="btn btn-primary btn-sm btn-submit">
            Simpan
        </button>
        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" aria-label="Close">
            Tutup
        </button>
    </div>
    @endif
</form>
<script src="{{  asset('/js/templateradiology-form.js?v=') . rand(1,9) }}"></script>