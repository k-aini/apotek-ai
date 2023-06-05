<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use App\Models\Mutasiaset;
use App\Models\Listbarangaset;
use App\Models\Historymutasiaset;
use App\Models\Groups;
use Exception;
use Session;
use Yajra\DataTables\DataTables;

class ApprovalmutasiasetController extends Controller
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
        return view('aset.approvalmutasi.index', []);
    }

    public function approveData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }

            DB::beginTransaction();
                if($request->role == 1){
                    $this->response = Mutasiaset::where('mbId', '=', $request->id)->update([
                        'mbApproval'        => 1,
                        'mbApprovalKet'     => '-',
                        'mbApprovalTanggal' => date('Y-m-d'),
                        'updated_by'        => Auth::user()->username,
                    ]);

                    $getmutasi = Mutasiaset::where('mbId', '=', $request->id)->first();
    
                    Historymutasiaset::create([
                        'hbNoMutasi'        => $getmutasi->mbNoMutasi,
                        'hbBrgId'           => $getmutasi->mbBrgId,
                        'hbBrgKode'         => $getmutasi->mbBrgKode,
                        'hbBrgKodeMutasi'   => $getmutasi->mbBrgKodeMutasi,
                        'hbBrgNama'         => $getmutasi->mbBrgNama,
                        'hbTanggalMutasi'   => $getmutasi->mbTanggalMutasi,
                        'hbAsalUnit'        => $getmutasi->mbAsalUnit,
                        'hbAsalUnitNama'    => $getmutasi->mbAsalUnitNama,
                        'hbUnit'            => $getmutasi->mbUnit,
                        'hbUnitNama'        => $getmutasi->mbUnitNama,
    
                        'hbStatusMutasi'    => $getmutasi->mbStatusMutasi,
                        'hbApproval'        => $getmutasi->mbApproval,
                        'created_by'        => Auth::user()->username,
                    ]);
    
                }
                else{
                    $this->response = Mutasiaset::where('mbId', '=', $request->id)->update([
                        'mbApproval'        => 3,
                        'mbApprovalKet'     => '-',
                        'mbApprovalTanggal' => date('Y-m-d'),
                        'updated_by'        => Auth::user()->username,
                    ]);
    
                    $getmutasi = Mutasiaset::where('mbId', '=', $request->id)->first();
    
                    Historymutasiaset::create([
                        'hbNoMutasi'        => $getmutasi->mbNoMutasi,
                        'hbBrgId'           => $getmutasi->mbBrgId,
                        'hbBrgKode'         => $getmutasi->mbBrgKode,
                        'hbBrgKodeMutasi'   => $getmutasi->mbBrgKodeMutasi,
                        'hbBrgNama'         => $getmutasi->mbBrgNama,
                        'hbTanggalMutasi'   => $getmutasi->mbTanggalMutasi,
                        'hbAsalUnit'        => $getmutasi->mbAsalUnit,
                        'hbAsalUnitNama'    => $getmutasi->mbAsalUnitNama,
                        'hbUnit'            => $getmutasi->mbUnit,
                        'hbUnitNama'        => $getmutasi->mbUnitNama,
    
                        'hbStatusMutasi'    => $getmutasi->mbStatusMutasi,
                        'hbApproval'        => $getmutasi->mbApproval,
                        'created_by'        => Auth::user()->username,
                    ]);
    
                    Listbarangaset::create([
                        'lbBrgKode'         => $getmutasi->mbBrgKode,
                        'lbBrgKodeMutasi'   => $getmutasi->mbBrgKodeMutasi,
                        'lbBrgNama'         => $getmutasi->mbBrgNama,
                        'lbUnit'            => $getmutasi->mbUnit,
                        'lbUnitNama'        => $getmutasi->mbUnitNama,
    
                        'created_by'        => Auth::user()->username,
                    ]);

                    $getidList = Listbarangaset::select('*')->orderBy('lbId', 'desc')->first();
                    $generateqr = $this->generateQR($getmutasi->mbBrgKode);

                    Listbarangaset::where('lbId', '=', $getidList->lbId)->update([
                        'lbQr'         => $generateqr,
                        'updated_by'   => Auth::user()->username,
                    ]);
                }
            
            $this->message = "Data berhasil diterima";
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

    public function rejectData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }

            DB::beginTransaction();
            if($request->role == 1){
                $this->response = Mutasiaset::where('mbId', '=', $request->id)->update([
                    'mbApproval'        => 4,
                    'mbApprovalKet'     => '-',
                    'mbApprovalTanggal' => date('Y-m-d'),
                    'updated_by'        => Auth::user()->username,
                ]);

                $getmutasi = Mutasiaset::where('mbId', '=', $request->id)->first();

                Historymutasiaset::create([
                    'hbNoMutasi'        => $getmutasi->mbNoMutasi,
                    'hbBrgId'           => $getmutasi->mbBrgId,
                    'hbBrgKode'         => $getmutasi->mbBrgKode,
                    'hbBrgKodeMutasi'   => $getmutasi->mbBrgKodeMutasi,
                    'hbBrgNama'         => $getmutasi->mbBrgNama,
                    'hbTanggalMutasi'   => $getmutasi->mbTanggalMutasi,
                    'hbAsalUnit'        => $getmutasi->mbAsalUnit,
                    'hbAsalUnitNama'    => $getmutasi->mbAsalUnitNama,
                    'hbUnit'            => $getmutasi->mbUnit,
                    'hbUnitNama'        => $getmutasi->mbUnitNama,

                    'hbStatusMutasi'    => $getmutasi->mbStatusMutasi,
                    'hbApproval'        => $getmutasi->mbApproval,
                    'created_by'        => Auth::user()->username,
                ]);

            }
            else{
                $this->response = Mutasiaset::where('mbId', '=', $request->id)->update([
                    'mbApproval'        => 4,
                    'mbApprovalKet'     => '-',
                    'mbApprovalTanggal' => date('Y-m-d'),
                    'updated_by'        => Auth::user()->username,
                ]);

                $getmutasi = Mutasiaset::where('mbId', '=', $request->id)->first();

                Historymutasiaset::create([
                    'hbNoMutasi'        => $getmutasi->mbNoMutasi,
                    'hbBrgId'           => $getmutasi->mbBrgId,
                    'hbBrgKode'         => $getmutasi->mbBrgKode,
                    'hbBrgKodeMutasi'   => $getmutasi->mbBrgKodeMutasi,
                    'hbBrgNama'         => $getmutasi->mbBrgNama,
                    'hbTanggalMutasi'   => $getmutasi->mbTanggalMutasi,
                    'hbAsalUnit'        => $getmutasi->mbAsalUnit,
                    'hbAsalUnitNama'    => $getmutasi->mbAsalUnitNama,
                    'hbUnit'            => $getmutasi->mbUnit,
                    'hbUnitNama'        => $getmutasi->mbUnitNama,

                    'hbStatusMutasi'    => $getmutasi->mbStatusMutasi,
                    'hbApproval'        => $getmutasi->mbApproval,
                    'created_by'        => Auth::user()->username,
                ]);
            }
            
            $this->message = "Data berhasil ditolak";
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

        $data    = Mutasiaset::where('mbStatusMutasi', '=', 1)->whereIn('mbApproval', [0,1])->with(['barang']);
        return DataTables::of($data)
            ->addColumn('valueket', function ($data) {
                $valueket = '<center>' .
                            '<td><input type="text" class="form-control" id="valueket'.$data->mbId.'" name="valueket'.$data->mbId.'" placeholder="Alasan reject"></td>'.
                        '</center>';
                return $valueket;
            })
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<a onclick="approvedata(\'' . $data->mbId . '\', 1, 1);" style="color:green;margin-right:10px;" title="Klik untuk Approve"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                            '<a onclick="rejectdata(\'' . $data->mbId . '\', 1, 1);" style="color:red;" title="Klik untuk Tolak"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
                        '</div>' .
                    '</center>';
                return $btn;
            })
            ->addColumn('btn2', function ($data) {
                $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<a onclick="approvedata(\'' . $data->mbId . '\', 1, 2);" style="color:green;margin-right:10px;" title="Klik untuk Approve"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                            '<a onclick="rejectdata(\'' . $data->mbId . '\', 1, 2);" style="color:red;" title="Klik untuk Tolak"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
                        '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['valueket','btn','btn2'])
            ->make(true);
    }

    public function tableMain2(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data    = Mutasiaset::where('mbStatusMutasi', '=', 2)->whereIn('mbApproval', [0,1])->with(['barang']);
        return DataTables::of($data)
            ->addColumn('valueket', function ($data) {
                $valueket = '<center>' .
                            '<td><input type="text" class="form-control" id="valueket'.$data->mbId.'" name="valueket'.$data->mbId.'" placeholder="Alasan reject"></td>'.
                        '</center>';
                return $valueket;
            })
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<a onclick="approvedata(\'' . $data->mbId . '\', 2, 1);" style="color:green;margin-right:10px;" title="Klik untuk Approve"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                            '<a onclick="rejectdata(\'' . $data->mbId . '\', 2, 1);" style="color:red;" title="Klik untuk Tolak"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
                        '</div>' .
                    '</center>';
                return $btn;
            })
            ->addColumn('btn2', function ($data) {
                $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<a onclick="approvedata(\'' . $data->mbId . '\', 2, 2);" style="color:green;margin-right:10px;" title="Klik untuk Approve"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                            '<a onclick="rejectdata(\'' . $data->mbId . '\', 2, 2);" style="color:red;" title="Klik untuk Tolak"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
                        '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['valueket','btn', 'btn2'])
            ->make(true);
    }

    public function tableMain3(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user    = Auth::user();
        $group   = Groups::where('id', $user->group_id)->first();
        if($group->name == 'Admin' || $group->name == 'Administrator' || $group->name == 'Admin Aset' || $group->name == 'Aset & Logistik'){
            $data    = Mutasiaset::where('mbStatusMutasi', '=', 3)->whereIn('mbApproval', [0,1])->with(['barang']);
        }
        else{
            $data    = Mutasiaset::where('mbUnit', '=', Auth::user()->unit)->where('mbStatusMutasi', '=', 3)->whereIn('mbApproval', [0,1])->with(['barang']);
        }
        return DataTables::of($data)
            ->addColumn('valueket', function ($data) {
                $valueket = '<center>' .
                            '<td><input type="text" class="form-control" id="valueket'.$data->mbId.'" name="valueket'.$data->mbId.'" placeholder="Alasan reject"></td>'.
                        '</center>';
                return $valueket;
            })
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<a onclick="approvedata(\'' . $data->mbId . '\', 3, 1);" style="color:green;margin-right:10px;" title="Klik untuk Approve"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                            '<a onclick="rejectdata(\'' . $data->mbId . '\', 3, 1);" style="color:red;" title="Klik untuk Tolak"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
                        '</div>' .
                    '</center>';
                return $btn;
            })
            ->addColumn('btn2', function ($data) {
                $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<a onclick="approvedata(\'' . $data->mbId . '\', 3, 2);" style="color:green;margin-right:10px;" title="Klik untuk Approve"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                            '<a onclick="rejectdata(\'' . $data->mbId . '\', 3, 2);" style="color:red;" title="Klik untuk Tolak"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
                        '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['valueket','btn', 'btn2'])
            ->make(true);
    }

    protected function generateQR($kodebarang)
    {
        $getlistbarang = Listbarangaset::with(['barang'])->where('lbBrgKode', '=', $kodebarang)->first();

        $masterbarang  = $getlistbarang->barang()->first();
        $brgGaransi = $masterbarang ? $masterbarang->brgGaransi : 0;

        $filename  = uniqid('qr_', true) . '.png';
        $path      = public_path('storage/barcode/'.$filename);

        $data = 'Nama Aset : '.$getlistbarang->lbBrgNama.' ,Kode barang : '.$getlistbarang->lbBrgKodeMutasi.', Unit : '.$getlistbarang->lbUnitNama.', Garansi : '.$brgGaransi.' Tahun';
        QrCode::size(10)->generate($data, $path);
        
        return $filename;
    }
    
}
