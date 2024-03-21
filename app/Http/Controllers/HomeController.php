<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\GiziBahanOut;
use App\Models\Inputaset;
use App\Models\Logistik_masuk;
use App\Models\ItTrouble;
use App\Models\ItTroubleData;
use App\Models\SosialDetail;
use App\Models\GiziBahanInput;
use App\Models\GiziPermintaanKs;
use App\Models\SosialSaldo;
use Illuminate\Support\Facades\DB;
use App\Models\Rapat;
use App\Models\RapatPeserta;
use App\Models\User;
use Carbon\Carbon;

class HomeController extends Controller
{
 

public function index(){
        $user = Auth::user();
        $oneMonthAgo = Carbon::now()->subMonth();
    //permintaan logistik
        $permintaanQuery = DB::table('logistik_permintaan')
            ->select('logistik_permintaan.*')
            ->where('tgl', '>=', $oneMonthAgo)
            ->whereIn('approval', [0, 1]);

    //permintaan rapat
        $permintaanRapat = DB::table('booking_rapat')
            ->select('booking_rapat.*')
            ->where('approval', 0);

             
        if ($user->group_id == 1 || $user->group_id == 8) {
            //undangan rapat
                $rapatQuery = Rapat::where('aktif', 1)->get();
            //penerimaan gizi
                $penerimaangizi = GiziBahanOut::where('validasi', '=', 1)
                            ->where('diterima','=',0) 
                            ->get();
        } else {
            //undangan rapat
                $rapatQuery = RapatPeserta::with(['rapat'])
                                            ->where('id_group', '=', $user->group_id)
                                            ->where('id_user', '=', $user->id)
                                            ->whereHas('rapat', function($query) {
                                                $query->where('aktif', 1)
                                                ->whereDate('tgl', '>=', now());
                });
            //penerimaan gizi
                $penerimaangizi = GiziBahanOut::where('validasi', '=', 1)
                ->where('diterima','=',0)
                ->where ('unit_id','=', $user->unit)
                ->get();
        
        }


        $data = [
            'user'              => $user,
            'rapat'             => $rapatQuery,
            'permintaan'        => $permintaanQuery->get(),
            'permintaanRapat'   =>$permintaanRapat->get(),
            'penerimaangizi'    =>$penerimaangizi,

            //Url
            
            'urlUndangan'       =>url('absen/'),
            'urlrapat'          =>url('bookingrapat/'),
            'urlPermintaanLog'  =>url('permintaanlogistik/'),
            'urlPenerimaanGizi' =>url('gizi-penerimaan/'),
        ];
    if(Auth::user()->unit==1){
        return view('home.index', $data);
    }
    else if (Auth::user()->unit==5||Auth::user()->unit==6){
        return view('home.asetlogistik', $data);
    }
    else if (Auth::user()->unit==7){
        return view('home.gizi', $data);
    }
    else{
        return view('home.unit', $data);
    }

    
} 




   


    public function barPengeluaran(Request $request){
        $year = date("Y");
        $inv = Inputaset::select([ 
                    DB::raw ("MONTH(brgTanggalTerima)as bulan"),
                    DB::raw("SUM(brgHarga) AS nilai_perolehan"),
                    DB::raw("COUNT(brgId) AS jml_barang"),
                ])
                ->whereYear('brgTanggalTerima', $year)
                ->groupBy([
                    DB::raw("MONTH(brgTanggalTerima)"),
                ]);
      
        $result = [];
        foreach($inv->get() as $val){
            $result[] = [
                'label'     => $val->bulan,
                'nilai'     => (float) $val->nilai_perolehan,
                'jumlah'    => (float) $val->jml_barang,
            ];
        }
        // return response()->json($result); 
        return  $result;
    }

    public function barPengeluaranLogistik(Request $request){
        $year = date("Y");
        $inv = Logistik_masuk::select([ 
                    DB::raw ("MONTH(brgTanggalTerima)as bulan"),
                    DB::raw("SUM(total_harga ) AS nilai_perolehan"),
                    DB::raw("COUNT(id) AS jml_barang"),
                ])
                ->whereYear('brgTanggalTerima', $year)
                ->groupBy([
                    DB::raw("MONTH(brgTanggalTerima)"),
                ]);
      
        $result = [];
        foreach($inv->get() as $val){
            $result[] = [
                'label'     => $val->bulan,
                'nilai'     => (float) $val->nilai_perolehan,
                'jumlah'    => (float) $val->jml_barang,
            ];
        }
        // return response()->json($result); 
        return  $result;
    }

    public function barTrouble(Request $request){
        $year = date("Y");
        $inv = ItTrouble::select([ 
                    DB::raw ("MONTH(tanggal)as bulan"),
                    DB::raw("COUNT(id) AS nilai_perolehan"),
                    DB::raw("COUNT(id) AS jml_barang"),
                ])
                ->whereYear('tanggal', $year)
                ->groupBy([
                    DB::raw("MONTH(tanggal)"),
                ]);
      
        $result = [];
        foreach($inv->get() as $val){
            $monthNumber = (int)$val->bulan;
            $monthName = date('M', mktime(0, 0, 0, $monthNumber, 1)); // Convert numeric month to 3-letter abbreviation
            
            $result[] = [
                'label'     => $monthName,
                'nilai'     => (float) $val->nilai_perolehan,
                'jumlah'    => (float) $val->jml_barang,
            ];
        }
        // return response()->json($result); 
        return  $result;
    }

    public function barTroubleBulanan(Request $request){
        $year = date("Y");
        $Bln=date("m");
        $inv = ItTrouble::select([ 
            'nama_barang',
            DB::raw("COUNT(id) AS nilai_perolehan"),
            DB::raw("COUNT(id) AS jml_barang"),
        ])
        ->whereYear('tanggal', $year)
        ->whereMonth('tanggal', $Bln) // Change whereMoth to whereMonth
        ->groupBy('nama_barang'); // Group by nama_barang instead of by month
        
        $result = [];
        foreach($inv->get() as $val){
            $result[] = [
                'label'     => $val->nama_barang,
                'nilai'     => (float) $val->nilai_perolehan,
                'jumlah'    => (float) $val->jml_barang,
            ];
        }
        // return response()->json($result); 
        return $result;
    }
    
    public function getTableBarTrouble(Request $request){
        $selectedMonth = $request->selectedMonth;
        $selectedYear = date('Y'); 
        $data = ItTrouble::with(['DetailBarang','unit','ruangan'])
            ->whereYear('tanggal', $selectedYear) // Misalnya, untuk tahun 2024
            ->whereMonth('tanggal', date_parse($selectedMonth)['month']) // Misalnya, untuk bulan Februari (2)
            ->get();
        return response()->json($data);
    }
    public function pieTroubleUnit(Request $request){
        $year = date("Y");
        $Bln=date("m");
        $inv = ItTrouble::with(['DetailBarang','unit','ruangan'])
                ->select([ 
            'unit_id',
            DB::raw("COUNT(id) AS nilai_perolehan"),
        ])
        ->whereYear('tanggal', $year)
        ->whereMonth('tanggal', $Bln) 
        ->groupBy('unit_id'); 
        
        $result = [];
        foreach($inv->get() as $val){
            $result[] = [
                'label'     => $val->unit->nama,
                'nilai'     => (float) $val->nilai_perolehan,
            ];
        }
        // return response()->json($result); 
        return $result;
    }

    public function barTroubleData(Request $request){
        $year = date("Y");
        $inv = ItTroubleData::select([ 
                    DB::raw ("MONTH(tanggal)as bulan"),
                    DB::raw("COUNT(id) AS nilai_perolehan"),
                    DB::raw("COUNT(id) AS jml_barang"),
                ])
                ->whereYear('tanggal', $year)
                ->groupBy([
                    DB::raw("MONTH(tanggal)"),
                ]);
      
        $result = [];
        foreach($inv->get() as $val){
            $monthNumber = (int)$val->bulan;
            $monthName = date('M', mktime(0, 0, 0, $monthNumber, 1)); // Convert numeric month to 3-letter abbreviation
            
            $result[] = [
                'label'     => $monthName,
                'nilai'     => (float) $val->nilai_perolehan,
                'jumlah'    => (float) $val->jml_barang,
            ];
        }
        // return response()->json($result); 
        return  $result;
    }
// Aplikasi
    public function barTroubleBulananData(Request $request) {
        // Ekstrak tahun dan bulan dari permintaan jika diperlukan
        $tahun = date("Y");
        $bulan = date("m");
        
        // Mengambil data dari database
        $inv = ItTroubleData::join('itTroubleJenisAplikasi', 'itTroubleData.aplikasi_id', '=', 'itTroubleJenisAplikasi.id')
                    ->select([ 
                        'itTroubleJenisAplikasi.nama as nama',
                        DB::raw("COUNT(itTroubleData.id) AS nilai_perolehan"),
                        DB::raw("COUNT(itTroubleData.id) AS jml_barang"),
                    ])
                    ->whereYear('itTroubleData.tanggal', $tahun)
                    ->whereMonth('itTroubleData.tanggal', $bulan)
                    ->groupBy('itTroubleJenisAplikasi.nama');


        
        // Memproses data yang telah diambil
        $result = $inv->get()->map(function ($val) {
            return [
                'label'  => $val->nama,
                'nilai'  => (float) $val->nilai_perolehan,
                'jumlah' => (float) $val->jml_barang,
            ];
        })->toArray();
        
        // Mengembalikan hasil data yang telah diproses
        return $result;
    }


    
    public function getTableBarTroubleData(Request $request){
        $selectedMonth = $request->selectedMonth;
        $selectedYear = date('Y'); 
        $data = ItTroubleData::with(['aplikasi','unit','faktor'])
            ->whereYear('tanggal', $selectedYear) 
            ->whereMonth('tanggal', date_parse($selectedMonth)['month']) 
            ->get();
        return response()->json($data);
    }
    public function pieTroubleUnitData(Request $request){
        $year = date("Y");
        $Bln=date("m");
        $inv = ItTroubleData::with(['aplikasi','unit','faktor'])
                ->select([ 
            'unit_id',
            DB::raw("COUNT(id) AS nilai_perolehan"),
        ])
        ->whereYear('tanggal', $year)
        ->whereMonth('tanggal', $Bln) 
        ->groupBy('unit_id'); 
        
        $result = [];
        foreach($inv->get() as $val){
            $result[] = [
                'label'     => $val->unit->nama,
                'nilai'     => (float) $val->nilai_perolehan,
            ];
        }
        // return response()->json($result); 
        return $result;
    }

    public function barSosial(Request $request){
        $year = date("Y");
        $inv = SosialDetail::select([ 
            'sosial_nama',
            DB::raw("COUNT(id) AS nilai_perolehan"),
            DB::raw("sum (jumlah) AS jml_sosial"),
        ])
        ->whereYear('created_at', $year)// Change whereMoth to whereMonth
        ->groupBy('sosial_nama'); // Group by nama_barang instead of by month
        
        $result = [];
        foreach($inv->get() as $val){
            $result[] = [
                'label'     => $val->sosial_nama,
                'nilai'     => (float) $val->jml_sosial,
                'jumlah'    => (float) $val->jml_sosial,
            ];
        }
        // return response()->json($result); 
        return $result;
    }
    public function barSaldoSosial(Request $request){
        $year = date("Y");
        $inv = SosialSaldo::select([ 
            'saldo',
            DB::raw("saldo AS jml_sosial"),
        ]);
        
        $result = [];
        foreach($inv->get() as $val){
            $result[] = [
                'label'     => 'Jumlah Saldo',
                'nilai'     => (float) $val->jml_sosial,
                'jumlah'    => (float) $val->jml_sosial,
            ];
        }
        // return response()->json($result); 
        return $result;
    }

    public function barGiziPembelian(Request $request){
        $year = date("Y");
        $inv = GiziBahanInput::select([ 
                    DB::raw ("MONTH(tgl_beli)as bulan"),
                    DB::raw("SUM(total_harga) AS nilai_perolehan"),
                    DB::raw("COUNT(id) AS jml_barang"),
                ])
                ->whereYear('tgl_beli', $year)
                ->groupBy([
                    DB::raw("MONTH(tgl_beli)"),
                ]);
      
        $result = [];
        foreach($inv->get() as $val){
            $monthNumber = (int)$val->bulan;
            $monthName = date('M', mktime(0, 0, 0, $monthNumber, 1)); // Convert numeric month to 3-letter abbreviation
            
            $result[] = [
                'label'     => $monthName,
                'nilai'     => (float) $val->nilai_perolehan,
                'jumlah'    => (float) $val->jml_barang,
            ];
        }
        // return response()->json($result); 
        return  $result;
    }

    public function barGiziKs(Request $request){
        $year = date("Y");
        $inv = GiziPermintaanKs::select([ 
                    DB::raw ("MONTH(tanggal)as bulan"),
                    DB::raw("SUM(total_harga) AS nilai_perolehan"),
                    DB::raw("COUNT(id) AS jml_barang"),
                ])
                ->whereYear('tanggal', $year)
                ->groupBy([
                    DB::raw("MONTH(tanggal)"),
                ]);
      
        $result = [];
        foreach($inv->get() as $val){
            $monthNumber = (int)$val->bulan;
            $monthName = date('M', mktime(0, 0, 0, $monthNumber, 1)); // Convert numeric month to 3-letter abbreviation
            
            $result[] = [
                'label'     => $monthName,
                'nilai'     => (float) $val->nilai_perolehan,
                'jumlah'    => (float) $val->jml_barang,
            ];
        }
        // return response()->json($result); 
        return  $result;
    }

    
    

    
    

    // public function barTrouble(Request $request)
    // {
    //     $year = date("Y");
    //     $inv = ItTrouble::select([ 
    //                 DB::raw ("MONTH(tanggal)as bulan"),
    //                 DB::raw("COUNT(id) AS jumlah_trouble"),
    //                 DB::raw("COUNT(id) AS jml_barang"),
    //             ])
    //             ->whereYear('tanggal', $year)
    //             ->groupBy([
    //                 DB::raw("MONTH(tanggal)"),
    //             ]);
    //     $bln = array();
    //     while ($row2 = odbc_fetch_array($inv)){ 
    //         $bln[$row2['TK']] = $row2['TK'];
    //         $datajual[] = array(
    //             'jumlah_trouble' =>  $row2['jumlah_trouble'],
    //             'tk' =>  $row2['TK'],
    //             'bln' =>  $row2['BlnDo'],
    //         );
    //     }
    //     $chart3 = array();
    //     $x = 0;
    //     foreach ($bln as $value) {
    //         $chart3[] = array(
    //             'name' => $value,
    //             'type' => "column",
    //         );
    //         foreach ($datajual as $v_dt) {
    //             if($v_dt['tk'] == $value){
    //                 if(!isset($chart3[$x]['data'])){
    //                     $chart3[$x]['data'] = array(
    //                         (int) $v_dt['jumlah_trouble'],
    //                     );
    //                 }else{
    //                     array_push($chart3[$x]['data'], (int) $v_dt['jumlah_trouble']);
    //                 }
    //             }
    //         }
    //         $x++;
    //     }
        
    //     $line = array(
    //         'name' => "Total Jual Tunai dan Kredit",
    //         'type' => "spline",
    //     );
    
    //     for ($i = 1; $i <= 12; $i++) {
    //         $jml = 0;
    //         foreach ($datajual as $v_dt) {
    //             if((int) $v_dt['bln']===$i){
    //                 $jml = $jml + (int) $v_dt['jumlah_trouble'];
    //             }
    //         }
    //         if(!isset($ar_jml['data'])){
    //             $ar_jml['data'] = array(
    //                 (int) $jml,
    //             );
    //         }else{
    //             array_push($ar_jml['data'], (int) $jml);
    //         }        
    //     }
    //     $res_line = $line + $ar_jml;
    //     array_push($chart3, $res_line);
        
        
    //     $pie = array(
    //         'name' => "Total Jual Tunai dan Kredit Semua Bulan",
    //         'type' => "pie",
    //         'center' => array(
    //                         25,
    //                         25
    //                     ),
    //         'size' => 80,
    //     );
        
    //     $no = 0;
    //     foreach ($bln as $value){
    //         $jml_pie = 0;
    //         foreach ($datajual as $v_dt) {
    //             if($v_dt['tk'] == $value){
    //                 $jml_pie = $jml_pie + (int) $v_dt['jumlah_trouble'];
    //             }
    //         }
    //         if(!isset($ar_jml_pie['data'])){
    //             $ar_jml_pie['data'][] = array(
    //                 'name' => ucfirst($value),
    //                 'y' => (int) $jml_pie,
    //                 'color' => '#4572a7',
    //             );
    //         }else{
    //             $arr = array(
    //                 'name' => ucfirst($value),
    //                 'y' => (int) $jml_pie,
    //                 'color' => '#aa4643'
    //             );
    //             array_push($ar_jml_pie['data'], $arr);
    //         }     
    //         $no++;
    //     }
    //     $res_pie = $pie + $ar_jml_pie;
    //     array_push($chart3, $res_pie);
        
    //     $dtchart3 =  json_encode($chart3);
    //     return $dtchart3;
    // }

}
