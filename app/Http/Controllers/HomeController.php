<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inputlogistik;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    //

   public function index(){
        return view('home.index');
    }
    public function grafik()
    {
        $harga= Inputlogistik::select(DB::raw("CAST(SUM(brgHarga) as int) as harga"))
        ->GroupBy(DB::raw("Month(brgTanggalTerima)"))
        
        ->pluck('harga');
        //dd($harga);

        $bulan=Inputlogistik::select(DB::raw("DATENAME(month ,brgTanggalTerima) as bulan"))
        ->groupBy(DB::raw("DATENAME(month ,brgTanggalTerima)"))
        ->pluck('bulan');
        //dd($bulan);
        return view('home.index',compact('harga','bulan'));
    }
}
