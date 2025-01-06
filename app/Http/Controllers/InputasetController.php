<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Inputaset;
use App\Models\Rptlistbarang;
use App\Models\Listbarangaset;
use App\Models\Barangsupplier;
use App\Models\BarangUnit;
use App\Models\User;
use App\Models\Groups;
use Exception;
use Session;
use Yajra\DataTables\DataTables;

class InputAsetController extends Controller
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

        switch ($user->group_id) {
            case 1:
            case 2:
            case 6:
            case 12:
                $validasi = 1;
                $akses = 1;
                break;
            case 27:
                $validasi = 0;
                $akses = 0;
                break;
            default:
                $validasi = 0;
                $akses = 1;
        }
        
        return view('aset.inputaset.index', [
            'validasi'  => $validasi,
            'akses'     => $akses,
        ]);
        
    }

    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $aset = BarangUnit::where('nama', 'LIKE', '%ASET%')->first();
        return view('aset.inputaset.form', [
            'url' => url('/inputaset/insertData'),
            'idaset'     => $aset->id, 
            'editdata'   => 0,
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = Inputaset::where('brgId', $request->id)->first();
        return view('aset.inputaset.form', [
            'url' => url('/inputaset/updateData'),
            'data' => $data,
            'editdata' => 1,
        ]);
    }

    public function formValidasi(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = Inputaset::where('brgValidasi', '=', 0)->get();
        return view('aset.inputaset.validasi', [
            'url' => url('/inputaset/validasiData'),
            'idaset'=> '', 
        ]);
    }

    public function formLacak(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = Listbarangaset::join('barangaset', 'lbBrgKode', '=', 'brgKode')->get();
        return view('aset.inputaset.lacak', [
            'url' => url('/inputaset/lacakData'),
            'idaset'=> '', 
        ]);
    }

    public function formNotMutasi(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('aset.inputaset.notmutasi', []);
    }

    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'brgJenis'          => 'required',
                'brgTanggalTerima'  => 'required',
                'brgNama'           => 'required',
                'brgMerk'           => 'required',
                'brgTipe'           => 'required',
                'brgSN'             => 'required',
                'brgGaransi'        => 'required',
                'brgHarga'          => 'required',
                'brgMasaSusut'      => 'required',
                'brgSupp'           => 'required',
                'brgKode'           => 'required',
                'brgKet'            => 'required',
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

            $result = Inputaset::sameSerialAndName($request->brgSN, $request->brgNama)->exists();

            if($result){
                $errors = json_decode($validator->errors(), true);
                $this->code = 202;
                return response()->json([
                    'metadata' => array(
                        'message' => 'NOMOR SERI BARANG SUDAH ADA',
                        'code' => $this->code,
                    ),
                    'response' => $errors,
                ], $this->code);
            }

            DB::beginTransaction();
            $gambar = NULL;
            if ($request->hasFile('brgGambar')) {
                if ($request->file('brgGambar')->isValid()) {
                    $file       = $request->file('brgGambar');
                    $filename   = uniqid('aset_', true) . '.jpg';
                    $gambar     = $filename;
                    $path       = public_path('storage/aset');
                    $file->move($path, $filename);
                }
            }

            $this->response = Inputaset::create([
                'brgKode'                  => $request->brgKode,
                'brgUnit'                  => $request->hidden1,
                'brgNama'                  => $request->brgNama,
                'brgTanggalTerima'         => $request->brgTanggalTerima,
                'brgMasaSusut'             => $request->brgMasaSusut,
                'brgMerk'                  => $request->brgMerk,
                'brgTipe'                  => $request->brgTipe,
                'brgSN'                    => $request->brgSN,
                'brgGaransi'               => $request->brgGaransi,
    
                'brgJenis'               => $request->brgJenis,
                'brgSupp'                => $request->brgSupp,
    
                'brgHarga'               => $request->brgHarga,
                'brgKet'                 => $request->brgKet,
                'brgGambar'              => $gambar,
                'brgSudahMutasi'         => 0,
                'brgValidasi'            => 1,
                'created_by'             => Auth::user()->username,
            ]);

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

    public function updateData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'brgId'             => 'required|numeric',
                'brgJenis'          => 'required',
                'brgTanggalTerima'  => 'required',
                'brgNama'           => 'required',
                'brgMerk'           => 'required',
                'brgTipe'           => 'required',
                'brgSN'             => 'required',
                'brgGaransi'        => 'required',
                'brgHarga'          => 'required',
                'brgMasaSusut'      => 'required',
                'brgSupp'           => 'required',
                'brgKode'           => 'required',
                'brgKet'            => 'required',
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
            $gambar = NULL;
            DB::beginTransaction();
            if ($request->hasFile('brgGambar')) {
                if ($request->file('brgGambar')->isValid()) {
                    $file       = $request->file('brgGambar');
                    $filename   = uniqid('aset_', true) . '.jpg';
                    $gambar     = $filename;
                    $path       = public_path('storage/aset');
                    $file->move($path, $filename);
                }

                $this->response = Inputaset::where('brgId', '=', $request->brgId)->update([
                    'brgKode'                  => $request->brgKode,
                    'brgNama'                  => $request->brgNama,
                    'brgTanggalTerima'         => $request->brgTanggalTerima,
                    'brgMasaSusut'             => $request->brgMasaSusut,
                    'brgMerk'                  => $request->brgMerk,
                    'brgTipe'                  => $request->brgTipe,
                    'brgSN'                    => $request->brgSN,
                    'brgGaransi'               => $request->brgGaransi,
    
                    'brgJenis'               => $request->brgJenis,
                    'brgSupp'                => $request->brgSupp,
    
                    'brgHarga'               => $request->brgHarga,
                    'brgKet'                 => $request->brgKet,
                    'brgGambar'              => $gambar,
                    'brgSudahMutasi'         => 0,
                    'brgValidasi'            => 1,
                    'updated_by'             => Auth::user()->username,
                ]);
            }
            else{
                $this->response = Inputaset::where('brgId', '=', $request->brgId)->update([
                    'brgKode'                  => $request->brgKode,
                    'brgNama'                  => $request->brgNama,
                    'brgTanggalTerima'         => $request->brgTanggalTerima,
                    'brgMasaSusut'             => $request->brgMasaSusut,
                    'brgMerk'                  => $request->brgMerk,
                    'brgTipe'                  => $request->brgTipe,
                    'brgSN'                    => $request->brgSN,
                    'brgGaransi'               => $request->brgGaransi,
    
                    'brgJenis'               => $request->brgJenis,
                    'brgSupp'                => $request->brgSupp,
    
                    'brgHarga'               => $request->brgHarga,
                    'brgKet'                 => $request->brgKet,
                    'brgSudahMutasi'         => 0,
                    'brgValidasi'            => 1,
                    'updated_by'             => Auth::user()->username,
                ]);
            }


            $this->message = "Data berhasil diupdate";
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
            $this->response = Inputaset::where('brgId', '=', $request->id)->delete();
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

    public function validasiData(Request $request)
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
            $this->response = Inputaset::where('brgId', '=', $request->id)->update([
                'brgValidasi' => 1,
                'updated_by'  => Auth::user()->username,
            ]);
            $this->message = "Data berhasil divalidasi";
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
        $data = Inputaset::with(['jenis', 'unit', 'supplier']);
        $data = DB::connection('sqlsrv')->select(DB::raw("
                                        SELECT        
                                dbo.barangaset.*, dbo.barang_jenis.nama AS namajenis, dbo.barang_supplier.nama AS namasupplier, dbo.barang_unit.nama AS namaunit
                                FROM            
                                dbo.barang_jenis INNER JOIN
                                dbo.barangaset ON dbo.barang_jenis.id = dbo.barangaset.brgJenis INNER JOIN
                                dbo.barang_unit ON dbo.barangaset.brgUnit = dbo.barang_unit.id INNER JOIN
                                dbo.barang_supplier ON dbo.barangaset.brgSupp = dbo.barang_supplier.id"));
                                
        return DataTables::of($data)
            ->addColumn('gambar', function ($data) {
                $url = !empty($data->brgGambar) ? asset("storage/aset/".$data->brgGambar) : asset("storage/aset/image-14.png") ;
                $image = '<center><img id="brgGambar" src="'.$url.'" border="0" width="40" class="img-rounded" align="center" data-toggle="modal" data-target="#form-gambar"/></center>';
                return $image;
            })
            ->addColumn('btn', function ($data) {
                // if(($data->brgValidasi == 1 && Auth::user()->group_id == 6) || $data->brgSudahMutasi == 0){
                if($data->brgSudahMutasi == 0){
                    $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<a onclick="clickedit(event)" style="color:green;margin-right: 10px;font-size:20px;"'.
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data"' .
                    ' data-post-id="' . $data->brgId . '"' .
                    ' data-action-url="inputaset/formEdit"' .
                    ' data-bs-target="#form-modal"><center><i class="icofont icofont-edit"></i></center></a>'.
                    '<a onclick="deleteData(\'' . $data->brgId . '\');" style="color:red;font-size:20px;"><center><i class="icofont icofont-trash"></i></center></a>'.
                    '</div>' .
                    '</center>';
                    return $btn;
                }
                else{
                    return '';
                }
            })
            ->rawColumns(['gambar','btn'])
            ->make(true);
    }

    public function tableDetail(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $kdbrg = !empty($request->kdbrg) ? substr($request->kdbrg, 0, strrpos($request->kdbrg, '-')) : 'ITKSH3SMG';
        $data = Inputaset::where('brgKode', 'like', '%'.$kdbrg.'%');
        return DataTables::of($data)
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-danger btn-sm" ' .
                    'onclick="deleteDataForm(\'' . $data->brgId . '\');">'.
                    'Hapus' .
                    '</button>' .
                    '</div>' .
                    '</center>';
                return $btn;
            })
            
            ->rawColumns(['btn'])
            ->make(true);
    }

    public function tableValidasi(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = Inputaset::where('brgValidasi', '=', 0)->with(['jenis', 'unit', 'supplier']);
        return DataTables::of($data)
            ->addColumn('checkbox', function ($data) {
                $checkbox = '<center>' .
                                '<a onclick="validasiData(\'' . $data->brgId . '\')" style="color:green;margin-right: 10px;font-size:20px;"<i class="icofont icofont-checked"></i></a>'.
                            '</center>';
                return $checkbox;
            })
            ->rawColumns(['checkbox'])
            ->make(true);
    }

    public function tableLacak(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        // $data = Rptlistbarang::all();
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
            ->make(true);
    }

    public function tableNotMutasi(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = Inputaset::where('brgSudahMutasi', '=', 0)->with(['jenis', 'unit', 'supplier']);
        return DataTables::of($data)
            ->make(true);
    }
}
