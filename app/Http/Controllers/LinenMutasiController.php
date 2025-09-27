<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\LinenHistory;
use App\Models\LinenStockUnit;
use App\Models\LinenStock;
use App\Models\BarangUnit;
use App\Models\Groups;
use App\Models\JenisCek;
use Exception;
use Session;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\File;
use Mpdf\Mpdf;
use Carbon\Carbon; 

class LinenMutasiController extends Controller
{
    //
    protected $message = 'Data berhasil di proses';
    protected $code = 200;
    protected $response = array();
    protected $jenis;

    public function __construct()
    {
        $this->middleware('auth');
        $this->jenis = [
            'Non Infeksius',
            'Infeksius',
        ];
    }

    public function index()
    {
       
        if( Auth::user()->unit == 36 || Auth::user()->unit ==1 ){
            $mutasiawal = 1;
        }
        else{
            $mutasiawal = 0;
        }
        
        return view('linen.mutasi.index', [
            'mutasiawal' => $mutasiawal,
        ]);
    }

    public function formEdit(Request $request)
    {
        

        if (!$request->ajax()) {
            return redirect('');
        }

        $user = Auth::user();
        if ($user->unit == 1 || $user->unit == 36) {
            $info = 0;
        } else {
            $info = 1;
        }

        
        $data = LinenHistory::where('id', $request->id)
                            ->with(['jenisSub'])
                            ->first();

       
        $stock = DB::table('vwLinenStockUnit')
                    ->where('jenis_sub_id', $request->input('jenis_sub_id'))
                    ->where('unit_id', $request->input('unit_asal_id'))
                    ->first();

        
        $aset = BarangUnit::where('nama', 'LIKE', '%linen%')->first();

        
        return view('linen.mutasi.mutasi', [
            'url'               => url('/linen-mutasi/updateData'),
            'data'              => $data,
            'username'          => Auth::user()->username,
            'unitId'            => Auth::user()->unit,
            'idLinen'           => $aset->id,
            'info'              => $info,
            'nmLinen'           => $aset->nama,
            'jenis'             => $this->jenis,
            'selectedJenis'     => $data->jenis_cuci,
            'stock'             => $stock,
        ]);
    }


    public function formListBarang(Request $request)
    {
        if (!$request->ajax()) { 
            return redirect('');
        }

        return view('linen.mutasi.listbarang', []);
    }

    public function formbarangLinen(Request $request)
    {
        if (!$request->ajax()) { 
            return redirect('');
        }

        return view('linen.mutasi.listbarangLinen', []);
    }

    public function formMutasi(Request $request)
    {  
        if (!$request->ajax()) {
            return redirect('');
        }
        $user = Auth::user();
        if($user->unit == 1||$user->unit == 36){
            $info = 0;
        }
        else{
            $info = 1;
        }
        
        $aset = BarangUnit::where('nama', 'LIKE', '%linen%')->first();
        return view('linen.mutasi.mutasi', [
            'idLinen'           => $aset->id, 
            'nmLinen'           => $aset->nama,
            'info'              =>$info,
            'jenis'             => $this->jenis,
            'url'               => url('/linen-mutasi/insertMutasi'),
            'username'          => Auth::user()->username,
            'unitId'            => Auth::user()->unit,
           
        ]);
    }


    public function insertMutasi(Request $request)  
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'unit_nama'             =>'required',
                'unit_tujuan_id1'       => 'required',
                'unit_tujuan_id'       => 'required',
                'jenis_sub_id1'         => 'required',
                'jenis'                 => 'required',
            ]);

            if ($validator->fails()) {
                $errors = json_decode($validator->errors(), true);
                $this->code = 201;
                return response()->json([
                    'metadata' => array(
                        'message' => errorValidasi($validator->errors()),
                        'code' => $this->code,
                    ),
                    'response' => $errors,
                ], 200);
            }

            DB::beginTransaction();
            if($request->unit_id==36 ||$request->unit_id==1){
                $test=36;
                $status=2;
                $pinjam=0;
            }
            else{ 
                if( $request->unit_tujuan_id1==36)
                {
                    $status=1;
                    $pinjam=0;
                }
                else{
                    $status=3;
                    $pinjam=1;
                }
                
                $test=$request->unit_id;
            }
            $tgl_beli1 = $request->tgl_serah;
            $parts = explode('-', $tgl_beli1);
            $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
            $tgl = date_create_from_format('Y-m-d', $formattedTgl);
                $this->response = LinenHistory::create([
                        'no_history'        => now()->format('Ymd-His')
                        ,'jenis_id'         => $request->jenis_id
                        ,'jenis_sub_id'     => $request->jenis_sub_id1
                        ,'unit_tujuan_id'   => $request->unit_tujuan_id1
                        ,'unit_asal_id'     => $test
                        ,'ukuran'           => $request->ukuran
                        ,'qty'              => $request->qty
                        ,'pic'              => Auth::user()->name
                        ,'tgl_serah'        => $tgl
                        ,'approval'         => 0
                        ,'pinjam'           => $pinjam
                        ,'status'           => $status
                        ,'keterangan'       => $request->keterangan
                        ,'created_by'       =>  Auth::user()->name
                        ,'jenis_cuci'            => $request->jenis
                        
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

    public function insertMutasiLinen(Request $request)  
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'unit_id'         => 'required',
                'unit_tujuan_id'  => 'required',
                'jumlah'          => 'required',
                'jenis_id'        => 'required',
                'jenis_sub_id'    => 'required',
                'ukuran'          => 'required',
                'tgl_serah'       => 'required|date_format:d-m-Y',
                'infeksius'       => 'required',
            ]);

            if ($validator->fails()) {
                $errors = json_decode($validator->errors(), true);
                $this->code = 201;
                return response()->json([
                    'metadata' => array(
                        'message' => errorValidasi($validator->errors()),
                        'code' => $this->code,
                    ),
                    'response' => $errors,
                ], 200);
            }

            DB::beginTransaction();
            if($request->unit_id==36 ||$request->unit_id==1){
                $test=36;
                $status=2;
                $pinjam=0;
                $kembali=0;
            }
            else{ 
                if( $request->unit_tujuan_id==36)
                {
                    $status=1;
                    $pinjam=0;
                    $kembali=0;
                }
                else{
                    $status=3;
                    $pinjam=1;
                    $kembali=1;
                }
                //dd($request->unit_id,$pinjam,$kembali,$request->unit_tujuan_id);
                $test=$request->unit_id;
            }
            $tgl = \Carbon\Carbon::createFromFormat('d-m-Y', $request->tgl_serah)->format('Y-m-d');
                $this->response = LinenHistory::create([
                        'no_history'        => now()->format('Ymd-His')
                        ,'jenis_id'         => $request->jenis_id
                        ,'jenis_sub_id'     => $request->jenis_sub_id
                        ,'unit_tujuan_id'   => $request->unit_tujuan_id
                        ,'unit_asal_id'     => $request->unit_id
                        ,'ukuran'           => $request->ukuran
                        ,'qty'              => $request->jumlah
                        ,'pic'              => Auth::user()->name
                        ,'tgl_serah'        => $tgl
                        ,'approval'         => 0
                        ,'pinjam'           => $pinjam
                        ,'kembali'          => $kembali
                        ,'status'           => $status
                        ,'keterangan'       => $request->keterangan
                        ,'created_by'       =>  Auth::user()->name
                        ,'jenis_cuci'       => $request->infeksius
                        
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
                'unit_nama'             =>'required',
                'unit_tujuan_id1'       => 'required',
                'unit_tujuan_id'       => 'required',
                'jenis_sub_id1'         => 'required',
                'jenis'                 => 'required',
            ]);

            if ($validator->fails()) {
                $errors = json_decode($validator->errors(), true);
                $this->code = 201;
                return response()->json([
                    'metadata' => array(
                        'message' => errorValidasi($validator->errors()),
                        'code' => $this->code,
                    ),
                    'response' => $errors,
                ], 200);
            }

            DB::beginTransaction();
            if($request->unit_id==36 ||$request->unit_id==1){
                $test=36;
                $status=2;
                $pinjam=0;
                $kembali=0;
            }
            else{ 
                if( $request->unit_tujuan_id1==36)
                {
                    $status=1;
                    $pinjam=0;
                    $kembali=1;
                }
                else{
                    $status=3;
                    $pinjam=1;
                    $kembali=1;
                }
                
                $test=$request->unit_id;
            }
            $tgl_beli1 = $request->tgl_serah;
            if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $tgl_beli1)) {
                $parts = explode('-', $tgl_beli1);
                $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
            } elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl_beli1)) {
                $formattedTgl = $tgl_beli1;
            } else {
                $formattedTgl = null;
            }
            if ($formattedTgl) {
                $tgl = date_create_from_format('Y-m-d', $formattedTgl);
                if ($tgl === false) {
                    $tgl = null;
                }
            } else {
                $tgl = null;
            }

                $this->response = LinenHistory::where('id','=',$request->id)
                            ->update([
                            'unit_tujuan_id'   => $request->unit_tujuan_id1
                            ,'ukuran'           => $request->ukuran
                            ,'unit_asal_id'     => $test
                            ,'qty'              => $request->qty
                            ,'pic'              => Auth::user()->name
                            ,'tgl_serah'        => $tgl
                            ,'approval'         => 0
                            ,'pinjam'           => $pinjam
                            ,'kembali'          => $kembali
                            ,'status'           => $status
                            ,'keterangan'       => $request->keterangan
                            ,'created_by'       =>  Auth::user()->name
                            ,'jenis_id'         => $request->jenis_id
                            ,'jenis_sub_id'     => $request->jenis_sub_id1
                            ,'jenis_cuci'            => $request->jenis
                            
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

    public function tableMain(Request $request)
    {
        if (!$request->ajax()) { 
            return redirect('');
        }
        $user    = Auth::user();
        if( $user->unit == 1 ){
            $data    = LinenHistory::where('approval', '=', 0)
                                    ->with(['jenisSub','jenis','unitTujuan','unitAsal'])
                                    ->get();
       }
        else{
            $data = LinenHistory::where('approval', 0)
                                ->where(function ($query) {
                                    $query->where('unit_tujuan_id', Auth::user()->unit)
                                        ->orWhere('unit_asal_id', Auth::user()->unit);
                                })
                                ->with(['jenisSub', 'jenis', 'unitTujuan', 'unitAsal']);
        }
        return DataTables::of($data)
        ->addcolumn('ket',function($data)
        {
            if($data->status==1)
            {
                $ket='Kirim Pencucian';
            }
            else if($data->status==2)
            {
                $ket='Kirim';
            }
            else{
                $ket='pinjam';
            }
            return $ket;
        })
        ->addColumn('btn', function ($data) {
            if(Auth::user()->unit==1){
                
                $btn = '<center>' .
                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                '<button class="btn btn-success btn-sm"' .
                ' onclick="validasiData(\'' . $data->id . '\');">' .
                'Approval' .
                '</button>.
                <button class="btn btn-info btn-sm"' .
                        ' data-bs-toggle="modal"' .
                        ' data-title="Edit Data : ' . $data->jenisSub->jenis_nama_sub . '"' .
                        ' data-post-id="' . $data->id .'"' .
                        ' data-action-url="linen-mutasi/formEdit"' .
                        ' data-bs-target="#form-modal"' .
                        ' onclick="clickedit(event)">' .
                        'Edit' .
                        '</button>';
            }
            else {
                if($data->unit_tujuan_id==Auth::user()->unit)
                {
                    $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-success btn-sm"' .
                    ' onclick="validasiData(\'' . $data->id . '\');">' .
                    'Approval' .
                    '</button>';
                }
                else{
                    $btn = '<button class="btn btn-info btn-sm"' .
                        ' data-bs-toggle="modal"' .
                        ' data-title="Edit Data : ' . $data->jenisSub->jenis_nama_sub . '"' .
                        ' data-post-id="' . $data->id .'"' .
                        ' data-action-url="linen-mutasi/formEdit"' .
                        ' data-bs-target="#form-modal"' .
                        ' onclick="clickedit(event)">' .
                        'Edit' .
                        '</button>';


                }
            }
            

            $btn .= '</div>' .
                '</center>';
            return $btn;
        })
        ->rawColumns(['btn','ket'])
            ->make(true);
        
    }

    public function tableMainUnit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $user = Auth::user();
        
        if ($user->unit == 1 ) {
            $data = LinenStockUnit::with(['jenisSub', 'jenis', 'unit','unitPinjam'])
            ->where ('unit_id','<>', 36)
                ->where('qty', '>', 0)
                ->get();
        } else {
            $data = LinenStockUnit::where(function ($query) use ($user) {
                    $query->where('unit_id', $user->unit)
                        ->orWhere('unit_pinjam', $user->unit);
                })
                ->with(['jenisSub', 'jenis', 'unit', 'unitPinjam']) 
                ->where('qty', '>', 0)
                ->get();
        }

        return DataTables::of($data)
            
            ->addColumn('unit_tujuan', function ($row) {
                return '<select class="form-control select2-unit-tujuan" data-id="'.$row->id.'"></select>';
            })
            ->addColumn('jumlah', function ($row) {
                return '<input  type="number"
                                class="form-control input-jumlah"
                                data-id="'  .$row->id.  '"
                                data-max="'.$row->qty.'"
                                max="'      .$row->qty.'"
                                min="0">';
            })
            
            ->addColumn('tgl_input', function ($row) {      
                $today = now()->format('d-m-Y');
                return '<input  type="text"
                                class="form-control input-tanggal"
                                data-id="'.$row->id.'"
                                value="'.$today.'"
                                readonly
                                autocomplete="off">';
            })
            ->addColumn('infeksius', function ($row) {
                return '
                    <select class="form-control select-infeksius" data-id="'.$row->id.'">
                        <option value="infeksius">Infeksius</option>
                        <option value="non-infeksius">Non Infeksius</option>
                    </select>
                ';
            })
            ->addColumn('keterangan', function ($row) {
                return '<textarea class="form-control textarea-keterangan" data-id="'.$row->id.'" rows="2"></textarea>';
            })
            ->addColumn('btn', function ($row) {
                return '<button class="btn btn-success btn-sm simpan-linen"
                                data-id="'.$row->id.'"
                                data-unit_id="'.$row->unit_id.'"
                                data-jenis_id="'.$row->jenisSub->linenJenis_kode.'"
                                data-jenis_sub_id="'.$row->jenisSub->id.'"
                                data-ukuran="'.optional($row->jenisSub)->ukuran.'">
                            Kirim
                        </button>';
            })
            ->addColumn('unit_nama', function ($row) {
                return optional($row->unit)->nama ?? '-';
            })
            ->addColumn('jenis_nama_sub', function ($row) {
                return optional($row->jenisSub)->jenis_nama_sub ?? '-';
            })
            ->addColumn('ukuran_sub', function ($row) {
                return optional($row->jenisSub)->ukuran ?? '-';
            })
            ->rawColumns([ 'unit_tujuan', 'jumlah', 'tgl_input', 'infeksius', 'keterangan', 'btn','unit_nama','jenis_nama_sub','ukuran_sub'])
            ->make(true);
    }

    // public function tableMainUnit(Request $request)
    // {
    //     if (!$request->ajax()) {
    //         return redirect('');
    //     }

    //     $user = Auth::user();
    //     $search = $request->input('search.value');

    //     $query = LinenStockUnit::with(['jenisSub', 'jenis', 'unit', 'unitPinjam'])
    //         ->when($user->unit == 1, function ($query) {
    //             $query->where('unit_id', '<>', 36);
    //         }, function ($query) use ($user) {
    //             $query->where(function ($q) use ($user) {
    //                 $q->where('unit_id', $user->unit)
    //                 ->orWhere('unit_pinjam', $user->unit);
    //             });
    //         })
    //         ->where('qty', '>', 0)
    //         ->when(!empty($search), function ($query) use ($search) {
    //             $query->where(function ($q) use ($search) {
    //                 $q->whereHas('unit', function ($q2) use ($search) {
    //                     $q2->where('nama', 'like', '%'.$search.'%');
    //                 })
    //                 ->orWhereHas('jenisSub', function ($q2) use ($search) {
    //                     $q2->where('jenis_nama_sub', 'like', '%'.$search.'%')
    //                     ->orWhere('ukuran', 'like', '%'.$search.'%');
    //                 });
    //             });
    //         });

    //     return DataTables::eloquent($query)
    //         ->addColumn('unit_tujuan', function ($row) {
    //             return '<select class="form-control select2-unit-tujuan" data-id="'.$row->id.'"></select>';
    //         })
    //         ->addColumn('jumlah', function ($row) {
    //             return '<input type="number" class="form-control input-jumlah"
    //                     data-id="'.$row->id.'" data-max="'.$row->qty.'"
    //                     max="'.$row->qty.'" min="0">';
    //         })
    //         ->addColumn('tgl_input', function ($row) {
    //             $today = now()->format('d-m-Y');
    //             return '<input type="text" class="form-control input-tanggal"
    //                     data-id="'.$row->id.'" value="'.$today.'"
    //                     readonly autocomplete="off">';
    //         })
    //         ->addColumn('infeksius', function ($row) {
    //             return '<select class="form-control select-infeksius" data-id="'.$row->id.'">
    //                         <option value="infeksius">Infeksius</option>
    //                         <option value="non-infeksius">Non Infeksius</option>
    //                     </select>';
    //         })
    //         ->addColumn('keterangan', function ($row) {
    //             return '<textarea class="form-control textarea-keterangan" data-id="'.$row->id.'" rows="2"></textarea>';
    //         })
    //         ->addColumn('btn', function ($row) {
    //             return '<button class="btn btn-success btn-sm simpan-linen"
    //                             data-id="'.$row->id.'"
    //                             data-unit_id="'.$row->unit_id.'"
    //                             data-jenis_id="'.$row->jenisSub->linenJenis_kode.'"
    //                             data-jenis_sub_id="'.$row->jenisSub->id.'"
    //                             data-ukuran="'.optional($row->jenisSub)->ukuran.'">
    //                         Kirim
    //                     </button>';
    //         })
    //         ->rawColumns(['unit_tujuan', 'jumlah', 'tgl_input', 'infeksius', 'keterangan', 'btn'])
    //         ->make(true);
    // }


    public function tableMainSent(Request $request)
    {
        if (!$request->ajax()) { 
            return redirect('');
        }
        $user    = Auth::user();
        if( $user->unit == 1 ){
            $data    = LinenHistory::where('approval', '=', 1)
                                    ->where('kembali', '=', 0)
                                    ->with(['jenisSub','jenis','unitTujuan','unitAsal'])
                                    ->get();
       }
        else{
            $data = LinenHistory::where('approval', 0)
                                ->where('kembali', '=', 0)
                                ->where(function ($query) {
                                    $query->where('unit_tujuan_id', Auth::user()->unit)
                                        ->orWhere('unit_asal_id', Auth::user()->unit);
                                })
                                ->with(['jenisSub', 'jenis', 'unitTujuan', 'unitAsal']);
        }
        return DataTables::of($data)
        ->addColumn('tgl_kirim', function ($row) {      
            $today = now()->format('d-m-Y');
            return '<input  type="text"
                            class="form-control input-tgl_kirim"
                            data-id="'.$row->id.'"
                            value="'.$today.'"
                            readonly
                            autocomplete="off">';
        })
        ->addColumn('ketBalik', function ($row) {
            return '<textarea class="form-control textarea-ketBalik" data-id="'.$row->id.'" rows="2"></textarea>';
        })

            ->addColumn('btn', function ($row) {
                 return'<button class="btn btn-success btn-sm kirim-balik"
                                data-id="'.$row->id.'">
                            Kirim balik
                        </button>';
           
        })
        ->rawColumns(['btn','tgl_kirim','ketBalik'])
            ->make(true);
        
    }


    public function tableStock(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user = Auth::user();
        if ($user->unit == 1 || $user->unit == 36) {
            $data = LinenStockUnit::with(['jenisSub', 'jenis', 'unit','unitPinjam'])
                                    ->where('qty', '>', 0)
                                    ->get();
        } else {
            $data = LinenStockUnit::where(function ($query) use ($user) {
                                $query->where('unit_id', $user->unit)
                                    ->orWhere('unit_pinjam', $user->unit);
                            })
                            ->with(['jenisSub', 'jenis', 'unit', 'unitPinjam'])
                            ->where('qty', '>', 0)
                                ->get();
        }

       
        return DataTables::of($data)
        ->addcolumn('status',function($data)
        {
            if($data->unit_pinjam==Auth::user()->unit){
                if($data->pinjam==1)
                {
                    $status='Dipinjam oleh: '.$data->unitPinjam->nama;
                }
                else{
                    $status='';
                }
            }
            else{
                if($data->pinjam==1)
                {
                    $status='Pinjam dari '.$data->unitPinjam->nama;
                }
                else{
                    $status='';
                }
            }
            
            return $status;
        })
        ->rawColumns(['status'])

        ->make(true);
    }


    public function tableStockLinen(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user = Auth::user();
      
            $data = LinenStock::with(['jenisSub', 'jenis'])->get();
        

       
        return DataTables::of($data)
        
        ->make(true);
    }

    public function validasiData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'id' => 'required|string',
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
            $history=LinenHistory::where('id', '=', $request->id)->first();
            if($history->pinjam==0){
                $unitPinjam=NULL;
                $ket='-';
            }
            else{
                $unitPinjam=$history->unit_tujuan_id;
                $ket='Pinjam';
            }
            
            $this->response = LinenHistory::where('id', '=', $request->id)->update([
                 'approval'         =>  1
                ,'approval_by'      => auth::user()->name
                ,'aproval_at'       =>  date('Y-m-d')
                ,'updated_by'       =>auth::user()->name
            ]);


            $cekstockunit  =linenStockUnit::where('jenis_sub_id', '=', $history->jenis_sub_id)
                                            ->where('unit_id', '=', $history->unit_tujuan_id)
                                            ->where('status','=',1)
                                            ->first();

                                            
            $cekstockasal  =linenStockUnit::where('jenis_sub_id', '=', $history->jenis_sub_id)
                                            ->where('unit_id', '=', $history->unit_asal_id)->first();
              


                    if(!$cekstockunit){
                        $this->response = linenStockUnit::where('jenis_sub_id', '=', $history->jenis_sub_id)
                                                            ->where('unit_id', '=', $history->unit_asal_id)
                                                            ->update([
                                                                'qty'                       => ($cekstockasal->qty-$history->qty),
                                                                'updated_by'                => Auth::user()->username,
                            ]);
                        $this->response = LinenStockUnit::create([
                            'no_trans'          =>now()->format('Ymd-His')
                            ,'jenis_id'         => $history->jenis_id
                            ,'jenis_sub_id'     => $history->jenis_sub_id
                            ,'unit_id'          => $history->unit_tujuan_id
                            ,'status'           => 1
                            ,'pinjam'           => $history->pinjam
                            ,'ket'              => $ket
                            ,'unit_pinjam'      => $unitPinjam
                            ,'ukuran'           => $history->ukuran
                            ,'qty'              => $history->qty
                            ,'created_by'       => Auth::user()->name
                        ]);
                    }
                    else
                    {  
                        $this->response = linenStockUnit::where('jenis_sub_id', '=', $history->jenis_sub_id)
                                        ->where('unit_id', '=', $history->unit_asal_id)
                                        ->update([
                                            'qty'                       => ($cekstockasal->qty-$history->qty),
                                            'updated_by'                => Auth::user()->username,
                                        ]);
                        $this->response = linenStockUnit::where('jenis_sub_id', '=', $history->jenis_sub_id)
                                        ->where('unit_id', '=', $history->unit_tujuan_id)
                                        ->update([
                                            'qty'                       => ($cekstockunit->qty+$history->qty),
                                            'updated_by'                => Auth::user()->username,
                            ]);
                            
                    }       

            $this->message = "Data berhasil Divalidasi";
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

    public function kirimBalik(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'id' => 'required|string',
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
            $history=LinenHistory::where('id', '=', $request->id)->first();
        
            $tgl = \Carbon\Carbon::createFromFormat('d-m-Y', $request->tgl_serah)->format('Y-m-d');
                $this->response = LinenHistory::create([
                        'no_history'        => now()->format('Ymd-His')
                        ,'jenis_id'         => $history->jenis_id
                        ,'jenis_sub_id'     => $history->jenis_sub_id
                        ,'unit_tujuan_id'   => $history->unit_asal_id
                        ,'unit_asal_id'     => $history->unit_tujuan_id
                        ,'ukuran'           => $history->ukuran
                        ,'qty'              => $history->qty
                        ,'pic'              => Auth::user()->name
                        ,'tgl_serah'        => $tgl
                        ,'approval'         => 0
                        ,'pinjam'           => 0
                        ,'kembali'          => 1
                        ,'status'           => 2
                        ,'keterangan'       => $request->keterangan
                        ,'created_by'       =>  Auth::user()->name
                        ,'jenis_cuci'       => 'non-infeksius'
                        
                    ]);
                        
                        if($history->pinjam==0){
                            $unitPinjam=NULL;
                            $ket='-';
                        }
                        else{
                            $unitPinjam=$history->unit_tujuan_id;
                            $ket='Pinjam';
                        }
                        
                        $this->response = LinenHistory::where('id', '=', $request->id)->update([
                            'kembali'           =>  1
                        ]);


                        

            $this->message = "Data berhasil Dikirim";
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
    

  
}
