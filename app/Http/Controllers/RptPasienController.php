<?php

namespace App\Http\Controllers;


use App\Models\PoliUmum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Mpdf\Mpdf;

class RptPasienController extends Controller 
{
    //
    protected $message = 'Data berhasil di proses';
    protected $code = 200;
    protected $response = array();
    
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index(){
        $data  = $this->getDataFktp();
        $data1 = $this->getDataPoli();
        return view('laporan.pasien.index', [
            'data' => $data,
            'poli' => $data1,
        ]);
    }

    public function previewDataKeKsh(Request $request){
        $data = $this->getDataKeKsh($request);
        return view('laporan.pasien.pdf', [
            'data' => $data,
        ]);
    }

    public function previewDataDariKsh(Request $request){
        $data = $this->getDataDariKsh($request);
        return view('laporan.pasien.pdf-dari-Ksh', [
            'data' => $data,
        ]);
    }

    public function previewDataTindakan(Request $request){
        $data = $this->getDataTindakan($request);
        return view('laporan.pasien.pdf-tindakan', [
            'data' => $data,
        ]);
    }

    public function previewDataPasienRj(Request $request){
        $data = $this->getDataPasienRj($request);
        return view('laporan.pasien.pdf-pasien-rj', [
            'data' => $data,
        ]);
    }

    public function previewDataRujukRi(Request $request){
        $data = $this->getDataRujukRi($request);
        return view('laporan.pasien.pdf-rujuk-ri', [
            'data'      => $data,
            'request'   => $request,
        ]);
    }

    public function previewDataFktp(Request $request){
        $data = $this->getDataRujukFktp($request);
        return view('laporan.pasien.pdf-fktp', [
            'data'      => $data,
            'request'   => $request,
        ]);
    }

    public function previewDataBaru(Request $request){
        $data = $this->getDataBaru($request);
        return view('laporan.pasien.pdf-baru', [
            'data'      => $data,
            'request'   => $request,
        ]);
    }
    public function previewDataWaktu(Request $request){
        $data = $this->getDataWaktu($request);
        return view('laporan.pasien.pdf-waktu', [
            'data'      => $data,
            'request'   => $request,
        ]);
    }

    public function previewDataSummary(Request $request)
    {
        $data = $this->getDataSummary($request);

        // Kelompokkan berdasarkan Poli
        $groupedData = collect($data)->groupBy('POLI');

        return view('laporan.pasien.pdf-summary', [
            'data' => $groupedData,
            'request' => $request
        ]);
    }

    public function previewDataKia(Request $request){
        $data = $this->getDataKia($request);
        return view('laporan.pasien.pdf-kia', [
            'data'      => $data,
            'request'   => $request,
        ]);
    }


    public function printDataKeKsh(Request $request){
        $data = $this->getDataKeKsh($request);
        if (!$data) {
            return redirect('');
        }
        $title = 'Laporan Rujukan Ke KSH';
        $mpdf = new Mpdf([
            'tempDir' =>  storage_path('framework'),
            'default_font' => 'Arial',
        ]);

        $header = headerPdf($title, 'My KSH Semarang', 'Jl. Puri Anjasmoro No.G1 / 28, Tawangsari', 'Semarang');
        $mpdf->setTitle($title);
        $mpdf->SetHTMLHeader($header);

        $mpdf->SetWatermarkImage(public_path('/images/logo-watermark.png'), 0.1,);
        $mpdf->showWatermarkImage = true;

        $mpdf->SetHTMLFooter('
        <table width="100%">
            <tr>
                <td width="70%"><i><small>Dicetak Tanggal : {DATE d-m-Y H:i:s} , Oleh : ' . Auth::user()->name . '</small></i></td>
                <td width="30%" style="text-align: right;"><i><small>Halaman {PAGENO} / Dari {nbpg}</small></i></td>
            </tr>
        </table>');

        $margin_left = 5;
        $margin_right = 5;
        $margin_top = 25;
        $margin_bottom = 5;
        $paper_type = 'Legal';

        $mpdf->AddPage('P', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', '', $paper_type);
        $mpdf->WriteHTML(view('laporan.pasien.pdf', [
            'data' => $data,
        ]));

        $mpdf->Output();
    }

    public function printDataDariKsh(Request $request){
        $data = $this->getDataDariKsh($request);
        if (!$data) {
            return redirect('');
        }
        $title = 'Laporan Rujukan Ke KSH';
        $mpdf = new Mpdf([
            'tempDir' =>  storage_path('framework'),
            'default_font' => 'Arial',
        ]);

        $header = headerPdf($title, 'My KSH Semarang', 'Jl. Puri Anjasmoro No.G1 / 28, Tawangsari', 'Semarang');
        $mpdf->setTitle($title);
        $mpdf->SetHTMLHeader($header);

        $mpdf->SetWatermarkImage(public_path('/images/logo-watermark.png'), 0.1,);
        $mpdf->showWatermarkImage = true;

        $mpdf->SetHTMLFooter('
        <table width="100%">
            <tr>
                <td width="70%"><i><small>Dicetak Tanggal : {DATE d-m-Y H:i:s} , Oleh : ' . Auth::user()->name . '</small></i></td>
                <td width="30%" style="text-align: right;"><i><small>Halaman {PAGENO} / Dari {nbpg}</small></i></td>
            </tr>
        </table>');

        $margin_left = 5;
        $margin_right = 5;
        $margin_top = 25;
        $margin_bottom = 5;
        $paper_type = 'Legal';

        $mpdf->AddPage('P', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', '', $paper_type);
        $mpdf->WriteHTML(view('laporan.pasien.pdf-dari-Ksh', [
            'data' => $data,
        ]));

        $mpdf->Output();
    }


    public function printDataTindakan(Request $request){
        $data = $this->getDataTindakan($request);
        if (!$data) {
            return redirect('');
        }
        $title = 'Laporan Rujukan Ke KSH';
        $mpdf = new Mpdf([
            'tempDir' =>  storage_path('framework'),
            'default_font' => 'Arial',
        ]);

        $header = headerPdf($title, 'My KSH Semarang', 'Jl. Puri Anjasmoro No.G1 / 28, Tawangsari', 'Semarang');
        $mpdf->setTitle($title);
        $mpdf->SetHTMLHeader($header);

        $mpdf->SetWatermarkImage(public_path('/images/logo-watermark.png'), 0.1,);
        $mpdf->showWatermarkImage = true;

        $mpdf->SetHTMLFooter('
        <table width="100%">
            <tr>
                <td width="70%"><i><small>Dicetak Tanggal : {DATE d-m-Y H:i:s} , Oleh : ' . Auth::user()->name . '</small></i></td>
                <td width="30%" style="text-align: right;"><i><small>Halaman {PAGENO} / Dari {nbpg}</small></i></td>
            </tr>
        </table>');

        $margin_left = 5;
        $margin_right = 5;
        $margin_top = 25;
        $margin_bottom = 5;
        $paper_type = 'Legal';

        $mpdf->AddPage('P', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', '', $paper_type);
        $mpdf->WriteHTML(view('laporan.pasien.pdf-dari-Ksh', [
            'data' => $data,
        ]));

        $mpdf->Output();
    }

    public function printDataPasienRj(Request $request){
        $data = $this->getDataTindakan($request);
        if (!$data) {
            return redirect('');
        }
        $title = 'Laporan Rujukan Ke KSH';
        $mpdf = new Mpdf([
            'tempDir' =>  storage_path('framework'),
            'default_font' => 'Arial',
        ]);

        $header = headerPdf($title, 'My KSH Semarang', 'Jl. Puri Anjasmoro No.G1 / 28, Tawangsari', 'Semarang');
        $mpdf->setTitle($title);
        $mpdf->SetHTMLHeader($header);

        $mpdf->SetWatermarkImage(public_path('/images/logo-watermark.png'), 0.1,);
        $mpdf->showWatermarkImage = true;

        $mpdf->SetHTMLFooter('
        <table width="100%">
            <tr>
                <td width="70%"><i><small>Dicetak Tanggal : {DATE d-m-Y H:i:s} , Oleh : ' . Auth::user()->name . '</small></i></td>
                <td width="30%" style="text-align: right;"><i><small>Halaman {PAGENO} / Dari {nbpg}</small></i></td>
            </tr>
        </table>');

        $margin_left = 5;
        $margin_right = 5;
        $margin_top = 25;
        $margin_bottom = 5;
        $paper_type = 'Legal';

        $mpdf->AddPage('P', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', '', $paper_type);
        $mpdf->WriteHTML(view('laporan.pasien.pdf-pasien-rj', [
            'data' => $data,
        ]));

        $mpdf->Output();
    }

    private function getDataKeKsh($request){
        // Validasi & konversi tanggal untuk memastikan format benar
        $tgl_mulai = \Carbon\Carbon::parse($request->bulan_mulai_keksh)->startOfDay()->format('Y-m-d H:i:s');
        $tgl_selesai = \Carbon\Carbon::parse($request->bulan_selesai_keksh)->endOfDay()->format('Y-m-d H:i:s');

    
        $data = DB::connection('sqlsrv_bill')->select(DB::raw("
            SELECT 
                dbo.BPJS_SCREENING.FMNO_KARTU AS no_bpjs, 
                dbo.BPJS_SCREENING.FMPASIEN_ID AS no_rm, 
                dbo.BPJS_SCREENING.FMNO_RUJUKAN AS no_rujukan, 
                dbo.POLIKLINIK.FMPKLINIKN AS nama_poli, 
                dbo.BPJS_SCREENING.FMTGL_RUJUKAN AS tgl_rujukan, 
                dbo.BPJS_SCREENING.DPJP, 
                dbo.BPJS_SCREENING.PPKRUJUK as no_faskes_perunjuk,
                dbo.DOKTER.FMDDOKTERN AS nama_dokter, 
                dbo.BPJS_SCREENING.PPKRUJUK,
                dbo.BPJS_SCREENING.PPKRUJUKN as faskes_perunjuk 
            FROM dbo.BPJS_SCREENING
            INNER JOIN dbo.DOKTER ON dbo.BPJS_SCREENING.DPJP = dbo.DOKTER.FMKD_HAFIS
            INNER JOIN dbo.PASIEN ON dbo.BPJS_SCREENING.FMPASIEN_ID = dbo.PASIEN.KD_PASIEN
            INNER JOIN dbo.POLIKLINIK ON dbo.BPJS_SCREENING.FMPOLY = dbo.POLIKLINIK.FMPKODEBPJS
            WHERE dbo.BPJS_SCREENING.FMTGL_RUJUKAN BETWEEN ? AND ?
            AND dbo.BPJS_SCREENING.PPKRUJUK <> '0173R049'
            and dbo.BPJS_SCREENING.UTAMA=1
            order by dbo.BPJS_SCREENING.FMTGL_RUJUKAN
        "), [$tgl_mulai, $tgl_selesai]);
    
        return $data;
    }



    private function getDataDariKsh($request)
    {
        $jenis_rujukan = $request->jenis_rujukan;
        $tgl_mulai     = \Carbon\Carbon::parse($request->bulan_mulai_dariksh)->startOfDay()->format('Y-m-d H:i:s');
        $tgl_selesai   = \Carbon\Carbon::parse($request->bulan_selesai_dariksh)->endOfDay()->format('Y-m-d H:i:s');

        // Tentukan bagian jenis surat
        $jenisRujukanCondition = '';
        if (!empty($jenis_rujukan)) {
            $jenisRujukanCondition = "AND s.SURAT_JENIS = $jenis_rujukan";
        } else {
            $jenisRujukanCondition = "";
        }

        $query = "
            SELECT       s.SURAT_NOTRANS, s.SURAT_NORM, p.NAMAPASIEN, s.SURAT_USER, d.FMDNIP AS DOKTER_NIP, s.SURAT_JENIS, 
                         CASE WHEN s.SURAT_JENIS = 1 THEN 'Rujuk Internal' WHEN s.SURAT_JENIS = 2 THEN 'Rujuk External' WHEN s.SURAT_JENIS = 3 THEN 'Rujuk Balik' WHEN s.SURAT_JENIS = 4 THEN 'Konsul Internal' ELSE 'Lainnya' END AS
                          SURAT_JENIS_DESC, s.SURAT_TGL, s.SURAT_NOKELUAR, s.SURAT_NOKELUAR_D, CASE WHEN s.SURAT_JENIS = 1 AND CHARINDEX('\"dokter\":\"', s.SURAT_ISI) > 0 THEN SUBSTRING(s.SURAT_ISI, 
                         CHARINDEX('\"dokter\":\"', s.SURAT_ISI) + 10, CHARINDEX('\"', s.SURAT_ISI + '\"', CHARINDEX('\"dokter\":\"', s.SURAT_ISI) + 10) - CHARINDEX('\"dokter\":\"', s.SURAT_ISI) - 10) WHEN s.SURAT_JENIS = 2 AND 
                         CHARINDEX('\"kpd_sre\":\"', s.SURAT_ISI) > 0 THEN SUBSTRING(s.SURAT_ISI, CHARINDEX('\"kpd_sre\":\"', s.SURAT_ISI) + 11, CHARINDEX('\"', s.SURAT_ISI + '\"', CHARINDEX('\"kpd_sre\":\"', s.SURAT_ISI) + 11) 
                         - CHARINDEX('\"kpd_sre\":\"', s.SURAT_ISI) - 11) WHEN s.SURAT_JENIS = 3 AND CHARINDEX('\"fktp\":\"', s.SURAT_ISI) > 0 THEN SUBSTRING(s.SURAT_ISI, CHARINDEX('\"fktp\":\"', s.SURAT_ISI) + 8, CHARINDEX('\"', 
                         s.SURAT_ISI + '\"', CHARINDEX('\"fktp\":\"', s.SURAT_ISI) + 8) - CHARINDEX('\"fktp\":\"', s.SURAT_ISI) - 8) ELSE 'Tidak Ada Detail' END AS detail, c.NAME AS CUSTOMER_NAME, kp.KPKD_POLY, k.FMPKLINIKN
                        FROM            EMR_RJ_SMG.dbo.t_surat AS s INNER JOIN
                         dbo.PASIEN AS p ON s.SURAT_NORM COLLATE SQL_Latin1_General_CP1_CI_AS = p.KD_PASIEN INNER JOIN
                         dbo.DOKTER AS d ON s.SURAT_USER COLLATE SQL_Latin1_General_CP1_CI_AS = d.FMDNIP INNER JOIN
                         dbo.KUNJUNGANPASIEN AS kp ON kp.KPNO_TRANSAKSI = s.SURAT_NOTRANS COLLATE SQL_Latin1_General_CP1_CI_AS INNER JOIN
                         dbo.CUSTOMER AS c ON kp.KD_CUSTOMER = c.CUSID INNER JOIN
                         dbo.POLIKLINIK AS k ON kp.KPKD_POLY = k.FMPKLINIK_ID
            WHERE s.SURAT_TGL BETWEEN ? AND ?
            $jenisRujukanCondition
            ORDER BY s.SURAT_TGL
        ";

        $params = [$tgl_mulai, $tgl_selesai];

        $data = DB::connection('sqlsrv_bill')->select(DB::raw($query), $params);

        return $data;
    }


    private function getDataTindakan($request) {
        $unit_tindakan = $request->unit_tindakan;
        $tgl_mulai = $request->bln_mulai_tindakan;
        $tgl_selesai = $request->bln_selesai_tindakan;
    
        // Start the query
        $query = "
            SELECT 
                FMPPRODUK_ID, 
                FMPKLINIKN, 
                FMPPRODUKN, 
                FDTKD_UNIT, 
                COUNT(FMPPRODUK_ID) AS jumlah_kunjungan
            FROM VW_LAPORAN_TINDAKAN
            WHERE tgl_kunjungan BETWEEN ? AND ?
        ";
    
        $params = [$tgl_mulai, $tgl_selesai];
    
        // Add unit filter if provided
        if (!empty($unit_tindakan)) {
            $query .= " AND FDTKD_UNIT = ?";
            $params[] = $unit_tindakan;
        }
    
        $query .= "
            GROUP BY 
                FMPKLINIKN,
                FMPPRODUK_ID, 
                FMPPRODUKN, 
                FDTKD_UNIT
            ORDER BY 
                FMPKLINIKN, 
                FMPPRODUKN
        ";
    
        $data = DB::connection('sqlsrv_bill')->select($query, $params); 
    
        return $data;
    }
    

    private function getDataPasienRj($request) {
        $unit_pasien_rj = $request->unit_pasien_rj;
        $jenis_pasien   = $request->jenis_pasien;
        $tgl_mulai      = $request->bln_mulai_rj;
        $tgl_selesai    = $request->bln_selesai_rj;
        
        $query = "SELECT * FROM VW_KUNJUNGAN_PASIEN_RJ WHERE tgl_kunjungan BETWEEN ? AND ?";
        $params = [$tgl_mulai, $tgl_selesai];
    
        // Filter berdasarkan unit pasien RJ (poli)
        if (!empty($unit_pasien_rj)) {
            $query .= " AND kd_poli = ?";
            $params[] = $unit_pasien_rj;
        }
    
        // Filter berdasarkan jenis pasien
        if (!empty($jenis_pasien)) {
            switch ($jenis_pasien) {
                case 1:
                    $query .= " AND Jenis_pasien = 'B001' or Jenis_pasien = 'B003'";
                    break;
                case 2:
                    $query .= " AND Jenis_pasien = 'XXX05'";
                    break;
                case 3:
                    $query .= " AND Jenis_pasien = 'BP002'";
                    break;
                case 4:
                    $query .= " AND Jenis_pasien = 'J002' or Jenis_pasien = 'JSTK01'";
                    break;
                case 5:
                    $query .= " AND Jenis_pasien <> 'B001' AND Jenis_pasien <> 'XXX05'"; 
                    break;
            }
        }
    
        // Tambahkan ORDER BY agar query tetap terstruktur
        $query .= " ORDER BY tgl_kunjungan";
    
        // Eksekusi query menggunakan parameterized query untuk mencegah SQL Injection
        $data = DB::connection('sqlsrv_bill')->select($query, $params);
    
        return $data;
    }
    

    private function getDataRujukRi($request) {
        $tgl_mulai = \Carbon\Carbon::parse($request->bulan_mulai_rujuk_ri)->startOfDay()->format('Y-m-d');
        $tgl_selesai = \Carbon\Carbon::parse($request->bulan_selesai_rujuk_ri)->endOfDay()->format('Y-m-d');

        $jenis_pasien_rujuk = $request->jenis_pasien_rujuk;
        $sumber_data = $request->sumber_data;

        $query = "SELECT * FROM VW_RUJUK_RI WHERE DATE BETWEEN ? AND ?";
        $params = [$tgl_mulai, $tgl_selesai];
    
       
        if (!empty($sumber_data)) {
            if ($sumber_data == 'BRJ') {
                $query .= " AND TRANS LIKE 'BRJ%'";
            } elseif ($sumber_data == 'BGD') {
                $query .= " AND TRANS LIKE 'BGD%'";
            }
        }
    
        // Tambahkan filter jenis_pasien_rujuk jika ada
        if (!empty($jenis_pasien_rujuk)) {
            if ($jenis_pasien_rujuk == 1) {
                $query .= " AND [Jenis_pasien] = 'BPJS KESEHATAN'";
            } elseif ($jenis_pasien_rujuk == 2) {
                $query .= " AND [Jenis_pasien] = 'UMUM'";
            } elseif ($jenis_pasien_rujuk == 3) {
                $query .= " AND [Jenis_pasien] <> 'UMUM' AND [Jenis_pasien] <> 'BPJS KESEHATAN'";
            }
        }
    
        $query .= " ORDER BY DATE";

        $data = DB::connection('sqlsrv_ri')->select(DB::raw($query), $params);

    
        return $data;
    }
    
    private function getDataFktp(){
        $data = DB::connection('sqlsrv_bill')
                ->table('BPJS_SCREENING')
                ->select('PPKRUJUKN')
                ->get();

        $ftkp = [];
        $d_group = $data->groupBy('PPKRUJUKN');

        foreach ($d_group as $key => $d) {
            array_push($ftkp, $key);
        }

        return $ftkp;
    }

    private function getDataPoli(){
        $data = DB::connection('sqlsrv_bill')
                ->table('POLIKLINIK')
                ->get();

        return $data;
    }


    // private function getDataRujukFktp($request){
    //     $tgl_mulai = \Carbon\Carbon::parse($request->bulan_fktp_start)->startOfDay()->format('Y-m-d');
    //     $tgl_selesai = \Carbon\Carbon::parse($request->bulan_fktp_end)->endOfDay()->format('Y-m-d');
    //     $fktp       = $request->fktp;
    //     $f_data = DB::connection('sqlsrv_bill')
    //                 ->table('KUNJUNGANPASIEN')
    //                 ->select('KPNO_TRANSAKSI')
    //                 ->where('KD_CUSTOMER', 'B001')
    //                 ->whereNotIn('KPKD_POLY', ['PK011', 'PK018', 'PK019', 'PK020'])
    //                 ->whereBetween('KPTGL_PERIKSA', [$tgl_mulai, $tgl_selesai])
    //                 ->get();

    //     $data = array();

    //     if($fktp == null){
    //         foreach ($f_data as $key => $d) {
    //             $s_data = DB::connection('sqlsrv_bill')
    //                     ->table('BPJS_SEP')
    //                     ->join('BPJS_SCREENING', 'BPJS_SEP.FMNO_RUJUKAN', '=', 'BPJS_SCREENING.FMNO_RUJUKAN')
    //                     ->select('BPJS_SEP.FMNOTRANSAKSI','BPJS_SEP.FMPASIEN_ID AS PASIEN_ID', 'BPJS_SEP.FMNAMA_PESERTA AS PASIENN', 'BPJS_SEP.FMTGL_SEP AS TGL_SEP', 'FMPOLYN', 'BPJS_SEP.FMNO_RUJUKAN AS NORUJUK', 'BPJS_SCREENING.PPKRUJUKN')
    //                     ->where('BPJS_SCREENING.FASKES', 1)
    //                     ->where('BPJS_SEP.FMNOTRANSAKSI', $d->KPNO_TRANSAKSI)
    //                     ->orderBy('BPJS_SCREENING.FMTGL_RUJUKAN', 'DESC')
    //                     ->first();
                
    //             $ch_inap = DB::connection('sqlsrv_ri')
    //                         ->table('RE_ERM_SPRIN')
    //                         ->select('TRANS')
    //                         ->where('TRANS', $d->KPNO_TRANSAKSI)
    //                         ->count();

    //             if($ch_inap > 0){
    //                 $status = 'RUJUK RAWAT INAP';
    //             }
    //             else{
    //                 $status = 'RUJUK RAWAT JALAN';
    //             }
    
    //             if($s_data){
    //                 $data[] = array(
    //                     'PASIEN_ID'     => $s_data->PASIEN_ID,
    //                     'PASIENN'       => $s_data->PASIENN,
    //                     'TGL_SEP'       => $s_data->TGL_SEP,
    //                     'FMPOLYN'       => $s_data->FMPOLYN,
    //                     'NORUJUK'       => $s_data->NORUJUK,
    //                     'PPKRUJUKN'     => $s_data->PPKRUJUKN,
    //                     'STATUS'        => $status,
    //                 );
    //             }
    //         }
    //     }else{
    //         foreach ($f_data as $key => $d) {
    //             $s_data = DB::connection('sqlsrv_bill')
    //                     ->table('BPJS_SEP')
    //                     ->join('BPJS_SCREENING', 'BPJS_SEP.FMNO_RUJUKAN', '=', 'BPJS_SCREENING.FMNO_RUJUKAN')
    //                     ->select('BPJS_SEP.FMNOTRANSAKSI','BPJS_SEP.FMPASIEN_ID AS PASIEN_ID', 'BPJS_SEP.FMNAMA_PESERTA AS PASIENN', 'BPJS_SEP.FMTGL_SEP AS TGL_SEP', 'FMPOLYN', 'BPJS_SEP.FMNO_RUJUKAN AS NORUJUK', 'BPJS_SCREENING.PPKRUJUKN')
    //                     ->where('BPJS_SCREENING.FASKES', 1)
    //                     ->where('BPJS_SEP.FMNOTRANSAKSI', $d->KPNO_TRANSAKSI)
    //                     ->where('BPJS_SCREENING.PPKRUJUKN', $fktp)
    //                     ->orderBy('BPJS_SCREENING.FMTGL_RUJUKAN', 'DESC')
    //                     ->first();
    
    //             $ch_inap = DB::connection('sqlsrv_ri')
    //                         ->table('RE_ERM_SPRIN')
    //                         ->select('TRANS')
    //                         ->where('TRANS', $d->KPNO_TRANSAKSI)
    //                         ->count();

    //             if($ch_inap > 0){
    //                 $status = 'RUJUK RAWAT INAP';
    //             }
    //             else{
    //                 $status = 'RUJUK RAWAT JALAN';
    //             }

    //             if($s_data){
    //                 $data[] = array(
    //                     'PASIEN_ID'     => $s_data->PASIEN_ID,
    //                     'PASIENN'       => $s_data->PASIENN,
    //                     'TGL_SEP'       => $s_data->TGL_SEP,
    //                     'FMPOLYN'       => $s_data->FMPOLYN,
    //                     'NORUJUK'       => $s_data->NORUJUK,
    //                     'PPKRUJUKN'     => $s_data->PPKRUJUKN,
    //                     'STATUS'        => $status,
    //                 );
    //             }
    //         }
    //     }
        

    //     return $data;
    // }

    private function getDataRujukFktp($request)
{
    $tgl_mulai   = \Carbon\Carbon::parse($request->bulan_fktp_start)->startOfDay();
    $tgl_selesai = \Carbon\Carbon::parse($request->bulan_fktp_end)->endOfDay();
    $fktp        = $request->fktp;

    $query = DB::connection('sqlsrv_bill')
        ->table('KUNJUNGANPASIEN as kp')
        ->select([
            'sep.FMPASIEN_ID as PASIEN_ID',
            'sep.FMNAMA_PESERTA as PASIENN',
            'sep.FMTGL_SEP as TGL_SEP',
            'sep.FMPOLYN',
            'sep.FMNO_RUJUKAN as NORUJUK',
            'bpjs.PPKRUJUKN',
            DB::raw("
                CASE 
                    WHEN sprin.TRANS IS NOT NULL 
                    THEN 'RUJUK RAWAT INAP'
                    ELSE 'RUJUK RAWAT JALAN'
                END AS STATUS
            ")
        ])
        ->join('BPJS_SEP as sep', 'sep.FMNOTRANSAKSI', '=', 'kp.KPNO_TRANSAKSI')

        ->leftJoin(DB::raw("
            (
                SELECT *
                FROM BPJS_SCREENING b1
            ) bpjs
        "), function ($join) {
            $join->on('bpjs.FMNO_RUJUKAN', '=', 'sep.FMNO_RUJUKAN');
        })

        ->leftJoin(
            DB::connection('sqlsrv_ri')->raw('RE_ERM_SPRIN as sprin'),
            'sprin.TRANS',
            '=',
            'kp.KPNO_TRANSAKSI'
        )

        ->where('kp.KD_CUSTOMER', 'B001')
        ->whereNotIn('kp.KPKD_POLY', ['PK011', 'PK018', 'PK019', 'PK020'])
        ->whereBetween('kp.KPTGL_PERIKSA', [$tgl_mulai, $tgl_selesai])
        ->where('bpjs.FASKES', 1);

    if (!empty($fktp)) {
        $query->where('bpjs.PPKRUJUKN', $fktp);
    }

    // ambil BPJS terbaru
    $query->orderBy('bpjs.FMTGL_RUJUKAN', 'DESC');

    return $query->get();
}


    private function getDataBaru($request){
        $tgl_mulai      = \Carbon\Carbon::parse($request->bulan_baru_start)->startOfDay()->format('Y-m-d');
        $tgl_selesai    = \Carbon\Carbon::parse($request->bulan_baru_end)->endOfDay()->format('Y-m-d');
        $poly           = $request->poliklinik;

        if($poly == ''){
            $data = DB::connection('sqlsrv_bill')
                        ->table('KUNJUNGANPASIEN')
                        ->select('KPNO_TRANSAKSI', 'KPKD_PASIEN', 'NAMAPASIEN', 'KPTGL_PERIKSA', 'FMPKLINIKN', 'ALAMAT')
                        ->join('TRANSAKSIPASIEN', 'KPNO_TRANSAKSI', '=', 'FTNO_TRANSAKSI')
                        ->join('PASIEN', 'KPKD_PASIEN', '=', 'KD_PASIEN')
                        ->join('POLIKLINIK', 'KPKD_POLY', '=', 'FMPKLINIK_ID')
                        ->where('FTBATAL', 0)
                        ->whereNotIn('KPKD_POLY', ['PK011', 'PK018', 'PK019', 'PK020', 'PK026', 'PK034'])
                        ->whereBetween('KPTGL_PERIKSA', [$tgl_mulai, $tgl_selesai])
                        ->where('KPBARU', 1)
                        ->get();
        }
        else{
            $data = DB::connection('sqlsrv_bill')
                        ->table('KUNJUNGANPASIEN')
                        ->select('KPNO_TRANSAKSI', 'KPKD_PASIEN', 'NAMAPASIEN', 'KPTGL_PERIKSA', 'FMPKLINIKN', 'ALAMAT')
                        ->join('TRANSAKSIPASIEN', 'KPNO_TRANSAKSI', '=', 'FTNO_TRANSAKSI')
                        ->join('PASIEN', 'KPKD_PASIEN', '=', 'KD_PASIEN')
                        ->join('POLIKLINIK', 'KPKD_POLY', '=', 'FMPKLINIK_ID')
                        ->where('KPKD_POLY', $poly)
                        ->where('FTBATAL', 0)
                        ->whereNotIn('KPKD_POLY', ['PK011', 'PK018', 'PK019', 'PK020', 'PK026', 'PK034'])
                        ->whereBetween('KPTGL_PERIKSA', [$tgl_mulai, $tgl_selesai])
                        ->where('KPBARU', 1)
                        ->get();
        }

        return $data;
    }

    private function getDataWaktu($request)
    {
        $tgl_mulai   = \Carbon\Carbon::parse($request->bulan_waktu_start)->startOfDay()->format('Y-m-d');
        $tgl_selesai = \Carbon\Carbon::parse($request->bulan_waktu_end)->endOfDay()->format('Y-m-d');
        $poly        = $request->poliklinik;

        $sql = "
            SELECT DISTINCT
                a.NO_TRANSAKSI,
                a.NO_ANTRIAN,
                a.KD_POLY,
                p.FMPKLINIKN,
                CONVERT(date, a.TGL_PERIKSA) AS TGL_PERIKSA,
                CONVERT(varchar(10), a.TGL_PERIKSA, 105) AS TGL_PERIKSA2,
                an.AKD_ANTRI,
                an.ANO_URUT,
                CONVERT(varchar(8), an.AJAM_DAFTAR, 108) AS jam_ajgn,
                CONVERT(varchar(8), an.AJAM_PELAYANAN, 108) AS jam_admisi,
                CONVERT(varchar(8), a.JAM_DATANG, 108) AS jam_admisi2,
                CONVERT(varchar(8), a.JAM_SELESAI, 108) AS jam_poli,
                CONVERT(varchar(8), ap.ANTRIJAM, 108) AS jam_apotik_antri,
                CONVERT(varchar(8), ap.ANTRIJAMPANGGIL, 108) AS jam_apotik_panggil,
                CONVERT(varchar(8), ap.ANTRIJAMSELESAI, 108) AS jam_apotik_selesai,
                ps.NAMAPASIEN AS nama_pasien,
                d.FMDDOKTERN AS nama_dokter,
                c.NAME AS nama_asuransi
            FROM dbo.ANTRIAN a
            LEFT JOIN dbo.ANTRIADMISI an 
                ON an.AKD_ANTRI = LEFT(a.NO_ANTRIAN, 1) 
            AND an.ANO_URUT = CAST(SUBSTRING(a.NO_ANTRIAN, 3, LEN(a.NO_ANTRIAN)) AS INT) 
            AND CONVERT(date, an.ATGL_PERIKSA) = CONVERT(date, a.TGL_PERIKSA)
            LEFT JOIN dbo.ANTRIANAPOTIK ap 
                ON ap.NOTRANSAKSI = a.NO_TRANSAKSI
            INNER JOIN dbo.POLIKLINIK p 
                ON a.KD_POLY = p.FMPKLINIK_ID
            INNER JOIN dbo.PASIEN ps 
                ON a.KD_PASIEN = ps.KD_PASIEN
            INNER JOIN dbo.KUNJUNGANPASIEN kp 
                ON a.NO_TRANSAKSI = kp.KPNO_TRANSAKSI
            INNER JOIN dbo.DOKTER d 
                ON kp.KPKD_DOKTER = d.FMDDOKTER_ID
            INNER JOIN dbo.CUSTOMER c 
                ON kp.KD_CUSTOMER = c.CUSID
            WHERE CONVERT(date, a.TGL_PERIKSA) BETWEEN :tgl_mulai AND :tgl_selesai
        ";

        if ($poly != '') {
            $sql .= " AND a.KD_POLY = :poly ";
            $data = DB::connection('sqlsrv_bill')->select($sql, [
                'tgl_mulai'   => $tgl_mulai,
                'tgl_selesai' => $tgl_selesai,
                'poly'        => $poly,
            ]);
        } else {
            $data = DB::connection('sqlsrv_bill')->select($sql, [
                'tgl_mulai'   => $tgl_mulai,
                'tgl_selesai' => $tgl_selesai,
            ]);
        }

        return $data;
    }

    private function getDataSummary($request)
    {
        $tgl_mulai   = \Carbon\Carbon::parse($request->bulan_summary_start)->startOfDay()->format('Y-m-d');
        $tgl_selesai = \Carbon\Carbon::parse($request->bulan_summary_end)->endOfDay()->format('Y-m-d');
        $poly        = $request->poliklinik;

        $sql = "
                SELECT 
                    CASE 
                        WHEN c.CUSID = 'J002' THEN 'JASA RAHARJA COB BPJS'
                        WHEN c.CUSID = 'JSTK01' THEN 'JASA RAHARJA COB BPJS TK'
                        WHEN c.CUSID = 'B001' THEN 'BPJS KESEHATAN'
                        WHEN c.CUSID = 'B003' THEN 'BPJS UHC'
                        WHEN c.CUSID = 'BP002' THEN 'BPJS KETENAGAKERJAAN'
                        WHEN c.CUSID = 'XXX05' THEN 'UMUM'
                        ELSE 'ASURANSI'
                    END AS ASURANSI,
                    p.FMPKLINIKN AS POLI,
            
                    SUM(CASE 
                        WHEN LTRIM(RTRIM(CAST(ps.JENIS_KELAMIN AS VARCHAR(10)))) IN ('1','LAKI-LAKI','L') 
                        AND k.KPBARU = 1 THEN 1 ELSE 0 END) AS LAKI_BARU,
            
                    SUM(CASE 
                        WHEN LTRIM(RTRIM(CAST(ps.JENIS_KELAMIN AS VARCHAR(10)))) IN ('1','LAKI-LAKI','L') 
                        AND k.KPBARU = 2 THEN 1 ELSE 0 END) AS LAKI_LAMA,
            
                    SUM(CASE 
                        WHEN LTRIM(RTRIM(CAST(ps.JENIS_KELAMIN AS VARCHAR(10)))) IN ('2','PEREMPUAN','P') 
                        AND k.KPBARU = 1 THEN 1 ELSE 0 END) AS PEREMPUAN_BARU,
            
                    SUM(CASE 
                        WHEN LTRIM(RTRIM(CAST(ps.JENIS_KELAMIN AS VARCHAR(10)))) IN ('2','PEREMPUAN','P') 
                        AND k.KPBARU = 2 THEN 1 ELSE 0 END) AS PEREMPUAN_LAMA,
            
                    COUNT(*) AS TOTAL
            
                FROM 
                    dbo.TRANSAKSIPASIEN t
                    INNER JOIN dbo.KUNJUNGANPASIEN k ON t.FTNO_TRANSAKSI = k.KPNO_TRANSAKSI
                    INNER JOIN dbo.PASIEN ps ON k.KPKD_PASIEN = ps.KD_PASIEN
                    INNER JOIN dbo.POLIKLINIK p ON k.KPKD_POLY = p.FMPKLINIK_ID
                    INNER JOIN dbo.CUSTOMER c ON c.CUSID = k.KD_CUSTOMER
            
                WHERE 
                    t.FTBATAL = 0
                    AND CONVERT(date, k.KPTGL_PERIKSA) BETWEEN :tgl_mulai AND :tgl_selesai
            
                GROUP BY 
                    CASE 
                        WHEN c.CUSID = 'J002' THEN 'JASA RAHARJA COB BPJS'
                        WHEN c.CUSID = 'JSTK01' THEN 'JASA RAHARJA COB BPJS TK'
                        WHEN c.CUSID = 'B001' THEN 'BPJS KESEHATAN'
                        WHEN c.CUSID = 'B003' THEN 'BPJS UHC'
                        WHEN c.CUSID = 'BP002' THEN 'BPJS KETENAGAKERJAAN'
                         WHEN c.CUSID = 'XXX05' THEN 'UMUM'
                        ELSE 'ASURANSI'
                    END,
                    p.FMPKLINIKN
            
                ORDER BY 
                    p.FMPKLINIKN, ASURANSI
            ";
    

        if ($poly != '') {
            $sql .= " AND p.FMPKLINIK_ID = :poly ";
            $data = DB::connection('sqlsrv_bill')->select($sql, [
                'tgl_mulai'   => $tgl_mulai,
                'tgl_selesai' => $tgl_selesai,
                'poly'        => $poly,
            ]);
        } else {
            $data = DB::connection('sqlsrv_bill')->select($sql, [
                'tgl_mulai'   => $tgl_mulai,
                'tgl_selesai' => $tgl_selesai,
            ]);
        }

        return $data;
    }

    private function getDataKia($request){
        $tgl_mulai      = \Carbon\Carbon::parse($request->bulan_kia_start)->startOfDay()->format('Y-m-d');
        $tgl_selesai    = \Carbon\Carbon::parse($request->bulan_kia_end)->endOfDay()->format('Y-m-d');

        $data = DB::connection('sqlsrv_bill')
                    ->table('KUNJUNGANPASIEN')
                    ->select('KPNO_TRANSAKSI', 'KPKD_PASIEN', 'NAMAPASIEN', 'KPTGL_PERIKSA', 'FMPKLINIKN', 'ALAMAT')
                    ->join('TRANSAKSIPASIEN', 'KPNO_TRANSAKSI', '=', 'FTNO_TRANSAKSI')
                    ->join('TRANSAKSIPASIEND', 'FTNO_TRANSAKSI', '=', 'FDTNO_TRANSAKSI')
                    ->join('PASIEN', 'KPKD_PASIEN', '=', 'KD_PASIEN')
                    ->join('POLIKLINIK', 'KPKD_POLY', '=', 'FMPKLINIK_ID')
                    ->where('FTBATAL', 0)
                    ->whereNotIn('KPKD_POLY', ['PK011', 'PK018', 'PK019', 'PK020', 'PK026', 'PK034'])
                    ->whereBetween('KPTGL_PERIKSA', [$tgl_mulai, $tgl_selesai])
                    ->where('FDTKDPRODUKN', 'LIKE', '%BUKU KIA%')
                    ->get();

        return $data;
    }
    
    
    
    
    
}
