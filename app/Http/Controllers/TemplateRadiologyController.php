<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\TEMPLATE_RADIOLOGY;
use Exception;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class TemplateRadiologyController extends Controller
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
        return view('k-dicom.templateradiology.index', []);
    }

    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('k-dicom.templateradiology.form', [
            'url'    => url('/templateradiology/insertData'),
            'editable' => 1,
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = TEMPLATE_RADIOLOGY::where('idTemp', $request->id)->first();
        return view('k-dicom.templateradiology.form', [
            'url' => url('/templateradiology/updateData'),
            'data' => $data,
            'editable' => 1,
        ]);
    }

    public function formDetail(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = TEMPLATE_RADIOLOGY::where('idTemp', $request->id)->first();
        return view('k-dicom.templateradiology.form', [
            'url' => '',
            'data' => $data,
            'editable' => 0,
        ]);
    }

    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'nmTemplate'   => 'required',
                'template'     => 'required',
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

            $this->response = TEMPLATE_RADIOLOGY::create([
                'idTemp'        => md5($request->nmTemplate),
                'nmTemplate'    => $request->nmTemplate,
                'template'      => $request->template,
                'created_by'    => auth::user()->username,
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
                'id'                  => 'required',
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

            $this->response = TEMPLATE_RADIOLOGY::where('idTemp', '=', $request->id)->update([
                'nmTemplate'    => $request->nmTemplate,
                'template'      => $request->template,
                'updated_by'    => auth::user()->username,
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
            $this->response = TEMPLATE_RADIOLOGY::where('idTemp', '=', $request->id)->delete();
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
        $data = TEMPLATE_RADIOLOGY::all();
        return DataTables::of($data)
        ->addColumn('detailtemplate', function ($data) {
            $dataId = htmlspecialchars($data->idTemp, ENT_QUOTES, 'UTF-8');
            $detailtemplate = '<center>' .
                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                '<button class="btn btn-success btn-sm"' .
                ' data-bs-toggle="modal"' .
                ' data-title="Lihat Template"' .
                " data-post-id='{$dataId}' ".
                ' data-action-url="templateradiology/formDetail"' .
                ' data-bs-target="#form-modal">' .
                'Lihat Template' .
                '</div>' .
                '</center>';
            return $detailtemplate;
        })
            ->addColumn('btn', function ($data) {
                $dataId = htmlspecialchars($data->idTemp, ENT_QUOTES, 'UTF-8');
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data"' .
                    " data-post-id='{$dataId}' " .
                    ' data-action-url="templateradiology/formEdit"' .
                    ' data-bs-target="#form-modal">' .
                    'Edit' .
                    '</button>' .
                    '<button class="btn btn-danger btn-sm"' .
                    ' onclick="deleteData(\'' . $dataId . '\');">' .
                    'Hapus' .
                    '</button>' .
                    '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['detailtemplate','btn'])
            ->make(true);
    }
}
