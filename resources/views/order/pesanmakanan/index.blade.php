@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content')

<div class="row">
    <div class="col-6">
        <div class="card">
            <div class="card-body">
                <div class="ml-1 mb-4">
                    <button class="btn btn-light btn-refresh">Refresh</button>
                </div>
                <div class="table-responsive">
                    <table id="tableMain" class="display">
                        <thead>
                            <tr>
                                <th>Tanggal Pesanan</th>
                                <th>Nomor Invoice</th>
                                <th>Metode Bayar</th>
                                <th>Bukti Bayar</th>
                                <th style="width: 150px;text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Tanggal Pesanan</th>
                                <th>Nomor Invoice</th>
                                <th>Metode Bayar</th>
                                <th>ID</th>
                            </tr>
                        </tfoot>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6">
        <div class="card">
            <div class="card-body">
                <table border="0">
                    <tr>
                        <td>Nama Pemesan<td>
                        <td>:<td>
                        <td><span id="nmpemesan"> -</span><td>
                    </tr>
                    <tr>
                        <td>Nomor Telpon & Kamar<td>
                        <td>:<td>
                        <td><span id="notelp"> -</span> ( <span id="kmr"> -</span> )<td>
                    </tr>
                    <tr>
                        <td>Invoice Pemesan<td>
                        <td>:<td>
                        <td><span id="invoice"> -</span><td>
                    </tr>
                    <tr>
                        <td>Metode Pembayaran<td>
                        <td>:<td>
                        <td><span id="metod"> -</span><td>
                    </tr>
                </table>
                <hr>
                <div class="table-responsive">
                    <table id="tableList" class="table table-hover">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Harga</th>
                                <th style="width: 8%">Jumlah</th>
                                <th>Note</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
                <hr>
                <div class="struk-preview">
                    <form name="form_invoice" id="form_invoice" autocomplete="off" target="_blank" method="GET" action="{{url('pesanmakanan/printData')}}">
                        @csrf
                        <input type="hidden" id="invoicenu" name="invoicenu">
                        <button type="submit" hidden id="printinv" class="btn btn-danger btn-print">Cetak</button>
                    </form>
                        <button class="btn btn-pill btn-outline-info btn-sm" id="cetakbut" onclick="cetakStruk();" style="display: none;">Cetak</button>
                    <h5>Preview Cetakan Struk</h5>
                    <pre id="strukContent" style="display: center;">
                        <!-- Isi struk akan ditampilkan di sini -->
                    </pre>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="form-modal-bukti-bayar" tabindex="-1" aria-labelledby="form-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="form-modal-title">Bukti Pembayaran</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body text-center"> 
            <img id="modal-image" src="" style="max-width: 100%; max-height: 80vh; display: inline-block;" />
          </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('script-default')
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('/js/order.js?v='.rand(1,9)) }}"></script>
@endpush