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
            // $validator = Validator::make($request->all(), [
            //     'brgKat'            => 'required',
            // ]);

            // if ($validator->fails()) {
            //     $errors = json_decode($validator->errors(), true);
            //     $this->code = 202;
            //     return response()->json([
            //         'metadata' => array(
            //             'message' => errorValidasi($validator->errors()),
            //             'code' => $this->code,
            //         ),
            //         'response' => $errors,
            //     ], $this->code);
            // }

            DB::beginTransaction();
                $this->response = Mutasiaset::where('mbId', '=', $request->id)->update([
                    'mbApproval'        => 1,
                    'mbApprovalKet'     => '-',
                    'mbApprovalTanggal' => date('Y-m-d'),
                    'updated_by'        => Auth::user()->username,
                ]);

                // Historymutasiaset::create([
                //     'hbNoMutasi'        => $detailData['mutasi'],
                //     'hbBrgId'           => $detailData['idBrg'],
                //     'hbBrgKode'         => $detailData['kdBrg'],
                //     'hbBrgKodeMutasi'   => $detailData['kdBrgLm'],
                //     'hbBrgNama'         => $detailData['nmBrg'],
                //     'hbTanggalMutasi'   => $detailData['tglMut'],
                //     'hbAsalUnit'        => $detailData['aUniId'],
                //     'hbAsalUnitNama'    => $detailData['aUniNm'],
                //     'hbUnit'            => $detailData['uniId'],
                //     'hbUnitNama'        => $detailData['uniNm'],

                //     'hbStatusMutasi'    => 1,
                //     'hbApproval'        => 1,
                //     'created_by'        => $request->username,
                // ]);

                // Listbarangaset::create([
                //     'lbBrgKode'         => $detailData['kdBrg'],
                //     'lbBrgKodeMutasi'   => $detailData['kdBrgLm'],
                //     'lbBrgNama'         => $detailData['nmBrg'],
                //     'lbUnit'            => $detailData['uniId'],
                //     'lbUnitNama'        => $detailData['uniNm'],

                //     'created_by'        => $request->username,
                // ]);
            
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
            $data    = Mutasiaset::where('mbStatusMutasi', '=', 1)->whereIn('mbApproval', [0,1])->with(['barang']);
        }
        else{
            $data    = Mutasiaset::where('mbUnit', '=', Auth::user()->unit)->where('mbStatusMutasi', '=', 1)->whereIn('mbApproval', [0,1])->with(['barang']);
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
            ->addColumn('valueket', function ($data) {
                $valueket = '<center>' .
                            '<td><input type="text" class="form-control" id="valueket'.$data->mbId.'" name="valueket'.$data->mbId.'" placeholder="Alasan reject"></td>'.
                        '</center>';
                return $valueket;
            })
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<a onclick="approvedata(\'' . $data->mbId . '\', 1);" style="color:green;margin-right:10px;" title="Klik untuk Approve"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                            '<a onclick="rejectdata(\'' . $data->mbId . '\', 1);" style="color:red;" title="Klik untuk Tolak"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
                        '</div>' .
                    '</center>';
                return $btn;
            })
            ->addColumn('btn2', function ($data) {
                $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<a onclick="approve2data(\'' . $data->mbId . '\', 1);" style="color:green;margin-right:10px;" title="Klik untuk Approve"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                            '<a onclick="reject2data(\'' . $data->mbId . '\', 1);" style="color:red;" title="Klik untuk Tolak"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
                        '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['status','valueket','btn','btn2'])
            ->make(true);
    }

    public function tableMain2(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user    = Auth::user();
        $group   = Groups::where('id', $user->group_id)->first();
        if($group->name == 'Admin' || $group->name == 'Administrator' || $group->name == 'Admin Aset' || $group->name == 'Aset & Logistik'){
            $data    = Mutasiaset::where('mbStatusMutasi', '=', 2)->whereIn('mbApproval', [0,1])->with(['barang']);
        }
        else{
            $data    = Mutasiaset::where('mbUnit', '=', Auth::user()->unit)->where('mbStatusMutasi', '=', 2)->whereIn('mbApproval', [0,1])->with(['barang']);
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
            ->addColumn('valueket', function ($data) {
                $valueket = '<center>' .
                            '<td><input type="text" class="form-control" id="valueket'.$data->mbId.'" name="valueket'.$data->mbId.'" placeholder="Alasan reject"></td>'.
                        '</center>';
                return $valueket;
            })
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<a onclick="approvedata(\'' . $data->mbId . '\', 2);" style="color:green;margin-right:10px;" title="Klik untuk Approve"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                            '<a onclick="rejectdata(\'' . $data->mbId . '\', 2);" style="color:red;" title="Klik untuk Tolak"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
                        '</div>' .
                    '</center>';
                return $btn;
            })
            ->addColumn('btn2', function ($data) {
                $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<a onclick="approve2data(\'' . $data->mbId . '\', 2);" style="color:green;margin-right:10px;" title="Klik untuk Approve"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                            '<a onclick="reject2data(\'' . $data->mbId . '\', 2);" style="color:red;" title="Klik untuk Tolak"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
                        '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['status','valueket','btn', 'btn2'])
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
            ->addColumn('valueket', function ($data) {
                $valueket = '<center>' .
                            '<td><input type="text" class="form-control" id="valueket'.$data->mbId.'" name="valueket'.$data->mbId.'" placeholder="Alasan reject"></td>'.
                        '</center>';
                return $valueket;
            })
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<a onclick="approvedata(\'' . $data->mbId . '\', 3);" style="color:green;margin-right:10px;" title="Klik untuk Approve"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                            '<a onclick="rejectdata(\'' . $data->mbId . '\', 3);" style="color:red;" title="Klik untuk Tolak"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
                        '</div>' .
                    '</center>';
                return $btn;
            })
            ->addColumn('btn2', function ($data) {
                $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<a onclick="approve2data(\'' . $data->mbId . '\', 3);" style="color:green;margin-right:10px;" title="Klik untuk Approve"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                            '<a onclick="reject2data(\'' . $data->mbId . '\', 3);" style="color:red;" title="Klik untuk Tolak"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
                        '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['status','valueket','btn', 'btn2'])
            ->make(true);
    }
}
