<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;
use App\Models\Customer;
use Carbon\Carbon;
use Exception;

class BillingFarmasiController extends Controller
{
    protected $message  = 'Data berhasil di proses';
    protected $res_code = 200;
    protected $response = array();

    public function __construct()
    {
        $this->middleware('auth');
    }

    // -----------------------------------------------------------------------
    // INDEX
    // -----------------------------------------------------------------------
    public function index()
    {
        return view('billing.farmasi.index', []);
    }

    // -----------------------------------------------------------------------
    // FORM UBAH KELOMPOK PASIEN
    // -----------------------------------------------------------------------
    public function formUbahKelompokPasien(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $buktiId       = $request->bukti_id;
        $kdJenisCust   = $request->kd_jenis_cust;
        $namaJenisCust = $request->nama_jenis_cust;

        $customers = Customer::where('AKTIF', 1)
            ->orderBy('NAME')
            ->get(['CUSID', 'NAME']);

        return view('billing.farmasi.form-ubah-kelompok-pasien', [
            'bukti_id'       => $buktiId,
            'kd_jenis_cust'  => $kdJenisCust,
            'nama_jenis_cust'=> $namaJenisCust,
            'customers'      => $customers,
        ]);
    }

    // -----------------------------------------------------------------------
    // UPDATE KELOMPOK PASIEN
    // -----------------------------------------------------------------------
    public function updateKelompokPasien(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }

            $validator = Validator::make($request->all(), [
                'bukti_id'      => 'required|string',
                'kd_jenis_cust' => 'nullable|string|max:20',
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

            // Ambil NAME dari Customer berdasarkan CUSID yang dipilih
            $customerName = null;
            if ($request->filled('kd_jenis_cust')) {
                $customer = Customer::where('CUSID', $request->kd_jenis_cust)
                    ->where('AKTIF', 1)
                    ->first(['NAME']);
                $customerName = $customer->NAME ?? null;
            }

            $affected = DB::connection('sqlsrv_bill')
                ->table('FJINKOTA')
                ->where('FHFJBUKTI_ID', $request->bukti_id)
                ->update([
                    'FHFJJENISCUST_ID' => $request->kd_jenis_cust ?: null,
                    'FHFJJENISCUSTN'   => $customerName,
                ]);

            $this->response = $affected;
            $this->message  = 'Kelompok pasien berhasil diubah';

        } catch (Exception $e) {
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
    // TABLE MAIN (DataTables)
    // -----------------------------------------------------------------------
    public function tableMain(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $tanggal = $request->filled('tanggal')
            ? Carbon::parse($request->tanggal)->format('Y-m-d')
            : Carbon::today()->format('Y-m-d');

        $table = DB::connection('sqlsrv_bill')
            ->table('FJINKOTA')
            ->select([
                'FHFJBUKTI_ID',
                'FHFJNO_TRANSAKSI',
                'FHFJDATE',
                'FHFJJENISCUST_ID',
                'FHFJJENISCUSTN',
                'FHFJPOLY_ID',
                'FHFJPOLYN',
                'FHFJDOKTER_ID',
                'FHFJDOKTERN',
                'FHFJCUST_ID',
                'FHFJCUSTN',
                'FHFJADDR1',
            ])
            ->whereDate('FHFJDATE', $tanggal);

        if ($request->filled('search_value')) {
            $keyword = '%' . $request->search_value . '%';
            $table->where(function ($q) use ($keyword) {
                $q->where('FHFJBUKTI_ID',      'like', $keyword)
                  ->orWhere('FHFJNO_TRANSAKSI', 'like', $keyword)
                  ->orWhere('FHFJJENISCUST_ID', 'like', $keyword)
                  ->orWhere('FHFJJENISCUSTN',   'like', $keyword);
            });
        }

        return DataTables::of($table)
            ->addColumn('tgl_fmt', function ($row) {
                return $row->FHFJDATE
                    ? Carbon::parse($row->FHFJDATE)->format('d/m/Y')
                    : '-';
            })
            ->addColumn('kelompok_label', function ($row) {
                if ($row->FHFJJENISCUST_ID) {
                    return '<span class="badge badge-secondary">' . $row->FHFJJENISCUST_ID . '</span>'
                         . ' ' . ($row->FHFJJENISCUSTN ?? '');
                }
                return '<span class="text-muted">-</span>';
            })
            ->addColumn('customer_label', function ($row) {
                if ($row->FHFJCUST_ID) {
                    return '<span class="badge badge-info">' . $row->FHFJCUST_ID . '</span>'
                         . ' ' . ($row->FHFJCUSTN ?? '');
                }
                return '<span class="text-muted">-</span>';
            })
            ->addColumn('btn', function ($row) {
                $namaJenisCust = addslashes($row->FHFJJENISCUSTN ?? '');

                $btn =
                    '<center>' .
                    '<div class="btn-group btn-group-sm" role="group">' .

                    '<button class="btn btn-warning btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Ubah Kelompok Pasien : ' . $row->FHFJBUKTI_ID . '"' .
                    ' data-bukti-id="' . $row->FHFJBUKTI_ID . '"' .
                    ' data-kd-jenis-cust="' . ($row->FHFJJENISCUST_ID ?? '') . '"' .
                    ' data-nama-jenis-cust="' . $namaJenisCust . '"' .
                    ' data-action-url="billing-farmasi/formUbahKelompokPasien"' .
                    ' data-bs-target="#form-modal">' .
                    'Ubah Kelompok' .
                    '</button>' .

                    '</div>' .
                    '</center>';

                return $btn;
            })
            ->rawColumns(['kelompok_label', 'customer_label', 'btn'])
            ->make(true);
    }
}