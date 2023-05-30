<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use BaconQrCode\Encoder\QrCode;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Mutasiaset;
use App\Models\Listbarangaset;
use App\Models\Historymutasiaset;
use App\Models\Inputaset;
use App\Models\JenisAset;
use App\Models\GolonganAset;
use App\Models\KategoriAset;
use App\Models\Unit;
use App\Models\Supplier;
use App\Models\User;
use App\Models\Groups;
use Exception;
use Session;
use Yajra\DataTables\DataTables;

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
        $group = Groups::where('id', $user->group_id)->first();
        if($group->name == 'Admin' || $group->name == 'Administrator'){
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

        return view('aset.mutasiout.listbarang', [
            'url' => url('/mutasiout/tableListBarang'),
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
                    'mbBrgKode'         => $detailData['kdBrg'],
                    'mbBrgKodeMutasi'   => $detailData['kdBrgLm'],
                    'mbBrgNama'         => $detailData['nmBrg'],
                    'mbTanggalMutasi'   => $detailData['tglMut'],
                    'mbAsalUnit'        => $detailData['aUniId'],
                    'mbAsalUnitNama'    => $detailData['aUniNm'],
                    'mbUnit'            => $detailData['uniId'],
                    'mbUnitNama'        => $detailData['uniNm'],

                    'mbStatusMutasi'    => 1,
                    'mbApproval'        => 1,
                    'mbApprovalKet'     => '-',
                    'created_by'        => $request->username,
                ]);

                Inputaset::where('brgId', '=', $detailData['idBrg'])->update([
                    'brgSudahMutasi'    => 1,
                    'updated_by'        => $request->username
                ]);

                Historymutasiaset::create([
                    'hbNoMutasi'        => $detailData['mutasi'],
                    'hbBrgId'           => $detailData['idBrg'],
                    'hbBrgKode'         => $detailData['kdBrg'],
                    'hbBrgKodeMutasi'   => $detailData['kdBrgLm'],
                    'hbBrgNama'         => $detailData['nmBrg'],
                    'hbTanggalMutasi'   => $detailData['tglMut'],
                    'hbAsalUnit'        => $detailData['aUniId'],
                    'hbAsalUnitNama'    => $detailData['aUniNm'],
                    'hbUnit'            => $detailData['uniId'],
                    'hbUnitNama'        => $detailData['uniNm'],

                    'hbStatusMutasi'    => 1,
                    'hbApproval'        => 1,
                    'created_by'        => $request->username,
                ]);

                // Listbarangaset::create([
                //     'lbBrgKode'         => $detailData['kdBrg'],
                //     'lbBrgKodeMutasi'   => $detailData['kdBrgLm'],
                //     'lbBrgNama'         => $detailData['nmBrg'],
                //     'lbUnit'            => $detailData['uniId'],
                //     'lbUnitNama'        => $detailData['uniNm'],

                //     'created_by'        => $request->username,
                // ]);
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
        $group   = Groups::where('id', $user->group_id)->first();
        if($group->name == 'Admin' || $group->name == 'Administrator' || $group->name == 'Admin Aset' || $group->name == 'Aset & Logistik'){
            $data    = Mutasiaset::where('mbStatusMutasi', '=', 1)->with(['barang']);
        }
        else{
            $data    = Mutasiaset::where('mbStatusMutasi', '=', 1)->where('mbUnit', '=', Auth::user()->unit)->with(['barang']);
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
        $group   = Groups::where('id', $user->group_id)->first();
        if($group->name == 'Admin' || $group->name == 'Administrator' || $group->name == 'Admin Aset' || $group->name == 'Aset & Logistik'){
            $data    = Listbarangaset::with(['barang']);
        }
        else{
            $data    = Listbarangaset::where('lbUnit', '=', Auth::user()->unit)->with(['barang']);
        }
       
        return DataTables::of($data)
        ->addColumn('btn', function ($data) {
            $btn = '<center>' .
                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                '<a onclick="printQR(\'' . $data->mbNoMutasi . '\');" style="color:blue;" title="Print QR"><center><i class="icon-printer"></i></center></a>'.
                '</div>' .
                '</center>';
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
        $title = 'Invoice';
        $mpdf = new Mpdf([
            'tempDir' =>  storage_path('framework'),
            'default_font' => 'Arial',
        ]);

        $header = headerPdf($title, 'My RS', 'Srikaton Selatan No. 31', 'Semarang');
        $mpdf->setTitle($title);
        $mpdf->SetHTMLHeader($header);

        $mpdf->SetWatermarkImage(public_path('/storage/image/image-15.png'), 0.1,);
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
        $mpdf->WriteHTML(view('aset.mutasiout.pdf', [
            'data' => $data,
        ]));

        $mpdf->Output();
    }

    private function getData($request){
        $listbarang = Listbarangaset::with(['barang'])
            ->where('lbId', '=', $request->id)
            ->get();
        return $listbarang;
    }
}
