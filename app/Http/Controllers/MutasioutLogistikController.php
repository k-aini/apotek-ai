<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Mutasilogistik;
use App\Models\Listbaranglogistik;
use App\Models\Historymutasilogistik;
use App\Models\Inputlogistik;
use App\Models\Groups;
use Exception;
use Session;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\File;
use Mpdf\Mpdf;
use Carbon\Carbon;

class MutasioutLogistikController extends Controller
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
        
        return view('logistik.mutasiout.index', [
            'mutasiawal' => $mutasiawal,
        ]);
    }

    public function formMutasiAwal(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('logistik.mutasiout.mutasiawal', [
            'url' => url('/mutasioutLogistik/insertData'),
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

        return view('logistik.mutasiout.listbarang', []);
    }

    public function formMutasiOut(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('logistik.mutasiout.mutasiout', [
            'url' => url('/mutasiout/insertMutasi'),
            'username'   => Auth::user()->username,
            'unitid'     => Auth::user()->unit,
            'unitname'   => Auth::user()->unit_name,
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
                $this->response = Mutasilogistik::create([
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
                    'mbApproval'        => 0,
                    'mbApprovalKet'     => '-',
                    'created_by'        => $request->username,
                ]);

                Inputlogistik::where('brgId', '=', $detailData['idBrg'])->update([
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

    public function insertMutasi(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $requestData = json_decode($request->input('data'), true);

            DB::beginTransaction();
            foreach ($requestData['detail'] as $detailData) {
                $this->response = Mutasilogistik::create([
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
                    'mbApproval'        => 0,
                    'mbApprovalKet'     => '-',
                    'created_by'        => $request->username,
                ]);

                Inputlogistik::where('brgId', '=', $detailData['idBrg'])->update([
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
        $group   = Groups::where('id', $user->group_id)->first();
        if($group->username == 'Admin' || $group->username == 'Administrator' || $group->username == 'adminset' || $group->username == 'asetlogistik'){
            $tgllalu = Carbon::now()->subDays(3);
            $data    = Mutasilogistik::where('status1', '=', 1)->where('created_at', '>=', $tgllalu)
            ->with(['barang']);
        }
        else{
            $tgllalu = Carbon::now()->subDays(3);
            $data    = Mutasilogistik::where('status1', '=', 1)->where('created_at', '>=', $tgllalu)->where('unitAwal', '=', Auth::user()->unit)
            ->with(['barang']);
        }
        return DataTables::of($data)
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
            $data    = Listbaranglogistik::with(['barang']);
        }
        else{
            $data    = Listbaranglogistik::where('lbUnit', '=', Auth::user()->unit)->with(['barang']);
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
        $paper_type = 'A7';

        $mpdf->AddPage('L', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', '', $paper_type);
        // $mpdf->WriteHTML(view('aset.mutasiout.pdf', [
        //     'data' => $data,
        // ]));
        $mpdf->Image(public_path('storage/barcode/'.$data[0]->lbQr), 30, 10, 50, 50);

        $mpdf->Output();
    }

    private function getData($request){
        $listbarang = Listbaranglogistik::with(['barang'])
            ->where('lbId', '=', $request->idbarang)
            ->get();
        return $listbarang;
    }
}
