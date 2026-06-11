<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Customer;
use App\Models\KelompokCustomer;
use Yajra\DataTables\DataTables;
use Exception;
use Illuminate\Validation\Rule;

class BillingCustomerController extends Controller
{
    protected $message  = 'Data berhasil di proses';
    protected $res_code = 200;
    protected $response = array();
    protected $aktif;

    public function __construct()
    {
        $this->middleware('auth');
        $this->aktif = [
            1 => 'Aktif',
            0 => 'Tidak Aktif',
        ];
    }

    // -----------------------------------------------------------------------
    // INDEX
    // -----------------------------------------------------------------------
    public function index()
    {
        return view('billing.customer.index', []);
    }

    // -----------------------------------------------------------------------
    // FORM ADD
    // -----------------------------------------------------------------------
    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('billing.customer.form', [
            'url'      => url('/billing-customer/insertData'),
            'aktif'    => $this->aktif,
            'kelompok' => KelompokCustomer::where('FMKAKTIF', 1)->orderBy('FMKCUSTN')->get(),
        ]);
    }

    // -----------------------------------------------------------------------
    // FORM EDIT
    // -----------------------------------------------------------------------
    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = Customer::with('kelompok')->where('CUSID', $request->id)->first();
        return view('billing.customer.form', [
            'url'      => url('/billing-customer/updateData'),
            'aktif'    => $this->aktif,
            'kelompok' => KelompokCustomer::where('FMKAKTIF', 1)->orderBy('FMKCUSTN')->get(),
            'data'     => $data,
        ]);
    }

    // -----------------------------------------------------------------------
    // TABLE MAIN (DataTables)
    // -----------------------------------------------------------------------
    public function tableMain(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $table = Customer::leftJoin('KELOMPOKCUSTOMER', 'CUSTOMER.KELOMPOK_ID', '=', 'KELOMPOKCUSTOMER.FMKCUST_ID')
            ->select([
                'CUSTOMER.CUSID',
                'CUSTOMER.NAME',
                'CUSTOMER.ADDRESS1',
                'CUSTOMER.TELP',
                'CUSTOMER.CONTACT',
                'KELOMPOKCUSTOMER.FMKCUSTN as KELOMPOK_NAMA',
                'CUSTOMER.LIMIT',
                'CUSTOMER.AKTIF',
            ]);

        return DataTables::of($table)
            ->addColumn('aktif_label', function ($data) {
                $color = $data->AKTIF == 1 ? 'success' : 'secondary';
                $label = $data->AKTIF == 1 ? 'Aktif' : 'Tidak Aktif';
                return '<span class="badge badge-' . $color . '">' . $label . '</span>';
            })
            ->addColumn('limit_fmt', function ($data) {
                return number_format($data->LIMIT, 0, ',', '.');
            })
            ->addColumn('btn', function ($data) {
                $btn =
                    '<center>' .
                    '<div class="btn-group btn-group-sm" role="group">' .

                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Customer : ' . $data->NAME . '"' .
                    ' data-post-id="' . $data->CUSID . '"' .
                    ' data-action-url="billing-customer/formEdit"' .
                    ' data-bs-target="#form-modal">' .
                    'Edit' .
                    '</button>' .

                    '<button class="btn btn-danger btn-sm"' .
                    ' onclick="deleteData(\'' . $data->CUSID . '\');">' .
                    'Hapus' .
                    '</button>' .

                    '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['aktif_label', 'btn'])
            ->make(true);
    }

    // -----------------------------------------------------------------------
    // INSERT
    // -----------------------------------------------------------------------
    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }

            $validator = Validator::make($request->all(), [
                'CUSID'       => 'required|string|max:20',
                'NAME'        => 'required|string|max:100',
                'ADDRESS1'    => 'nullable|string|max:200',
                'ADDRESS2'    => 'nullable|string|max:200',
                'POSTC'       => 'nullable|string|max:10',
                'TELP'        => 'nullable|string|max:30',
                'FAX'         => 'nullable|string|max:30',
                'CONTACT'     => 'nullable|string|max:100',
                'KELOMPOK_ID' => 'nullable|string|max:20',
                'NPWP'        => 'nullable|string|max:30',
                'DISCREWARD'  => 'nullable|numeric|min:0|max:100',
                'LIMIT'       => 'nullable|numeric|min:0',
                'AKTIF'       => 'required|in:0,1',
            ]);

            if ($validator->fails()) {
                $this->res_code = 201;
                return response()->json([
                    'metadata' => [
                        'message' => errorValidasi($validator->errors()),
                        'code'    => $this->res_code,
                    ],
                    'response' => json_decode($validator->errors(), true),
                ], 200);
            }

            // Cek duplikat CUSID manual (karena beda koneksi)
            $exist = Customer::where('CUSID', strtoupper(trim($request->CUSID)))->first();
            if ($exist) {
                $this->res_code = 201;
                return response()->json([
                    'metadata' => [
                        'message' => 'ID Customer sudah digunakan, gunakan ID lain.',
                        'code'    => $this->res_code,
                    ],
                    'response' => [],
                ], 200);
            }

            DB::connection('sqlsrv_bill')->beginTransaction();

            $this->response = Customer::create([
                'CUSID'         => strtoupper(trim($request->CUSID)),
                'NAME'          => $request->NAME,
                'ADDRESS1'      => $request->ADDRESS1,
                'ADDRESS2'      => $request->ADDRESS2,
                'POSTC'         => $request->POSTC,
                'TELP'          => $request->TELP,
                'FAX'           => $request->FAX,
                'CONTACT'       => $request->CONTACT,
                'KELOMPOK_ID'   => $request->KELOMPOK_ID,
                'NPWP'          => $request->NPWP,
                'DISCREWARD'    => $request->DISCREWARD ?? 0,
                'LIMIT'         => $request->LIMIT ?? 0,
                'BRANCH'        => $request->BRANCH ?? null,
                'USER'          => Auth::user()->name,
                'UPDATE'        => now(),
                'TGLREGRISTASI' => now()->toDateString(),
                'AKTIF'         => (int) $request->AKTIF,
            ]);

            $this->message = 'Data berhasil disimpan';
            DB::connection('sqlsrv_bill')->commit();

        } catch (Exception $e) {
            DB::connection('sqlsrv_bill')->rollBack();
            $this->message  = errorMessage($e->getMessage());
            $this->res_code = 201;
        }

        return response()->json([
            'metadata' => [
                'message' => $this->message,
                'code'    => $this->res_code,
            ],
            'response' => $this->response,
        ], 200);
    }

    // -----------------------------------------------------------------------
    // UPDATE
    // -----------------------------------------------------------------------
    public function updateData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }

            $validator = Validator::make($request->all(), [
                'CUSID'       => 'required|string|max:20',
                'NAME'        => 'required|string|max:100',
                'ADDRESS1'    => 'nullable|string|max:200',
                'ADDRESS2'    => 'nullable|string|max:200',
                'POSTC'       => 'nullable|string|max:10',
                'TELP'        => 'nullable|string|max:30',
                'FAX'         => 'nullable|string|max:30',
                'CONTACT'     => 'nullable|string|max:100',
                'KELOMPOK_ID' => 'nullable|string|max:20',
                'NPWP'        => 'nullable|string|max:30',
                'DISCREWARD'  => 'nullable|numeric|min:0|max:100',
                'LIMIT'       => 'nullable|numeric|min:0',
                'AKTIF'       => 'required|in:0,1',
            ]);

            if ($validator->fails()) {
                $this->res_code = 201;
                return response()->json([
                    'metadata' => [
                        'message' => errorValidasi($validator->errors()),
                        'code'    => $this->res_code,
                    ],
                    'response' => json_decode($validator->errors(), true),
                ], 200);
            }

            DB::connection('sqlsrv_bill')->beginTransaction();

            $this->response = Customer::where('CUSID', $request->CUSID)->update([
                'NAME'        => $request->NAME,
                'ADDRESS1'    => $request->ADDRESS1,
                'ADDRESS2'    => $request->ADDRESS2,
                'POSTC'       => $request->POSTC,
                'TELP'        => $request->TELP,
                'FAX'         => $request->FAX,
                'CONTACT'     => $request->CONTACT,
                'KELOMPOK_ID' => $request->KELOMPOK_ID,
                'NPWP'        => $request->NPWP,
                'DISCREWARD'  => $request->DISCREWARD ?? 0,
                'LIMIT'       => $request->LIMIT ?? 0,
                'USER'        => Auth::user()->name,
                'UPDATE'      => now(),
                'AKTIF'       => (int) $request->AKTIF,
            ]);

            $this->message = 'Data berhasil diupdate';
            DB::connection('sqlsrv_bill')->commit();

        } catch (Exception $e) {
            DB::connection('sqlsrv_bill')->rollBack();
            $this->message  = errorMessage($e->getMessage());
            $this->res_code = 201;
        }

        return response()->json([
            'metadata' => [
                'message' => $this->message,
                'code'    => $this->res_code,
            ],
            'response' => $this->response,
        ], 200);
    }

    // -----------------------------------------------------------------------
    // DELETE
    // -----------------------------------------------------------------------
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
                $this->res_code = 201;
                return response()->json([
                    'metadata' => [
                        'message' => errorValidasi($validator->errors()),
                        'code'    => $this->res_code,
                    ],
                    'response' => json_decode($validator->errors(), true),
                ], 200);
            }

            DB::connection('sqlsrv_bill')->beginTransaction();
            $this->response = Customer::where('CUSID', $request->id)->delete();
            $this->message  = 'Data berhasil dihapus';
            DB::connection('sqlsrv_bill')->commit();

        } catch (Exception $e) {
            DB::connection('sqlsrv_bill')->rollBack();
            $this->message  = errorMessage($e->getMessage());
            $this->res_code = 201;
        }

        return response()->json([
            'metadata' => [
                'message' => $this->message,
                'code'    => $this->res_code,
            ],
            'response' => $this->response,
        ], 200);
    }
}