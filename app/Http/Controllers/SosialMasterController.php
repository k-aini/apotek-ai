<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Sosial;
use App\Models\BarangGolongan;
use Exception;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Storage;

class SosialMasterController extends Controller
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
        return view('master.sosial.index', []);
    }

    public function formAdd(Request $request)
    {
        
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('master.sosial.form', [
            'url'       => url('/masterSosial/insertData'),
            'pic'         =>Auth::user()->name,
            'editdata'  => 0,
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = Sosial::where('id', $request->id)->first();
        return view('master.sosial.form', [
            'url' => url('/masterSosial/updateData'),
            'data' => $data,
            'editdata' => 1,
        ]);
    }

    public function formGambar(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = Sosial::where('id', $request->id)->first();
        
    
        return view('master.sosial.formGambar', [
            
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
                'nama'          => 'required',
                'pic'           => 'required',
                'image'         =>'image|file|max:1024', 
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
            $getkategori = BarangGolongan::where('id', '=', $request->golongan)->first();
            $this->response = Sosial::create([
                'nama'          => $request->nama
                ,'aktif'        =>1
                ,'pic'          => $request->pic
                ,'created_by'   =>auth::user()->name
                ,'updated_by'   =>auth::user()->name
 
            ]);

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
                'nama'          => 'required',
                'pic'           => 'required',
                'image'         =>'image|file|max:1024',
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

            $this->response = Sosial::where('id', '=', $request->id)->update([
                'nama'          => $request->nama
                ,'aktif'        =>1
                ,'pic'          => $request->pic
                ,'updated_by'   =>auth::user()->name
            ]);

			// Insert / Upload image
            $this->uploadImage( $request->id, $request);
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

    public function nonaktifData(Request $request)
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
            $this->response = Sosial::where('id', '=', $request->id)->update([
                 'aktif'        =>0
                ,'updated_by'   =>auth::user()->name
            ]);

            $this->message = "Data berhasil dinonaktifkan";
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

    public function aktifkanData(Request $request)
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
            $this->response = Sosial::where('id', '=', $request->id)->update([
                 'aktif'        =>1
                ,'updated_by'   =>auth::user()->name
            ]);

            $this->message = "Data berhasil Diaktifkan";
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

        
        $data = Sosial::select([
            '*',
        ]);
                $user    = Auth::user();
                if( $user->unit == 1 ) 
                 {
                   
                }
                else {
                    $data->whereRaw("pic='".$user->name."'");
                }
                

        return DataTables::of($data)
        
           
            ->addColumn('image', function ($data) {
                $url = !empty($data->image) ? asset("storage/masterSosial/$data->image") : asset("storage/image/image-14.png");
                $image = '<a href="#" data-bs-toggle="modal" data-title="View Gambar" data-post-id="' . $data->id . '" data-action-url="masterSosial/formGambar" data-bs-target="#form-modal">';
                $image .= '<img src="' . $url . '" border="0" width="40" class="img-rounded" align="center" />';
                $image .= '</a>';
                return $image;
            })
            ->addColumn('status', function ($data) {
                if($data->aktif==1){
                    $status='Aktif';
                }
                else if ($data->aktif==2){
                    $status='Proses penyerahan';
                }
                else{
                    $status='Non Aktif';
                }
                return $status;
            })

            

            ->addColumn('btn', function ($data) {
                if($data->aktif==1){
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="masterSosial/formEdit"' .
                    ' data-bs-target="#form-modal">' .
                    'Edit' .
                    '</button>' .
                    '<button class="btn btn-danger btn-sm"' .
                    ' onclick="nonaktifData(\'' . $data->id . '\');">' .
                    'Non Aktifkan' .
                    '</button>' .
                    '</div>' .
                    '</center>';
                }
                else if ($data->aktif==2){
                    $btn='Proses penyerahan';
                }
                else{
                    if( Auth::user()->unit == 1 ){
                        $btn='<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-info btn-sm"' .
                    ' onclick="aktifkanData(\'' . $data->id . '\');">' .
                    'Aktifkan' .
                    '</button>' .
                    '</div>' .
                    '</center>';
                    }
                    
                }
                return $btn;
            })
            ->rawColumns(['image','btn','status'])
            ->make(true);
            
    }

    protected function uploadImage($id, $request)
    {
        if ($request->hasFile('image')) {
            if ($request->file('image')->isValid()) {
                $image = NULL;
                if ($request->file('image')->isValid()) {
                    $file       = $request->file('image');
                    $filename   = 'image-'. $id .'.'. $file->getClientOriginalExtension();
                    $image      = $filename;
                    $path       = public_path('storage/masterSosial'); 
                    $file->move($path, $filename);
                }

                Sosial::where('id', '=', $id)->update([
                    'image' =>  $image,
                ]);
            }
        }
    }

}
