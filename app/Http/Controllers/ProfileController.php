<?php

namespace App\Http\Controllers;

use App\Models\Groups;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

use App\Models\User;
use Exception;

class ProfileController extends Controller
{
    //
    protected $message = 'Data berhasil di proses';
    protected $code = 200;
    protected $response = array();
    protected $data = array();

    public function index()
    {
        return view('rbac.user.profile', [
                    'image'         => Auth::user()->profile_photo_path,
                    'kode'          => Auth::user()->id,
                    'pegawai'       => Pegawai::firstWhere('id', Auth::user()->pegawai_id),
                    'url'           => url('/profile/update_pegawai'),
                    'urlPassword'   => url('/profile/update_Password'),
                ]);
    }
    

    public function update_pegawai(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'id'                 => 'required',
                //'id_mitra '          => 'required'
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

            $this->response = Pegawai::where('id', '=', $request->id_mitra)->update([
                'nama'      => $request->nama_mitra,
                'jenis_kelamin'     =>$request->jenis_kelamin,
                'tgl_lahir'         =>$request->tgl_lahir,
                'tempat_lahir'      =>$request->tempat_lahir,

            ]);

            $this->uploadImage($request->id, $request);
  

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

    public function update_Password(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'password'                 => 'required',
                'password2'                 => 'required|min:6',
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
 //dd(Auth::user()->password,$request->id);
                if (!Hash::check($request->password, Auth::user()->password)) {
                    return response()->json([
                        'metadata' => [
                            'message' => 'Password lama salah',
                            'code' => 202,
                        ],
                        'response' => null,
                    ], 202);
                }
        
            
                $this->response = User::where('id', '=', $request->id)->update([
                    'password' => Hash::make($request->password2),
                ]);
  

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

     protected function uploadImage($id, $request)
    {
        if ($request->hasFile('foto')) {
            if ($request->file('foto')->isValid()) {
                $image = NULL;
                if ($request->file('foto')->isValid()) {
                    $file       = $request->file('foto');
                    $filename   = 'profile-'. $id .'.'. $file->getClientOriginalExtension();
                    $image      = $filename;
                    $path       = public_path('storage/user'); 
                    $file->move($path, $filename);
                }

                User::where('id', '=', $id)->update([
                    'profile_photo_path'      =>$image,
                ]);
            }
        }
    }
    
}
