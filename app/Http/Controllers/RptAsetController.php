<?php

namespace App\Http\Controllers;

use App\Models\Rptaset;
use App\Models\Historymutasiaset;
use App\Models\Mutasiaset;
use App\Models\BarangKategori;
use App\Models\Listbarangaset;
use App\Models\Rptlistbarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Mpdf\Mpdf;
use DB;

class RptAsetController extends Controller
{
    //
    protected $message = 'Data berhasil di proses';
    protected $code = 200;
    protected $response = array();


    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){
        return view('laporan.rptaset.index', []);
    }

    public function mutasi_inout(){
        return view('laporan.rptaset.mutasi-inout', []);
    }

    public function trackData(){
        $data = BarangKategori::all();
        return view('laporan.rptaset.trackdata', [
            'data' => $data,
        ]);
    }

    public function countData(){
        return view('laporan.rptaset.countdata', []);
    }

    public function previewData(Request $request){
        $data = $this->getData($request);
        return view('laporan.rptaset.pdf', [
            'data' => $data,
        ]);
    }
    public function previewDataInOut(Request $request){
        $data = $this->getDataInOut($request);
        return view('laporan.rptaset.pdf-inout', [
            'data' => $data,
        ]);
    }

    public function previewTrackData(Request $request){
        $data = $this->getTrackData($request);
        return view('laporan.rptaset.pdf-trackdata', [
            'data' => $data,
        ]);
    }

    public function previewCountData(Request $request){
        $data = $this->getCountData($request);
        return view('laporan.rptaset.pdf-countdata', [
            'data' => $data,
        ]);
    }

    public function printData(Request $request){
        $data = $this->getData($request);
        if (!$data) {
            return redirect('');
        }
        $title = 'Invoice';
        $mpdf = new Mpdf([
            'tempDir' =>  storage_path('framework'),
            'default_font' => 'Arial',
        ]);

        $header = headerPdf($title, 'My RS', 'Jl. puri anjasmoro', 'Semarang');
        $mpdf->setTitle($title);
        $mpdf->SetHTMLHeader($header);

        $mpdf->SetWatermarkImage(public_path('/storage/image/image-14.png'), 0.1,);
        $mpdf->showWatermarkImage = true;

        $mpdf->SetHTMLFooter('
        <table width="100%">
            <tr>
                <td width="70%"><i><small>Dicetak Tanggal : {DATE d-m-Y H:i:s} , Oleh : ' . Auth::user()->name . '</small></i></td>
                <td width="30%" style="text-align: right;"><i><small>Halaman {PAGENO} / Dari {nbpg}</small></i></td>
            </tr>
        </table>');

        $margin_left = 5;
        $margin_right = 5;
        $margin_top = 25;
        $margin_bottom = 5;
        $paper_type = 'Legal';

        $mpdf->AddPage('L', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', '', $paper_type);
        $mpdf->WriteHTML(view('laporan.rptaset.pdf', [
            'data' => $data,
        ]));

        $mpdf->Output();
    }

    private function getData($request){
        if($request->kategori=='ALL'){
            $aset = Rptaset::select('*')
            ->whereRaw(" brgTanggalTerima BETWEEN '". dateconvert($request->tgl_mulai) ."' AND '". dateconvert($request->tgl_selesai) ."' ")
            ->get();
        }
        else{
            $aset = Rptaset::select('*')
            ->whereRaw(" brgTanggalTerima BETWEEN '". dateconvert($request->tgl_mulai) ."' AND '". dateconvert($request->tgl_selesai) ."' ")
            ->where('id',$request->kategori)
            ->get();
        }
        
        return $aset;
    }


    public function printDataInOut(Request $request){
        $data = $this->getDataInOut($request);
        if (!$data) {
            return redirect('');
        }
        $title = 'Invoice';
        $mpdf = new Mpdf([
            'tempDir' =>  storage_path('framework'),
            'default_font' => 'Arial',
        ]);

        $header = headerPdf($title, 'My RS', 'Jl. puri anjasmoro', 'Semarang');
        $mpdf->setTitle($title);
        $mpdf->SetHTMLHeader($header);

        $mpdf->SetWatermarkImage(public_path('/storage/image/image-14.png'), 0.1,);
        $mpdf->showWatermarkImage = true;

        $mpdf->SetHTMLFooter('
        <table width="100%">
            <tr>
                <td width="70%"><i><small>Dicetak Tanggal : {DATE d-m-Y H:i:s} , Oleh : ' . Auth::user()->name . '</small></i></td>
                <td width="30%" style="text-align: right;"><i><small>Halaman {PAGENO} / Dari {nbpg}</small></i></td>
            </tr>
        </table>');

        $margin_left = 5;
        $margin_right = 5;
        $margin_top = 25;
        $margin_bottom = 5;
        $paper_type = 'Legal';

        $mpdf->AddPage('L', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', '', $paper_type);
        $mpdf->WriteHTML(view('laporan.rptaset.pdf-inout', [
            'data' => $data,
        ]));

        $mpdf->Output();
    }

    public function printTrackData(Request $request){
        $data = $this->getTrackData($request);
        if (!$data) {
            return redirect('');
        }
        $title = 'Invoice';
        $mpdf = new Mpdf([
            'tempDir' =>  storage_path('framework'),
            'default_font' => 'Arial',
        ]);

        $header = headerPdf($title, 'My RS', 'Jl. puri anjasmoro', 'Semarang');
        $mpdf->setTitle($title);
        $mpdf->SetHTMLHeader($header);

        $mpdf->SetWatermarkImage(public_path('/storage/image/image-14.png'), 0.1,);
        $mpdf->showWatermarkImage = true;

        $mpdf->SetHTMLFooter('
        <table width="100%">
            <tr>
                <td width="70%"><i><small>Dicetak Tanggal : {DATE d-m-Y H:i:s} , Oleh : ' . Auth::user()->name . '</small></i></td>
                <td width="30%" style="text-align: right;"><i><small>Halaman {PAGENO} / Dari {nbpg}</small></i></td>
            </tr>
        </table>');

        $margin_left = 5;
        $margin_right = 5;
        $margin_top = 5;
        $margin_bottom = 5;
        $paper_type = 'A4';

        $mpdf->AddPage('L', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', '', $paper_type);
        $mpdf->WriteHTML(view('laporan.rptaset.pdf-trackdata', [
            'data' => $data,
        ]));

        $mpdf->Output();
    }

    public function printCountData(Request $request){
        $data = $this->getcountData($request);
        if (!$data) {
            return redirect('');
        }
        $title = 'Invoice';
        $mpdf = new Mpdf([
            'tempDir' =>  storage_path('framework'),
            'default_font' => 'Arial',
        ]);

        $header = headerPdf($title, 'My RS', 'Jl. puri anjasmoro', 'Semarang');
        $mpdf->setTitle($title);
        $mpdf->SetHTMLHeader($header);

        $mpdf->SetWatermarkImage(public_path('/storage/image/image-14.png'), 0.1,);
        $mpdf->showWatermarkImage = true;

        $mpdf->SetHTMLFooter('
        <table width="100%">
            <tr>
                <td width="70%"><i><small>Dicetak Tanggal : {DATE d-m-Y H:i:s} , Oleh : ' . Auth::user()->name . '</small></i></td>
                <td width="30%" style="text-align: right;"><i><small>Halaman {PAGENO} / Dari {nbpg}</small></i></td>
            </tr>
        </table>');

        $margin_left = 5;
        $margin_right = 5;
        $margin_top = 5;
        $margin_bottom = 5;
        $paper_type = 'A4';

        $mpdf->AddPage('L', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', '', $paper_type);
        $mpdf->WriteHTML(view('laporan.rptaset.pdf-countdata', [
            'data' => $data,
        ]));

        $mpdf->Output();
    }


    private function getDataInOut($request){
        if($request->unit == ''){
            $aset = Mutasiaset::with('barang')
            ->join('barang_unit', 'barang_unit.id','=','mbUnit')
            ->whereRaw(" mbTanggalMutasi BETWEEN '". dateconvert($request->tgl_mulai) ."' AND '". dateconvert($request->tgl_selesai) ."' AND mbStatusMutasi= $request->status ")
            // ->whereRaw('statusid', '=', $request->status)
            ->get();
            return $aset;   
        }
        else{
            $aset = Mutasiaset::with('barang')
            ->join('barang_unit', 'barang_unit.id','=','mbUnit')
            ->whereRaw(" mbTanggalMutasi BETWEEN '". dateconvert($request->tgl_mulai) ."' AND '". dateconvert($request->tgl_selesai) ."' AND mbStatusMutasi= $request->status ")
            ->where('mbUnit', $request->unit)
            // ->whereRaw('statusid', '=', $request->status)
            ->get();
             return $aset;   
        }
        
    }

    private function getTrackData($request){
        if($request->unit == ''){
            $aset = DB::table('listbarangaset')
                ->join('barangaset', 'listbarangaset.lbBrgKode', '=', 'barangaset.brgKode')
                ->join('barang_supplier', 'barangaset.brgSupp', '=', 'barang_supplier.id')
                ->join('barang_jenis', 'barangaset.brgJenis', '=', 'barang_jenis.id')
                ->join('barang_kategori', 'barang_jenis.kat_id', '=', 'barang_kategori.id')
                ->distinct()
                ->select(
                    'listbarangaset.lbId','listbarangaset.lbBrgKode','listbarangaset.lbBrgKodeMutasi',
                    'listbarangaset.lbBrgNama','listbarangaset.lbUnitNama','listbarangaset.lbRuanganNama',
                    'listbarangaset.lbStatusPinjam','listbarangaset.lbPinjamUnitNama','barangaset.brgId',
                    'barangaset.brgJenis','barangaset.brgTanggalTerima','barangaset.brgSN','barangaset.brgTipe',
                    'barangaset.brgMerk','barangaset.brgHarga','listbarangaset.lbUnit','listbarangaset.lbQr',
                    'listbarangaset.lbTempApprove','listbarangaset.lbApproval','listbarangaset.lbApprovalKet',
                    'listbarangaset.lbApprovalTanggal','listbarangaset.lbPinjamUnit','listbarangaset.lbRuangan',
                    'barang_jenis.kat_id','barang_kategori.nama AS namakategori','barang_jenis.nama AS namajenis',
                    'barang_supplier.nama','barangaset.ip', 'barangaset.brgKet'
                )
                ->groupBy(
                    'listbarangaset.lbId','listbarangaset.lbBrgKode','listbarangaset.lbBrgKodeMutasi',
                    'listbarangaset.lbBrgNama','listbarangaset.lbUnitNama','listbarangaset.lbRuanganNama',
                    'listbarangaset.lbStatusPinjam','listbarangaset.lbPinjamUnitNama','barangaset.brgId',
                    'barangaset.brgJenis','barangaset.brgTanggalTerima','barangaset.brgSN','barangaset.brgTipe',
                    'barangaset.brgMerk','barangaset.brgHarga','listbarangaset.lbUnit','listbarangaset.lbQr',
                    'listbarangaset.lbTempApprove','listbarangaset.lbApproval','listbarangaset.lbApprovalKet',
                    'listbarangaset.lbApprovalTanggal','listbarangaset.lbPinjamUnit','listbarangaset.lbRuangan',
                    'barang_jenis.kat_id','barang_kategori.nama','barang_jenis.nama',
                    'barang_supplier.nama','barangaset.ip', 'barangaset.brgKet'
                )
                ->whereRaw(" brgTanggalTerima BETWEEN '". dateconvert($request->tgl_mulai) ."' AND '". dateconvert($request->tgl_selesai) ."' AND kat_id= $request->kategori ")
            ->get();
            return $aset;   
        }
        else{
            $aset = DB::table('listbarangaset')
                ->join('barangaset', 'listbarangaset.lbBrgKode', '=', 'barangaset.brgKode')
                ->join('barang_supplier', 'barangaset.brgSupp', '=', 'barang_supplier.id')
                ->join('barang_jenis', 'barangaset.brgJenis', '=', 'barang_jenis.id')
                ->join('barang_kategori', 'barang_jenis.kat_id', '=', 'barang_kategori.id')
                ->distinct()
                ->select(
                    'listbarangaset.lbId','listbarangaset.lbBrgKode','listbarangaset.lbBrgKodeMutasi',
                    'listbarangaset.lbBrgNama','listbarangaset.lbUnitNama','listbarangaset.lbRuanganNama',
                    'listbarangaset.lbStatusPinjam','listbarangaset.lbPinjamUnitNama','barangaset.brgId',
                    'barangaset.brgJenis','barangaset.brgTanggalTerima','barangaset.brgSN','barangaset.brgTipe',
                    'barangaset.brgMerk','barangaset.brgHarga','listbarangaset.lbUnit','listbarangaset.lbQr',
                    'listbarangaset.lbTempApprove','listbarangaset.lbApproval','listbarangaset.lbApprovalKet',
                    'listbarangaset.lbApprovalTanggal','listbarangaset.lbPinjamUnit','listbarangaset.lbRuangan',
                    'barang_jenis.kat_id','barang_kategori.nama AS namakategori','barang_jenis.nama AS namajenis',
                    'barang_supplier.nama','barangaset.ip', 'barangaset.brgKet'
                )
                ->groupBy(
                    'listbarangaset.lbId','listbarangaset.lbBrgKode','listbarangaset.lbBrgKodeMutasi',
                    'listbarangaset.lbBrgNama','listbarangaset.lbUnitNama','listbarangaset.lbRuanganNama',
                    'listbarangaset.lbStatusPinjam','listbarangaset.lbPinjamUnitNama','barangaset.brgId',
                    'barangaset.brgJenis','barangaset.brgTanggalTerima','barangaset.brgSN','barangaset.brgTipe',
                    'barangaset.brgMerk','barangaset.brgHarga','listbarangaset.lbUnit','listbarangaset.lbQr',
                    'listbarangaset.lbTempApprove','listbarangaset.lbApproval','listbarangaset.lbApprovalKet',
                    'listbarangaset.lbApprovalTanggal','listbarangaset.lbPinjamUnit','listbarangaset.lbRuangan',
                    'barang_jenis.kat_id','barang_kategori.nama','barang_jenis.nama',
                    'barang_supplier.nama','barangaset.ip', 'barangaset.brgKet'
                )
                ->whereRaw(" brgTanggalTerima BETWEEN '". dateconvert($request->tgl_mulai) ."' AND '". dateconvert($request->tgl_selesai) ."' AND kat_id= $request->kategori ")
            ->where('lbUnit', $request->unit)
            ->get();
             return $aset;   
        }   
    }

    private function getcountData($request){
        if($request->unit == '' && $request->namabarang == ''){
            $aset = Rptlistbarang::select('lbBrgNama', DB::RAW("COUNT (lbBrgNama) AS countnama"))->whereRaw("brgTanggalTerima BETWEEN '". dateconvert($request->tgl_mulai) ."' AND '". dateconvert($request->tgl_selesai)."'")
            ->groupBy('lbBrgNama')
            ->get();
            return $aset;   
        }
        else{
            if($request->unit == ''){
                $aset = Rptlistbarang::select('lbBrgNama', DB::RAW("COUNT (lbBrgNama) AS countnama"))->whereRaw(" brgTanggalTerima BETWEEN '". dateconvert($request->tgl_mulai) ."' AND '". dateconvert($request->tgl_selesai)."'")
                ->where('lbBrgNama', '=', $request->namabarang)
                ->groupBy('lbBrgNama')
                ->get();
                return $aset;   
            }
            else{
                $aset = Rptlistbarang::select('lbBrgNama', DB::RAW("COUNT (lbBrgNama) AS countnama"))->whereRaw(" brgTanggalTerima BETWEEN '". dateconvert($request->tgl_mulai) ."' AND '". dateconvert($request->tgl_selesai)."'")
                ->where('lbUnit', '=', $request->unit)
                ->groupBy('lbBrgNama')
                ->get();
                return $aset;   
            } 
        }   
    }
}
