<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\GiziBahanOut;
use App\Models\Inputaset;
use App\Models\Logistik_masuk;
use App\Models\ItTrouble;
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
            $result[] = [
                'label'     => $val->bulan,
                'nilai'     => (float) $val->nilai_perolehan,
                'jumlah'    => (float) $val->jml_barang,
            ];
        }
        // return response()->json($result); 
        return  $result;
    }

}
