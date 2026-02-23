<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\GiziBahanOut;
use App\Models\Inputaset;
use App\Models\Logistik_masuk;
use App\Models\ItTrouble;
use App\Models\SarprasTrouble;
use App\Models\ItTroubleData;
use App\Models\SosialDetail;
use App\Models\GiziBahanInput;
use App\Models\GiziPermintaanKs;
use App\Models\MutuTrnIndikator;
use App\Models\SosialSaldo;
use Illuminate\Support\Facades\DB;
use App\Models\Rapat;
use App\Models\RapatPeserta;
use App\Models\User;
use Carbon\Carbon;
use Yajra\DataTables\DataTablesServiceProvider;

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
       

             
        if ($user->group_id == 1 || $user->group_id == 8) {
            //undangan rapat
                $rapatQuery = Rapat::where('aktif', 1)->get();
            //penerimaan gizi
                $penerimaangizi = GiziBahanOut::where('validasi', '=', 1)
                            ->where('diterima','=',0) 
                            ->get();
            //permintaan rapat
                $permintaanRapat = DB::table('booking_rapat')
                            ->select('booking_rapat.*')
                            ->where('approval', 0); 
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

                $permintaanRapat = DB::table('booking_rapat')
                                    ->select('booking_rapat.*')
                                    ->where('approval', 0)
                                    ->where(function($query) {
                                        $query->where('created_by', Auth::user()->name)
                                            ->orWhere('approval_by', Auth::user()->name);
                                    });
                                    
       
        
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
    else if (Auth::user()->unit==23||Auth::user()->unit==34){
        return view('home.sarpras', $data);
    }
    else if (Auth::user()->unit==82){
        return view('home.mutu', $data);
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

//---------------------------IT------------------------------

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
        $bulan_tahun = $request->bulan_tahun;
        $dateParts = explode('-', $bulan_tahun); 
        $Bln = $dateParts[0];
        $year = $dateParts[1];

       // $year = date("Y");
       // $Bln=date("m");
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

        $bulan_tahun = $request->bulan_tahun;
        $dateParts = explode('-', $bulan_tahun); 
        $Bln = $dateParts[0];
        $year = $dateParts[1];


        // $year = date("Y");
        // $Bln=date("m");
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

    public function barMaintenanceLama(Request $request)
    {
        try {
            $bulanTahun = $request->input('bulan_tahun');
    
            // Validate the format of the input
            if (!preg_match('/^(0[1-9]|1[0-2])-\d{4}$/', $bulanTahun)) {
                throw new \Exception('Invalid date format.');
            }
    
            // Parse the date input
            $date = Carbon::createFromFormat('m-Y', $bulanTahun);
    
            // Query the database
            $data = DB::select("
                SELECT COUNT(id) AS jumlah, MONTH(tgl_pengecekan) AS bulan, nama 
                FROM itMaintenance
                WHERE status = 2 
                AND YEAR(tgl_pengecekan) = ?
                GROUP BY MONTH(tgl_pengecekan), nama",
                [$date->year]
            );
    
            // Check the data structure
            if (!$data) {
                throw new \Exception('No data found.');
            }
    
            // Return the data as JSON
            return response()->json($data);
    
        } catch (\Exception $e) {
            // Return an error message if something goes wrong
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function barMaintenance(Request $request)
    {
        try {
            $bulanTahun = $request->input('bulan_tahun');
    
            if (!preg_match('/^(0[1-9]|1[0-2])-\d{4}$/', $bulanTahun)) {
                throw new \Exception('Invalid date format.');
            }
            $date = Carbon::createFromFormat('m-Y', $bulanTahun);
    
            $data = DB::select("
                SELECT COUNT(id) AS jumlah, MONTH(tgl_pengecekan) AS bulan, nama
                FROM itMaintenance
                WHERE status = 2 
                AND YEAR(tgl_pengecekan) = ?
                GROUP BY MONTH(tgl_pengecekan), nama
                ORDER BY nama, MONTH(tgl_pengecekan)",
                [$date->year]
            );
    
            return response()->json($data);
    
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    public function barTroubleBulananData(Request $request) {
        // Ekstrak tahun dan bulan dari permintaan jika diperlukan
        // $tahun = date("Y");
        // $bulan = date("m");
        $bulan_tahun = $request->bulan_tahun;
        $dateParts = explode('-', $bulan_tahun); 
        $bulan = $dateParts[0];
        $tahun = $dateParts[1];
        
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
        $bulan_tahun = $request->bulan_tahun;
        $dateParts = explode('-', $bulan_tahun); 
        $Bln = $dateParts[0];
        $year = $dateParts[1];

        // $year = date("Y");
        // $Bln=date("m");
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

//---------------------------SOSIAL------------------------------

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

//---------------------------GIZI-----------------------------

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

//---------------------------SARPRAS------------------------------
    public function barTroubleSarpras(Request $request){
        $year = date("Y");
        $inv = SarprasTrouble::select([ 
                    DB::raw ("MONTH(tanggal)as bulan"),
                    DB::raw("COUNT(id) AS nilai_perolehan"),
                    DB::raw("COUNT(id) AS jml_barang"),
                ])
                ->whereYear('tanggal', $year)
                ->where('is_medis',0)
                ->groupBy([
                    DB::raw("MONTH(tanggal)"),
                ]);
      
        $result = [];
        foreach($inv->get() as $val){
            $monthNumber = (int)$val->bulan;
            $monthName = date('M', mktime(0, 0, 0, $monthNumber, 1)); 
            
            $result[] = [
                'label'     => $monthName,
                'nilai'     => (float) $val->nilai_perolehan,
                'jumlah'    => (float) $val->jml_barang,
            ];
        }
        // return response()->json($result); 
        return  $result;
    }

    public function barTroubleBulananSarpras(Request $request){
        $bulan_tahun    = $request->bulan_tahun;
        $dateParts      = explode('-', $bulan_tahun); 
        $Bln            = $dateParts[0];
        $year           = $dateParts[1];

        // $year = date("Y");
        // $Bln=date("m");
        $inv = SarprasTrouble::select([ 
            'nama_barang',
            DB::raw("COUNT(id) AS nilai_perolehan"),
            DB::raw("COUNT(id) AS jml_barang"),
        ])
        ->where('is_medis',0)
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
    
    public function getTableBarTroubleSarpras(Request $request){
        $selectedMonth = $request->selectedMonth;
        $selectedYear = date('Y'); 
        $data = SarprasTrouble::with(['DetailBarang','unit','ruangan'])
            ->where('is_medis',0)
            ->whereYear('tanggal', $selectedYear)  
            ->whereMonth('tanggal', date_parse($selectedMonth)['month']) 
            ->get();
        return response()->json($data);
    }
    public function pieTroubleUnitSarpras(Request $request){
        // $year = date("Y");
        // $Bln=date("m");
        $bulan_tahun = $request->bulan_tahun;
        $dateParts = explode('-', $bulan_tahun); 
        $Bln = $dateParts[0];
        $year = $dateParts[1];
        $inv = SarprasTrouble::with(['DetailBarang','unit','ruangan'])
                ->select([ 
            'unit_id',
            DB::raw("COUNT(id) AS nilai_perolehan"),
        ])
        ->where('is_medis',0)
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
        return $result;
    }
    public function barMaintenanceSarpras(Request $request)
    {
        try {
            $bulanTahun = $request->input('bulan_tahun');
    
            if (!preg_match('/^(0[1-9]|1[0-2])-\d{4}$/', $bulanTahun)) {
                throw new \Exception('Invalid date format.');
            }
            $date = Carbon::createFromFormat('m-Y', $bulanTahun);
    
            $data = DB::select("
                SELECT COUNT(id) AS jumlah, MONTH(tgl_pengecekan) AS bulan, nama
                FROM sarprasMaintenance
                WHERE status = 11 
                AND YEAR(tgl_pengecekan) = ?
                GROUP BY MONTH(tgl_pengecekan), nama
                ORDER BY nama, MONTH(tgl_pengecekan)",
                [$date->year]
            );
    
            return response()->json($data);
    
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

//---------------------------ATEM------------------------------
    public function barTroubleAtem(Request $request){
        $year = date("Y");
        $inv = SarprasTrouble::select([ 
                    DB::raw ("MONTH(tanggal)as bulan"),
                    DB::raw("COUNT(id) AS nilai_perolehan"),
                    DB::raw("COUNT(id) AS jml_barang"),
                ])
                ->whereYear('tanggal', $year)
                ->where('is_medis',1)
                ->groupBy([
                    DB::raw("MONTH(tanggal)"),
                ]);
      
        $result = [];
        foreach($inv->get() as $val){
            $monthNumber = (int)$val->bulan;
            $monthName = date('M', mktime(0, 0, 0, $monthNumber, 1)); 
            
            $result[] = [
                'label'     => $monthName,
                'nilai'     => (float) $val->nilai_perolehan,
                'jumlah'    => (float) $val->jml_barang,
            ];
        } 
        return  $result;
    }

    public function barTroubleBulananAtem(Request $request){
        $bulan_tahun    = $request->bulan_tahun;
        $dateParts      = explode('-', $bulan_tahun); 
        $Bln            = $dateParts[0];
        $year           = $dateParts[1];

        $inv = SarprasTrouble::select([ 
            'nama_barang',
            DB::raw("COUNT(id) AS nilai_perolehan"),
            DB::raw("COUNT(id) AS jml_barang"),
        ])
        ->where('is_medis',1)
        ->whereYear('tanggal', $year)
        ->whereMonth('tanggal', $Bln) 
        ->groupBy('nama_barang'); 
        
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
    
    public function getTableBarTroubleAtem(Request $request){
        $selectedMonth = $request->selectedMonth;
        $selectedYear = date('Y'); 
        $data = SarprasTrouble::with(['DetailBarang','unit','ruangan'])
            ->where('is_medis',1)
            ->whereYear('tanggal', $selectedYear)  
            ->whereMonth('tanggal', date_parse($selectedMonth)['month']) 
            ->get();
        return response()->json($data);
    }
    public function pieTroubleUnitAtem(Request $request){
        // $year = date("Y");
        // $Bln=date("m");
        $bulan_tahun = $request->bulan_tahun;
        $dateParts = explode('-', $bulan_tahun); 
        $Bln = $dateParts[0];
        $year = $dateParts[1];
        $inv = SarprasTrouble::with(['DetailBarang','unit','ruangan'])
                ->select([ 
            'unit_id',
            DB::raw("COUNT(id) AS nilai_perolehan"),
        ])
        ->where('is_medis',1)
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
        return $result;
    }

    public function barMaintenanceAtem(Request $request)
    {
        try {
            $bulanTahun = $request->input('bulan_tahun');
    
            if (!preg_match('/^(0[1-9]|1[0-2])-\d{4}$/', $bulanTahun)) {
                throw new \Exception('Invalid date format.');
            }
            $date = Carbon::createFromFormat('m-Y', $bulanTahun);
    
            $data = DB::select("
                SELECT COUNT(id) AS jumlah, MONTH(tgl_pengecekan) AS bulan, nama
                FROM AtemMaintenance
                WHERE status = 22 
                AND YEAR(tgl_pengecekan) = ?
                GROUP BY MONTH(tgl_pengecekan), nama
                ORDER BY nama, MONTH(tgl_pengecekan)",
                [$date->year]
            );
    
            return response()->json($data);
    
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
//---------------------------MUTU------------------------------
    public function barHomeIndikator(Request $request)
    {
        try {
            $bulanTahun = $request->input('bulan_tahun');

            if (!preg_match('/^(0[1-9]|1[0-2])-\d{4}$/', $bulanTahun)) {
                throw new \Exception('Invalid date format.');
            }

            $date = Carbon::createFromFormat('m-Y', $bulanTahun);

            $data = DB::select("
                SELECT 
                    dbo.mutuIndikator.nama, 
                    SUM(dbo.mutuTrnIndikator.num) AS total_num,
                    SUM(dbo.mutuTrnIndikator.denum) AS total_denum,
                    dbo.mutuIndikator.formula,
                    CASE 
                        WHEN dbo.mutuIndikator.formula = 1 THEN 
                            CASE 
                                WHEN SUM(dbo.mutuTrnIndikator.denum) > 0 THEN 
                                    (SUM(dbo.mutuTrnIndikator.num) / CAST(SUM(dbo.mutuTrnIndikator.denum) AS FLOAT)) * 100
                                ELSE 
                                    0
                            END
                        ELSE 
                            SUM(dbo.mutuTrnIndikator.num)
                    END AS nilai
                FROM 
                    dbo.mutuIndikator
                INNER JOIN 
                    dbo.mutuTrnIndikator ON dbo.mutuIndikator.id = dbo.mutuTrnIndikator.indikator_id
                    WHERE
                                    MONTH(dbo.mutuTrnIndikator.tgl_tran) = ?
                                    AND YEAR(dbo.mutuTrnIndikator.tgl_tran) = ?
                GROUP BY 
                    dbo.mutuIndikator.nama, 
                    dbo.mutuIndikator.formula",
                [$date->month, $date->year]);

            return response()->json($data);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function barIndikatorUnit(Request $request)
    {
        // Ensure the request is AJAX
        if (!$request->ajax()) {
            return redirect('');
        }

        // Extract the month and year from the request
         $bulan_tahun = $request->bulan_tahun;

       // $bulan_tahun ='08-2024';
        $dateParts = explode('-', $bulan_tahun); 
        $month = $dateParts[0];
        $year = $dateParts[1];

        $data = DB::select("
                SELECT  dbo.mutuUnit.nama, 
                        dbo.mutuKirimIndikator.tanggal, 
                        dbo.mutuIndikator.nama AS nama_indikator, 
                        dbo.mutuKirimIndikator.capaian, 
                        dbo.mutuKirimIndikator.telat, 
                        dbo.mutuKirimIndikator.bulan, 
                        dbo.mutuKirimIndikator.tahun, 
                        dbo.mutuUnit.id as unit_id,
                        dbo.mutuKirimIndikator.validasi_pj,
                        CASE 
                            WHEN MONTH(dbo.mutuKirimIndikator.tanggal) = ? AND YEAR(dbo.mutuKirimIndikator.tanggal) = ? THEN 0
                            ELSE 1
                        END AS is_previous_month
                FROM dbo.mutuKirimIndikator 
                INNER JOIN dbo.mutuIndikator ON dbo.mutuKirimIndikator.indikator_id = dbo.mutuIndikator.id 
                RIGHT OUTER JOIN dbo.mutuUnit ON dbo.mutuKirimIndikator.unit_id = dbo.mutuUnit.id
                WHERE (
                    (MONTH(dbo.mutuKirimIndikator.tanggal) = ? AND YEAR(dbo.mutuKirimIndikator.tanggal) = ?)
                    OR (MONTH(dbo.mutuKirimIndikator.tanggal) = ? AND YEAR(dbo.mutuKirimIndikator.tanggal) = ?)
                    OR dbo.mutuKirimIndikator.tanggal IS NULL);
            ", [$month, $year, $month, $year, $month - 1, $year]);


        return Datatables()::of($data)

        ->addColumn('unit', function ($data) {
            $link = '<center>' .
                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                '<a href="#"' .
                ' data-bs-toggle="modal"' .
                ' data-title="Tambah Data:  '.$data->nama.'"' .
                ' data-post-id="' . $data->unit_id . '"' .
                ' data-action-url="mutu"' .
                ' data-bs-target="#form-modal">' .
                $data->nama .
                '</a>' .
                '</div>' .
                '</center>';
            return $link;
        })
           
            ->addColumn('pengiriman', function ($data) {
                if($data->telat==1){
                    $pengiriman='Telat kirim';
                }
                else{
                    $pengiriman='Tepat Waktu';
                }
                return $pengiriman;
            })
            
            ->rawColumns(['pengiriman'])
            ->make(true);
    }

    public function formDetail(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user = Auth::user();
        $data = MutuTrnIndikator::where('id', $request->id)->first();
        return view('home.formDetail', [
            'data'              => $data,
        ]);
    }

    public function pieChartMutu(Request $request) {
       
        $bulan_tahun ='08-2024';
        $dateParts = explode('-', $bulan_tahun); 
        $month = $dateParts[0];
        $year = $dateParts[1];
    
        // Fetch the data
        $data = DB::select("
        SELECT TOP 10
            dbo.barang_unit.id,
            dbo.barang_unit.nama AS nama_unit,
            ISNULL(AVG(CAST(dbo.mutuTrnIndikator.num AS FLOAT) / CAST(dbo.mutuTrnIndikator.denum AS FLOAT) * 100), 0) AS nilai_avg
        FROM 
            dbo.barang_unit
        LEFT JOIN 
            dbo.mutuIndikator ON dbo.barang_unit.id = dbo.mutuIndikator.unit_id
        LEFT JOIN 
            dbo.mutuTrnIndikator ON dbo.mutuIndikator.id = dbo.mutuTrnIndikator.indikator_id 
            AND MONTH(dbo.mutuTrnIndikator.tgl_tran) = ? 
            AND YEAR(dbo.mutuTrnIndikator.tgl_tran) = ?
        GROUP BY 
            dbo.barang_unit.nama, dbo.barang_unit.id
        HAVING 
            ISNULL(AVG(CAST(dbo.mutuTrnIndikator.num AS FLOAT) / CAST(dbo.mutuTrnIndikator.denum AS FLOAT) * 100), 0) > 0
        ORDER BY 
            nilai_avg ASC
        ", [$month, $year]);
    
    
        // Prepare the result array
        $result = [];
        foreach($data as $val) {
            $result[] = [
                'label' => $val->nama_unit,
                'nilai' => (float) $val->nilai_avg,
            ];
        }
    
        // Return the result as JSON
        return response()->json($result);
    }  
    public function pieChartMutuRendah(Request $request) {
       
        $bulan_tahun ='08-2024';
        $dateParts = explode('-', $bulan_tahun); 
        $month = $dateParts[0];
        $year = $dateParts[1];
    
        // Fetch the data
        $data = DB::select("
        SELECT TOP 10
            dbo.barang_unit.id,
            dbo.barang_unit.nama AS nama_unit,
            ISNULL(AVG(CAST(dbo.mutuTrnIndikator.num AS FLOAT) / CAST(dbo.mutuTrnIndikator.denum AS FLOAT) * 100), 0) AS nilai_avg
        FROM 
            dbo.barang_unit
        LEFT JOIN 
            dbo.mutuIndikator ON dbo.barang_unit.id = dbo.mutuIndikator.unit_id
        LEFT JOIN 
            dbo.mutuTrnIndikator ON dbo.mutuIndikator.id = dbo.mutuTrnIndikator.indikator_id 
            AND MONTH(dbo.mutuTrnIndikator.tgl_tran) = ? 
            AND YEAR(dbo.mutuTrnIndikator.tgl_tran) = ?
        GROUP BY 
            dbo.barang_unit.nama, dbo.barang_unit.id
        HAVING 
            ISNULL(AVG(CAST(dbo.mutuTrnIndikator.num AS FLOAT) / CAST(dbo.mutuTrnIndikator.denum AS FLOAT) * 100), 0) > 0
        ORDER BY 
            nilai_avg DESC
        ", [$month, $year]);
    
    
        // Prepare the result array
        $result = [];
        foreach($data as $val) {
            $result[] = [
                'label' => $val->nama_unit,
                'nilai' => (float) $val->nilai_avg,
            ];
        }
    
        // Return the result as JSON
        return response()->json($result);
    }  
    
    public function barHomeIndikatorMasing(Request $request)
    {
        try {
            $bulanTahun = $request->input('bulan_tahun');
            $unit_mutu=Auth::user()->unit_mutu;


            if (!preg_match('/^(0[1-9]|1[0-2])-\d{4}$/', $bulanTahun)) {
                throw new \Exception('Invalid date format.');
            }

            $date = Carbon::createFromFormat('m-Y', $bulanTahun);

            $data = DB::select("
                SELECT        dbo.mutuIndikator.nama, SUM(dbo.mutuTrnIndikator.num) AS total_num, SUM(dbo.mutuTrnIndikator.denum) AS total_denum, dbo.mutuIndikator.formula, 
                         CASE WHEN dbo.mutuIndikator.formula = 1 THEN CASE WHEN SUM(dbo.mutuTrnIndikator.denum) > 0 THEN (SUM(dbo.mutuTrnIndikator.num) / CAST(SUM(dbo.mutuTrnIndikator.denum) AS FLOAT)) 
                         * 100 ELSE 0 END ELSE SUM(dbo.mutuTrnIndikator.num) END AS nilai, dbo.mutuUnit.id AS unit_mutu
                    FROM            dbo.mutuIndikator INNER JOIN
                                            dbo.mutuTrnIndikator ON dbo.mutuIndikator.id = dbo.mutuTrnIndikator.indikator_id INNER JOIN
                                            dbo.mutuIndikatorUnit ON dbo.mutuTrnIndikator.indikator_unit_id = dbo.mutuIndikatorUnit.id INNER JOIN
                                            dbo.mutuUnit ON dbo.mutuIndikatorUnit.unit_id = dbo.mutuUnit.id
                    WHERE        (MONTH(dbo.mutuTrnIndikator.tgl_tran) = ?) AND (YEAR(dbo.mutuTrnIndikator.tgl_tran) = ?)
                    and dbo.mutuUnit.id=?
                    GROUP BY dbo.mutuIndikator.nama, dbo.mutuIndikator.formula, dbo.mutuUnit.id",
                [$date->month, $date->year, $unit_mutu]);

            return response()->json($data);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function barIndikatorUnitMasing(Request $request)
    {
        // Ensure the request is AJAX
        if (!$request->ajax()) {
            return redirect('');
        }

        // Extract the month and year from the request
         $bulan_tahun = $request->bulan_tahun;
         $unit_mutu=Auth::user()->unit_mutu;

       // $bulan_tahun ='08-2024';
        $dateParts = explode('-', $bulan_tahun); 
        $month = $dateParts[0];
        $year = $dateParts[1];

        $data = DB::select("
                SELECT  
                dbo.mutuUnit.nama, 
                dbo.mutuUnit.id AS unit_mutu,
                dbo.mutuKirimIndikator.tanggal, 
                dbo.mutuIndikator.nama AS nama_indikator, 
                dbo.mutuKirimIndikator.capaian, 
                dbo.mutuKirimIndikator.telat, 
                dbo.mutuKirimIndikator.bulan, 
                dbo.mutuKirimIndikator.tahun, 
                dbo.mutuUnit.id AS unit_id,
                dbo.mutuKirimIndikator.validasi_pj,
                CASE 
                    WHEN MONTH(dbo.mutuKirimIndikator.tanggal) = ? AND YEAR(dbo.mutuKirimIndikator.tanggal) = ? THEN 0
                    ELSE 1
                END AS is_previous_month
            FROM 
                dbo.mutuKirimIndikator 
            INNER JOIN 
                dbo.mutuIndikator ON dbo.mutuKirimIndikator.indikator_id = dbo.mutuIndikator.id 
            RIGHT OUTER JOIN 
                dbo.mutuUnit ON dbo.mutuKirimIndikator.unit_id = dbo.mutuUnit.id
            WHERE 
                dbo.mutuUnit.id = ? AND
                (
                    (MONTH(dbo.mutuKirimIndikator.tanggal) = ? AND YEAR(dbo.mutuKirimIndikator.tanggal) = ?)
                    OR (MONTH(dbo.mutuKirimIndikator.tanggal) = ? AND YEAR(dbo.mutuKirimIndikator.tanggal) = ?)
                    OR dbo.mutuKirimIndikator.tanggal IS NULL
                );", [$month, $year,$unit_mutu, $month, $year, $month - 1, $year]);


        return Datatables()::of($data)

        ->addColumn('unit', function ($data) {
            $link = '<center>' .
                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                '<a href="#"' .
                ' data-bs-toggle="modal"' .
                ' data-title="Tambah Data:  '.$data->nama.'"' .
                ' data-post-id="' . $data->unit_id . '"' .
                ' data-action-url="mutu"' .
                ' data-bs-target="#form-modal">' .
                $data->nama .
                '</a>' .
                '</div>' .
                '</center>';
            return $link;
        })
           
            ->addColumn('pengiriman', function ($data) {
                if($data->telat==1){
                    $pengiriman='Telat kirim';
                }
                else{
                    $pengiriman='Tepat Waktu';
                }
                return $pengiriman;
            })
            
            ->rawColumns(['pengiriman'])
            ->make(true);
    } 
    


}
