<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\SosialSerah;
use App\Models\Sosial;
use App\Models\SosialBentuk;
use App\Models\SosialSaldo;
use App\Models\SosialDetailSaldo;
use App\Models\BarangSatuan;
use Yajra\DataTables\DataTables;
use Exception;
use Illuminate\Validation\Rule;

class SosialSerahController extends Controller
{
    //
    protected $message = 'Data berhasil di proses';
    protected $res_code = 200;
    protected $response = array();
    protected $stat;

    public function __construct()
    {
        $this->middleware('auth');
        $this->stat = [
            'Aktif',
            'Tidak',
        ];
    }

    public function index()
    {
        return view('sosial.sosial-serah.index', []);
    }

    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $sosialIds = DB::table('vwSosialJumlah')
                ->where('aktif', 0)
                ->get()
                ->toArray();
        return view('sosial.sosial-serah.form', [
            'url' => url('/sosial-serah/insertData'),
            'sosial_bentuk'     => SosialBentuk::all(),
            'sosial_id'         => $sosialIds,
            'kas'               => SosialSaldo::pluck('saldo')->first(),
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = SosialSerah::where('id', $request->id)->first();
        $sosialIds = DB::table('vwSosialJumlah')
                ->where('aktif', 0)
                ->get()
                ->toArray();
        return view('sosial.sosial-detail.form', [
            'url'           => url('/sosial-serah/updateData'),
            'sosial_bentuk'     => SosialBentuk::all(),
            'sosial_id'         => $sosialIds,
            'kas'               => SosialSaldo::pluck('saldo')->first(),
            'stat'          => $this->stat,
            'data'          => $data,
        ]);
    }

    public function formGambar(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = SosialSerah::where('kd_trans', $request->id)->first();
        
    
        return view('sosial.sosial-detail.formGambar', [
            
            'data' => $data,
        ]);
    }

    public function insertData(Request $request)
{
    try {
        if (!$request->ajax()) {
            return redirect('');
        }

        $validator = Validator::make($request->all(), [
            'sumber_dana'       => 'required',
            'penyerahan_by'     => 'required',
            'penerima'          => 'required',
            'sosial_bentuk_id'  => 'required',
            'jumlah_serah'      => 'required|numeric', // Pastikan jumlah_serah adalah angka
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toJson();
            $this->res_code = 201;
            return response()->json([
                'metadata' => [
                    'message' => errorValidasi($validator->errors()),
                    'code' => $this->res_code,
                ],
                'response' => $errors,
            ], 200);
        }

        DB::beginTransaction();

        if ($request->sumber_dana == 'KAS') {
            $sosial_id = 0;
            $sosial_nama = 'Kas';
        } else {
            $sosial_id = $request->sosial_id;
            $sosial_nama = $request->sosial_nama;
        }


        $tglPenyerahan1 = $request->tanggal;

            $parts = explode('-', $tglPenyerahan1);
            $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
            $tglPenyerahan = date_create_from_format('Y-m-d', $formattedTgl);

        
        $sosialSerah = SosialSerah::create([
            'kd_trans'          => now()->format('Ymd-His'),
            'sosial_id'         => $sosial_id,
            'sosial_nama'       => $sosial_nama,
            'jumlah'            => $request->jumlah_serah,
            'penyerahan_by'     => $request->penyerahan_by,
            'penyerahan_at'     => $tglPenyerahan,
            'penerima'          => $request->penerima,
            'bentuk_id'         => $request->sosial_bentuk_id,
            'pic'               => Auth::user()->name,
            'keterangan'        => $request->keterangan,
            'created_by'        => Auth::user()->name,
            'updated_by'        => Auth::user()->name,
        ]);

        $this->uploadImage($sosialSerah->kd_trans, $request);

        $saldo = SosialSaldo::first();
        $saldo->saldo -= $request->jumlah_serah;
        $saldo->save(); 

        SosialDetailSaldo::create([
            'pendapatan'    => 0,
            'pengeluaran'   => $request->jumlah_serah,
            'ket'           => $request->keterangan,
            'aktif'         => 1,
            'created_by'    => Auth::user()->name,
            'updated_by'    => Auth::user()->name,
            'tanggal'       => $tglPenyerahan,
        ]);

        $this->message = "Data berhasil disimpan";
        DB::commit();
    } catch (Exception $e) {
        DB::rollBack();
        $this->message = errorMessage($e->getMessage());
        $this->res_code = 201;
    }

    return response()->json([
        'metadata' => [
            'message' => $this->message,
            'code' => $this->res_code,
        ],
        'response' => $this->response,
    ], 200);
}


    public function updateData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'nama' => ['required', 'string', 'max:255', Rule::unique('gizimenu')->ignore($request->id)],
            ]);

            if ($validator->fails()) {
                $errors = json_decode($validator->errors(), true);
                $this->res_code = 201;
                return response()->json([
                    'metadata' => array(
                        'message' => errorValidasi($validator->errors()),
                        'code' => $this->res_code,
                    ),
                    'response' => $errors,
                ], 200);
            }
            DB::beginTransaction();
            $harga_jual = floatval(str_replace(',', '', $request->harga_jual));
            $hpp = floatval(str_replace(',', '', $request->hpp));
            $this->response = SosialSerah::where('id', '=', $request->id)->update([
                'nama'              => $request->nama,
                'satuan'            => $request->satuan,
                'stat'              => $request->stat,
                'hpp'               => $hpp,
                'margin'            => ($harga_jual - $hpp),
                'harga_jual'        => $harga_jual ,
            ]);

            $this->message = "Data berhasil diupdate";
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->res_code = 201;
            
        }


        return response()->json([
            'metadata' => array(
                'message' => $this->message,
                'code' => $this->res_code,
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
                'id' => 'required|string',
            ]);

            if ($validator->fails()) {
                $errors = json_decode($validator->errors(), true);
                $this->res_code = 201;
                return response()->json([
                    'metadata' => array(
                        'message' => errorValidasi($validator->errors()),
                        'code' => $this->res_code,
                    ),
                    'response' => $errors,
                ], 200);
            }
            DB::beginTransaction();
            $this->response = SosialSerah::where('id', '=', $request->id)->delete();
            $this->message = "Data berhasil dihapus";
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->res_code = 201;
            
        }


        return response()->json([
            'metadata' => array(
                'message' => $this->message,
                'code' => $this->res_code,
            ),
            'response' => $this->response,
        ], 200);
    }

    public function tableMain(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user    = Auth::user();
        $table = SosialSerah::with(['sosial','bentuk']);
               
        return DataTables::of($table)

        ->addColumn('image', function ($data) {
            $url = !empty($data->image) ? asset("storage/sosial/$data->image") : asset("storage/image/image-14.png");
            $image = '<a href="#" data-bs-toggle="modal" data-title="view Nota" data-post-id="' . $data->kd_trans . '" data-action-url="sosial-serah/formGambar" data-bs-target="#form-modal">';
            $image .= '<img src="' . $url . '" border="0" width="40" class="img-rounded" align="center" />';
            $image .= '</a>';
            return $image;
        })

        ->addColumn('btn', function ($data) 
        {
            $cek=SosialSerah::with(['sosial','bentuk']);
            if (Auth::user()->unit==1||$cek->created_by==Auth::user()->name){
            
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data : ' . $data->sosial_nama . '"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="sosial-serah/formEdit"' .
                    ' data-bs-target="#form-modal">' .
                    'Edit' .
                    '</button>' .
                    '</div>' .
                    '</center>';
            }
            else{
                $btn='';
            }
                return $btn;
        })
            ->rawColumns(['btn','image'])
            ->make(true);
    }

    protected function uploadImage($id, $request)
    {
        if ($request->hasFile('image')) {
            if ($request->file('image')->isValid()) {
                $image = NULL;
                if ($request->file('image')->isValid()) {
                    $file       = $request->file('image');
                    $filename   = 'sosial-'. $id .'.'. $file->getClientOriginalExtension();
                    $image      = $filename;
                    $path       = public_path('storage/sosial'); 
                    $file->move($path, $filename);
                }

                SosialSerah::where('kd_trans', '=', $id)->update([
                    'image' =>  $image,
                ]);
            }
        }
    }


}
