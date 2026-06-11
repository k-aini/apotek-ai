<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;
use Exception;

class BillingOkController extends Controller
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
        return view('billing.ok.index', []);
    }

    // -----------------------------------------------------------------------
    // TABLE MAIN (DataTables)
    // -----------------------------------------------------------------------
    public function tableMain(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $table = DB::connection('sqlsrv_bill')
            ->table('TRANSAKSIPASIEN as a')
            ->leftJoin('PASIEN as b',     'a.FTKD_PASIEN',  '=', 'b.KD_PASIEN')
            ->leftJoin('CUSTOMER as c',   'a.FTKD_CUSTOMER','=', 'c.CUSID')
            ->select([
                'a.FTNO_TRANSAKSI',
                'a.FTKD_PASIEN',
                'b.NAMAPASIEN',
                'b.alamat',
                'a.FTTGL_TRANSAKSI',
                'a.FTKD_CUSTOMER',
                'c.NAME as customer_name',
                'a.FTKD_POLI',
                'a.FKUNCI',
                'a.FTTOTAL',
                'a.FTDISCOUNT',
                'a.FTPAYMENT',
            ])
            ->whereRaw("a.FTNO_TRANSAKSI like '%bok%'")
            ->where('a.FKUNCI', 1);

        if ($request->filled('search_value')) {
            $keyword = '%' . $request->search_value . '%';
            $table->where(function ($q) use ($keyword) {
                $q->where('a.FTNO_TRANSAKSI', 'like', $keyword)
                  ->orWhere('a.FTKD_PASIEN',  'like', $keyword)
                  ->orWhere('b.NAMAPASIEN',    'like', $keyword);
            });
        }

        if ($request->filled('tgl_mulai') && $request->filled('tgl_selesai')) {
            $tglMulai   = Carbon::parse($request->tgl_mulai)->format('Y-m-d') . ' 00:00:00.000';
            $tglSelesai = Carbon::parse($request->tgl_selesai)->format('Y-m-d') . ' 23:59:59.000';
            $table->whereBetween('a.FTTGL_TRANSAKSI', [$tglMulai, $tglSelesai]);
        }

        return DataTables::of($table)
            ->addColumn('tgl_fmt', function ($row) {
                return $row->FTTGL_TRANSAKSI
                    ? Carbon::parse($row->FTTGL_TRANSAKSI)->format('d/m/Y')
                    : '-';
            })
            ->addColumn('customer_label', function ($row) {
                if ($row->FTKD_CUSTOMER) {
                    return '<span class="badge badge-info">' . $row->FTKD_CUSTOMER . '</span>'
                         . ' ' . ($row->customer_name ?? '');
                }
                return '<span class="text-muted">-</span>';
            })
            ->addColumn('total_fmt', function ($row) {
                return number_format($row->FTTOTAL ?? 0, 0, ',', '.');
            })
            ->addColumn('btn', function ($row) {
                $btn =
                    '<center>' .
                    '<div class="btn-group btn-group-sm" role="group">' .

                    '<button class="btn btn-danger btn-sm btn-batal-transfer"' .
                    ' data-no-transaksi="' . $row->FTNO_TRANSAKSI . '"' .
                    ' data-nama-pasien="' . addslashes($row->NAMAPASIEN ?? '') . '">' .
                    '<i class="fa fa-undo"></i> Batal Transfer' .
                    '</button>' .

                    '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['customer_label', 'btn'])
            ->make(true);
    }

    // -----------------------------------------------------------------------
    // BATAL TRANSFER
    // Urutan:
    // 1. DELETE TRANSAKSIPASIENINAPD where FDTNO_FAKTUR = noTransaksi
    // 2. DELETE TRANSAKSIBAYARD where ftbno_transaksi = noTransaksi
    // 3. DELETE TRANSAKSIPASIEND where fdtno_transaksi = noTransaksi and FDTKD_PRODUK = 'ADL006'
    // 4. UPDATE TRANSAKSIPASIEN set FKUNCI=0 where FTNO_TRANSAKSI = noTransaksi
    // -----------------------------------------------------------------------
    public function batalTransfer(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }

            $validator = Validator::make($request->all(), [
                'no_transaksi' => 'required|string',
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

            // Cek apakah data ada dan memang masih FKUNCI=1
            $exists = DB::connection('sqlsrv_bill')
                ->table('TRANSAKSIPASIEN')
                ->where('FTNO_TRANSAKSI', $noTransaksi)
                ->where('FKUNCI', 1)
                ->whereRaw("FTNO_TRANSAKSI like '%bok%'")
                ->exists();

            if (!$exists) {
                $this->res_code = 201;
                $this->message  = 'Data tidak ditemukan atau sudah dibatalkan: ' . $noTransaksi;
                return response()->json([
                    'metadata' => [
                        'message' => $this->message,
                        'code'    => $this->res_code,
                    ],
                    'response' => $this->response,
                ], 200);
            }

            DB::connection('sqlsrv_bill')->beginTransaction();

            // 1. DELETE dari TRANSAKSIPASIENINAPD
            DB::connection('sqlsrv_bill')
                ->table('TRANSAKSIPASIENINAPD')
                ->where('FDTNO_FAKTUR', $noTransaksi)
                ->delete();

            // 2. DELETE dari TRANSAKSIBAYARD
            DB::connection('sqlsrv_bill')
                ->table('TRANSAKSIBAYARD')
                ->where('ftbno_transaksi', $noTransaksi)
                ->delete();

            // 3. DELETE dari TRANSAKSIPASIEND (hanya produk ADL006)
            DB::connection('sqlsrv_bill')
                ->table('TRANSAKSIPASIEND')
                ->where('fdtno_transaksi', $noTransaksi)
                ->where('FDTKD_PRODUK', 'ADL006')
                ->delete();

            // 4. UPDATE FKUNCI = 0
            DB::connection('sqlsrv_bill')
                ->table('TRANSAKSIPASIEN')
                ->where('FTNO_TRANSAKSI', $noTransaksi)
                ->update(['FKUNCI' => 0]);

            DB::connection('sqlsrv_bill')->commit();

            $this->message  = 'Batal Transfer berhasil: ' . $noTransaksi;
            $this->response = $noTransaksi;

        } catch (Exception $e) {
            try { DB::connection('sqlsrv_bill')->rollBack(); } catch (Exception $ex) {}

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
