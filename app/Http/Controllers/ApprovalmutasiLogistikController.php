<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Mutasilogistik;
use App\Models\Inputlogistik;

use App\Models\Groups;
use App\Models\Logistik_keluar;
use App\Models\Logistik_rusak;
use Exception;
use Session;
use Yajra\DataTables\DataTables;

class ApprovalmutasiLogistikController extends Controller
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
        return view('logistik.approvalmutasi.index', []);
    }

    public function approveData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }

            DB::beginTransaction();
                if($request->role == 1){
                    $this->response = logistik_keluar::where('id', '=', $request->id)->update([
                        'approval'          => 1,
                        'approval_at'       => date('Y-m-d'),
                        'approval_by'       => Auth::user()->username,
                    ]);
    
                }
                else{
                    $this->response = logistik_keluar::where('id', '=', $request->id)->update([
                        'approval'          => 3,
                        'ApprovalKet'     => '-',
                        'approval2_at'       => date('Y-m-d'),
                        'approval2_by'       => Auth::user()->username,
                        'updated_by'        => Auth::user()->username,
                    ]);
    
                    $getmutasi  =logistik_keluar::where('id', '=', $request->id)->first();
                    $getstock   =Inputlogistik::where ('brgKode','=',$getmutasi->brgKode)->first();
                    $qtykeluar  =($getstock->qtyKeluar) - ($getmutasi->qty);
                    $brgStok    =($getstock->brgStok) + ($getmutasi->qty);
                    switch ($getmutasi->status) {
                        case 1:


                                    logistik_keluar::where('id', '=', $request->id)->update([
                                    'updated_by'        => Auth::user()->username,
                                ]);

                            break;
                        case 2:
                            if($getmutasi->kondisiId=0){
                            Inputlogistik::where('brgKode', $getmutasi->brgKode)->update([
                                'qtyKeluar' => $qtykeluar,
                                'brgStok'   => $brgStok,
                                ]);
                            }
                            else{
                                Logistik_rusak::create([
                                    'idMutasi'          => $getmutasi->idMutasi,
                                    'brgKode'           => $getmutasi->brgKode,
                                    'qty'               => $getmutasi->qty,
                                    'unitAwal'          => $getmutasi->unitAwal,
                                    'unitTujuan'        => $getmutasi->unitTujuan,
                                    'tgl_mutasi'        => $getmutasi->tgl_mutasi,
                                    'brgHarga'          => $getmutasi->brgHarga,
                                    'created_by'        => Auth::user()->username,
                                ]);
                            }
                            logistik_keluar::where('id', '=', $request->id)->update([
                                'updated_by'        => Auth::user()->username,
                            ]);
                            break;
                        case 3:
                            
                            break;
                        default:

                            break;
                    }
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
                $this->response = Mutasilogistik::where('id', '=', $request->id)->update([
                    'mbApproval'        => 4,
                    'mbApprovalKet'     => '-',
                    'mbApprovalTanggal' => date('Y-m-d'),
                    'updated_by'        => Auth::user()->username,
                ]);

            }
            else{
                $this->response = Mutasilogistik::where('id', '=', $request->id)->update([
                    'mbApproval'        => 4,
                    'mbApprovalKet'     => '-',
                    'mbApprovalTanggal' => date('Y-m-d'),
                    'updated_by'        => Auth::user()->username,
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

        $data    = Mutasilogistik::where('statusid', '=', 1)->whereIn('approvalid', [0,1])->with(['barang']);
        return DataTables::of($data)
            ->addColumn('valueket', function ($data) {
                $valueket = '<center>' .
                            '<td><input type="text" class="form-control" id="valueket'.$data->id.'" name="valueket'.$data->id.'" placeholder="Alasan reject"></td>'.
                        '</center>';
                return $valueket;
            })


            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<a onclick="approvedata(\'' . $data->id . '\', 1, 1);" style="color:green;margin-right:10px;" title="Klik untuk Approve"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                            '<a onclick="rejectdata(\'' . $data->id . '\', 1, 1);" style="color:red;" title="Klik untuk Tolak"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
                        '</div>' .
                    '</center>';
                return $btn;
            })
            ->addColumn('btn2', function ($data) {
                $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<a onclick="approvedata(\'' . $data->id . '\', 1, 2);" style="color:green;margin-right:10px;" title="Klik untuk Approve"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                            '<a onclick="rejectdata(\'' . $data->id . '\', 1, 2);" style="color:red;" title="Klik untuk Tolak"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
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

        $data    = Mutasilogistik::where('statusid', '=', 2)->whereIn('approvalid', [0,1])->with(['barang']);
        return DataTables::of($data)
            ->addColumn('valueket', function ($data) {
                $valueket = '<center>' .
                            '<td><input type="text" class="form-control" id="valueket'.$data->id.'" name="valueket'.$data->id.'" placeholder="Alasan reject"></td>'.
                        '</center>';
                return $valueket;
            })
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<a onclick="approvedata(\'' . $data->id . '\', 2, 1);" style="color:green;margin-right:10px;" title="Klik untuk Approve"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                            '<a onclick="rejectdata(\'' . $data->id . '\', 2, 1);" style="color:red;" title="Klik untuk Tolak"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
                        '</div>' .
                    '</center>';
                return $btn;
            })
            ->addColumn('btn2', function ($data) {
                $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<a onclick="approvedata(\'' . $data->id . '\', 2, 2);" style="color:green;margin-right:10px;" title="Klik untuk Approve"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                            '<a onclick="rejectdata(\'' . $data->id . '\', 2, 2);" style="color:red;" title="Klik untuk Tolak"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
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
        if($user->unit == 1 || $user->unit == 5 || $user->unit == 6) {
            $data    = Mutasilogistik::where('statusid', '=', 3)->whereIn('approvalid', [0,1])->with(['barang']);
        }
        else{
            $data    = Mutasilogistik::where('unitTujuan', '=', Auth::user()->unit)->where('statusid', '=', 3)->whereIn('approvalid', [0,1])->with(['barang']);
        }
        return DataTables::of($data)
            ->addColumn('valueket', function ($data) {
                $valueket = '<center>' .
                            '<td><input type="text" class="form-control" id="valueket'.$data->id.'" name="valueket'.$data->id.'" placeholder="Alasan reject"></td>'.
                        '</center>';
                return $valueket;
            })
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<a onclick="approvedata(\'' . $data->id . '\', 3, 1);" style="color:green;margin-right:10px;" title="Klik untuk Approve"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                            '<a onclick="rejectdata(\'' . $data->id . '\', 3, 1);" style="color:red;" title="Klik untuk Tolak"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
                        '</div>' .
                    '</center>';
                return $btn;
            })
            ->addColumn('btn2', function ($data) {
                $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<a onclick="approvedata(\'' . $data->id . '\', 3, 2);" style="color:green;margin-right:10px;" title="Klik untuk Approve"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                            '<a onclick="rejectdata(\'' . $data->id . '\', 3, 2);" style="color:red;" title="Klik untuk Tolak"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
                        '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['valueket','btn', 'btn2'])
            ->make(true);
    }

    
}
