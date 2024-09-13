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
use App\Models\BarangUnit;
use App\Models\Groups;
use Exception;
use Session;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\File;
use Mpdf\Mpdf;
use Carbon\Carbon;

class MutasiinController extends Controller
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

        return view('aset.mutasiin.index', [
            'mutasiawal' => $mutasiawal,
        ]);
    }

    public function formListBarang(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('aset.mutasiin.listbarang', []);
    }

    public function formHapusBarang(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('aset.mutasiin.formhapus', [
            'url'        => url('/mutasiin/hapusBarang'),
        ]);
    }

    public function formMutasiIn(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $aset = BarangUnit::where('nama', 'LIKE', '%ASET%')->first();
        return view('aset.mutasiin.mutasiin', [
            'url'        => url('/mutasiin/insertData'),
            'idaset'     => $aset->id, 
            'nmaset'     => $aset->nama, 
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
            $validator = Validator::make($request->all(), [
                'mbiNoMutasi'        => 'required',
                'mbiTanggalMutasi'   => 'required',
                'mbiBrgNama'         => 'required',
                'mbiBrgKodeMutasi'   => 'required',
            ]);

            if ($validator->fails()) {
                $errors = json_decode($validator->errors(), true);
                $this->code = 202;
                return response()->json([
                    'metadata' => array(
                        'message' => errorValidasi($validator->errors()),
                        'code' => $this->code,
                    ),
                    'response' => $errors,
                ], $this->code);
            }

            DB::beginTransaction();
            $this->response = Mutasiaset::create([
                'mbNoMutasi'        => $request->mbiNoMutasi,
                'mbBrgId'           => $request->mbiBrgId,
                'mbBrgKode'         => $request->mbiBrgKode,
                'mbBrgKodeMutasi'   => $request->mbiBrgKodeMutasi,
                'mbBrgNama'         => $request->mbiBrgNama,
                'mbTanggalMutasi'   => $request->mbiTanggalMutasi,
                'mbAsalUnit'        => $request->mbiAsalUnit,
                'mbAsalUnitNama'    => $request->mbiAsalUnitNama,
                'mbUnit'            => $request->mbiUnit_hidden,
                'mbUnitNama'        => $request->mbiUnitNama,
                'mbAlasanMutasi'    => $request->mbiAlasanMutasi,

                'mbStatusMutasi'    => 2,
                'mbStatusAwal'      => 0,
                'mbApproval'        => 0,
                'mbApprovalKet'     => '-',
                'created_by'        => $request->username,
            ]);

            Listbarangaset::where('lbBrgKode', '=', $request->mbiBrgKode)->update([
                'lbTempApprove' => 1
            ]);

            $this->message = "Data berhasil dimutasi";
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
    
    public function deleteData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'id' => 'required',
            ]);

            if ($validator->fails()) {
                $errors = json_decode($validator->errors(), true);
                $this->code = 202;
                return response()->json([
                    'metadata' => array(
                        'message' => errorValidasi($validator->errors()),
                        'code' => $this->code,
                    ),
                    'response' => $errors,
                ], $this->code);
            }
            DB::beginTransaction();
            $getdata = Mutasiaset::where('mbId', '=', $request->id)->first();
            Listbarangaset::where('lbBrgKode', '=', $getdata->mbBrgKode)->update([
                'lbTempApprove'    => 0,
            ]);
            Inputaset::where('brgId', '=', $getdata->mbBrgId)->update([
                'brgSudahMutasi'    => 0,
                'updated_by'        => $request->username
            ]);
            $this->response = Mutasiaset::where('mbId', '=', $request->id)->delete();
            $this->message = "Data berhasil dihapus";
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

    public function hapusBarang(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'kode' => 'required',
            ]);

            if ($validator->fails()) {
                $errors = json_decode($validator->errors(), true);
                $this->code = 202;
                return response()->json([
                    'metadata' => array(
                        'message' => errorValidasi($validator->errors()),
                        'code' => $this->code,
                    ),
                    'response' => $errors,
                ], $this->code);
            }
            DB::beginTransaction();
            $this->response = Listbarangaset::where('lbBrgKode', '=', $request->kode)->delete();
            Inputaset::where('brgKode', '=', $request->kode)->delete();
            Mutasiaset::where('mbBrgKode', '=', $request->kode)->delete();

            $this->message = "Data berhasil dihapus";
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
            $data    = Mutasiaset::where('mbStatusMutasi', '=', 2)->where('mbTanggalMutasi', '>=', $tgllalu)->with(['barang']);
        }
        else{
            $tgllalu = Carbon::now()->subDays(3);
            $data    = Mutasiaset::where('mbStatusMutasi', '=', 2)->where('mbTanggalMutasi', '>=', $tgllalu)->where('mbAsalUnit', '=', Auth::user()->unit)->with(['barang']);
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
        ->addColumn('ruangan', function ($data) {
            if($data->lbRuangan == NULL){
                $ruangan = '<center>' .
                                '<td>-</td>'.
                            '</center>';
            }
            else{
                $ruangan = '<center>' .
                                '<td>'.$data->lbRuanganNama.'</td>'.
                            '</center>';
            }
            return $ruangan;
        })
        ->addColumn('btn', function ($data) {
            $btn = '<center>' .
                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                '<a onclick="printQR(\'' . $data->lbId . '\');" style="color:blue;" title="Print QR"><center><i class="icon-printer"></i></center></a>'.
                '</div>' .
                '</center>';
            return $btn;
        })
        ->rawColumns(['ruangan','btn'])
        ->make(true);
    }

    public function tableDetailIn(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $kdbrg = !empty($request->kdbrg) ? $request->kdbrg : 'ITKSH3SMG';
        $unit = !empty($request->unit) ? $request->unit : '0000000';
        $data = Mutasiaset::where('mbNoMutasi', '=', $kdbrg)->where('mbAsalUnit', '=', $unit)->where('mbApproval', '=', 0)->where('mbStatusMutasi', '=', 2);
        return DataTables::of($data)
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                        '<a onclick="deleteDataForm(\'' . $data->mbId . '\');" style="color:red;font-size:20px;"><center><i class="icofont icofont-trash"></i></center></a>'.
                    '</center>';
                return $btn;
            })
            
            ->rawColumns(['btn'])
            ->make(true);
    }

    public function tableHapusBarang(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = DB::table('listbarangaset')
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
                ->get();
        return DataTables::of($data)
        ->addColumn('btn', function ($data) {
            $btn = '<center>' .
                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                '<a onclick="HapusData(\'' . $data->lbBrgKode . '\');" style="color:red;" title="Hapus Barang"><center><i class="icofont icofont-ui-delete"></i></center></a>'.
                '</div>' .
                '</center>';
            return $btn;
        })
        ->rawColumns(['btn'])
            ->make(true);
    }

    public function printData(Request $request)
    {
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

    private function getData($request)
    {
        $listbarang = Listbarangaset::with(['barang'])
            ->where('lbId', '=', $request->idbarang)
            ->get();
        return $listbarang;
    }
}
