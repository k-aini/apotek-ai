<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Mutasiaset;
use App\Models\Listbarangaset;
use App\Models\Historymutasiaset;
use App\Models\Inputaset;
use App\Models\Groups;
use Exception;
use Session;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\File;
use Mpdf\Mpdf;
use Carbon\Carbon;

class MutasioutController extends Controller
{
    //
    protected $message = 'Data berhasil di proses';
    protected $code = 200;
    protected $response = array();

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        if($user->group_id == 1 || $user->group_id == 2 || $user->group_id == 3 || $user->group_id == 6){
            $mutasiawal = 1;
        }
        else{
            $mutasiawal = 0;
        }
        
        return view('aset.mutasiout.index', [
            'mutasiawal' => $mutasiawal,
        ]);
    }

    public function formMutasiAwal(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('aset.mutasiout.mutasiawal', [
            'url' => url('/mutasiout/insertData'),
            'username'   => Auth::user()->username,
            'unitid'     => Auth::user()->unit,
            'unitname'   => Auth::user()->unit_name,
        ]);
    }

    public function formListBarang(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('aset.mutasiout.listbarang', []);
    }

    public function formMutasiOut(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('aset.mutasiout.mutasiout', [
            'url' => url('/mutasiout/insertMutasi'),
            'username'   => Auth::user()->username,
            'unitid'     => Auth::user()->unit,
            'unitname'   => Auth::user()->unit_name,
        ]);
    }

    public function formPembatalan(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('aset.mutasiout.pembatalan', [
            'url' => url('/mutasiout/batalData'),
        ]);
    }

    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $requestData = json_decode($request->input('data'), true);

            DB::beginTransaction();
            foreach ($requestData['detail'] as $detailData) {
                $this->response = Mutasiaset::create([
                    'mbNoMutasi'        => $detailData['mutasi'],
                    'mbBrgId'           => $detailData['idBrg'],
                    'mbBrgKode'         => $detailData['kdBrgLm'],
                    'mbBrgKodeMutasi'   => $detailData['kdBrg'],
                    'mbBrgNama'         => $detailData['nmBrg'],
                    'mbTanggalMutasi'   => $detailData['tglMut'],
                    'mbAsalUnit'        => $detailData['aUniId'],
                    'mbAsalUnitNama'    => $detailData['aUniNm'],
                    'mbUnit'            => $detailData['uniId'],
                    'mbUnitNama'        => $detailData['uniNm'],

                    'mbStatusMutasi'    => 1,
                    'mbStatusAwal'      => 1,
                    'mbApproval'        => 0,
                    'mbApprovalKet'     => '-',
                    'created_by'        => $request->username,
                ]);

                Inputaset::where('brgId', '=', $detailData['idBrg'])->update([
                    'brgSudahMutasi'    => 1,
                    'updated_by'        => $request->username
                ]);
            }
            
            $this->message = "Data berhasil disimpan";
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->code = 202;
        }


        return response()->json([
            'metadata' => array(
                'message' => $this->message,
                'code' => $this->code,
            ),
            'response' => $this->response,
        ], $this->code);
    }

    public function batalData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }

            DB::beginTransaction();
            $datamutasi = Mutasiaset::where('mbId', '=', $request->id)->first();
            $this->response = Historymutasiaset::create([
                    'hbNoMutasi'        => $datamutasi->mbNoMutasi,
                    'hbBrgId'           => $datamutasi->mbBrgId,
                    'hbBrgKode'         => $datamutasi->mbBrgKode,
                    'hbBrgKodeMutasi'   => $datamutasi->mbBrgKodeMutasi,
                    'hbBrgNama'         => $datamutasi->mbBrgNama,
                    'hbTanggalMutasi'   => $datamutasi->mbTanggalMutasi,
                    'hbAsalUnit'        => $datamutasi->mbAsalUnit,
                    'hbAsalUnitNama'    => $datamutasi->mbAsalUnitNama,
                    'hbUnit'            => $datamutasi->mbUnit,
                    'hbUnitNama'        => $datamutasi->mbUnitNama,

                    'hbStatusMutasi'    => $datamutasi->mbStatusMutasi,
                    'hbStatusAwal'      => $datamutasi->mbStatusAwal,
                    'hbApproval'        => $datamutasi->mbApproval,
                    'hbApprovalKet'     => $datamutasi->mbApprovalKet,
                    'created_by'        => $datamutasi->created_by,
            ]);
            
            Inputaset::where('brgId', '=', $datamutasi->mbBrgId)->update([
                'brgSudahMutasi' => 0
            ]);
            Mutasiaset::where('mbId', '=', $request->id)->delete();  
            
            $this->message = "Data berhasil dibatalkan";
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->code = 202;
        }


        return response()->json([
            'metadata' => array(
                'message' => $this->message,
                'code' => $this->code,
            ),
            'response' => $this->response,
        ], $this->code);
    }

    public function insertMutasi(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $requestData = json_decode($request->input('data'), true);

            DB::beginTransaction();
            foreach ($requestData['detail'] as $detailData) {
                $this->response = Mutasiaset::create([
                    'mbNoMutasi'        => $detailData['mutasi'],
                    'mbBrgId'           => $detailData['idBrg'],
                    'mbBrgKode'         => $detailData['kdBrgLm'],
                    'mbBrgKodeMutasi'   => $detailData['kdBrg'],
                    'mbBrgNama'         => $detailData['nmBrg'],
                    'mbTanggalMutasi'   => $detailData['tglMut'],
                    'mbAsalUnit'        => $detailData['aUniId'],
                    'mbAsalUnitNama'    => $detailData['aUniNm'],
                    'mbUnit'            => $detailData['uniId'],
                    'mbUnitNama'        => $detailData['uniNm'],
                    'mbAlasanMutasi'    => '-',

                    'mbStatusMutasi'    => 1,
                    'mbStatusAwal'      => 0,
                    'mbApproval'        => 0,
                    'mbApprovalKet'     => '-',
                    'created_by'        => $request->username,
                ]);

                Inputaset::where('brgId', '=', $detailData['idBrg'])->update([
                    'brgSudahMutasi'    => 1,
                    'updated_by'        => $request->username
                ]);
            }
            
            $this->message = "Data berhasil disimpan";
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->code = 202;
        }


        return response()->json([
            'metadata' => array(
                'message' => $this->message,
                'code' => $this->code,
            ),
            'response' => $this->response,
        ], $this->code);
    }

    public function tableMain(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user    = Auth::user();
        if($user->group_id == 1 || $user->group_id == 2 || $user->group_id == 3 || $user->group_id == 6){
            $tgllalu = Carbon::now()->subDays(3);
            $data    = Mutasiaset::where('mbStatusMutasi', '=', 1)->where('mbTanggalMutasi', '>=', $tgllalu)->with(['barang']);
        }
        else{
            $tgllalu = Carbon::now()->subDays(3);
            $data    = Mutasiaset::where('mbStatusMutasi', '=', 1)->where('mbTanggalMutasi', '>=', $tgllalu)->where('mbUnit', '=', Auth::user()->unit)->with(['barang']);
        }
        return DataTables::of($data)
            ->addColumn('status', function ($data) {
                if($data->mbApproval == 0){
                    $status = '<center>' .
                                '<td>Proses persetujuan aset</td>'.
                             '</center>';
                }
                else if($data->mbApproval == 1){
                    $status = '<center>' .
                                '<td>Telah disetujui aset, proses persetujuan kepala aset</td>'.
                            '</center>';
                }
                else if($data->mbApproval == 2){
                    $status = '<center>' .
                                '<td>Telah ditolak aset, alasan : '.$data->mbApprovalKet.'</td>'.
                            '</center>';
                }
                else if($data->mbApproval == 3){
                    $status = '<center>' .
                                '<td>Telah disetujui kepala aset, barang sudah dimutasi</td>'.
                            '</center>';
                }
                else if($data->mbApproval == 4){
                    $status = '<center>' .
                                '<td>Telah ditolak kepala aset, alasan : '.$data->mbApprovalKet.'</td>'.
                            '</center>';
                }
                
                return $status;
            })
            ->rawColumns(['status'])
            ->make(true);
    }

    public function tableListBarang(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user    = Auth::user();
        if($user->group_id == 1 || $user->group_id == 2 || $user->group_id == 3 || $user->group_id == 6){
            $data    = Listbarangaset::with(['barang']);
        }
        else{
            $data    = Listbarangaset::where('lbUnit', '=', Auth::user()->unit)->with(['barang']);
        }
       
        return DataTables::of($data)
        ->addColumn('btn', function ($data) {
            $btn = '<center>' .
                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                '<a onclick="printQR(\'' . $data->lbId . '\');" style="color:blue;" title="Print QR"><center><i class="icon-printer"></i></center></a>'.
                '</div>' .
                '</center>';
            return $btn;
        })
        ->rawColumns(['btn'])
        ->make(true);
    }

    public function tablePembatalan(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data = Mutasiaset::where('mbStatusMutasi', '=', 1)->where('mbStatusAwal', '=', 1)->whereIn('mbApproval', [2,4])->with(['barang']);
        return DataTables::of($data)
            ->addColumn('btn', function ($data) {
                $btn = $checkbox = '<center>' .
                    '<a onclick="batalData(\'' . $data->mbId . '\')" class="btn btn-sm btn-danger" title="Klik untuk Pembatalan"><center><i class="icofont icofont-undo"></i></center></a>';
                return $btn;
            })
            
            ->rawColumns(['btn'])
            ->make(true);
    }

    public function printData(Request $request){
        $data = $this->getData($request);
        if (!$data) {
            return redirect('');
        }
        $title = 'Barcode QR';
        $mpdf = new Mpdf([
            'tempDir' =>  storage_path('framework'),
            'default_font' => 'Arial',
        ]);

        // Set header HTTP
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="preview.pdf"');

        $header = headerPdf($title, 'My RS', 'Srikaton Selatan No. 31', 'Semarang');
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
        $paper_type = 'A6';

        $mpdf->AddPage('L', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', '', $paper_type);
        // $mpdf->WriteHTML(view('aset.mutasiout.pdf', [
        //     'data' => $data,
        // ]));
        $mpdf->Image(public_path('storage/barcode/'.$data[0]->lbQr), 30, 10, 50, 50);

        $mpdf->Output();
    }

    private function getData($request){
        $listbarang = Listbarangaset::with(['barang'])
            ->where('lbId', '=', $request->idbarang)
            ->get();
        return $listbarang;
    }
}
