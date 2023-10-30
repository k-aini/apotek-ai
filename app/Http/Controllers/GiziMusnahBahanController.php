<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\GiziStock;
use App\Models\GiziBahanMusnah;
use App\Models\GiziBeritaMusnah;
use App\Models\BarangSatuan;
use App\Models\GiziBahanInput;
use App\Models\Manager;
use Carbon\Carbon;
use App\Models\Groups;
use Exception;
use PHPUnit\Framework\Constraint\IsNull;
use Session;
use Yajra\DataTables\DataTables;
use Mpdf\Mpdf; 

class GiziMusnahBahanController extends Controller
{
    //
    protected $message = 'Data berhasil di proses';
    protected $code = 200;
    protected $response = array();
    protected $pembayaran;

    public function __construct()
    {
        $this->middleware('auth');
        $this->pembayaran = [
            'Jatuh Tempo',
            'Cash',
        ];
    }

    public function index()
    {
        $user = Auth::user();
        $group = Groups::where('id', $user->group_id)->first();
        if($group->id == 13 || $group->id == 1 || $group->id == 8 ){ 
            $validasi = 1;
        }
        else{
            $validasi = 0;
        }
        

        return view('gizi.musnah-gizi-bahan.index', [
            'validasi'              => $validasi,
            'pembayaran'            => $this->pembayaran,
            'satuan'                => BarangSatuan::all(),
            'url'                  => url('/gizi-musnah/insertData'),

        ]);
    }

    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data = GiziBeritaMusnah::where('id', $request->id)->first();
        return view('gizi.musnah-gizi-bahan.form', [
            'url' => url('/gizi-musnah/insertData'),
            'data' => $data,
            'id' => $request->id,
        ]);
        // return view('gizi.musnah-gizi-bahan.form', [
        //     'url'                   => url('/gizi-musnah/insertData'),
        //     'no_trans'           => CodeGenerator::generateKodeGiziMusnah()
        // ]);
    }

    public function formAddNota(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('gizi.musnah-gizi-bahan.formNota', [
            'manager'               =>Manager::where('manager', 'Penunjang Medik')
                                                ->where('is_active', 1)
                                                ->first(),
            'url'                   => url('/gizi-musnah/insertDataNota')
        ]);
    }


    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = GiziBahanMusnah::where('id', $request->id)->first();
        return view('gizi.musnah-gizi-bahan.form', [
            'url' => url('/gizi-musnah/updateData'),
            'data' => $data,
        ]);
    }


    public function formDetail(Request $request) 
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = GiziBeritaMusnah::where('id', $request->id)->first();
        return view('gizi.musnah-gizi-bahan.detail', [
            'data' => $data,
            'id' => $request->id,
        ]);
    }

    
    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'NmBahan'                    => 'required',
                'qty'                        => 'required',
                'satuan'                     => 'required',
                'totalHrg'                   => 'required',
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
           
           
                $tgl_keluar1 = $request->tgl_keluar;
                $parts = explode('-', $tgl_keluar1);
                $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
                $tgl = date_create_from_format('Y-m-d', $formattedTgl);
               

            $cek  =GiziStock::where('gizibahan_sub_id', '=', $request->gizibahan_sub_id)->first();
            $cekInput  =GiziBahanInput::where('id', '=', $request->input_id)->first();
                    //dd($request->input_id,$cekInput->qty_sisa,$request->qty);
                $this->response = GiziBahanMusnah::create([
                    'no_trans'                  => $request->id,
                    'no_berita'                 => $request->no_berita,              
                    'no_trans_in'               => $request->input_id,
                    'gizibahan_sub_id'          => $request->gizibahan_sub_id,               
                    'gizibahan_id'              => $request->gizibahan_id,
                    'nama'                      => $request->nama,
                    'qty'                       => $request->qty,
                    'satuan'                    => $request->satuan,
                    'total_harga'               => $request->totalHrg,
                    'tgl_musnah'                => $tgl,
                    'keterangan'                => $request->keterangan,
                    'created_by'                => Auth::user()->username,
                ]);   
                    
                            $stocksisa = ($cek->stock - $request->qty);
                            $stockkeluar=($cek->stock_rusak + $request->qty);
                            $qty_sisa=($cekInput->qty_sisa - $request->qty );
                            
                        
                        $this->response = GiziStock::where('gizibahan_sub_id', '=', $request->gizibahan_sub_id)->update([
                            'stock'                    => $stocksisa,
                            'stock_rusak'              => $stockkeluar,
                            'updated_by'               => Auth::user()->username,
                        ]);
                        $this->response = GiziBahanInput::where('id', '=', $request->input_id)->update([
                            'qty_sisa'                 => $qty_sisa,
                            'updated_by'               => Auth::user()->username,
                        ]);
                    
                $this->message = "Data berhasil disimpan";
            

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->code = 201;
        }


        return response()->json([
            'metadata' => array(
                'message' => $this->message,
            'code' => $this->code,
            ),
            'response' => $this->response,
        ], 200);
    }

    public function insertDataNota(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'no_berita'                     => 'required',
                'koor_dapur'                    => 'required',
                'pj_unit'                       => 'required',
                'manager_pen'                   => 'required',
                'tgl_berita'                    => 'required',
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
           
           
                $tgl_keluar1 = $request->tgl_berita;
                $parts = explode('-', $tgl_keluar1);
                $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
                $tgl = date_create_from_format('Y-m-d', $formattedTgl);
               

                $this->response = GiziBeritaMusnah::create([
                    'no_berita'                 => $request->no_berita,                
                    'koor_dapur'                => $request->koor_dapur,
                    'manager_pen'               => $request->manager_pen,
                    'pj_unit'                   => $request->pj_unit,
                    'tgl_berita'                => $tgl,
                    'validasi_by'               => Auth::user()->username,
                    'keterangan'                => $request->keterangan,
                    'validasi'                  => 0,
                    'created_by'                => Auth::user()->username,
                ]);   
                    
                          
                    
                $this->message = "Data berhasil disimpan";
            

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->code = 201;
        }


        return response()->json([
            'metadata' => array(
                'message' => $this->message,
            'code' => $this->code,
            ),
            'response' => $this->response,
        ], 200);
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
           
       
            
            $cek = GiziStock::where('gizibahan_sub_id', '=', $request->id2) 
                            ->first();
            $cekIn = GiziBahanInput::where('id', '=', $request->input_id) 
                            ->first();
                            
            $stokIn=($cekIn->qty_sisa + $request->qty);
            $stock = ($cek->stock + $request->qty);
            
          
            

                    $this->response = GiziStock::where('gizibahan_sub_id', '=', $request->id2)->update([
                        'stock'              => $stock,
                        'stock_rusak'        =>($cek->stock_rusak - $request->qty),
                        'updated_by'         => Auth::user()->username,
                    ]);

                    $this->response = GiziBahanInput::where('id', '=', $request->input_id)->update([
                        'qty_sisa'           => $stokIn,
                        'updated_by'         => Auth::user()->username,
                    ]);

           
          
            $this->response = GiziBahanMusnah::where('id', '=', $request->id)->delete();
            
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


           
            $this->response = GiziBeritaMusnah::where('id', '=', $request->id)->update([
                'validasi' => 1,
                'tgl_validasi'=>date('Y-m-d'),
                'validasi_by'   =>Auth::user()->username,
                'updated_by'  => Auth::user()->username,
            ]);

            $this->response = GiziBahanMusnah::where('no_trans', '=', $request->id)->update([
                'validasi' => 1,
                'tgl_validasi'=>date('Y-m-d'),
                'validasi_by'   =>Auth::user()->username,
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

        $data = GiziBeritaMusnah::selectRaw('*, no_berita as noberita ');
                            //->where ('validasi',0) ;
              
        return DataTables::of($data) 

        ->addColumn('status', function ($data) {
            if($data->validasi == 0){
                $status = '<center>' .
                            '<td>Belum di validasi K.Unit</td>'. 
                         '</center>';
            }
            else if($data->validasi == 1){
                $status = '<center>' .
                            '<td>Sudah Validasi</td>'.
                        '</center>';
            }
            return $status;
            
        })


            ->addColumn('btn', function ($data) {
                $user = Auth::user();
                $group = Groups::where('id', $user->group_id)->first();
                $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' ;
                       
                                if($data->validasi == 1)
                            {
                                $btn.= 
                                '<button class="btn btn-info active">' .
                                    '<a href="' . url('gizi-musnah/cetakBerita/' . $data->id) . '" target="_blank">' .
                                    '<i class="icofont icofont-print"></i> Cetak' .
                                    '</a>' .
                                '</button>';
                                
                            }
                            else{
                                
                            $btn.= '<button class="btn btn-info btn-sm"' .
                                        ' data-bs-toggle="modal"' .
                                        ' data-title="Edit Data"' .
                                        ' data-post-id="' . $data->id . '"' .
                                        ' data-action-url="gizi-musnah/formAdd"' .
                                        ' data-bs-target="#form-modal">' .
                                        '<i class="icofont icofont-ui-edit"></i> Edit' .
                                        '</button>' ;
                                        // '<button class="btn btn-danger btn-sm"' .
                                        //     ' onclick="deleteDataBerita(\'' . $data->id . '\');">' .
                                        //     '<i class="icofont icofont-bin"></i> Hapus' .
                                        //     '</button>' ;
                                    if ($group->id == 13 || $group->id == 1 || $group->id == 8) {
                                        $btn .= '<button class="btn btn-success btn-sm"' .
                                            ' onclick="validasiData(\'' . $data->id . '\');">' .
                                            '<i class="icofont icofont-check"></i> Validasi' .
                                            '</button>';
                                    } else {
                                                $btn.='';
                                            }
                                            
                            }
                            $btn.= 
                            '<button class="btn btn-info btn-sm"' .
                                        ' data-bs-toggle="modal"' .
                                        ' data-title="Detail Data"' .
                                        ' data-post-id="' . $data->id . '"' .
                                        ' data-action-url="gizi-musnah/formDetail"' .
                                        ' data-bs-target="#form-modal">' .
                                        '<i class="icofont icofont-eye-alt"></i> Detail' .
                                        '</button>' .
                            
                            // '<button class="btn btn-secondary btn-sm"' .
                            // ' data-bs-toggle="modal"' .
                            // ' data-title="Detail Data"' .
                            // ' data-post-id="' . $data->id . '"' .
                            // ' data-action-url="gizi-musnah/formDetail"' .
                            // ' data-bs-target="#form-modal">' .
                            // '<i class="icofont icofont-eye-alt"></i> Detail' .
                            // '</button>' .
                         '</div>' .
                        '</center>';
                    
                return $btn;
            })
            ->rawColumns(['image','status','btn'])

            ->make(true);
    }

    public function tableDetail(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $table = GiziBahanMusnah::where('no_trans', $request->id)
                                ->select(['*']);


        return DataTables::of($table)
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-danger btn-sm btn-delete-detail">' .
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

        $data = GiziBeritaMusnah::where('validasi', '=', 0)
                ->with(['jenis', 'stok'])
                ->get();

        return DataTables::of($data)
            ->addColumn('checkbox', function ($data) {
                $checkbox = '<center>' .
                                '<a onclick="validasiData(\'' . $data->id . '\',\''.$data->gizibahan_sub_id.'\')" class="btn btn-sm btn-success" title="Klik untuk Validasi" <center><i class="icofont icofont-verification-check"></i></center></a>'.

                            '</center>';
                return $checkbox;
            })
            ->rawColumns(['checkbox'])
            ->make(true);
    }

    public function tableListBahanGizi(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $currentMonth = Carbon::now()->month;
        $data = GiziBahanMusnah::where('validasi', '=', 1)
                ->whereMonth('tgl_keluar', '=', $currentMonth)
                ->with(['jenis', 'stok'])
                ->get();



        return DataTables::of($data)
            ->make(true);
    }

    public function deleteSub(Request $request)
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
           
      
            
            $cek = GiziStock::where('gizibahan_sub_id', '=', $request->gizibahan_sub_id) 
                            ->first();
            $cekIn = GiziBahanInput::where('id', '=', $request->no_trans_in) 
                            ->first();
                            
            $stokIn=($cekIn->qty_sisa + $request->qty);
            $stock = ($cek->stock + $request->qty);
          
         

                    $this->response = GiziStock::where('gizibahan_sub_id', '=', $request->gizibahan_sub_id)->update([
                        'stock'              => $stock,
                        'stock_rusak'        =>($cek->stock_rusak - $request->qty),
                        'updated_by'         => Auth::user()->username,
                    ]);

                    $this->response = GiziBahanInput::where('id', '=', $request->no_trans_in)->update([
                        'qty_sisa'           => $stokIn,
                        'updated_by'         => Auth::user()->username,
                    ]);

           
          
            $this->response = GiziBahanMusnah::where('id', '=', $request->id)->delete();
            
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


    public function cetakBerita($id)
    {

        $data = DB::table('GiziBeritaMusnah')
        // ->join('GiziBahanMusnah', 'GiziBeritaMusnah.no_berita', '=', 'GiziBahanMusnah.no_berita')
        ->select('*'
        )
        ->where('id', $id)
        // ->first();
         ->get();

         $tabel = DB::table('GiziBahanMusnah')
        ->select('*')
        ->where('no_trans', $id)
         ->get();

      

        $title = 'Cetak Berita Pemusnahan';
        $mpdf = new Mpdf([
            'tempDir' =>  storage_path('framework'),
            'default_font' => 'Arial',
        ]);

        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="preview.pdf"');

        $mpdf->setTitle($title);
        $margin_left = 5;
        $margin_right = 5;
        $margin_top = 25;
        $margin_bottom = 5;
        $paper_type = 'A4';

        $mpdf->AddPage('P', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', '', $paper_type);
        $mpdf->Image(public_path('storage/image/kop_atas.jpg'), 10, 0, 200, 25);
        $mpdf->WriteHTML(view('gizi.musnah-gizi-bahan.cetak-berita', [
            'data'          => $data,
            'tabel'         =>$tabel,
           
        ]));
        $mpdf->Image(public_path('storage/image/kop_bawah.jpg'), 5, 270, 200, 15);


        $mpdf->Output();
    }


}
