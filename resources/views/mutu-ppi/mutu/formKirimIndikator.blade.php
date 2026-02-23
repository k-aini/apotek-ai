
                <form name="form_kirim" id="form_kirim" autocomplete="off" method="POST" action="{{$url}}">
                @csrf
                        <input type="text" name="id2" id="id2" value="{{ isset($data['id']) ? $data['id'] : '' }}">
                        <input type="text" name="id_ind2" id="id_ind2" value="{{ isset($data2['id']) ? $data2['id'] : '' }}">
                        <input type="text" name="unit_id2" id="unit_id2" value="{{ isset($data2['unit_id']) ? $data2['unit_id'] : '' }}">
                        <input type="text" name="tanggal" id="tanggal" >
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group mb-3">
                                <label class="form-label">PLAN </label>
                                <textarea rows="2" class="form-control" name="plann" id="plann" required>{{ isset($data['plan']) ? $data['plan'] : '' }}</textarea>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group mb-3">
                                <label class="form-label">CHECK </label>
                                <textarea rows="2" class="form-control" name="check" id="check" placeholder="Check" required>{{ isset($data['check']) ? $data['check'] : '' }}</textarea>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group mb-3">
                                <label class="form-label">DO</label>
                                <textarea rows="2" class="form-control" placeholder="Do" name="do" id="do" required>{{ isset($data['do']) ? $data['do'] : '' }}</textarea>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group mb-3">
                                <label class="form-label">ACTION/ACT</label>
                                <textarea rows="2" class="form-control" placeholder="Action/ACT" name="action" id="action" required>{{ isset($data['action']) ? $data['action'] : '' }}</textarea>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group mb-3">
                                <label class="form-label">LANGKAH KERJA UNTUK MENCAPAI TARGET</label>
                                <textarea rows="2" class="form-control" placeholder="Langkah" name="langkah" id="langkah" required>{{ isset($data['do']) ? $data['do'] : '' }}</textarea>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group mb-3">
                                <label class="form-label">MASALAH DAN ANALISA MASALAH</label>
                                <textarea rows="2" class="form-control" placeholder="Action/ACT" name="masalah" id="masalah" required>{{ isset($data['masalah']) ? $data['masalah'] : '' }}</textarea>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group mb-3">
                                <label class="form-label">UPAYA PERBAIKAN</label>
                                <textarea rows="2" class="form-control" placeholder="Action/ACT" name="upaya" id="upaya" required>{{ isset($data['upaya']) ? $data['upaya'] : '' }}</textarea>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Penanggungjawab Mutu Unit</label>
                                <input rows="2" class="form-control" value="{{ Auth::user()->name }}" name="penanggungjawab" id="penanggungjawab" required readonly>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Kepala Unit</label>
                                <select name="kepala" id="kepala"  class="form-select " required></select>
                            </div>
                        </div> 

                        <div class="col-12">
                            <div class="form-group right">
                                <button type="submit" class="btn btn-primary btn-sm btn-submit">
                                    Kirim
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
       


<script src="{{ asset('/js/apexcharts.min.js') }}"></script>
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<!-- <script src="{{ asset('/js/mutu-formIndikator.js?v='.rand(1,9)) }}"></script> -->
<script src="{{ asset('/js/mutu-formKirimIndikator.js?v='.rand(1,9)) }}"></script>


