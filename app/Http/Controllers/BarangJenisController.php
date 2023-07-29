<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\BarangJenis;
use App\Models\BarangGolongan;
use Exception;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Storage;

class BarangJenisController extends Controller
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
        return view('master.barang-jenis.index', []);
    }

    public function formAdd(Request $request)
    {
        
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('master.barang-jenis.form', [
            'url' => url('/barang-jenis/insertData'),
            'editdata' => 0,
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = BarangJenis::where('id', $request->id)->first();
        return view('master.barang-jenis.form', [
            'url' => url('/barang-jenis/updateData'),
            'data' => $data,
            'editdata' => 1,
        ]);
    }

    public function insertData(Request $request)
    {
        
        try {
            
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'nama_jenis_barang'     => 'required',
                'user_input' => Auth::user()->name,
                'image'       =>'image|file|max:1024',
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
               //if($request->file('image')){
                //$validator['image']=$request->file('image')->store('post_image');
               //}
            $getkategori = BarangGolongan::where('gol_id', '=', $request->golongan)->first();
            $this->response = BarangJenis::create([
                'nama'          => $request->nama_jenis_barang,
                'user_input'    =>auth::user()->name,
                'kat_id'        =>$getkategori->kat_id,
                'gol_id'        =>$request->golongan,
                'created_unit'  =>auth::user()->unit,
 
            ]);
            //dd($this->response->id);
			// Insert / Upload image
 			$this->uploadImage($this->response->id, $request);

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
                'id_jenis_barang'      => 'required|numeric',
                'nama_jenis_barang'    => 'required',
                //'kat_id'                =>'required',
                //'gol_id'                =>'golongan',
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

            $getkategori = BarangGolongan::where('gol_id', '=', $request->golongan)->first();
            $this->response = BarangJenis::where('id', '=', $request->id_jenis_barang)->update([
                'nama'    => $request->nama_jenis_barang,
                'user_edit' =>auth::user()->name,
                // 'kat_id'    =>$request->kategori,
                'kat_id'        =>$getkategori->kat_id,
                'gol_id'    =>$request->golongan,
            ]);

			// Insert / Upload image
            $this->uploadImage( $request->id_jenis_barang, $request);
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
            $this->response = BarangJenis::where('id', '=', $request->id)->delete();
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

        
        $data = BarangJenis::select([
            '*',
        ]);
                $user    = Auth::user();
                if( $user->group_id == 3 ||  $user->group_id == 4) 
                 {
                   $data->whereRaw(" created_unit  ='".Auth::user()->unit."'");
                }
                else {
                    
                }
                

        return DataTables::of($data)
        
        ->addColumn('image', function ($data) {
           // $url= asset('storage/'.$data->image);
           $url = !empty($data->image) ? asset("storage/image/$data->image") : asset("storage/image/image-14.png") ;
           $image = '<img src="'.$url.'" border="0" width="40" class="img-rounded" align="center" />';
            return $image;
        })

       

            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="barang-jenis/formEdit"' .
                    ' data-bs-target="#form-modal">' .
                    'Edit' .
                    '</button>' .
                    '<button class="btn btn-danger btn-sm"' .
                    ' onclick="deleteData(\'' . $data->id . '\');">' .
                    'Hapus' .
                    '</button>' .
                    '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['image','btn'])
            ->make(true);
            
    }

    protected function uploadImage($id, $request)
    {
        if ($request->hasFile('image')) {
            if ($request->file('image')->isValid()) {

                // $avatar = storage_path('image');
                // if (!File::exists($avatar)) File::makeDirectory($avatar, 0777, true);

                // $file = $request->file('image');
                // $image = 'image-' . $id . '.' . $file->getClientOriginalExtension();

                // array_map('unlink', glob($avatar . "/image-$id*"));

                // // $file->move($avatar, $image);
                // $file->storeAs('public/image', $image);

                // BarangJenis::where('id', '=', $id)->update([
                //     //'image' => $avatar . "/" . $image,
                //     'image' =>  $image,
                // ]);

                $image = NULL;
                if ($request->file('image')->isValid()) {
                    $file       = $request->file('image');
                    $filename   = 'image-'. $id .'.'. $file->getClientOriginalExtension();
                    $image      = $filename;
                    $path       = public_path('storage/image'); 
                    $file->move($path, $filename);
                }

                BarangJenis::where('id', '=', $id)->update([
                    //'image' => $avatar . "/" . $image,
                    'image' =>  $image,
                ]);
            }
        }
    }

}
