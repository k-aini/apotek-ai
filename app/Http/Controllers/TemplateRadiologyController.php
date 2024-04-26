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
        $parent = DB::connection('sqlsrv_bill')
            ->table('KLAS_PRODUK')
            ->select('FMKKLAS_ID','FMKKLASN', 'PARENT', 'FMPPOSFLAG', 'LEVEL', 'FMKJENISTARIP')
            ->where('PARENT', '=', 'IDK04')
            ->where('FMKJENISTARIP', '=', 'TA')
            ->get();

        foreach ($parent as $p) {
            $sub1q = DB::connection('sqlsrv_bill')
                ->table('KLAS_PRODUK')
                ->select('FMKKLAS_ID','FMKKLASN', 'PARENT', 'FMPPOSFLAG', 'LEVEL', 'FMKJENISTARIP')
                ->where('PARENT', '=', $p->FMKKLAS_ID)
                ->where('FMKJENISTARIP', '=', 'TA')
                ->get();

            $sub1 = [];

            foreach ($sub1q as $s1) {
                $sub2q = DB::connection('sqlsrv_bill')
                    ->table('KLAS_PRODUK')
                    ->select('FMKKLAS_ID','FMKKLASN', 'PARENT', 'FMPPOSFLAG', 'LEVEL', 'FMKJENISTARIP')
                    ->where('PARENT', '=', $s1->FMKKLAS_ID)
                    ->where('FMKJENISTARIP', '=', 'TA')
                    ->get();

                $sub2 = $sub2q->toArray();

                $s1->sub2 = $sub2;
                $sub1[] = $s1;
            }

            $p->sub1 = $sub1;
        }

        return view('k-dicom.templateradiology.form', [
            'url'    => url('/templateradiology/insertData'),
            'parent' => $parent,
            'editable' => 0,
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = TEMPLATE_RADIOLOGY::where('kdProduk', $request->id)->first();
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
        $data = TEMPLATE_RADIOLOGY::where('kdProduk', $request->id)->first();
        return view('k-dicom.templateradiology.form', [
            'url' => '',
            'data' => $data,
            'editable' => 3,
        ]);
    }

    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'kdProduk'     => 'required',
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
                'idTemp'        => md5($request->kdProduk),
                'kdProduk'      => $request->kdProduk,
                'kdKlass'       => $request->kdKlass,
                'nmProduk'      => $request->nmProduk,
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
            $detailtemplate = '<center>' .
                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                '<button class="btn btn-success btn-sm"' .
                ' data-bs-toggle="modal"' .
                ' data-title="Lihat Template"' .
                ' data-post-id="' .$data->kdProduk . '"' .
                ' data-action-url="templateradiology/formDetail"' .
                ' data-bs-target="#form-modal">' .
                'Lihat Template' .
                '</div>' .
                '</center>';
            return $detailtemplate;
        })
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data"' .
                    ' data-post-id="' . $data->kdProduk . '"' .
                    ' data-action-url="templateradiology/formEdit"' .
                    ' data-bs-target="#form-modal">' .
                    'Edit' .
                    '</button>' .
                    '<button class="btn btn-danger btn-sm"' .
                    ' onclick="deleteData(\'' . $data->kdProduk . '\');">' .
                    'Hapus' .
                    '</button>' .
                    '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['detailtemplate','btn'])
            ->make(true);
    }

    public function tableProduct(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        if(isset($request->idklas)){
            $data = DB::connection('sqlsrv_bill')
            ->table('PRODUK')
            ->select('FMPPRODUK_ID','FMPKLAS_ID', 'FMPPRODUKN', 'FMPJENISTARIP')
            ->where('FMPKLAS_ID', '=', $request->idklas)
            ->where('FMPJENISTARIP', '=', $request->jnstarip)
            ->get();
        }
        else{
            $data = DB::connection('sqlsrv_bill')
            ->table('PRODUK')
            ->select('FMPPRODUK_ID','FMPKLAS_ID', 'FMPPRODUKN', 'FMPJENISTARIP')
            ->where('FMPKLAS_ID', '=', 'ITKSH3SMG')
            ->where('FMPJENISTARIP', '=', 'ITKSH3SMG')
            ->get();
        }
        return DataTables::of($data)
            ->make(true);
    }
}
