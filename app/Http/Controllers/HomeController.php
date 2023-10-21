<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\VwInputlogistik;
use App\Models\Inputaset;
use App\Models\Logistik_masuk;
use Illuminate\Support\Facades\DB;
use App\Models\Rapat;
use App\Models\RapatPeserta;
use App\Models\User;
use Carbon\Carbon;

class HomeController extends Controller
{
    //

//    public function index(){
        
        
//         return view('home.index', [
//             $user    = Auth::user(),
//             $oneMonthAgo = Carbon::now()->subMonth(),
//             if($user->group_id == 1||$user->group_id == 8){
            
//             }else{
                
//             }
//             'rapat'         => Rapat::where ('aktif',1)
//                                 ->where ('aktif',1),
//             'user'          => User::all(),

//             'permintaan'    =>DB::table('logistik_permintaan')
//                                 ->select('logistik_permintaan.*')
//                                 ->where('tgl', '>=', $oneMonthAgo)
//                                 ->whereIn('approval', [0, 1]),

//         ]);
//     }

public function index(){
    $user = Auth::user();
    $oneMonthAgo = Carbon::now()->subMonth();

    $permintaanQuery = DB::table('logistik_permintaan')
        ->select('logistik_permintaan.*')
        ->where('tgl', '>=', $oneMonthAgo)
        ->whereIn('approval', [0, 1]);

    $permintaanRapat = DB::table('booking_rapat')
        ->select('booking_rapat.*')
        ->where('approval', 0);

    if ($user->group_id == 1 || $user->group_id == 8) {
        $rapatQuery = Rapat::where('aktif', 1)->get();
    } else {
      
        $rapatQuery = RapatPeserta::with(['rapat'])
                                    ->where('id_group', '=', $user->group_id)
                                    ->whereHas('rapat', function($query) {
                                        $query->where('aktif', 1)
                                        ->whereDate('tgl', '>=', now());
        });
       
    }


    $data = [
        'user' => $user,
        'rapat' => $rapatQuery,
        'permintaan' => $permintaanQuery->get(),
        'permintaanRapat'=>$permintaanRapat->get(),

        //Url
        'urlUndangan'       =>url('absen/'),
        'urlrapat'          =>url('bookingrapat/'),
        'urlPermintaanLog'  =>url('permintaanlogistik/'),
    ];

    return view('home.index', $data);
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

}
