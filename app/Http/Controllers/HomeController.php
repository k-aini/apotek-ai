<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VwInputlogistik;
use Illuminate\Support\Facades\DB;
use App\Models\Rapat;
use App\Models\User;

class HomeController extends Controller
{
    //

   public function index(){
        

        return view('home.index', [
            'rapat' => Rapat::where ('aktif',1),
            'user'  => User::all(),

        ]);
    }
   
    public function grafik()
    {
        $harga= VwInputlogistik::select(DB::raw("CAST(SUM(brgHarga) as int) as harga"))
        ->GroupBy(DB::raw("Month(brgTanggalTerima)"))
        
        ->pluck('harga');
        //dd($harga);

        $bulan=VwInputlogistik::select(DB::raw("DATENAME(month ,brgTanggalTerima) as bulan"))
        ->groupBy(DB::raw("DATENAME(month ,brgTanggalTerima)"))
        ->pluck('bulan');
        //dd($bulan);
        return view('home.index',compact('harga','bulan'));
    }
}
