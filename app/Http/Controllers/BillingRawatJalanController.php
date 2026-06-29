<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;
use App\Models\Customer;
use Carbon\Carbon;
use Exception;

class BillingRawatJalanController extends Controller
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
        return view('billing.rawat-jalan.index', []);
    }

    // -----------------------------------------------------------------------
    // FORM UBAH CUSTOMER
    // -----------------------------------------------------------------------
    public function formUbahCustomer(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $noTransaksi  = $request->no_transaksi;
        $kdCustomer   = $request->kd_customer;
        $customerName = $request->customer_name;

        $customers = Customer::where('AKTIF', 1)
            ->orderBy('NAME')
            ->get(['CUSID', 'NAME']);

        return view('billing.rawat-jalan.form-ubah-customer', [
            'no_transaksi'  => $noTransaksi,
            'kd_customer'   => $kdCustomer,
            'customer_name' => $customerName,
            'customers'     => $customers,
        ]);
    }

    // -----------------------------------------------------------------------
    // UPDATE CUSTOMER
    // -----------------------------------------------------------------------
    public function updateCustomer(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }

            $validator = Validator::make($request->all(), [
                'no_transaksi' => 'required|string',
                'kd_customer'  => 'nullable|string|max:20',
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

            // 1. Update KD_CUSTOMER di KUNJUNGANPASIEN
            $affected = DB::connection('sqlsrv_bill')
                ->table('KUNJUNGANPASIEN')
                ->where('KPNO_TRANSAKSI', $request->no_transaksi)
                ->update([
                    'KD_CUSTOMER' => $request->kd_customer ?: null,
                ]);

            // 2. Cek ketersediaan data di KARTUPIUTANG
            $kartuPiutang = DB::connection('sqlsrv_bill')
                ->table('KARTUPIUTANG')
                ->where('FKPBUKTI_ID', $request->no_transaksi)
                ->first();

            // 3. Jika data ada, lakukan Update FKPKD_CUSTOMER
            if ($kartuPiutang) {
                DB::connection('sqlsrv_bill')
                    ->table('KARTUPIUTANG')
                    ->where('FKPBUKTI_ID', $request->no_transaksi)
                    ->update([
                        'FKPKD_CUSTOMER' => $request->kd_customer ?: null,
                    ]);
            }

            $this->response = $affected;
            $this->message  = 'Customer berhasil diubah';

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
 
        $tanggal     = $request->filled('tanggal')
            ? Carbon::parse($request->tanggal)->format('Y-m-d')
            : Carbon::today()->format('Y-m-d');
        $tanggalFull = $tanggal . ' 00:00:00.000';
 
        $table = DB::connection('sqlsrv_bill')
            ->table('KUNJUNGANPASIEN as a')
            ->leftJoin('PASIEN as b',     'a.KPKD_PASIEN',  '=', 'b.KD_PASIEN')
            ->leftJoin('POLIKLINIK as c', 'a.KPKD_POLY',    '=', 'c.FMPKLINIK_ID')
            ->leftJoin('DOKTER as d',     'a.KPKD_DOKTER',  '=', 'd.FMDDOKTER_ID')
            ->leftJoin('CUSTOMER as e',   'a.KD_CUSTOMER',  '=', 'e.CUSID')
            ->select([
                'a.KPNO_TRANSAKSI',
                'a.KPKD_PASIEN',
                'b.NAMAPASIEN',
                'b.alamat',
                'a.KPTGL_PERIKSA',
                'a.KPKD_POLY',
                'c.FMPKLINIKN',
                'a.KPKD_DOKTER',
                'd.FMDDOKTERN',
                'a.KD_CUSTOMER',
                'e.NAME as customer_name',
            ])
            ->where('a.KPTGL_PERIKSA', $tanggalFull);
 
        if ($request->filled('search_value')) {
            $keyword = '%' . $request->search_value . '%';
            $table->where(function ($q) use ($keyword) {
                $q->where('a.KPNO_TRANSAKSI', 'like', $keyword)
                  ->orWhere('a.KPKD_PASIEN',  'like', $keyword)
                  ->orWhere('b.NAMAPASIEN',    'like', $keyword);
            });
        }
 
        return DataTables::of($table)
            ->addColumn('tgl_fmt', function ($row) {
                return $row->KPTGL_PERIKSA
                    ? Carbon::parse($row->KPTGL_PERIKSA)->format('d/m/Y')
                    : '-';
            })
            ->addColumn('customer_label', function ($row) {
                if ($row->KD_CUSTOMER) {
                    return '<span class="badge badge-info">' . $row->KD_CUSTOMER . '</span>'
                         . ' ' . ($row->customer_name ?? '');
                }
                return '<span class="text-muted">-</span>';
            })
            ->addColumn('btn', function ($row) {
                $customerName = addslashes($row->customer_name ?? '');
                $btn =
                    '<center>' .
                    '<div class="btn-group btn-group-sm" role="group">' .
 
                    '<button class="btn btn-warning btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Ubah Customer : ' . $row->KPNO_TRANSAKSI . '"' .
                    ' data-no-transaksi="' . $row->KPNO_TRANSAKSI . '"' .
                    ' data-kd-customer="' . ($row->KD_CUSTOMER ?? '') . '"' .
                    ' data-customer-name="' . $customerName . '"' .
                    ' data-action-url="billing-rawat-jalan/formUbahCustomer"' .
                    ' data-bs-target="#form-modal">' .
                    'Ubah Customer' .
                    '</button>' .
 
                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Ubah Tanggal : ' . $row->KPNO_TRANSAKSI . '"' .
                    ' data-no-transaksi="' . $row->KPNO_TRANSAKSI . '"' .
                    ' data-action-url="billing-rawat-jalan/formUbahTanggal"' .
                    ' data-bs-target="#form-modal">' .
                    'Ubah Tanggal' .
                    '</button>' .
 
                    // ---- TOMBOL HAPUS: sekarang buka modal, bukan langsung SweetAlert ----
                    '<button class="btn btn-danger btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Hapus Transaksi : ' . $row->KPNO_TRANSAKSI . '"' .
                    ' data-no-transaksi="' . $row->KPNO_TRANSAKSI . '"' .
                    ' data-nama-pasien="' .$row->NAMAPASIEN . '"' .
                    ' data-action-url="billing-rawat-jalan/formHapusTransaksi"' .
                    ' data-bs-target="#form-modal">' .
                    'Hapus' .
                    '</button>' .
 
                    '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['customer_label', 'btn'])
            ->make(true);
    }

    // -----------------------------------------------------------------------
    // FORM HAPUS TRANSAKSI
    // -----------------------------------------------------------------------
    public function formHapusTransaksi(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
 
        $noTransaksi = $request->no_transaksi;
        $namaPasien  = $request->nama_pasien;
 
        // Ambil data KUNJUNGANPASIEN untuk preview
        $kunjungan = DB::connection('sqlsrv_bill')
            ->table('KUNJUNGANPASIEN')
            ->where('KPNO_TRANSAKSI', $noTransaksi)
            ->select('KPNO_TRANSAKSI', 'KPKD_PASIEN', 'KPTGL_PERIKSA')
            ->first();
 
        // Cek apakah TRANSAKSIPASIEN ada
        $hasTransaksi = DB::connection('sqlsrv_bill')
            ->table('TRANSAKSIPASIEN')
            ->where('FTNO_TRANSAKSI', $noTransaksi)
            ->exists();
 
        // Default nilai dari Auth
        $authUser = Auth::user();
        $userName = $authUser->name ?? $authUser->username ?? $authUser->email ?? '';
 
        return view('billing.rawat-jalan.form-hapus-transaksi', [
            'no_transaksi'  => $noTransaksi,
            'nama_pasien'   => $namaPasien,
            'kunjungan'     => $kunjungan,
            'has_transaksi' => $hasTransaksi,
            'default_user'  => $userName,
        ]);
    }


    // -----------------------------------------------------------------------
    // DELETE TRANSAKSI  (dengan backup ke DOC tables)
    // -----------------------------------------------------------------------
    public function deleteData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
 
            $validator = Validator::make($request->all(), [
                'no_transaksi' => 'required|string',
                'user_del'     => 'required|string|max:100',
                'nama'         => 'required|string|max:100',
                'unit'         => 'required|string|max:100',
                'keterangan'   => 'required|string|max:255',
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
 
            $noTransaksi = $request->no_transaksi;
            $jamDel      = Carbon::now()->format('Y-m-d H:i:s.000');
            $userDel     = $request->user_del;
            $nama        = $request->nama;
            $unit        = $request->unit;
            $keterangan  = $request->keterangan;
 
            // ------------------------------------------------------------------
            // Ambil data asli sebelum dihapus
            // ------------------------------------------------------------------
            $dataKunjungan = DB::connection('sqlsrv_bill')
                ->table('KUNJUNGANPASIEN')
                ->where('KPNO_TRANSAKSI', $noTransaksi)
                ->first();
 
            if (!$dataKunjungan) {
                $this->res_code = 201;
                $this->message  = 'Data transaksi tidak ditemukan: ' . $noTransaksi;
                return response()->json([
                    'metadata' => [
                        'message' => $this->message,
                        'code'    => $this->res_code,
                    ],
                    'response' => $this->response,
                ], 200);
            }
 
            $dataTransaksi = DB::connection('sqlsrv_bill')
                ->table('TRANSAKSIPASIEN')
                ->where('FTNO_TRANSAKSI', $noTransaksi)
                ->first();
 
            // ------------------------------------------------------------------
            // Mulai transaksi gabungan (backup DOC + delete source)
            // ------------------------------------------------------------------
            DB::connection('sqlsrv_bill')->beginTransaction();
            DB::connection('sqlsrv_doc_bill')->beginTransaction();
 
            // 1. INSERT backup KUNJUNGANPASIEN → KUNJUNGANPASIEN_DOC
            $kunjunganArr = (array) $dataKunjungan;
            $kunjunganArr['JAM_DEL']    = $jamDel;
            $kunjunganArr['USER_DEL']   = $userDel;
            $kunjunganArr['NAMA']        = $nama;
            $kunjunganArr['UNIT']        = $unit;
            $kunjunganArr['KETERANGAN']  = $keterangan;
 
            DB::connection('sqlsrv_doc_bill')
                ->table('KUNJUNGANPASIEN_DOC')
                ->insert($kunjunganArr);
 
            // 2. INSERT backup TRANSAKSIPASIEN → TRANSAKSIPASIEN_DOC (jika ada)
            if ($dataTransaksi) {
                $transaksiArr = (array) $dataTransaksi;
                $transaksiArr['JAM_DEL']   = $jamDel;
                $transaksiArr['USER_DEL']  = $userDel;
                $transaksiArr['NAMA']       = $nama;
                $transaksiArr['UNIT']       = $unit;
                $transaksiArr['KETERANGAN'] = $keterangan;
 
                DB::connection('sqlsrv_doc_bill')
                    ->table('TRANSAKSIPASIEN_DOC')
                    ->insert($transaksiArr);
            }
 
            // 3. DELETE dari sumber (KSHSEMARANG)
            DB::connection('sqlsrv_bill')
                ->table('KUNJUNGANPASIEN')
                ->where('KPNO_TRANSAKSI', $noTransaksi)
                ->delete();
 
            DB::connection('sqlsrv_bill')
                ->table('TRANSAKSIPASIEN')
                ->where('FTNO_TRANSAKSI', $noTransaksi)
                ->delete();
 
            // 4. Commit keduanya
            DB::connection('sqlsrv_doc_bill')->commit();
            DB::connection('sqlsrv_bill')->commit();
 
            $this->message  = 'Transaksi berhasil dihapus dan diarsipkan';
            $this->response = $noTransaksi;
 
        } catch (Exception $e) {
            // Rollback keduanya jika ada error
            try { DB::connection('sqlsrv_bill')->rollBack(); } catch (Exception $ex) {}
            try { DB::connection('sqlsrv_doc_bill')->rollBack(); } catch (Exception $ex) {}
 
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
    // DELETE TRANSAKSI
    // -----------------------------------------------------------------------
    public function deleteData_OLD(Request $request)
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
 
            $noTransaksi = $request->id;
 
            DB::connection('sqlsrv_bill')->beginTransaction();
 
            // Hapus KUNJUNGANPASIEN (wajib ada)
            DB::connection('sqlsrv_bill')
                ->table('KUNJUNGANPASIEN')
                ->where('KPNO_TRANSAKSI', $noTransaksi)
                ->delete();
 
            // Hapus TRANSAKSIPASIEN (boleh tidak ada, tidak error)
            DB::connection('sqlsrv_bill')
                ->table('TRANSAKSIPASIEN')
                ->where('FTNO_TRANSAKSI', $noTransaksi)
                ->delete();
 
            DB::connection('sqlsrv_bill')->commit();
 
            $this->message  = 'Transaksi berhasil dihapus';
            $this->response = $noTransaksi;
 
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
    // FORM UBAH TANGGAL
    // -----------------------------------------------------------------------
    public function formUbahTanggal(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
 
        $noTransaksi = $request->no_transaksi;
 
        // Ambil data dari KUNJUNGANPASIEN
        $kunjungan = DB::connection('sqlsrv_bill')
            ->table('KUNJUNGANPASIEN')
            ->where('KPNO_TRANSAKSI', $noTransaksi)
            ->select('KPTGL_PERIKSA', 'KPJAM_MASUK')
            ->first();
 
        // Ambil data dari TRANSAKSIPASIEN (boleh tidak ada)
        $transaksi = DB::connection('sqlsrv_bill')
            ->table('TRANSAKSIPASIEN')
            ->where('FTNO_TRANSAKSI', $noTransaksi)
            ->select('FTTGL_TRANSAKSI', 'USERRS', 'UPDATERS')
            ->first();
 
        return view('billing.rawat-jalan.form-ubah-tanggal', [
            'no_transaksi' => $noTransaksi,
            'kunjungan'    => $kunjungan,
            'transaksi'    => $transaksi,
        ]);
    }


    // -----------------------------------------------------------------------
    // UPDATE TANGGAL
    // -----------------------------------------------------------------------
    public function updateTanggal(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
 
            $validator = Validator::make($request->all(), [
                'no_transaksi'  => 'required|string',
                'tgl_periksa'   => 'required|date',
                'jam_masuk'     => 'required|date_format:H:i',
                'tgl_transaksi' => 'nullable|date',
                'userrs'        => 'nullable|string|max:50',
                'updaters'      => 'nullable|string|max:50',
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
 
            $noTransaksi = $request->no_transaksi;
 
            // Format datetime untuk SQL Server
            $tglPeriksa   = Carbon::parse($request->tgl_periksa)->format('Y-m-d') . ' 00:00:00.000';
            $jamMasuk     = Carbon::parse('1900-01-01' . ' ' . $request->jam_masuk)->format('Y-m-d H:i:s.000');
            $tglTransaksi = $request->filled('tgl_transaksi')
                ? Carbon::parse($request->tgl_transaksi)->format('Y-m-d') . ' 00:00:00.000'
                : null;
 
            DB::connection('sqlsrv_bill')->beginTransaction();
 
            // Update KUNJUNGANPASIEN
            DB::connection('sqlsrv_bill')
                ->table('KUNJUNGANPASIEN')
                ->where('KPNO_TRANSAKSI', $noTransaksi)
                ->update([
                    'KPTGL_PERIKSA' => $tglPeriksa,
                    'KPJAM_MASUK'   => $jamMasuk,
                ]);
 
            // Update TRANSAKSIPASIEN hanya jika barisnya ada
            $existsTransaksi = DB::connection('sqlsrv_bill')
                ->table('TRANSAKSIPASIEN')
                ->where('FTNO_TRANSAKSI', $noTransaksi)
                ->exists();
 
            if ($existsTransaksi) {
                $updateData = [];
                if ($tglTransaksi) {
                    $updateData['FTTGL_TRANSAKSI'] = $tglTransaksi;
                }
                if ($request->filled('userrs')) {
                    $updateData['USERRS'] = $request->userrs;
                }
                if ($request->filled('updaters')) {
                    $updateData['UPDATERS'] = $request->updaters;
                }
                if (!empty($updateData)) {
                    DB::connection('sqlsrv_bill')
                        ->table('TRANSAKSIPASIEN')
                        ->where('FTNO_TRANSAKSI', $noTransaksi)
                        ->update($updateData);
                }
            }
 
            DB::connection('sqlsrv_bill')->commit();
 
            $this->message  = 'Tanggal berhasil diubah';
            $this->response = $noTransaksi;
 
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

    public function tes()
    {
        $noTransaksi = 'BRJ-TG260529-026';
 
        // Ambil data dari KUNJUNGANPASIEN
        $kunjungan = DB::connection('sqlsrv_doc_bill')
            ->table('KUNJUNGANPASIEN_DOC')
            ->where('KPNO_TRANSAKSI', $noTransaksi)
            ->select('*')
            ->first();

      print_r($kunjungan);
 
    }



}