<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\HiasanPemberian;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;

class HiasanPemberianController extends Controller
{
    protected $message = 'Data berhasil di proses';
    protected $code    = 200;
    protected $response = [];

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('logistik.hiasan.index', [
            'url_store' => url('hiasan-pemberian/store'),
        ]);
    }

    public function tableMain(Request $request)
    {
        if (!$request->ajax()) return redirect('');

        $data = HiasanPemberian::with('user')
            ->orderBy('tgl_pemberian', 'DESC')
            ->get();

        return DataTables::of($data)
            ->addColumn('tgl_fmt', fn($r) => Carbon::parse($r->tgl_pemberian)->format('d-m-Y H:i'))
            ->addColumn('perawat', fn($r) => $r->user ? $r->user->name : '-')
            ->addColumn('btn', function ($r) {
                return '<center>
                    <button onclick="hapusData(' . $r->id . ')" class="btn btn-danger btn-sm" title="Hapus">
                        <i class="fa fa-trash"></i>
                    </button>
                </center>';
            })
            ->rawColumns(['btn'])
            ->make(true);
    }

    public function store(Request $request)
    {
        try {
            HiasanPemberian::create([
                'no_transaksi' => $request->no_transaksi,
                'kd_pasien'    => $request->kd_pasien,
                'nama_pasien'  => $request->nama_pasien,
                'kd_kamar'     => $request->kd_kamar,
                'nama_kamar'   => $request->nama_kamar,
                'penjamin'     => $request->penjamin,
                'barang_id'    => $request->barang_id,
                'barang_kode'  => $request->barang_kode,
                'barang_nama'  => $request->barang_nama,
                'tgl_pemberian'=> Carbon::parse($request->tgl_pemberian)->format('Y-m-d H:i:s'),
                'user_id'      => Auth::id(),
                'keterangan'   => $request->keterangan,
            ]);

            $this->response = ['message' => $this->message, 'code' => $this->code];
        } catch (\Exception $e) {
            $this->response = ['message' => $e->getMessage(), 'code' => 500];
        }

        return response()->json($this->response);
    }

    public function delete(Request $request)
    {
        try {
            HiasanPemberian::findOrFail($request->id)->delete();
            $this->response = ['message' => 'Data berhasil dihapus', 'code' => $this->code];
        } catch (\Exception $e) {
            $this->response = ['message' => $e->getMessage(), 'code' => 500];
        }
        return response()->json($this->response);
    }

    public function previewTracking(Request $request)
    {
        $tgl_mulai   = Carbon::parse($request->tgl_mulai_hiasan)->startOfDay();
        $tgl_selesai = Carbon::parse($request->tgl_selesai_hiasan)->endOfDay();

        $data = HiasanPemberian::with('user')
            ->whereBetween('tgl_pemberian', [$tgl_mulai, $tgl_selesai])
            ->orderBy('tgl_pemberian', 'ASC')
            ->get();

        return view('laporan.rptlogistik.preview-hiasan', [
            'request' => $request,
            'data'    => $data,
        ]);
    }
}
