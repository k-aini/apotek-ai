<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\MenuJual;
use Exception;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class MenuJualController extends Controller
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
        return view('order.menujual.index', []);
    }

    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $setgroup = Auth::user();
        return view('order.menujual.form', [
            'url' => url('/inputmenujual/insertData'),
            'setgroup' => $setgroup->group_id
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = MenuJual::where('idjual', $request->id)->first();
        $setgroup = Auth::user();
        return view('order.menujual.form', [
            'url' => url('/inputmenujual/updateData'),
            'data' => $data,
            'setgroup' => $setgroup->group_id
        ]);
    }

    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'namamakanan'     => 'required',
                'hpp'             => 'required',
                'harga_jual'      => 'required',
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

            $gambar64 = '';

            if ($request->hasFile('gambar')) {
                if ($request->file('gambar')->isValid()) {
                    $image = $request->file('gambar');
                    $imageContent = file_get_contents($image->getRealPath());
                    $gambar64 = base64_encode($imageContent);
                }
            }
            
            $this->response = MenuJual::create([
                'kategori'          => $request->kategori,
                'kategorimakanan'   => $request->kategorimakanan,
                'satuan'            => $request->satuan,
                'status'            => $request->status,
                'namamakanan'       => $request->namamakanan,
                'hpp'               => $request->hpp,
                'harga_jual'        => $request->harga_jual,
                'gambar'            => $gambar64,

                'saved_by'        => Auth::user()->username,
                'last_saved'      => now(),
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
                'id'      => 'required|numeric',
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
            $gambar64 = '';

            if ($request->hasFile('gambar')) {
                if ($request->file('gambar')->isValid()) {
                    $image = $request->file('gambar');
                    $imageContent = file_get_contents($image->getRealPath());
                    $gambar64 = base64_encode($imageContent);
                }
                $this->response = MenuJual::where('idjual', '=', $request->id)->update([
                    'kategori'          => $request->kategori,
                    'kategorimakanan'   => $request->kategorimakanan,
                    'satuan'            => $request->satuan,
                    'status'            => $request->status,
                    'namamakanan'       => $request->namamakanan,
                    'hpp'               => $request->hpp,
                    'harga_jual'        => $request->harga_jual,
                    'gambar'            => $gambar64,
    
                    'saved_by'        => Auth::user()->username,
                    'last_saved'      => now(),
                ]);
            }
            else{
                $this->response = MenuJual::where('idjual', '=', $request->id)->update([
                    'kategori'          => $request->kategori,
                    'kategorimakanan'   => $request->kategorimakanan,
                    'satuan'            => $request->satuan,
                    'status'            => $request->status,
                    'namamakanan'       => $request->namamakanan,
                    'hpp'               => $request->hpp,
                    'harga_jual'        => $request->harga_jual,
    
                    'saved_by'        => Auth::user()->username,
                    'last_saved'      => now(),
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
            $this->response = MenuJual::where('idjual', '=', $request->id)->delete();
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
        $setgroup = Auth::user();
        if($setgroup->group_id == 5 || $setgroup->group_id == 13){ //GIZI
            $data = MenuJual::where('kategori', '=', 1);
        }
        else if($setgroup->unit_name == 'KS Mart'){ //KSMART
            $data = MenuJual::where('kategori', '=', 2);
        }
        else{
            $data = MenuJual::all();
        }
        return DataTables::of($data)
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data"' .
                    ' data-post-id="' . $data->idjual . '"' .
                    ' data-action-url="inputmenujual/formEdit"' .
                    ' data-bs-target="#form-modal">' .
                    'Edit' .
                    '</button>' .
                    '<button class="btn btn-danger btn-sm"' .
                    ' onclick="deleteData(\'' . $data->idjual . '\');">' .
                    'Hapus' .
                    '</button>' .
                    '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['btn'])
            ->make(true);
    }
}
