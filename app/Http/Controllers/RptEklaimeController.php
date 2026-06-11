<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Mpdf\Mpdf;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;

class RptEklaimeController extends Controller
{
    
    
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index(){
        return view('laporan.eklaim.index', []);
    }

    public function getData(Request $request)
    {
        // Konversi format tanggal
        $tgl_mulai = Carbon::createFromFormat('d-m-Y', $request->tgl_mulai)->format('Y-m-d');
        $tgl_selesai = Carbon::createFromFormat('d-m-Y', $request->tgl_selesai)->format('Y-m-d');

        $data = DB::connection('sqlsrv_bill')
            ->table('BPJS_LPK')
            ->whereBetween('TGL_KELUAR', [$tgl_mulai, $tgl_selesai])
            ->whereNotNull('FMNOSEP')
            ->where('FMNOSEP', '!=', '')
            ->where(function($q) {
                $q->whereNull('KD_CBG')
                ->orWhere('KD_CBG', '')
                
                ->orWhereNull('DESK')
                ->orWhere('DESK', '')
                
                ->orWhereNull('TOTAL_CBG')
                ->orWhere('TOTAL_CBG', '') 
                
                ->orWhereNull('TARIF_BASE')
                ->orWhere('TARIF_BASE', ''); 
            })
            ->get();

        return response()->json($data);
    }

 
    public function syncData(Request $request)
    {
        $sep = $request->sep;

        try {

            $payload = [
                "metadata" => ["method" => "get_claim_data"],
                "data" => ["nomor_sep" => $sep]
            ];

            $response = Http::timeout(10)
                ->retry(2, 1000)
                ->asForm()
                ->post('http://53.2.0.254/inacbg_bridge_new/api/index.php', [
                    'request' => json_encode($payload)
                ]);

            if (!$response->ok()) {
                return response()->json(['status'=>'error']);
            }

            $json = $response->json();

            $grouper = $json['response']['data']['grouper']['response_inacbg'] ?? null;

            if(!$grouper){
                return response()->json(['status'=>'failed']);
            }

            DB::connection('sqlsrv_bill')
                ->table('BPJS_LPK')
                ->where('FMNOSEP', $sep)
                ->update([
                    'KD_CBG'     => $grouper['cbg']['code'] ?? null,
                    'DESK'       => $grouper['cbg']['description'] ?? null,
                    'TOTAL_CBG'  => $grouper['tariff'] ?? null,
                    'TARIF_BASE' => $grouper['base_tariff'] ?? null
                ]);

            return response()->json(['status'=>'success']);

        } catch (\Exception $e) {

            \Log::error('Sync gagal', ['sep'=>$sep]);

            return response()->json(['status'=>'error']);
        }
    }


    public function getMissingSep(Request $request)
    {
        // 1. Validasi input tanggal
        if (!$request->has(['tgl_mulai', 'tgl_selesai'])) {
            return response()->json(['error' => 'Parameter tanggal diperlukan'], 400);
        }

        try {
            // 2. Konversi format dari dd-mm-yyyy menjadi YYYY-MM-DD
            $tgl_mulai = \Carbon\Carbon::createFromFormat('d-m-Y', $request->tgl_mulai)->format('Y-m-d');
            $tgl_selesai = \Carbon\Carbon::createFromFormat('d-m-Y', $request->tgl_selesai)->format('Y-m-d');

            // 3. Eksekusi Query
            // Mencari di BPJS_SEP yang FMNOSEP-nya tidak ada di BPJS_LPK
            $data = \DB::connection('sqlsrv_bill')
                ->table('BPJS_SEP as A')
                ->select([
                    'A.FMNOSEP',
                    'A.FMTGL_SEP',
                    'A.FMNOTRANSAKSI'
                ])
                ->leftJoin('BPJS_LPK as B', 'A.FMNOSEP', '=', 'B.FMNOSEP')
                // Filter rentang tanggal (A.FMTGL_SEP >= tgl_mulai 00:00:00 dan < tgl_besok 00:00:00)
                // Ini jauh lebih cepat di SQL Server daripada menggunakan CAST(FMTGL_SEP AS DATE)
                ->where('A.FMTGL_SEP', '>=', $tgl_mulai . ' 00:00:00')
                ->where('A.FMTGL_SEP', '<=', $tgl_selesai . ' 23:59:59')
                // Syarat utama: Data tidak ada di tabel LPK
                ->whereNull('B.FMNOSEP')
                // Filter tambahan: Pastikan nomor SEP tidak kosong/null di tabel asalnya
                ->whereNotNull('A.FMNOSEP')
                ->where('A.FMNOSEP', '!=', '')
                ->orderBy('A.FMTGL_SEP', 'ASC')
                ->get();

            // 4. Return sebagai JSON
            return response()->json($data);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function checkSingleSep(Request $request)
    {
        $sep = $request->sep;
        
        $payload = [
            "metadata" => ["method" => "get_claim_data"],
            "data" => ["nomor_sep" => $sep]
        ];

        try {
            $response = Http::timeout(5)->asForm()->post('http://53.2.0.254/inacbg_bridge_new/api/index.php', [
                'request' => json_encode($payload)
            ]);

            $resData = $response->json();
            $status_cd = $resData['response']['data']['grouper']['response_inacbg']['status_cd'] ?? 'none';
            $cbg_code = $resData['response']['data']['grouper']['response_inacbg']['cbg']['code'] ?? '';

            return response()->json([
                'status_cd' => $status_cd,
                'cbg_code' => $cbg_code
            ]);
        } catch (\Exception $e) {
            return response()->json(['status_cd' => 'error'], 500);
        }
    }


   

   
}