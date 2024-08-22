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
use App\Models\Inputaset;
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

    public function getalldata(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            DB::beginTransaction();
            if($request->kate == 3){
                $this->response = Listbarangaset::whereIn('lbApproval', [5,1])->get();
            }
            else if($request->kate == 2){
                $this->response = Mutasiaset::where('mbStatusMutasi', '=', 2)->whereIn('mbApproval', [0,1])->get();
            }
            else{
                $this->response = Mutasiaset::where('mbStatusMutasi', '=', 1)->whereIn('mbApproval', [0,1])->get();
            }
            
            $this->message = "Data berhasil didapat";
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
    
    public function approveall(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }

            DB::beginTransaction();
            if($request->kate == 3){
                foreach($request->id as $idmout){
                    $getlistbarang = Listbarangaset::where('lbId', '=', $idmout)->first();
                    $this->response = Listbarangaset::where('lbId', '=', $idmout)->update([
                        'lbApproval'        => 3,
                        'lbApprovalKet'     => '-',
                        'lbApprovalTanggal' => date('Y-m-d'),
                        'lbRuangan'         => $getlistbarang->lbRuanganTemp,
                        'lbRuanganNama'     => $getlistbarang->lbRuanganTempNama,
                        'lbRuanganTemp'     => NULL,
                        'lbRuanganTempNama' => NULL,
                        'lbTempApprove'     => 0,
                        'updated_by'        => Auth::user()->username,
                    ]);
                }
            }
            else if($request->kate == 2){
                foreach($request->id as $idmout){
                    $this->response = Mutasiaset::where('mbId', '=', $idmout)->update([
                        'mbApproval'        => 3,
                        'mbApprovalKet'     => '-',
                        'mbApprovalTanggal' => date('Y-m-d'),
                        'updated_by'        => Auth::user()->username,
                    ]);

                    $getmutasi = Mutasiaset::where('mbId', '=', $idmout)->first();
                    Listbarangaset::where('lbBrgKode', '=', $getmutasi->mbBrgKode)->delete();
                    Inputaset::where('brgKode', '=', $getmutasi->mbBrgKode)->update([
                        'brgSudahMutasi'   => 0,
                        'updated_by'        => Auth::user()->username,
                    ]);
                }
            }
            else{
                foreach($request->id as $idmout){
                    $this->response = Mutasiaset::where('mbId', '=', $idmout)->update([
                        'mbApproval'        => 3,
                        'mbApprovalKet'     => '-',
                        'mbApprovalTanggal' => date('Y-m-d'),
                        'updated_by'        => Auth::user()->username,
                    ]);
    
                    $getmutasi = Mutasiaset::where('mbId', '=', $idmout)->first();
                    if($getmutasi->mbStatusAwal == 1){
                        Listbarangaset::create([
                            'lbBrgKode'         => $getmutasi->mbBrgKode,
                            'lbBrgKodeMutasi'   => $getmutasi->mbBrgKodeMutasi,
                            'lbBrgNama'         => $getmutasi->mbBrgNama,
                            'lbUnit'            => $getmutasi->mbUnit,
                            'lbUnitNama'        => $getmutasi->mbUnitNama,
                            'created_by'        => Auth::user()->username,
                        ]);
    
                        $getidList = Listbarangaset::select('lbId')->orderBy('lbId', 'desc')->first();
                        $generateqr = $this->generateQR($getmutasi->mbBrgKodeMutasi);
    
                        Listbarangaset::where('lbId', '=', $getidList->lbId)->update([
                            'lbQr'         => $generateqr,
                            'updated_by'   => Auth::user()->username,
                        ]);
                    }
                    else{
                        Listbarangaset::where('lbBrgKode', '=', $getmutasi->mbBrgKode)->update([
                            // 'lbBrgKodeMutasi'   => $getmutasi->mbBrgKodeMutasi,
                            'lbUnit'            => $getmutasi->mbUnit,
                            'lbUnitNama'        => $getmutasi->mbUnitNama,
                            'lbTempApprove'     => 0,
                            'updated_by'        => Auth::user()->username,
                        ]);
                    }
                }
            }           
            
            $this->message = "Data berhasil diproses";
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

    public function approveData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }

            DB::beginTransaction();
                if($request->role == 1){
                    switch ($request->status) {
                        case 3:
                            $this->response = Listbarangaset::where('lbId', '=', $request->id)->update([
                                'lbApproval'        => 1,
                                'lbApprovalKet'     => '-',
                                'lbApprovalTanggal' => date('Y-m-d'),
                                'lbTempApprove'     => 0,
                                'updated_by'        => Auth::user()->username,
                            ]);
                        break;
                        default:
                            $this->response = Mutasiaset::where('mbId', '=', $request->id)->update([
                                'mbApproval'        => 1,
                                'mbApprovalKet'     => '-',
                                'mbApprovalTanggal' => date('Y-m-d'),
                                'updated_by'        => Auth::user()->username,
                            ]);
                        break;
                    }
                }
                else{
                    switch ($request->status) {
                        case 3:
                            $getlistbarang = Listbarangaset::where('lbId', '=', $request->id)->first();

                            $this->response = Listbarangaset::where('lbId', '=', $request->id)->update([
                                'lbApproval'        => 3,
                                'lbApprovalKet'     => '-',
                                'lbApprovalTanggal' => date('Y-m-d'),
                                'lbRuangan'         => $getlistbarang->lbRuanganTemp,
                                'lbRuanganNama'     => $getlistbarang->lbRuanganTempNama,
                                'lbRuanganTemp'     => NULL,
                                'lbRuanganTempNama' => NULL,
                                'lbTempApprove'     => 0,
                                'updated_by'        => Auth::user()->username,
                            ]);

                        break;
                        
                        default:
                            $this->response = Mutasiaset::where('mbId', '=', $request->id)->update([
                                'mbApproval'        => 3,
                                'mbApprovalKet'     => '-',
                                'mbApprovalTanggal' => date('Y-m-d'),
                                'updated_by'        => Auth::user()->username,
                            ]);

                            $getmutasi = Mutasiaset::where('mbId', '=', $request->id)->first();
                            switch ($getmutasi->mbStatusMutasi) {
                                case 1:
                                    switch ($getmutasi->mbStatusAwal) {
                                        case 1:
                                            Listbarangaset::create([
                                                'lbBrgKode'         => $getmutasi->mbBrgKode,
                                                'lbBrgKodeMutasi'   => $getmutasi->mbBrgKodeMutasi,
                                                'lbBrgNama'         => $getmutasi->mbBrgNama,
                                                'lbUnit'            => $getmutasi->mbUnit,
                                                'lbUnitNama'        => $getmutasi->mbUnitNama,
                            
                                                'created_by'        => Auth::user()->username,
                                            ]);

                                            $getidList = Listbarangaset::select('*')->orderBy('lbId', 'desc')->first();
                                            $generateqr = $this->generateQR($getmutasi->mbBrgKodeMutasi);
                
                                            Listbarangaset::where('lbId', '=', $getidList->lbId)->update([
                                                'lbQr'         => $generateqr,
                                                'updated_by'   => Auth::user()->username,
                                            ]);
                                        break;
                                        default:
                                            Listbarangaset::where('lbBrgKode', '=', $getmutasi->mbBrgKode)->update([
                                                // 'lbBrgKodeMutasi'   => $getmutasi->mbBrgKodeMutasi,
                                                'lbUnit'            => $getmutasi->mbUnit,
                                                'lbUnitNama'        => $getmutasi->mbUnitNama,
                                                'lbTempApprove'     => 0,
                                                'updated_by'        => Auth::user()->username,
                                            ]);
                                        break;
                                    }
        
                                break;
                                case 2:
                                    Listbarangaset::where('lbBrgKode', '=', $getmutasi->mbBrgKode)->delete();
                                    Inputaset::where('brgKode', '=', $getmutasi->mbBrgKode)->update([
                                        'brgSudahMutasi'   => 0,
                    
                                        'updated_by'        => Auth::user()->username,
                                    ]);
                                break;
                                default:
        
                                break;
                            }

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
                switch ($request->status) {
                    case 3:
                        $this->response = Listbarangaset::where('lbId', '=', $request->id)->update([
                            'lbApproval'        => 2,
                            'lbApprovalKet'     => $request->ket,
                            'lbApprovalTanggal' => date('Y-m-d'),
                            'lbTempApprove'     => 0,
                            'updated_by'        => Auth::user()->username,
                        ]);
                    break;
                    default:
                        $this->response = Mutasiaset::where('mbId', '=', $request->id)->update([
                            'mbApproval'        => 2,
                            'mbApprovalKet'     => $request->ket,
                            'mbApprovalTanggal' => date('Y-m-d'),
                            'updated_by'        => Auth::user()->username,
                        ]);
                        $getdata = Mutasiaset::where('mbId', '=', $request->id)->first();
                        Listbarangaset::where('lbBrgKode', '=', $getdata->mbBrgKode)->update([
                            'lbTempApprove'     => 0,
                            'updated_by'        => Auth::user()->username,
                        ]);
                    break;
                }
        
            }
            else{
                switch ($request->status) {
                    case 3:
                        $this->response = Listbarangaset::where('lbId', '=', $request->id)->update([
                            'lbApproval'        => 4,
                            'lbApprovalKet'     => $request->ket,
                            'lbApprovalTanggal' => date('Y-m-d'),
                            'lbTempApprove'     => 0,
                            'updated_by'        => Auth::user()->username,
                        ]);
                    break;
                    default:
                        $this->response = Mutasiaset::where('mbId', '=', $request->id)->update([
                            'mbApproval'        => 4,
                            'mbApprovalKet'     => $request->ket,
                            'mbApprovalTanggal' => date('Y-m-d'),
                            'updated_by'        => Auth::user()->username,
                        ]);
                        $getdata = Mutasiaset::where('mbId', '=', $request->id)->first();
                        Listbarangaset::where('lbBrgKode', '=', $getdata->mbBrgKode)->update([
                            'lbTempApprove'     => 0,
                            'updated_by'        => Auth::user()->username,
                        ]);
                    break;
                }
                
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
                if($data->mbApproval == 0){
                    $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                        '<a onclick="approvedata(\'' . $data->mbId . '\', 1, 1);" style="color:green;margin-right:10px;font-size:20px;" title="Klik untuk Approve"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                        '<a onclick="rejectdata(\'' . $data->mbId . '\', 1, 1);" style="color:red;font-size:20px;" title="Klik untuk Tolak"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
                    '</div>' .
                    '</center>';
                    return $btn;
                }
                else{
                    return '';
                }
                
            })
            ->addColumn('btn2', function ($data) {
                $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<a onclick="approvedata(\'' . $data->mbId . '\', 1, 2);" style="color:green;margin-right:10px;font-size:20px;" title="Klik untuk Approve"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                            '<a onclick="rejectdata(\'' . $data->mbId . '\', 1, 2);" style="color:red;font-size:20px;" title="Klik untuk Tolak"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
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
                if($data->mbApproval == 0){
                    $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                        '<a onclick="approvedata(\'' . $data->mbId . '\', 2, 1);" style="color:green;margin-right:10px;font-size:20px;" title="Klik untuk Approve"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                        '<a onclick="rejectdata(\'' . $data->mbId . '\', 2, 1);" style="color:red;font-size:20px;" title="Klik untuk Tolak"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
                    '</div>' .
                    '</center>';
                    return $btn;
                }
                else{
                    return '';
                }
                
            })
            ->addColumn('btn2', function ($data) {
                $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<a onclick="approvedata(\'' . $data->mbId . '\', 2, 2);" style="color:green;margin-right:10px;font-size:20px;" title="Klik untuk Approve"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                            '<a onclick="rejectdata(\'' . $data->mbId . '\', 2, 2);" style="color:red;font-size:20px;" title="Klik untuk Tolak"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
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
        $data    = Listbarangaset::whereIn('lbApproval', [5,1])->with(['barang']);
        return DataTables::of($data)
            ->addColumn('valueket', function ($data) {
                $valueket = '<center>' .
                            '<td><input type="text" class="form-control" id="valueket'.$data->lbId.'" name="valueket'.$data->lbId.'" placeholder="Alasan reject"></td>'.
                        '</center>';
                return $valueket;
            })
            ->addColumn('btn', function ($data) {
                if($data->lbApproval == 5){
                    $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                        '<a onclick="approvedata(\'' . $data->lbId . '\', 3, 1);" style="color:green;margin-right:10px;font-size:20px;" title="Klik untuk Approve"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                        '<a onclick="rejectdata(\'' . $data->lbId . '\', 3, 1);" style="color:red;font-size:20px;" title="Klik untuk Tolak"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
                    '</div>' .
                    '</center>';
                    return $btn;
                }
                else{
                    return '';
                }
                
            })
            ->addColumn('btn2', function ($data) {
                $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<a onclick="approvedata(\'' . $data->lbId . '\', 3, 2);" style="color:green;margin-right:10px;font-size:20px;" title="Klik untuk Approve"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                            '<a onclick="rejectdata(\'' . $data->lbId . '\', 3, 2);" style="color:red;font-size:20px;" title="Klik untuk Tolak"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
                        '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['valueket','btn', 'btn2'])
            ->make(true);
    }

    protected function generateQR($kodebarang)
    {
        $filename  = uniqid('qr_', true) . '.png';
        $path      = public_path('storage/barcode/'.$filename);

        $url = url('historymutasiaset/' . $kodebarang);
        $qr = QrCode::format('svg')
            ->color(0, 0, 0)
            ->size(200)
            ->eye('square')
            ->style('square')
            ->generate($url, $path);
        
        return $filename;
    }
    
}
