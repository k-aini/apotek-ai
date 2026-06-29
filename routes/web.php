<?php

use App\CustomClass\Clinic;
use App\Http\Controllers\AsuransiController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BarangKategoriController;
use App\Http\Controllers\BarangSupplierController;
use App\Http\Controllers\BarangGolonganController;
use App\Http\Controllers\BarangJenisController;
use App\Http\Controllers\BarangUnitController;
use App\Http\Controllers\BarangSatuanController;
use App\Http\Controllers\RuanganController;
use App\Http\Controllers\CabangController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PegawaiJenisController;
use App\Http\Controllers\PoliController;
use App\Http\Controllers\PoliUmumController;
use App\Http\Controllers\ReferenceController;
use App\Http\Controllers\RegistrasiController;
use App\Http\Controllers\RptKunjunganController;
use App\Http\Controllers\RptAsetController;
use App\Http\Controllers\RptPendapatanController;
use App\Http\Controllers\RptTrendPenyakitController;
use App\Http\Controllers\RptGiziController;
use App\Http\Controllers\RptKasbonController;
use App\Http\Controllers\RptItController;
use App\Http\Controllers\RptLinenController;
use App\Http\Controllers\RptPasienController;
use App\Http\Controllers\TindakanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InputasetController;
use App\Http\Controllers\KoreksiasetController;
use App\Http\Controllers\PemusnahanAsetController;


use App\Http\Controllers\MutasioutController;
use App\Http\Controllers\MutasiinController;
use App\Http\Controllers\PenempatanruanganController;
use App\Http\Controllers\ApprovalmutasiasetController;
use App\Http\Controllers\FormPinjamController;
use App\Http\Controllers\FormKembaliController;

use App\Http\Controllers\ApprovalmutasiLogistikController;
use App\Http\Controllers\PenempatanLogistikController;
use App\Http\Controllers\MutasioutLogistikController;
use App\Http\Controllers\MutasiinLogistikController;
use App\Http\Controllers\InputlogistikController;
use App\Http\Controllers\PermintaanLogistikController;
use App\Http\Controllers\LogistikPakaiController;
use App\Http\Controllers\RptLogistikController;
use App\Http\Controllers\HiasanPemberianController;

use App\Http\Controllers\AntrianController;
use App\Http\Controllers\PesanMakananController;

use App\Http\Controllers\RapatJenisController;
use App\Http\Controllers\AbsenRapatController; 
use App\Http\Controllers\BookingRapatController;
use App\Http\Controllers\LaporanRapatController;

use App\Http\Controllers\GiziBahanController;
use App\Http\Controllers\GiziMenuController;
use App\Http\Controllers\GiziMenuKsController;
use App\Http\Controllers\GiziInputBahanController;
use App\Http\Controllers\GiziOutBahanController;
use App\Http\Controllers\GiziMusnahBahanController;
use App\Http\Controllers\GiziPenerimaanController;
use App\Http\Controllers\GiziTesterController;
use App\Http\Controllers\GiziSkalaComstockController;
use App\Http\Controllers\GiziPermintaanKsController;

use App\Http\Controllers\KasbonController;
use App\Http\Controllers\MasterMaintenaceController;
use App\Http\Controllers\MaintenaceController;
use App\Http\Controllers\IpController;
use App\Http\Controllers\TroubleController;
use App\Http\Controllers\TroubleDataController;
use App\Http\Controllers\JenisAplikasiController;
use App\Http\Controllers\ItDailyController;


use App\Http\Controllers\SosialMasterController;
use App\Http\Controllers\SosialDetailController;
use App\Http\Controllers\SosialSerahController;

use App\Http\Controllers\LinenJenisController;
use App\Http\Controllers\LinenBeliController;
use App\Http\Controllers\LinenMutasiController;
use App\Http\Controllers\LinenCuciController;
use App\Http\Controllers\LinenMusganController;

use App\Http\Controllers\SarprasMasterController;
use App\Http\Controllers\SarprasMaintenaceController;
use App\Http\Controllers\SarprasTroubleController;
use App\Http\Controllers\RptSarprasController;
use App\Http\Controllers\SarprasTroubleMedisController;
use App\Http\Controllers\AtemMaintenaceController;
use App\Http\Controllers\AtemMasterController;
use App\Http\Controllers\MutuMasterController;
use App\Http\Controllers\MutuIndikatorController;
use App\Http\Controllers\RptMutuController;

use App\Http\Controllers\PpiMasterController;
use App\Http\Controllers\PpiController;
use App\Http\Controllers\RptPpiController;
use App\Http\Controllers\RptLaboratoriumController;
use App\Http\Controllers\RptRadController;
use App\Http\Controllers\RptEklaimeController;


use App\Http\Controllers\InputICDController;

use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\JadwalrapatController;
use App\Http\Controllers\DicomtojpgController;
use App\Http\Controllers\ExplorerOrthancController;
use App\Http\Controllers\ErmRadiologyController;
use App\Http\Controllers\TemplateRadiologyController;
use App\Http\Controllers\MenuJualController;

use App\Http\Controllers\BillingCustomerController;
use App\Http\Controllers\BillingRawatJalanController;
use App\Http\Controllers\BillingFarmasiController;
use App\Http\Controllers\BillingOkController;



use App\Models\Pasien;
use App\Models\PoliPenunjang;
use App\Models\RE_ERM_RAD_IMAGE;
use App\Models\RAD_BACA;
use App\Models\RAD_HASIL;
use App\Models\TTD_LAB;
use App\Models\TEMP_IMPORTDATA;
use App\Models\PoliUmum;
use App\Models\Pegawai;
use App\Models\Mutasiaset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect('home');
});




Route::get('refresh', function (Request $request) {
    return response()->json(['message' => 'Halaman diperbarui.', 'status' => 200]);
})->name('refresh');

// Route::middleware(['auth:sanctum', 'verified'])->get('/dashboard', function () {
//     return view('dashboard');
// })->name('dashboard');

// Route untuk history mutasi aset
Route::get('historymutasiaset/{kdbrg}', function ($kdbrg) {
    
    $getdata = Mutasiaset::where('mbBrgKodeMutasi', '=', $kdbrg)->first();
    $gethistory = Mutasiaset::leftjoin('barangaset', 'brgKode', '=', 'mbBrgKode')
                    ->where('mbBrgKode', '=', $getdata->mbBrgKode)->get();
                    // return $gethistory;
    return view('aset.mutasiout.history', [
        'data' => $gethistory
    ]);
})->name('historymutasiaset');


Route::get('hasilradiologi/{notrans}/{nomer}', function ($notrans, $nomer) {
    $decryptedNotrans = Crypt::decrypt($notrans);
    $decryptedNomer = Crypt::decrypt($nomer);

    $d_img = RE_ERM_RAD_IMAGE::where('KD_TRANSAKSI', '=', $decryptedNotrans)->where('MRHNO', '=', $decryptedNomer)->get();
    $d_px  = TEMP_IMPORTDATA::where('TEMP_TRANS', '=', $decryptedNotrans)->where('TEMP_NOMER', '=', $decryptedNomer)->first();
    $d_pr  = RAD_HASIL::leftJoin('PRODUK', 'FMPPRODUK_ID', '=', 'MRHKD_PRODUK')
                      ->where('MRHNO_TRANSAKSI', '=', $decryptedNotrans)
                      ->where('MRHNOMER', '=', $decryptedNomer)->first();

    $imagePaths = [];
    
    foreach ($d_img as $img) {
        $c_path = ltrim($img['IMAGE'], './');
        $url = "http://53.2.0.1/SMG_RI/{$c_path}";

        if (@getimagesize($url)) {
            $content = @file_get_contents($url);
            if ($content !== false) {
                $i_data = base64_encode($content);
                $imagePaths[] = 'data:image/jpeg;base64,' . $i_data;
            } else {
                $imagePaths[] = 'nodata';
            }
        } else {
            $imagePaths[] = 'nodata';
        }
    }

    return view('k-dicom.explorer.gambarrad', [
        'd_img'  => $d_img,
        'd_px'   => $d_px,
        'd_pr'   => $d_pr,
        'i_path' => $imagePaths,
    ]);
});

Route::get('/show-barcode/{filename}', function ($filename) {
    $path = public_path('storage/itDaily/lab/' . $filename);

    if (!file_exists($path)) {
        abort(404);
    }
    return response()->file($path);
});

Route::get('QRATLM/{ran_id}', function ($ran_id) {
    $d_img = TTD_LAB::where('ran_id', '=', $ran_id)->first();
    return view('it.daily.tampilanttd', [
        'img'     => $d_img,
        'barcode' => !empty($d_img->ttd) ? url('/show-barcode/' . $d_img->ttd) : '',
    ]);
});


// Route untuk tampilan antrian admisi
Route::group([
    'prefix' => 'antrianadmisi',
], function () {
    Route::get('/', [AntrianController::class, 'index']);
    // Route::get('/formAdd', [UserController::class, 'formAdd']);
    // Route::get('/formEdit', [UserController::class, 'formEdit']);
    // Route::post('/tableMain', [UserController::class, 'tableMain']);
    // //Route::get('/profile', [UserController::class, 'profile']);
    // Route::middleware('can:Insert')->post('/insertData', [UserController::class, 'insertData']);
    // Route::middleware('can:Update')->post('/updateData', [UserController::class, 'updateData']);
    // Route::middleware('can:Delete')->post('/deleteData', [UserController::class, 'deleteData']);
    // Route::post('/getUserGroup', [UserController::class, 'getUserGroup']);
});


// Group Routes untuk modul yang memerlukan login aplikasi
Route::group([
    'middleware' => ['auth:sanctum', 'verified']
], function () {

    Route::group([
        'prefix' => 'home',
    ], function () {
       Route::get('/', [HomeController::class, 'index']);
       Route::get('/barPengeluaran', [HomeController::class, 'barPengeluaran']);
       Route::get('/barPengeluaranLogistik', [HomeController::class, 'barPengeluaranLogistik']);
       
       Route::get('/barTrouble', [HomeController::class, 'barTrouble']);
       Route::get('/barTroubleBulanan', [HomeController::class, 'barTroubleBulanan']);
       Route::get('/getTableBarTrouble', [HomeController::class, 'getTableBarTrouble']);
       Route::get('/pieTroubleUnit', [HomeController::class, 'pieTroubleUnit']);
       Route::get('/barMaintenance', [HomeController::class, 'barMaintenance']);

       Route::get('/barTroubleData', [HomeController::class, 'barTroubleData']);
       Route::get('/barTroubleBulananData', [HomeController::class, 'barTroubleBulananData']);
       Route::get('/getTableBarTroubleData', [HomeController::class, 'getTableBarTroubleData']);
       Route::get('/pieTroubleUnitData', [HomeController::class, 'pieTroubleUnitData']);

       Route::get('/barSosial', [HomeController::class, 'barSosial']);
       Route::get('/barSaldoSosial', [HomeController::class, 'barSaldoSosial']);
       Route::get('/barGiziPembelian', [HomeController::class, 'barGiziPembelian']);
       Route::get('/barGiziKs', [HomeController::class, 'barGiziKs']);


       Route::get('/barTroubleSarpras', [HomeController::class, 'barTroubleSarpras']);
       Route::get('/barTroubleBulananSarpras', [HomeController::class, 'barTroubleBulananSarpras']);
       Route::get('/getTableBarTroubleSarpras', [HomeController::class, 'getTableBarTroubleSarpras']);
       Route::get('/pieTroubleUnitSarpras', [HomeController::class, 'pieTroubleUnitSarpras']);
       Route::get('/barMaintenanceSarpras', [HomeController::class, 'barMaintenanceSarpras']);

       Route::get('/barTroubleAtem', [HomeController::class, 'barTroubleAtem']);
       Route::get('/barTroubleBulananAtem', [HomeController::class, 'barTroubleBulananAtem']);
       Route::get('/getTableBarTroubleAtem', [HomeController::class, 'getTableBarTroubleAtem']);
       Route::get('/pieTroubleUnitAtem', [HomeController::class, 'pieTroubleUnitAtem']);
       Route::get('/barMaintenanceAtem', [HomeController::class, 'barMaintenanceAtem']);

       Route::get('/barHomeIndikator', [HomeController::class, 'barHomeIndikator']);
       Route::post('/barIndikatorUnit', [HomeController::class, 'barIndikatorUnit']);
       Route::get('/barHomeIndikatorMasing', [HomeController::class, 'barHomeIndikatorMasing']);
       Route::post('/barIndikatorUnitMasing', [HomeController::class, 'barIndikatorUnitMasing']);
       Route::get('/formDetail', [HomeController::class, 'formDetail']);
       Route::get('/pieChartMutu', [HomeController::class, 'pieChartMutu']);
       Route::get('/pieChartMutuRendah', [HomeController::class, 'pieChartMutuRendah']);
    });

    Route::group([
        'prefix' => 'profile',
    ], function () {
        Route::get('/', [ProfileController::class, 'index']);    
        Route::post('/update_pegawai', [ProfileController::class, 'update_pegawai']);
        Route::post('/update_Password', [ProfileController::class, 'update_Password']);
    });
    Route::group([
        'prefix' => 'reference',
    ], function () {
        Route::get('/getKota', function (Request $request) {
            return getKota($request->prov_id);
        });
        Route::get('/getKecamatan', function (Request $request) {
            return getKecamatan($request->kota_id);
        });
        Route::get('/getKelurahan', function (Request $request) {
            return getKelurahan($request->kec_id);
        });
        Route::get('/getIcd9', [ReferenceController::class, 'getIcd9']);
        Route::get('/getIcd10', [ReferenceController::class, 'getIcd10']);
        Route::get('/getPasien', [ReferenceController::class, 'getPasien']);
        Route::get('/getPoli', [ReferenceController::class, 'getPoli']);
        Route::get('/getPoliSub', [ReferenceController::class, 'getPoliSub']);
        Route::get('/getDokter', [ReferenceController::class, 'getDokter']);
        Route::get('/getTindakan', [ReferenceController::class, 'getTindakan']);
        Route::get('/getBarangJenis', [ReferenceController::class, 'getBarangJenis']);
        Route::get('/getBarangkategori', [ReferenceController::class, 'getBarangkategori']);
        Route::get('/getBarangGolongan', [ReferenceController::class, 'getBarangGolongan']);
        Route::get('/getUnit', [ReferenceController::class, 'getUnit']);
        Route::get('/getUnitLinen', [ReferenceController::class, 'getUnitLinen']);
        Route::get('/getBarangSatuan', [ReferenceController::class, 'getBarangSatuan']);
        Route::get('/getSupplier', [ReferenceController::class, 'getSupplier']);
        Route::get('/getBarang', [ReferenceController::class, 'getBarang']);
        Route::get('/getKategori', [ReferenceController::class, 'getKategori']);
        Route::get('/getRuangan', [ReferenceController::class, 'getRuangan']);
        Route::get('/getGolongan', [ReferenceController::class, 'getGolongan']);
        Route::get('/getRptGolongan', [ReferenceController::class, 'getRptGolongan']);
        Route::get('/getBarangHiasan', [ReferenceController::class, 'getBarangHiasan']);
        // Route::get('/getGolongan', function (Request $request) {
        //     return getGolongan($request->kat_id);
        // });
        Route::get('/getJenis', [ReferenceController::class, 'getJenis']);
        Route::get('/getJenisaset', [ReferenceController::class, 'getJenisaset']);        
        Route::post('/getPoliRegistrasi', [ReferenceController::class, 'getPoliRegistrasi']);
        Route::post('/getKasir', [ReferenceController::class, 'getKasir']);
        Route::get('/getBarangformutasi', [ReferenceController::class, 'getBarangformutasi']);
        Route::get('/getBarangperunit', [ReferenceController::class, 'getBarangperunit']);
        Route::get('/getLogistik', [ReferenceController::class, 'getLogistik']);
        Route::get('/getLogistikformutasi', [ReferenceController::class, 'getLogistikformutasi']);
        Route::get('/getLogistikperunit', [ReferenceController::class, 'getLogistikperunit']);
        //untuk mencari stock yang tersisa di unit
        Route::get('/getLogistikUnit', [ReferenceController::class, 'getLogistikUnit']); 
        
        Route::get('/getJenisRapat', [ReferenceController::class, 'getJenisRapat']);
        Route::get('/getUser', [ReferenceController::class, 'getUser']);
        Route::get('/getUserMutu', [ReferenceController::class, 'getUserMutu']);
        Route::get('/getGizibahan', [ReferenceController::class, 'getGizibahan']);
        Route::get('/getBahanStok', [ReferenceController::class, 'getBahanStok']);
        Route::get('/getGiziMenu', [ReferenceController::class, 'getGiziMenu']);
        Route::get('/getBoga', [ReferenceController::class, 'getBoga']);
        Route::get('/getPegawai', [ReferenceController::class, 'getPegawai']);
        Route::get('/getDataPermintaan', [ReferenceController::class, 'getDataPermintaan']);
        Route::get('/getDetailProduk', [ReferenceController::class, 'getDetailProduk']);
        Route::get('/getDataStudy', [ReferenceController::class, 'getDataStudy']);
        Route::get('/getDataSeries', [ReferenceController::class, 'getDataSeries']);
        Route::get('/getPermintaanERM', [ReferenceController::class, 'getPermintaanERM']);
        Route::get('/getAsetTrouble', [ReferenceController::class, 'getAsetTrouble']);
        Route::get('/getTemplateRadiologi', [ReferenceController::class, 'getTemplateRadiologi']);
        Route::get('/getAlat', [ReferenceController::class, 'getAlat']);
        
        Route::get('/getTroubleFaktor', [ReferenceController::class, 'getTroubleFaktor']);
        Route::get('/getGiziPermintaan', [ReferenceController::class, 'getGiziPermintaan']);
        Route::get('/getLinenBahan', [ReferenceController::class, 'getLinenBahan']);
        Route::get('/getLinenJenis', [ReferenceController::class, 'getLinenJenis']);
        Route::get('/getLinenJenisStock', [ReferenceController::class, 'getLinenJenisStock']);
        Route::get('/getLinenJenisStock2', [ReferenceController::class, 'getLinenJenisStock2']);   
        Route::get('/getLinenBahan', [ReferenceController::class, 'getLinenBahan']);
        Route::get('/getLinenFormula', [ReferenceController::class, 'getLinenFormula']); 
        Route::get('/getLinenMesin', [ReferenceController::class, 'getLinenMesin']);
        Route::get('/getSarprasAsetTrouble', [ReferenceController::class, 'getSarprasAsetTrouble']);
        Route::get('/getSarprasAsetTroubleMedis', [ReferenceController::class, 'getSarprasAsetTroubleMedis']);
        Route::get('/getPpiJenis', [ReferenceController::class, 'getPpiJenis']);
        Route::get('/getPpiJenisSub', [ReferenceController::class, 'getPpiJenisSub']); 
        Route::get('/getPpiTindakan', [ReferenceController::class, 'getPpiTindakan']);
        Route::get('/getPpiTindakanSub', [ReferenceController::class, 'getPpiTindakanSub']);
        Route::get('/getPpiPetugas', [ReferenceController::class, 'getPpiPetugas']);
        Route::get('/getPpiTindakanKepatuhan', [ReferenceController::class, 'getPpiTindakanKepatuhan']);
        Route::get('/getUnitPpi', [ReferenceController::class, 'getUnitPpi']);

        Route::get('/getIndikator', [ReferenceController::class, 'getIndikator']);
        Route::get('/getIndikatorJenis', [ReferenceController::class, 'getIndikatorJenis']);
        Route::get('/getMutuUnit', [ReferenceController::class, 'getMutuUnit']);

        Route::get('/getUnitMutu', [ReferenceController::class, 'getUnitMutu']);
        Route::get('/getRak', [ReferenceController::class, 'getRak']);
        Route::get('/getPoliklinik', [ReferenceController::class, 'getPoliklinik']);
        Route::get('/getMitra', [ReferenceController::class, 'getMitra']);
        Route::get('/getBank', [ReferenceController::class, 'getBank']);
        
    });


    
    // Route untuk modul registrasi
    Route::group([
        'prefix' => 'registrasi',
    ], function () {
        Route::post('/tableRiwayat', [RegistrasiController::class, 'tableRiwayat']);
    });
    


    // Route untuk modul assesment
    Route::group([
        'prefix' => 'assesment',
    ], function () {
        Route::get('/poli-umu', function (Request $request) {
            $register = Clinic::getDataRegister($request->id, $request->booking);
            if (!$register) {
                return redirect('/poli-umu');
            } else {
                $poli = PoliUmum::where('registrasi_id', $register->id)->first();
                return view('transaksi.poliumum.form', [
                    'url' => url('/poli-umu/submitData'),
                    'register' => $register,
                    'poli' => $poli,
                ]);
            }
        });

        Route::get('/pasien', function (Request $request) {
            $pasien = Pasien::where('id', $request->id)->first();
            return view('master.pasien.formPreview', [
                'data' => $pasien,
            ]);
        });

        Route::get('/riwayat', [RegistrasiController::class, 'riwayat']);


        Route::get('/attachdata', function (Request $request) {
            $penunjang = PoliPenunjang::where('id', $request->id)
                        ->where('registrasi_id', $request->registrasi_id)
                        ->first();
            $image = glob(public_path('files/penunjang') . "/" . $penunjang->nama_file . "*");
            if (count($image) > 0) {
                header("Content-type: image/jpg");
                $location = $image[0];
                $data = fopen($location, 'rb');
                $size = filesize($location);
                $contents = fread($data, $size);
                fclose($data);
                echo $contents;
            } else {
                return null;
            }
        });
    });
});

Route::group([
    'middleware' => ['auth:sanctum', 'can:Admin', 'verified']
], function () {
    // Group Routes untuk modul yang bisa melakukan insert edit hapus

    // Route untuk modul user
    Route::group([
        'prefix' => 'user',
    ], function () {
        Route::get('/', [UserController::class, 'index']);
        Route::get('/formAdd', [UserController::class, 'formAdd']);
        Route::get('/formEdit', [UserController::class, 'formEdit']);
        Route::post('/tableMain', [UserController::class, 'tableMain']);
        //Route::get('/profile', [UserController::class, 'profile']);
        Route::middleware('can:Insert')->post('/insertData', [UserController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [UserController::class, 'updateData']);
        Route::middleware('can:Update')->post('/aktifkanData', [UserController::class, 'aktifkanData']);
        Route::middleware('can:Update')->post('/nonaktifData', [UserController::class, 'nonaktifData']);
        Route::middleware('can:Delete')->post('/deleteData', [UserController::class, 'deleteData']);
        Route::post('/getUserGroup', [UserController::class, 'getUserGroup']);
    });

    // Route untuk modul group
    Route::group([
        'prefix' => 'group',
    ], function () {
        Route::get('/', [GroupController::class, 'index']);
        Route::post('/tableMain', [GroupController::class, 'tableMain']);
        Route::get('/formAdd', [GroupController::class, 'formAdd']);
        Route::get('/formEdit', [GroupController::class, 'formEdit']);
        Route::middleware('can:Insert')->post('/insertData', [GroupController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [GroupController::class, 'updateData']);
        Route::middleware('can:Delete')->post('/deleteData', [GroupController::class, 'deleteData']);

        Route::get('/formPrivilege', [GroupController::class, 'formPrivilege']);
        Route::post('/tablePrivilege', [GroupController::class, 'tablePrivilege']);
        Route::post('/insertGroupAccess', [GroupController::class, 'insertGroupAccess']);
    });

    // Route untuk modul menu
    Route::group([
        'prefix' => 'menu',
    ], function () {
        Route::get('/', [MenuController::class, 'index']);
        Route::post('/tableMain', [MenuController::class, 'tableMain']);
        Route::post('/getMainMenu', [MenuController::class, 'getMainMenu']);
        Route::get('/formAdd', [MenuController::class, 'formAdd']);
        Route::get('/formEdit', [MenuController::class, 'formEdit']);
        Route::middleware('can:Insert')->post('/insertData', [MenuController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [MenuController::class, 'updateData']);
        Route::middleware('can:Delete')->post('/deleteData', [MenuController::class, 'deleteData']);
    });

    // Route untuk modul jenis pegawai
    Route::group([
        'prefix' => 'pegawai-jenis',
    ], function () {
        Route::get('/', [PegawaiJenisController::class, 'index']);
        Route::post('/tableMain', [PegawaiJenisController::class, 'tableMain']);
        Route::get('/formAdd', [PegawaiJenisController::class, 'formAdd']);
        Route::get('/formEdit', [PegawaiJenisController::class, 'formEdit']);
        Route::middleware('can:Insert')->post('/insertData', [PegawaiJenisController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [PegawaiJenisController::class, 'updateData']);
        Route::middleware('can:Delete')->post('/deleteData', [PegawaiJenisController::class, 'deleteData']);
    });

    // Route untuk modul jenis pegawai
    Route::group([
        'prefix' => 'pegawai',
    ], function () {
        Route::get('/', [PegawaiController::class, 'index']);
        Route::post('/tableMain', [PegawaiController::class, 'tableMain']);
        Route::get('/formAdd', [PegawaiController::class, 'formAdd']);
        Route::get('/formEdit', [PegawaiController::class, 'formEdit']);
        Route::middleware('can:Insert')->post('/insertData', [PegawaiController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [PegawaiController::class, 'updateData']);
        Route::middleware('can:Delete')->post('/deleteData', [PegawaiController::class, 'deleteData']);
    });

    

    // Route untuk modul asuransi
    Route::group([
        'prefix' => 'asuransi',
    ], function () {
        Route::get('/', [AsuransiController::class, 'index']);
        Route::post('/tableMain', [AsuransiController::class, 'tableMain']);
        Route::get('/formAdd', [AsuransiController::class, 'formAdd']);
        Route::get('/formEdit', [AsuransiController::class, 'formEdit']);
        Route::middleware('can:Insert')->post('/insertData', [AsuransiController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [AsuransiController::class, 'updateData']);
        Route::middleware('can:Delete')->post('/deleteData', [AsuransiController::class, 'deleteData']);
    });

    // Route untuk modul cabang
    Route::group([
        'prefix' => 'cabang',
    ], function () {
        Route::get('/', [CabangController::class, 'index']);
        Route::post('/tableMain', [CabangController::class, 'tableMain']);
        Route::get('/formAdd', [CabangController::class, 'formAdd']);
        Route::get('/formEdit', [CabangController::class, 'formEdit']);
        Route::middleware('can:Insert')->post('/insertData', [CabangController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [CabangController::class, 'updateData']);
        Route::middleware('can:Delete')->post('/deleteData', [CabangController::class, 'deleteData']);
    });

    // Route untuk modul poli
    Route::group([
        'prefix' => 'poli',
    ], function () {

        Route::get('/', [PoliController::class, 'index']);
        Route::post('/tableMain', [PoliController::class, 'tableMain']);
        Route::get('/formAdd', [PoliController::class, 'formAdd']);
        Route::get('/formEdit', [PoliController::class, 'formEdit']);
        Route::middleware('can:Insert')->post('/insertData', [PoliController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [PoliController::class, 'updateData']);
        Route::middleware('can:Delete')->post('/deleteData', [PoliController::class, 'deleteData']);

        Route::get('/formSubSpesialis', [PoliController::class, 'formSubSpesialis']);
        Route::post('/tableDetail', [PoliController::class, 'tableDetail']);
        Route::middleware('can:Insert')->post('/submitSubSpesialis', [PoliController::class, 'submitSubSpesialis']);
        Route::middleware('can:Delete')->post('/deleteSubSpesialis', [PoliController::class, 'deleteSubSpesialis']);
    });

    // Route untuk modul pasien
    Route::group([
        'prefix' => 'pasien',  
    ], function () {
        Route::get('/', [PasienController::class, 'index']);
        Route::post('/tableMain', [PasienController::class, 'tableMain']);
        Route::post('/tableMainReferral', [PasienController::class, 'tableMainReferral']);
        Route::post('/tableMainReferralTipe', [PasienController::class, 'tableMainReferralTipe']);
        Route::get('/formAdd', [PasienController::class, 'formAdd']);
        Route::get('/formAddReferral', [PasienController::class, 'formAddReferral']);
        Route::get('/formAddReferralTipe', [PasienController::class, 'formAddReferralTipe']);
        Route::get('/formEdit', [PasienController::class, 'formEdit']);
        Route::get('/formEditReferral', [PasienController::class, 'formEditReferral']);
        Route::get('/formEditReferralTipe', [PasienController::class, 'formEditReferralTipe']);
        Route::middleware('can:Insert')->post('/insertData', [PasienController::class, 'insertData']);
        Route::middleware('can:Insert')->post('/insertDataReferral', [PasienController::class, 'insertDataReferral']);
        Route::middleware('can:Insert')->post('/insertDataReferralTipe', [PasienController::class, 'insertDataReferralTipe']);
        Route::middleware('can:Update')->post('/updateData', [PasienController::class, 'updateData']);
        Route::middleware('can:Update')->post('/updateDataReferral', [PasienController::class, 'updateDataReferral']);
         Route::middleware('can:Update')->post('/updateDataReferralTipe', [PasienController::class, 'updateDataReferralTipe']);
        Route::middleware('can:Delete')->post('/deleteData', [PasienController::class, 'deleteData']);
        Route::middleware('can:Delete')->post('/deleteDataReferral', [PasienController::class, 'deleteDataReferral']);
        Route::middleware('can:Delete')->post('/deleteDataReferralTipe', [PasienController::class, 'deleteDataReferralTipe']);
    });

    // Route untuk modul tindakan
    Route::group([
        'prefix' => 'tindakan',
    ], function () {
        Route::get('/', [TindakanController::class, 'index']);
        Route::post('/tableMain', [TindakanController::class, 'tableMain']);
        Route::get('/formAdd', [TindakanController::class, 'formAdd']);
        Route::get('/formEdit', [TindakanController::class, 'formEdit']);
        Route::middleware('can:Insert')->post('/insertData', [TindakanController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [TindakanController::class, 'updateData']);
        Route::middleware('can:Delete')->post('/deleteData', [TindakanController::class, 'deleteData']);
    });

    // Route untuk modul barang-satuan
    Route::group([
        'prefix' => 'barang-satuan',
    ], function () {
        Route::get('/', [BarangSatuanController::class, 'index']);
        Route::post('/tableMain', [BarangSatuanController::class, 'tableMain']);
        Route::post('/tableMainRak', [BarangSatuanController::class, 'tableMainRak']);
        Route::get('/formAdd', [BarangSatuanController::class, 'formAdd']);
        Route::get('/formEdit', [BarangSatuanController::class, 'formEdit']);
        Route::get('/formAddRak', [BarangSatuanController::class, 'formAddRak']);
        Route::middleware('can:Insert')->post('/insertData', [BarangSatuanController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [BarangSatuanController::class, 'updateData']);
        Route::middleware('can:Delete')->post('/deleteData', [BarangSatuanController::class, 'deleteData']);
        Route::middleware('can:Insert')->post('/insertDataRak', [BarangSatuanController::class, 'insertDataRak']);
        Route::middleware('can:Update')->post('/updateDataRak', [BarangSatuanController::class, 'updateDataRak']);
        Route::middleware('can:Delete')->post('/deleteDataRak', [BarangSatuanController::class, 'deleteDataRak']);
        
        Route::post('/tableMainPaket', [BarangSatuanController::class, 'tableMainPaket']);
        Route::get('/formAddPaket', [BarangSatuanController::class, 'formAddPaket']);
        Route::get('/formEditPaket', [BarangSatuanController::class, 'formEditPaket']);
        Route::middleware('can:Insert')->post('/insertDataPaket', [BarangSatuanController::class, 'insertDataPaket']);
        Route::middleware('can:Update')->post('/updateDataPaket', [BarangSatuanController::class, 'updateDataPaket']);
        Route::middleware('can:Update')->post('/toggleStatusPaket', [BarangSatuanController::class, 'toggleStatusPaket']);
        Route::middleware('can:Delete')->post('/deleteDataPaket', [BarangSatuanController::class, 'deleteDataPaket']);
        Route::get('/getBarangLogistik', [BarangSatuanController::class, 'getBarangLogistik']);
    });

    // Route untuk modul barang-kategori
    Route::group([
        'prefix' => 'barang-kategori',
    ], function () {
        Route::get('/', [BarangKategoriController::class, 'index']);
        Route::post('/tableMain', [BarangKategoriController::class, 'tableMain']);
        Route::get('/formAdd', [BarangKategoriController::class, 'formAdd']);
        Route::get('/formEdit', [BarangKategoriController::class, 'formEdit']);
        Route::middleware('can:Insert')->post('/insertData', [BarangKategoriController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [BarangKategoriController::class, 'updateData']);
        Route::middleware('can:Delete')->post('/deleteData', [BarangKategoriController::class, 'deleteData']);
    });

    Route::group([
        'prefix' => 'barang-golongan',
    ], function () {
        Route::get('/', [BarangGolonganController::class, 'index']);
        Route::post('/tableMain', [BarangGolonganController::class, 'tableMain']);
        Route::get('/formAdd', [BarangGolonganController::class, 'formAdd']);
        Route::get('/formEdit', [BarangGolonganController::class, 'formEdit']);
        Route::middleware('can:Insert')->post('/insertData', [BarangGolonganController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [BarangGolonganController::class, 'updateData']);
        Route::middleware('can:Delete')->post('/deleteData', [BarangGolonganController::class, 'deleteData']);
    });
    Route::group([
        'prefix' => 'barang-unit',
    ], function () {
        Route::get('/', [BarangUnitController::class, 'index']);
        Route::post('/tableMain', [BarangUnitController::class, 'tableMain']);
        Route::get('/formAdd', [BarangUnitController::class, 'formAdd']);
        Route::get('/formEdit', [BarangUnitController::class, 'formEdit']);
        Route::middleware('can:Insert')->post('/insertData', [BarangUnitController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [BarangUnitController::class, 'updateData']);
        Route::middleware('can:Delete')->post('/deleteData', [BarangUnitController::class, 'deleteData']);
    });

    Route::group([
        'prefix' => 'ruangan',
    ], function () {
        Route::get('/', [RuanganController::class, 'index']);
        Route::post('/tableMain', [RuanganController::class, 'tableMain']);
        Route::get('/formAdd', [RuanganController::class, 'formAdd']);
        Route::get('/formEdit', [RuanganController::class, 'formEdit']);
        Route::middleware('can:Insert')->post('/insertData', [RuanganController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [RuanganController::class, 'updateData']);
        Route::middleware('can:Delete')->post('/deleteData', [RuanganController::class, 'deleteData']);
    });

    // Route untuk modul barang-jenis
    Route::group([
        'prefix' => 'barang-jenis',
    ], function () {
        Route::get('/', [BarangJenisController::class, 'index']);
        Route::post('/tableMain', [BarangJenisController::class, 'tableMain']);
        Route::get('/formAdd', [BarangJenisController::class, 'formAdd']);
        Route::get('/formEdit', [BarangJenisController::class, 'formEdit']);
        Route::middleware('can:Insert')->post('/insertData', [BarangJenisController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [BarangJenisController::class, 'updateData']);
        Route::middleware('can:Delete')->post('/deleteData', [BarangJenisController::class, 'deleteData']);
    });

    // Route untuk modul barang-supplier
    Route::group([
        'prefix' => 'barang-supplier',
    ], function () {
        Route::get('/', [BarangSupplierController::class, 'index']);
        Route::post('/tableMain', [BarangSupplierController::class, 'tableMain']);
        Route::get('/formAdd', [BarangSupplierController::class, 'formAdd']);
        Route::get('/formEdit', [BarangSupplierController::class, 'formEdit']);
        Route::middleware('can:Insert')->post('/insertData', [BarangSupplierController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [BarangSupplierController::class, 'updateData']);
        Route::middleware('can:Delete')->post('/deleteData', [BarangSupplierController::class, 'deleteData']);
    });

   
 
  

    // Route untuk modul barang
    Route::group([
        'prefix' => 'barang',
    ], function () {
        Route::get('/', [BarangController::class, 'index']);
        Route::post('/tableMain', [BarangController::class, 'tableMain']);
        Route::get('/formAdd', [BarangController::class, 'formAdd']);
        Route::get('/formEdit', [BarangController::class, 'formEdit']);
        Route::middleware('can:Insert')->post('/insertData', [BarangController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [BarangController::class, 'updateData']);
        Route::middleware('can:Delete')->post('/deleteData', [BarangController::class, 'deleteData']);
    });

    // Route untuk modul registrasi
    Route::group([
        'prefix' => 'registrasi',
    ], function () {
        Route::get('/', [RegistrasiController::class, 'index']);
        Route::get('/formAdd', [RegistrasiController::class, 'formAdd']);
        Route::post('/tableMain', [RegistrasiController::class, 'tableMain']);
        Route::middleware('can:Insert')->post('/insertData', [RegistrasiController::class, 'insertData']);
        Route::middleware('can:Delete')->post('/batalRegistrasi', [RegistrasiController::class, 'batalRegistrasi']);
    });

    // Route untuk modul poli-umu
    Route::group([
        'prefix' => 'poli-umu',
    ], function () {
        Route::get('/', [PoliUmumController::class, 'index']);

        Route::post('/tableTindakan', [PoliUmumController::class, 'tableTindakan']);
        Route::middleware('can:Insert')->post('/submitTindakan', [PoliUmumController::class, 'submitTindakan']);
        Route::middleware('can:Delete')->post('/deleteDataTindakan', [PoliUmumController::class, 'deleteDataTindakan']);
        
        Route::post('/tableBarang', [PoliUmumController::class, 'tableBarang']);
        Route::middleware('can:Insert')->post('/submitBarang', [PoliUmumController::class, 'submitBarang']);
        Route::middleware('can:Delete')->post('/deleteDataBarang', [PoliUmumController::class, 'deleteDataBarang']);

        Route::post('/tablePenunjang', [PoliUmumController::class, 'tablePenunjang']);
        Route::middleware('can:Insert')->post('/submitPenunjang', [PoliUmumController::class, 'submitPenunjang']);
        Route::middleware('can:Delete')->post('/deleteDataPenunjang', [PoliUmumController::class, 'deleteDataPenunjang']);

        Route::middleware('can:Insert')->post('/submitData', [PoliUmumController::class, 'submitData']);

        Route::post('/getRiwayatPoli', [PoliUmumController::class, 'getRiwayatPoli']);
        
    });

    // Route untuk modul kasir
    Route::group([
        'prefix' => 'kasir',
    ], function () {
        Route::get('/', [KasirController::class, 'index']);
        Route::get('/bayar', [KasirController::class, 'bayar']);
        Route::post('/tablePembayaran', [KasirController::class, 'tablePembayaran']);
        Route::middleware('can:Insert')->post('/submitKasir', [KasirController::class, 'submitKasir']);

        Route::get('/print', [KasirController::class, 'print']);
    });

    // Route untuk modul kunjungan
    Route::group([
        'prefix' => 'kunjungan',
    ], function () {
        Route::get('/', [RptKunjunganController::class, 'index']);
        Route::get('/previewData', [RptKunjunganController::class, 'previewData']);
        Route::get('/printData', [RptKunjunganController::class, 'printData']);
    });

    // Route untuk modul pendapatan
    Route::group([
        'prefix' => 'pendapatan',
    ], function () {
        Route::get('/', [RptPendapatanController::class, 'index']);
        Route::get('/previewData', [RptPendapatanController::class, 'previewData']);
        Route::get('/printData', [RptPendapatanController::class, 'printData']);
    });

    // Route untuk modul trendpenyakit
    Route::group([
        'prefix' => 'trendpenyakit',
    ], function () {
        Route::get('/', [RptTrendPenyakitController::class, 'index']);
        Route::get('/previewData', [RptTrendPenyakitController::class, 'previewData']);
        Route::get('/printData', [RptTrendPenyakitController::class, 'printData']);
    });

    // Route untuk modul input aset
    Route::group([
        'prefix' => 'inputaset',
    ], function () {
        Route::get('/', [InputasetController::class, 'index']);
        Route::post('/tableMain', [InputasetController::class, 'tableMain']);
        Route::post('/tableValidasi', [InputasetController::class, 'tableValidasi']);
        Route::post('/tableDetail', [InputasetController::class, 'tableDetail']);
        Route::post('/tableLacak', [InputasetController::class, 'tableLacak']);
        Route::post('/tableNotMutasi', [InputasetController::class, 'tableNotMutasi']);
        Route::get('/formAdd', [InputasetController::class, 'formAdd']);
        Route::get('/formEdit', [InputasetController::class, 'formEdit']);
        Route::get('/formValidasi', [InputasetController::class, 'formValidasi']);
        Route::get('/formLacak', [InputasetController::class, 'formLacak']);
        Route::get('/formNotMutasi', [InputasetController::class, 'formNotMutasi']);
        Route::post('/validasiData', [InputasetController::class, 'validasiData']);
        Route::middleware('can:Insert')->post('/insertData', [InputasetController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [InputasetController::class, 'updateData']);
        Route::middleware('can:Delete')->post('/deleteData', [InputasetController::class, 'deleteData']);
    });

    // Route untuk modul koreksi aset
    Route::group([
        'prefix' => 'koreksiaset',
    ], function () {
        Route::get('/', [KoreksiasetController::class, 'index']);
        Route::post('/tableMain', [KoreksiasetController::class, 'tableMain']);
        Route::post('/getData', [KoreksiasetController::class, 'getData']);
        Route::middleware('can:Update')->post('/updateData', [KoreksiasetController::class, 'updateData']);
        Route::middleware('can:Delete')->post('/deleteData', [KoreksiasetController::class, 'deleteData']);
    });

    // Route untuk modul pemusnahan aset
    Route::group([
        'prefix' => 'pemusnahanaset',
    ], function () {
        Route::get('/', [PemusnahanAsetController::class, 'index']);
        Route::post('/tableMain', [PemusnahanAsetController::class, 'tableMain']);
        Route::get('/formAdd', [PemusnahanAsetController::class, 'formAdd']);
        Route::get('/formEdit', [PemusnahanAsetController::class, 'formEdit']);
        Route::middleware('can:Insert')->post('/insertData', [PemusnahanAsetController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [PemusnahanAsetController::class, 'updateData']);
        Route::middleware('can:Delete')->post('/deleteData', [PemusnahanAsetController::class, 'deleteData']);
    });

    // Route untuk modul input aset
    Route::group([
        'prefix' => 'inputlogistik',
    ], function () {
        Route::get('/', [InputlogistikController::class, 'index']);
        Route::get('/rak', [InputlogistikController::class, 'rak']);
        Route::post('/tableMain', [InputlogistikController::class, 'tableMain']);
        Route::post('/tableMainRak', [InputlogistikController::class, 'tableMainRak']);
        Route::post('/tableValidasi', [InputlogistikController::class, 'tableValidasi']);
        Route::post('/tableListLogistik', [InputlogistikController::class, 'tableListLogistik']);
        Route::post('/tableListRak', [InputlogistikController::class, 'tableListRak']);
        Route::get('/formAdd', [InputlogistikController::class, 'formAdd']);
        Route::get('/formEdit', [InputlogistikController::class, 'formEdit']);
        Route::get('/formEdit2', [InputlogistikController::class, 'formEdit2']);
        Route::get('/formValidasi', [InputlogistikController::class, 'formValidasi']);
        Route::get('/listLogistik', [InputlogistikController::class, 'listLogistik']);
        Route::get('/listRak', [InputlogistikController::class, 'listRak']);
        Route::post('/validasiData', [InputlogistikController::class, 'validasiData']);
        

        Route::middleware('can:Insert')->post('/insertData', [InputlogistikController::class, 'insertData']);
        Route::middleware('can:Insert')->post('/insertQty', [InputlogistikController::class, 'insertQty']);
        Route::middleware('can:Update')->post('/updateData', [InputlogistikController::class, 'updateData']);
        Route::middleware('can:Update')->post('/updateRak', [InputlogistikController::class, 'updateRak']);
        Route::middleware('can:Update')->post('/pindahRak', [InputlogistikController::class, 'pindahRak']);
        
        Route::middleware('can:Delete')->post('/deleteData', [InputlogistikController::class, 'deleteData']);
    });


    
    // Route untuk modul mutasi OUT
    Route::group([
        'prefix' => 'mutasiout',
    ], function () {
        Route::get('/', [MutasioutController::class, 'index']);
        Route::post('/tableMain', [MutasioutController::class, 'tableMain']);
        Route::post('/tableListBarang', [MutasioutController::class, 'tableListBarang']);
        Route::post('/tablePembatalan', [MutasioutController::class, 'tablePembatalan']);
        Route::post('/tableDetailAwal', [MutasioutController::class, 'tableDetailAwal']);
        Route::post('/tableDetailOut', [MutasioutController::class, 'tableDetailOut']);
        Route::post('/batalData', [MutasioutController::class, 'batalData']);
        Route::get('/formMutasiAwal', [MutasioutController::class, 'formMutasiAwal']);
        Route::get('/formMutasiOut', [MutasioutController::class, 'formMutasiOut']);
        Route::get('/formListBarang', [MutasioutController::class, 'formListBarang']);
        Route::get('/formPembatalan', [MutasioutController::class, 'formPembatalan']);
        Route::get('/printData', [MutasioutController::class, 'printData']);
        Route::middleware('can:Insert')->post('/insertMutasiAwal', [MutasioutController::class, 'insertMutasiAwal']);
        Route::middleware('can:Insert')->post('/insertMutasiOut', [MutasioutController::class, 'insertMutasiOut']);
        Route::middleware('can:Delete')->post('/deleteData', [MutasioutController::class, 'deleteData']);
    });

    // Route untuk modul mutasi IN
    Route::group([
        'prefix' => 'mutasiin',
    ], function () {
        Route::get('/', [MutasiinController::class, 'index']);
        Route::post('/tableMain', [MutasiinController::class, 'tableMain']);
        Route::post('/tableListBarang', [MutasiinController::class, 'tableListBarang']);
        Route::post('/tableDetailIn', [MutasiinController::class, 'tableDetailIn']);
        Route::post('/tableHapusBarang', [MutasiinController::class, 'tableHapusBarang']);
        Route::post('/hapusBarang', [MutasiinController::class, 'hapusBarang']);
        Route::get('/formMutasiIn', [MutasiinController::class, 'formMutasiIn']);
        Route::get('/formListBarang', [MutasiinController::class, 'formListBarang']);
        Route::get('/formHapusBarang', [MutasiinController::class, 'formHapusBarang']);
        Route::get('/printData', [MutasiinController::class, 'printData']);
        Route::middleware('can:Insert')->post('/insertData', [MutasiinController::class, 'insertData']);
        Route::middleware('can:Delete')->post('/deleteData', [MutasiinController::class, 'deleteData']);
    });

    // Route untuk modul penempatan ruangan
    Route::group([
        'prefix' => 'penempatanruang',
    ], function () {
        Route::get('/', [PenempatanruanganController::class, 'index']);
        Route::post('/tableMain', [PenempatanruanganController::class, 'tableMain']);
        Route::post('/tableApproval', [PenempatanruanganController::class, 'tableApproval']);
        Route::get('/formEdit', [PenempatanruanganController::class, 'formEdit']);
        
        Route::middleware('can:Update')->post('/updateData', [PenempatanruanganController::class, 'updateData']);
    });

    // Route untuk approval mutasi aset
    Route::group([
        'prefix' => 'approvalmutasiaset',
    ], function () {
        Route::get('/', [ApprovalmutasiasetController::class, 'index']);
        Route::get('/getalldata', [ApprovalmutasiasetController::class, 'getalldata']);
        Route::post('/tableMain', [ApprovalmutasiasetController::class, 'tableMain']);
        Route::post('/tableMain2', [ApprovalmutasiasetController::class, 'tableMain2']);
        Route::post('/tableMain3', [ApprovalmutasiasetController::class, 'tableMain3']);
        Route::post('/approveData', [ApprovalmutasiasetController::class, 'approveData']);
        Route::post('/approveall', [ApprovalmutasiasetController::class, 'approveall']);
        Route::post('/rejectData', [ApprovalmutasiasetController::class, 'rejectData']);
    });

    // Route untuk modul pinjam barang
    Route::group([
        'prefix' => 'formpinjam',
    ], function () {
        Route::get('/', [FormPinjamController::class, 'index']);
        Route::post('/tableMain', [FormPinjamController::class, 'tableMain']);
        Route::post('/tableValidasi', [FormPinjamController::class, 'tableValidasi']);
        Route::post('/tableDetail', [FormPinjamController::class, 'tableDetail']);
        Route::get('/formAdd', [FormPinjamController::class, 'formAdd']);
        Route::get('/formEdit', [FormPinjamController::class, 'formEdit']);
        Route::get('/formValidasi', [FormPinjamController::class, 'formValidasi']);
        Route::post('/approveData', [FormPinjamController::class, 'approveData']);
        Route::post('/rejectData', [FormPinjamController::class, 'rejectData']);
        Route::middleware('can:Insert')->post('/insertData', [FormPinjamController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [FormPinjamController::class, 'updateData']);
        Route::middleware('can:Delete')->post('/deleteData', [FormPinjamController::class, 'deleteData']);
    });

    // Route untuk modul kembali barang
    Route::group([
        'prefix' => 'formkembali',
    ], function () {
        Route::get('/', [FormKembaliController::class, 'index']);
        Route::post('/tableMain', [FormKembaliController::class, 'tableMain']);
        Route::post('/tableValidasi', [FormKembaliController::class, 'tableValidasi']);
        Route::get('/formValidasi', [FormKembaliController::class, 'formValidasi']);
        Route::post('/approveData', [FormKembaliController::class, 'approveData']);
        Route::post('/rejectData', [FormKembaliController::class, 'rejectData']);
        Route::middleware('can:Insert')->post('/triggerKembali', [FormKembaliController::class, 'triggerKembali']);
    });


    // Route untuk modul mutasi OUT Logistik
    Route::group([
        'prefix' => 'mutasioutLogistik',
    ], function () {
        Route::get('/', [MutasioutLogistikController::class, 'index']);
        Route::post('/tableMain', [MutasioutLogistikController::class, 'tableMain']);
        Route::post('/tableListBarang', [MutasioutLogistikController::class, 'tableListBarang']);
        Route::post('/tableDetail', [MutasioutLogistikController::class, 'tableDetail']);
        Route::get('/formMutasiAwal', [MutasioutLogistikController::class, 'formMutasiAwal']);
        Route::get('/formMutasiOut', [MutasioutLogistikController::class, 'formMutasiOut']);
        Route::get('/formMutasiPaket', [MutasioutLogistikController::class, 'formMutasiPaket']);
        Route::get('/getPaketForMutasi', [MutasioutLogistikController::class, 'getPaketForMutasi']);
        Route::get('/getDetailPaketStock', [MutasioutLogistikController::class, 'getDetailPaketStock']);
        Route::post('/insertMutasiPaket', [MutasioutLogistikController::class, 'insertMutasiPaket']);
        Route::get('/formListBarang', [MutasioutLogistikController::class, 'formListBarang']);
        Route::get('/printData', [MutasioutLogistikController::class, 'printData']);
        Route::middleware('can:Insert')->post('/insertData', [MutasioutLogistikController::class, 'insertData']);
        Route::middleware('can:Insert')->post('/insertMutasi', [MutasioutLogistikController::class, 'insertMutasi']);
    });

    // Route untuk modul penempatan ruangan Logistik
    Route::group([
        'prefix' => 'penempatanlogistik',
    ], function () {
        Route::get('/', [PenempatanLogistikController::class, 'index']);
        Route::post('/tableMain', [PenempatanLogistikController::class, 'tableMain']);
        Route::post('/tableApproval', [PenempatanLogistikController::class, 'tableApproval']);
        Route::get('/formEdit', [PenempatanLogistikController::class, 'formEdit']);
        Route::middleware('can:Update')->post('/updateData', [PenempatanLogistikController::class, 'updateData']);
    });

    // Route untuk modul mutasi IN Logistik
    Route::group([
        'prefix' => 'mutasiinlogistik',
    ], function () {
        Route::get('/', [MutasiinLogistikController::class, 'index']);
        Route::post('/tableMain', [MutasiinLogistikController::class, 'tableMain']);
        Route::post('/tableListBarang', [MutasiinLogistikController::class, 'tableListBarang']);
        Route::get('/formMutasiIn', [MutasiinLogistikController::class, 'formMutasiIn']);
        Route::get('/formListBarang', [MutasiinLogistikController::class, 'formListBarang']);
        Route::get('/printData', [MutasiinLogistikController::class, 'printData']);
        Route::middleware('can:Insert')->post('/insertData', [MutasiinLogistikController::class, 'insertData']);
    });

    Route::group([
        'prefix' => 'approvalmutasilogistik',
    ], function () {
        Route::get('/', [ApprovalmutasiLogistikController::class, 'index']);
        Route::post('/tableMain', [ApprovalmutasiLogistikController::class, 'tableMain']);
        Route::post('/tableMain2', [ApprovalmutasiLogistikController::class, 'tableMain2']);
        Route::post('/tableMain3', [ApprovalmutasiLogistikController::class, 'tableMain3']);
        Route::post('/approveData', [ApprovalmutasiLogistikController::class, 'approveData']);
        Route::post('/rejectData', [ApprovalmutasiLogistikController::class, 'rejectData']);
        Route::post('/approveAll', [ApprovalmutasiLogistikController::class, 'approveAll']);

    });
    
    //Route untuk permintaan logistik
    Route::group([
        'prefix' => 'permintaanlogistik',
    ], function () {
        Route::get('/', [PermintaanLogistikController::class, 'index']);
        Route::post('/tableMain', [PermintaanLogistikController::class, 'tableMain']);
        Route::post('/tableDetail', [PermintaanLogistikController::class, 'tableDetail']);
        Route::post('/tableListBarang', [PermintaanLogistikController::class, 'tableListBarang']);
        Route::get('/formPermintaan', [PermintaanLogistikController::class, 'formPermintaan']);
        Route::get('/formValidasi', [PermintaanLogistikController::class, 'formValidasi']);
        Route::get('/formEdit', [PermintaanLogistikController::class, 'formEdit']);
 

        Route::middleware('can:Update')->post('/approvedata', [PermintaanLogistikController::class, 'approvedata']);
        Route::middleware('can:Update')->post('/approvedata1', [PermintaanLogistikController::class, 'approvedata1']);
        Route::middleware('can:Update')->post('/approvedata2', [PermintaanLogistikController::class, 'approvedata2']);
       
        Route::middleware('can:Insert')->post('/insertData', [PermintaanLogistikController::class, 'insertData']);
        Route::middleware('can:Insert')->post('/insertBaru', [PermintaanLogistikController::class, 'insertBaru']);
        Route::middleware('can:Insert')->post('/insertValidasi', [PermintaanLogistikController::class, 'insertValidasi']);
        Route::middleware('can:Update')->post('/updateData', [PermintaanLogistikController::class, 'updateData']);
        Route::middleware('can:Update')->post('/batalApprove2', [PermintaanLogistikController::class, 'batalApprove2']);
        Route::middleware('can:Update')->post('/batalApprove1', [PermintaanLogistikController::class, 'batalApprove1']);
        Route::middleware('can:Update')->post('/batalApprove', [PermintaanLogistikController::class, 'batalApprove']);
        Route::middleware('can:Delete')->post('/deleteData', [PermintaanLogistikController::class, 'deleteData']);
        Route::middleware('can:Delete')->post('/deleteDetail', [PermintaanLogistikController::class, 'deleteDetail']);
    });

    // Route untuk report aset
    Route::group([
        'prefix' => 'Rptaset',
    ], function () {
        Route::get('/', [RptAsetController::class, 'index']);
        Route::get('/mutasi_inout', [RptAsetController::class, 'mutasi_inout']);
        Route::get('/trackdata', [RptAsetController::class, 'trackData']);
        Route::get('/countdata', [RptAsetController::class, 'countdata']);
        Route::get('/previewData', [RptAsetController::class, 'previewData']);
        Route::get('/previewDataInOut', [RptAsetController::class, 'previewDataInOut']);
        Route::get('/previewTrackData', [RptAsetController::class, 'previewTrackData']);
        Route::get('/previewCountData', [RptAsetController::class, 'previewCountData']);
        Route::get('/printData', [RptAsetController::class, 'printData']);
        Route::get('/printDataInOut', [RptAsetController::class, 'printDataInOut']);
        Route::get('/printTrackData', [RptAsetController::class, 'printTrackData']);
        Route::get('/printCountData', [RptAsetController::class, 'printCountData']);
    });

    // Route untuk report logistik
    Route::group([
        'prefix' => 'Rptlogistik',
    ], function () {
        Route::get('/', [RptLogistikController::class, 'index']);
        Route::get('/stock', [RptLogistikController::class, 'stock']);
        Route::get('/mutasi_inout', [RptLogistikController::class, 'mutasi_inout']);   
        Route::get('/hisKeluar', [RptLogistikController::class, 'hisKeluar']);
        Route::get('/hisMasuk', [RptLogistikController::class, 'hisMasuk']);
        Route::get('/stockKeu', [RptLogistikController::class, 'stockKeu']);

        Route::get('/previewData', [RptLogistikController::class, 'previewData']);
        Route::get('/previewDataBhp', [RptLogistikController::class, 'previewDataBhp']);
        Route::get('/previewDataStock', [RptLogistikController::class, 'previewDataStock']); 
        Route::get('/previewDataInOut', [RptLogistikController::class, 'previewDataInOut']);
        Route::get('/previewDataHisMasuk', [RptLogistikController::class, 'previewDataHisMasuk']);
        Route::get('/previewDataHisKeluar', [RptLogistikController::class, 'previewDataHisKeluar']);
        Route::get('/previewDataStockKeu', [RptLogistikController::class, 'previewDataStockKeu']);
        

        Route::get('/printData', [RptLogistikController::class, 'printData']);
        Route::get('/printDataInOut', [RptLogistikController::class, 'printDataInOut']);
        Route::get('/printDataStock', [RptLogistikController::class, 'printDataStock']);
        Route::get('/printDataBhp', [RptLogistikController::class, 'printDataBhp']);
        Route::get('/printDataHisMasuk', [RptLogistikController::class, 'printDataHisMasuk']);
        Route::get('/printDataHisKeluar', [RptLogistikController::class, 'printDataHisKeluar']);
        Route::get('/printDataStockKeu', [RptLogistikController::class, 'printDataStockKeu']);
        Route::get('/previewTrackingPaket', [RptLogistikController::class, 'previewTrackingPaket']);
    });

    Route::group([
        'prefix' => 'hiasan-pemberian',
    ], function () {
        Route::get('/', [HiasanPemberianController::class, 'index']);
        Route::post('/tableMain', [HiasanPemberianController::class, 'tableMain']);
        Route::post('/store', [HiasanPemberianController::class, 'store']);
        Route::post('/delete', [HiasanPemberianController::class, 'delete']);
    });



    Route::group([
        'prefix' => 'jenisrapat',
    ], function () {
        Route::get('/', [RapatJenisController::class, 'index']);
        Route::post('/tableMain', [RapatJenisController::class, 'tableMain']);
        Route::get('/formAdd', [RapatJenisController::class, 'formAdd']);
        Route::get('/formEdit', [RapatJenisController::class, 'formEdit']);
        Route::middleware('can:Insert')->post('/insertData', [RapatJenisController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [RapatJenisController::class, 'updateData']);
        Route::middleware('can:Delete')->post('/deleteData', [RapatJenisController::class, 'deleteData']);
    });


    // Route untuk modul jenis pegawai
    Route::group([
        'prefix' => 'bookingrapat',
    ], function () {
        Route::get('/', [BookingRapatController::class, 'index']);
        Route::post('/tableMain', [BookingRapatController::class, 'tableMain']);
        Route::post('/tableValidasi', [BookingRapatController::class, 'tableValidasi']);
        Route::post('/tablePembatalan', [BookingRapatController::class, 'tablePembatalan']);
        Route::post('/tableIzin', [BookingRapatController::class, 'tableIzin']);
        Route::post('/tableDetail', [BookingRapatController::class, 'tableDetail']);
        Route::post('/tableUnitPeserta', [BookingRapatController::class, 'tableUnitPeserta']);
        Route::post('/tableAbsen/{id_booking}', [BookingRapatController::class, 'tableAbsen']);
        Route::post('/tableHasil', [BookingRapatController::class, 'tableHasil']);
        Route::post('/tableUndanganLuar', [BookingRapatController::class, 'tableUndanganLuar']);
        Route::get('/formAdd', [BookingRapatController::class, 'formAdd']);
        Route::get('/formEdit', [BookingRapatController::class, 'formEdit']);
        Route::get('/formPeserta', [BookingRapatController::class, 'formPeserta']);
        Route::get('/formUndangan', [BookingRapatController::class, 'formUndangan']);
        Route::get('/formUndanganpdf', [BookingRapatController::class, 'formUndanganpdf']);
        Route::get('/formNote', [BookingRapatController::class, 'formNote']);
        Route::get('/formValidasi', [BookingRapatController::class, 'formValidasi']);
        Route::get('/formPembatalan', [BookingRapatController::class, 'formPembatalan']);
        Route::get('/formPermohonanIzin', [BookingRapatController::class, 'formPermohonanIzin']);
        Route::get('/formUndanganLuar', [BookingRapatController::class, 'formUndanganLuar']);   
        Route::get('/formHasil', [BookingRapatController::class, 'formHasil']);
        Route::get('/alasanReschedule', [BookingRapatController::class, 'alasanReschedule']);
        Route::get('/absensi/{id_booking}', [BookingRapatController::class, 'absensi']);
        Route::get('/getPeserta', [BookingRapatController::class, 'getPeserta']);
        Route::get('/show', [BookingRapatController::class, 'show']);
        // Route::get('/printQrUndangan', [BookingRapatController::class, 'printQrUndangan']);
        Route::get('/cetakqrLuar/{id}', [BookingRapatController::class, 'cetakqrLuar']);

       
        Route::post('/validasiData', [BookingRapatController::class, 'validasiData']);
        Route::post('/pembatalanData', [BookingRapatController::class, 'pembatalanData']);
        Route::post('/tolakValidasi', [BookingRapatController::class, 'tolakValidasi']);
        Route::post('/validasiIzin', [BookingRapatController::class, 'validasiIzin']);
        Route::post('/tolakIzin', [BookingRapatController::class, 'tolakIzin']);
        Route::get('/suket/{id}', [BookingRapatController::class, 'suket']);
        Route::get('/download/{id_booking}', [BookingRapatController::class, 'downloadRingkasanRapat']);
        Route::get('/downloadNotulen/{id_booking}', [BookingRapatController::class, 'downloadNotulen']);
        Route::get('/cetakqr/{id_booking}', [BookingRapatController::class, 'cetakqr']);
        Route::get('/cetakUndangan/{id_booking}', [BookingRapatController::class, 'cetakUndangan']);
        Route::get('/absensiPdf/{id_booking}', [BookingRapatController::class, 'absensiPdf']);

        

        Route::middleware('can:Insert')->post('/insertData', [BookingRapatController::class, 'insertData']);
        Route::middleware('can:Insert')->post('/insertUndangan', [BookingRapatController::class, 'insertUndangan']);
        Route::middleware('can:Insert')->post('/submitPeserta', [BookingRapatController::class, 'submitPeserta']);
        Route::middleware('can:Insert')->post('/submitUndangan', [BookingRapatController::class, 'submitUndangan']);
        Route::middleware('can:Update')->post('/updateData', [BookingRapatController::class, 'updateData']);
        Route::middleware('can:Update')->post('/submitNotulen', [BookingRapatController::class, 'submitNotulen']); 
        Route::middleware('can:Delete')->post('/deleteData', [BookingRapatController::class, 'deleteData']);
        Route::middleware('can:Delete')->post('/deletePeserta', [BookingRapatController::class, 'deletePeserta']);
        Route::middleware('can:Delete')->post('/deleteAllPeserta', [BookingRapatController::class, 'destroyAllPeserta']);
        Route::middleware('can:Delete')->post('/deleteUnitPeserta', [BookingRapatController::class, 'deleteUnitPeserta']);
    });
    // Route untuk modul jadwal rapat
    Route::group([
        'prefix' => 'jadwalrapat',
    ], function () {
        Route::get('/', [JadwalrapatController::class, 'index']);
        Route::post('/tableMain', [JadwalrapatController::class, 'tableMain']);
        Route::post('/tablePeserta', [JadwalrapatController::class, 'tablePeserta']);
        Route::get('/formAdd', [JadwalrapatController::class, 'formAdd']);
        Route::get('/formEdit', [JadwalrapatController::class, 'formEdit']);
        Route::middleware('can:Insert')->post('/insertData', [JadwalrapatController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [JadwalrapatController::class, 'updateData']);
        Route::middleware('can:Delete')->post('/deleteData', [JadwalrapatController::class, 'deleteData']);

    });


    Route::group([
        'prefix' => 'absen',
    ], function () {
        Route::get('/', [AbsenRapatController::class, 'index']);
        Route::post('/tableMain', [AbsenRapatController::class, 'tableMain']);
        Route::post('/tablePeserta', [AbsenRapatController::class, 'tablePeserta']);
        Route::get('/formIzin', [AbsenRapatController::class, 'formIzin']);
        Route::get('/formHasil', [BookingRapatController::class, 'formHasil']);
        Route::get('/show', [AbsenRapatController::class, 'show']);
        Route::get('/show_keluar', [AbsenRapatController::class, 'show_keluar']);
        Route::post('/absenkan', [AbsenRapatController::class, 'absenkan']);


        Route::middleware('can:Insert')->post('/insertData', [AbsenRapatController::class, 'insertData']);
        Route::middleware('can:Insert')->post('/insertDataKeluar', [AbsenRapatController::class, 'insertDataKeluar']);
        Route::middleware('can:Update')->post('/updateIzin', [AbsenRapatController::class, 'updateIzin']);
        Route::middleware('can:Delete')->post('/deleteData', [AbsenRapatController::class, 'deleteData']);

    });

    Route::group([
        'prefix' => 'laporanrapat',
    ], function () {
        Route::get('/', [LaporanRapatController::class, 'index']);
        Route::post('/tableMain', [LaporanRapatController::class, 'tableMain']);

        Route::get('/download/{id_booking}', [BookingRapatController::class, 'downloadRingkasanRapat']);

        Route::get('/absensiPdf/{id_booking}', [BookingRapatController::class, 'absensiPdf']);

    });  

     // Route untuk modul Master gizi
    Route::group([
        'prefix' => 'gizibahan',
    ], function () {

        Route::get('/', [GiziBahanController::class, 'index']);
        Route::post('/tableMain', [GiziBahanController::class, 'tableMain']);
        Route::get('/formAdd', [GiziBahanController::class, 'formAdd']);
        Route::get('/formEdit', [GiziBahanController::class, 'formEdit']);
        Route::middleware('can:Insert')->post('/insertData', [GiziBahanController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [GiziBahanController::class, 'updateData']);
        Route::middleware('can:Delete')->post('/deleteData', [GiziBahanController::class, 'deleteData']);

        Route::get('/formSubBahan', [GiziBahanController::class, 'formSubBahan']);
        Route::post('/tableDetail', [GiziBahanController::class, 'tableDetail']); 
        Route::middleware('can:Insert')->post('/submitSubBahan', [GiziBahanController::class, 'submitSubBahan']);
        Route::middleware('can:Delete')->post('/deleteSubBahan', [GiziBahanController::class, 'deleteSubBahan']);
        
    });

     // Route untuk modul Master Menu per porsi
     Route::group([
        'prefix' => 'gizimenu',
    ], function () {

        Route::get('/', [GiziMenuController::class, 'index']);
        Route::post('/tableMain', [GiziMenuController::class, 'tableMain']);
        Route::get('/formAdd', [GiziMenuController::class, 'formAdd']);
        Route::get('/formEdit', [GiziMenuController::class, 'formEdit']);
        Route::middleware('can:Insert')->post('/insertData', [GiziMenuController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [GiziMenuController::class, 'updateData']);
        Route::middleware('can:Delete')->post('/deleteData', [GiziMenuController::class, 'deleteData']);

        Route::get('/formSubMenu', [GiziMenuController::class, 'formSubMenu']);
        Route::post('/tableDetail', [GiziMenuController::class, 'tableDetail']); 
        Route::middleware('can:Insert')->post('/submitSubMenu', [GiziMenuController::class, 'submitSubMenu']);
        Route::middleware('can:Delete')->post('/deleteSubMenu', [GiziMenuController::class, 'deleteSubMenu']);
    });

    // Route untuk modul input pembelian gizi
    Route::group([
        'prefix' => 'gizi-input',
    ], function () {
        Route::get('/', [GiziInputBahanController::class, 'index']);
        Route::post('/tableMain', [GiziInputBahanController::class, 'tableMain']);
        Route::post('/tableMain2', [GiziInputBahanController::class, 'tableMain2']);
        Route::post('/tableValidasi', [GiziInputBahanController::class, 'tableValidasi']);
        Route::post('/tableListBahanGizi', [GiziInputBahanController::class, 'tableListBahanGizi']);
        // Route::get('/formAdd', [GiziInputBahanController::class, 'formAdd']);
        Route::get('/formEdit', [GiziInputBahanController::class, 'formEdit']);
        Route::get('/formValidasi', [GiziInputBahanController::class, 'formValidasi']);
        Route::get('/listGiziStok', [GiziInputBahanController::class, 'listGiziStok']); 
        Route::post('/validasiData', [GiziInputBahanController::class, 'validasiData']);

        Route::middleware('can:Insert')->post('/insertData', [GiziInputBahanController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [GiziInputBahanController::class, 'updateData']);
        Route::middleware('can:Update')->post('/editData', [GiziInputBahanController::class, 'editData']);
        Route::middleware('can:Delete')->post('/deleteData', [GiziInputBahanController::class, 'deleteData']);
        Route::middleware('can:Delete')->post('/deleteDataEdit', [GiziInputBahanController::class, 'deleteDataEdit']);
    });


    Route::group([
        'prefix' => 'gizi-out',
    ], function () {
        Route::get('/', [GiziOutBahanController::class, 'index']);
        Route::post('/tableMain', [GiziOutBahanController::class, 'tableMain']);
        Route::post('/tableValidasi', [GiziOutBahanController::class, 'tableValidasi']);
        Route::post('/tableListBahanGizi', [GiziOutBahanController::class, 'tableListBahanGizi']);
        Route::get('/formAdd', [GiziOutBahanController::class, 'formAdd']);
        Route::get('/formEdit', [GiziOutBahanController::class, 'formEdit']);
        Route::get('/formValidasi', [GiziOutBahanController::class, 'formValidasi']);
        Route::get('/listGiziStok', [GiziOutBahanController::class, 'listGiziStok']); 
        Route::post('/validasiData', [GiziOutBahanController::class, 'validasiData']);

        Route::middleware('can:Insert')->post('/insertData', [GiziOutBahanController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [GiziOutBahanController::class, 'updateData']);
        Route::middleware('can:Delete')->post('/deleteData', [GiziOutBahanController::class, 'deleteData']);
    });

     // Route untuk K-Dicom DICOM to JPG
     Route::group([
        'prefix' => 'dicomreader',
    ], function () {
        Route::get('/', [DicomtojpgController::class, 'index']);
        Route::get('/viewer/{id}', [DicomtojpgController::class, 'indexviewer']);
        Route::post('/showSeries', [DicomtojpgController::class, 'showSeries']);
        Route::post('/saveInstances', [DicomtojpgController::class, 'saveInstances']);
        Route::post('/tableMain', [DicomtojpgController::class, 'tableMain']);
        Route::post('/tableImage', [DicomtojpgController::class, 'tableImage']);
        Route::get('/formImage', [DicomtojpgController::class, 'formImage']);
        Route::middleware('can:Insert')->post('/prosesData', [DicomtojpgController::class, 'prosesData']);
        Route::middleware('can:Update')->post('/uploadData', [DicomtojpgController::class, 'uploadData']);
        Route::middleware('can:Update')->post('/prosesDicom', [DicomtojpgController::class, 'prosesDicom']);
        Route::middleware('can:Delete')->post('/deleteData', [DicomtojpgController::class, 'deleteData']);

    });

     // Route untuk K-Dicom ERM 
     Route::group([
        'prefix' => 'ermradiology',
    ], function () {
        Route::get('/', [ErmRadiologyController::class, 'index']);
        Route::get('/findPasien', [ErmRadiologyController::class, 'findPasien']);
        Route::get('/listPasien', [ErmRadiologyController::class, 'listPasien']);
        Route::get('/doneERM', [ErmRadiologyController::class, 'doneERM']);
        Route::get('/getFile', [ErmRadiologyController::class, 'getFile']);
        Route::get('/getDataAlat', [ErmRadiologyController::class, 'getDataAlat']);
        Route::get('/templateRadiologi', [ErmRadiologyController::class, 'templateRadiologi']);
        Route::get('/printData', [ErmRadiologyController::class, 'printData']);
        Route::post('/tableFind', [ErmRadiologyController::class, 'tableFind']);
        Route::post('/tableListPasien', [ErmRadiologyController::class, 'tableListPasien']);
        Route::post('/tableDoneERM', [ErmRadiologyController::class, 'tableDoneERM']);
        Route::middleware('can:Insert')->post('/putIntoIndex', [ErmRadiologyController::class, 'putIntoIndex']);
        Route::middleware('can:Insert')->post('/insertData', [ErmRadiologyController::class, 'insertData']);
        Route::middleware('can:Insert')->post('/saveDoneERM', [ErmRadiologyController::class, 'saveDoneERM']);
        Route::middleware('can:Insert')->post('/saveImageFromDicom', [ErmRadiologyController::class, 'saveImageFromDicom']);

    });

     // Route untuk K-Dicom DICOM to JPG
     Route::group([
        'prefix' => 'explorer',
    ], function () {
        Route::get('/', [ExplorerOrthancController::class, 'index']);
        Route::get('/formKirimRIS', [ExplorerOrthancController::class, 'formKirimRIS']);
        Route::get('/formDetail', [ExplorerOrthancController::class, 'formDetail']);
        Route::get('/formKirimLink', [ExplorerOrthancController::class, 'formKirimLink']);
        Route::get('/formImport', [ExplorerOrthancController::class, 'formImport']);
        Route::get('/formImportStudies', [ExplorerOrthancController::class, 'formImportStudies']);
        Route::get('/formLabel', [ExplorerOrthancController::class, 'formLabel']);
        Route::get('/formTandaTerima', [ExplorerOrthancController::class, 'formTandaTerima']);
        Route::get('/printBacaan/{trans}/{nomer}', [ExplorerOrthancController::class, 'printBacaan']);
        Route::get('/printLabel1/{trans}/{nomer}', [ExplorerOrthancController::class, 'printLabel1']);
        Route::get('/printLabel2/{trans}/{nomer}', [ExplorerOrthancController::class, 'printLabel2']);
        Route::get('/printLabel3/{trans}/{nomer}', [ExplorerOrthancController::class, 'printLabel3']);
        Route::get('/cetakBill', [ExplorerOrthancController::class, 'cetakBill']);
        Route::post('/getDetailLabel', [ExplorerOrthancController::class, 'getDetailLabel']);
        Route::post('/checkBacaan', [ExplorerOrthancController::class, 'checkBacaan']);
        Route::post('/tableCetakBill', [ExplorerOrthancController::class, 'tableCetakBill']);
        Route::post('/tableLabel', [ExplorerOrthancController::class, 'tableLabel']);
        Route::post('/tableKirimRIS', [ExplorerOrthancController::class, 'tableKirimRIS']);
        Route::post('/tableImportStudies', [ExplorerOrthancController::class, 'tableImportStudies']);
        Route::middleware('can:Insert')->post('/insertData', [ExplorerOrthancController::class, 'insertData']);
        Route::middleware('can:Insert')->post('/importData', [ExplorerOrthancController::class, 'importData']);
        Route::middleware('can:Insert')->post('/generateQR', [ExplorerOrthancController::class, 'generateQR']);
        Route::middleware('can:Insert')->post('/sendLink', [ExplorerOrthancController::class, 'sendLink']);
        Route::middleware('can:Insert')->post('/submitTerima', [ExplorerOrthancController::class, 'submitTerima']);
        Route::middleware('can:Delete')->post('/deleteStudy', [ExplorerOrthancController::class, 'deleteStudy']);
        Route::middleware('can:Delete')->post('/deleteBacaan', [ExplorerOrthancController::class, 'deleteBacaan']);
        Route::middleware('can:Delete')->post('/deleteTTD', [ExplorerOrthancController::class, 'deleteTTD']);
        // Route::middleware('can:Insert')->post('/saveRestSeries', [ExplorerOrthancController::class, 'saveRestSeries']);
        // Route::get('/cetakPerSeries', [ExplorerOrthancController::class, 'cetakPerSeries']);
        // Route::get('/getBacaan', [ExplorerOrthancController::class, 'getBacaan']);
        // Route::get('/listPasien', [ExplorerOrthancController::class, 'listPasien']);
        // Route::get('/printData', [ExplorerOrthancController::class, 'printData']);
        // Route::post('/cetakSeries', [ExplorerOrthancController::class, 'cetakSeries']);
        // Route::post('/cetakDataBilling', [ExplorerOrthancController::class, 'cetakDataBilling']);
        // Route::post('/tableMain', [ExplorerOrthancController::class, 'tableMain']);
        // Route::post('/tableListPasien', [ExplorerOrthancController::class, 'tableListPasien']);
        // Route::post('/tablePerSeries', [ExplorerOrthancController::class, 'tablePerSeries']);
        
    });

    // Route untuk Templateradiology 
    Route::group([
        'prefix' => 'templateradiology',
    ], function () {
        Route::get('/', [TemplateRadiologyController::class, 'index']);
        Route::post('/tableMain', [TemplateRadiologyController::class, 'tableMain']);
        Route::post('/tableProduct', [TemplateRadiologyController::class, 'tableProduct']);
        Route::get('/formAdd', [TemplateRadiologyController::class, 'formAdd']);
        Route::get('/formEdit', [TemplateRadiologyController::class, 'formEdit']);
        Route::get('/formDetail', [TemplateRadiologyController::class, 'formDetail']);
        Route::middleware('can:Insert')->post('/insertData', [TemplateRadiologyController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [TemplateRadiologyController::class, 'updateData']);
        Route::middleware('can:Delete')->post('/deleteData', [TemplateRadiologyController::class, 'deleteData']);

    });

    
    Route::group([
        'prefix' => 'gizi-musnah',
    ], function () {
        Route::get('/', [GiziMusnahBahanController::class, 'index']);
        Route::post('/tableMain', [GiziMusnahBahanController::class, 'tableMain']);
        Route::post('/tableValidasi', [GiziMusnahBahanController::class, 'tableValidasi']);
        Route::post('/tableListBahanGizi', [GiziMusnahBahanController::class, 'tableListBahanGizi']);
        Route::post('/tableDetail', [GiziMusnahBahanController::class, 'tableDetail']);
        Route::get('/formAdd', [GiziMusnahBahanController::class, 'formAdd']);
        Route::get('/formAddNota', [GiziMusnahBahanController::class, 'formAddNota']);
        Route::get('/formEdit', [GiziMusnahBahanController::class, 'formEdit']);
        Route::get('/formDetail', [GiziMusnahBahanController::class, 'formDetail']);
        Route::get('/listGiziStok', [GiziMusnahBahanController::class, 'listGiziStok']); 
        Route::post('/validasiData', [GiziMusnahBahanController::class, 'validasiData']);

        Route::middleware('can:Insert')->post('/insertData', [GiziMusnahBahanController::class, 'insertData']);
        Route::middleware('can:Insert')->post('/insertDataNota', [GiziMusnahBahanController::class, 'insertDataNota']);
        Route::middleware('can:Update')->post('/updateData', [GiziMusnahBahanController::class, 'updateData']);
        Route::middleware('can:Delete')->post('/deleteData', [GiziMusnahBahanController::class, 'deleteData']);
        Route::middleware('can:Delete')->post('/deleteSub', [GiziMusnahBahanController::class, 'deleteSub']);

        Route::get('/cetakBerita/{id}', [GiziMusnahBahanController::class, 'cetakBerita']);
    });

    Route::group([
        'prefix' => 'RptGizi',
    ], function () {
        Route::get('/', [RptGiziController::class, 'index']);
        Route::get('/comstock', [RptGiziController::class, 'comstock']);
        Route::get('/ksmart', [RptGiziController::class, 'ksmart']);
        Route::get('/stock', [RptGiziController::class, 'stock']);
        Route::get('/pembelian', [RptGiziController::class, 'pembelian']);
        Route::get('/hiskel', [RptGiziController::class, 'hiskel']);

        Route::get('/previewDataInOut', [RptGiziController::class, 'previewDataInOut']);
        Route::get('/previewDataPembalian', [RptGiziController::class, 'previewDataPembalian']);
        Route::get('/printDataInOut', [RptGiziController::class, 'printDataInOut']);
        Route::get('/previewDataComstock', [RptGiziController::class, 'previewDataComstock']);
        Route::get('/printDataComstock', [RptGiziController::class, 'printDataComstock']);
        Route::get('/previewDataKsmart', [RptGiziController::class, 'previewDataKsmart']);
        Route::get('/printDataKsmart', [RptGiziController::class, 'printDataKsmart']);
        Route::get('/previewDataStock', [RptGiziController::class, 'previewDataStock']);
        Route::get('/printDataStock', [RptGiziController::class, 'printDataStock']);
        Route::get('/printDataPembelian', [RptGiziController::class, 'printDataPembelian']);
        Route::get('/previewDataHiskel', [RptGiziController::class, 'previewDataHiskel']);
        Route::get('/printDataHiskel', [RptGiziController::class, 'printDataHiskel']);
    });

    Route::group([
        'prefix' => '/Rptkasbon',
    ], function () {
        Route::get('/', [RptKasbonController::class, 'index']);
        Route::get('/previewData', [RptKasbonController::class, 'previewData']);
        Route::get('/printData', [RptKasbonController::class, 'printData']);
    });

    Route::group([
        'prefix' => 'gizi-penerimaan',
    ], function () {
        Route::get('/', [GiziPenerimaanController::class, 'index']);
        Route::post('/tableMain', [GiziPenerimaanController::class, 'tableMain']);
        Route::post('/validasiData', [GiziPenerimaanController::class, 'validasiData']);

        Route::middleware('can:Update')->post('/updateData', [GiziPenerimaanController::class, 'updateData']);
    });

    Route::group([
        'prefix' => 'gizi-tester',
    ], function () {
        Route::get('/', [GiziTesterController::class, 'index']);
        Route::post('/tableMain', [GiziTesterController::class, 'tableMain']);
        Route::post('/tableMain2', [GiziTesterController::class, 'tableMain2']);
        Route::get('/Penilaian_detail', [GiziTesterController::class, 'Penilaian_detail']);
        Route::post('/validasiData', [GiziTesterController::class, 'validasiData']);
        Route::get('/formPenilaian', [GiziTesterController::class, 'formPenilaian']);   
        Route::post('/tableDetail', [GiziTesterController::class, 'tableDetail']);

        Route::middleware('can:Update')->post('/updateData', [GiziTesterController::class, 'updateData']);
        Route::middleware('can:Insert')->post('/insertData', [GiziTesterController::class, 'insertData']);
        Route::middleware('can:Insert')->post('/insertPenilaian', [GiziTesterController::class, 'insertPenilaian']);
        Route::middleware('can:Delete')->post('/deleteData', [GiziTesterController::class, 'deleteData']);
    });

    
    Route::group([
        'prefix' => 'gizi-skala-comstock',
    ], function () {
        Route::get('/', [GiziSkalaComstockController::class, 'index']);
        Route::post('/tableMain', [GiziSkalaComstockController::class, 'tableMain']);
        Route::post('/tableExport', [GiziSkalaComstockController::class, 'tableExport']);
       // Route::get('/formEdit', [GiziSkalaComstockController::class, 'formEdit']);
        Route::any('/formEdit', [GiziSkalaComstockController::class, 'formEdit']);

        


        Route::middleware('can:Update')->post('/updateData', [GiziSkalaComstockController::class, 'updateData']);
        Route::middleware('can:Update')->post('/updateComstock', [GiziSkalaComstockController::class, 'updateComstock']);
        Route::middleware('can:Insert')->post('/exportData', [GiziSkalaComstockController::class, 'exportData']);
        Route::middleware('can:Insert')->post('/exportDataHarian', [GiziSkalaComstockController::class, 'exportDataHarian']);
        
    });


    Route::group([
        'prefix' => 'kasbon',
    ], function () {
        Route::get('/', [KasbonController::class, 'index']);
        Route::post('/tableMain', [KasbonController::class, 'tableMain']);
        Route::get('/formAdd', [KasbonController::class, 'formAdd']);
        Route::get('/formEdit', [KasbonController::class, 'formEdit']);
        Route::get('/formAcc', [KasbonController::class, 'formAcc']);
        Route::get('/formGambar', [KasbonController::class, 'formGambar']);
        Route::get('/formPengembalian', [KasbonController::class, 'formPengembalian']);
        Route::get('/cetakBonSementara/{id_booking}', [KasbonController::class, 'cetakBonSementara']);
        Route::get('/cetakBukti/{id_booking}', [KasbonController::class, 'cetakBukti']);
       

        Route::middleware('can:Insert')->post('/insertData', [KasbonController::class, 'insertData']);
        Route::middleware('can:Update')->post('/validasiData', [KasbonController::class, 'validasiData']);
        Route::middleware('can:Update')->post('/updateData', [KasbonController::class, 'updateData']);
        Route::middleware('can:Update')->post('/updateKeuangan', [KasbonController::class, 'updateKeuangan']);
        Route::middleware('can:Update')->post('/updatePengembalian', [KasbonController::class, 'updatePengembalian']);
        Route::middleware('can:Update')->post('/approveBukti', [KasbonController::class, 'approveBukti']);
        Route::middleware('can:Update')->post('/tolakBukti', [KasbonController::class, 'tolakBukti']);
        Route::middleware('can:Update')->post('/approveBuktiSpi', [KasbonController::class, 'approveBuktiSpi']);
        Route::middleware('can:Update')->post('/tolakBuktiSpi', [KasbonController::class, 'approveBuktiSpi']);
        Route::middleware('can:Delete')->post('/deleteData', [KasbonController::class, 'deleteData']);
    });


    Route::group([
        'prefix' => 'master-maintenace',
    ], function () {
        Route::get('/', [MasterMaintenaceController::class, 'index']);
        Route::post('/tableMain', [MasterMaintenaceController::class, 'tableMain']);
        Route::post('/tableDetail', [MasterMaintenaceController::class, 'tableDetail']);
        Route::get('/formAdd', [MasterMaintenaceController::class, 'formAdd']);
        Route::get('/formEdit', [MasterMaintenaceController::class, 'formEdit']);
        Route::get('/formSubMenu', [MasterMaintenaceController::class, 'formSubMenu']);
       

        Route::middleware('can:Insert')->post('/insertData', [MasterMaintenaceController::class, 'insertData']);
        Route::middleware('can:Insert')->post('/submitSubMenu', [MasterMaintenaceController::class, 'submitSubMenu']);    
        Route::middleware('can:Update')->post('/updateData', [MasterMaintenaceController::class, 'updateData']);  
        Route::middleware('can:Delete')->post('/deleteData', [MasterMaintenaceController::class, 'deleteData']);
        Route::middleware('can:Delete')->post('/deleteSubMenu', [MasterMaintenaceController::class, 'deleteSubMenu']);
    });

    

    Route::group([
        'prefix' => 'ip',
    ], function () {
        Route::get('/', [IpController::class, 'index']);
        Route::post('/tableMain', [IpController::class, 'tableMain']);
        Route::get('/formAdd', [IpController::class, 'formAdd']);
        Route::get('/formEdit', [IpController::class, 'formEdit']);
       

        Route::middleware('can:Insert')->post('/insertData', [IpController::class, 'insertData']);   
        Route::middleware('can:Update')->post('/updateData', [IpController::class, 'updateData']);  
        Route::middleware('can:Delete')->post('/deleteData', [IpController::class, 'deleteData']);
    });

    Route::group([
        'prefix' => 'maintenace',
    ], function () {
        Route::get('/', [MaintenaceController::class, 'index']);
        Route::post('/tableMain', [MaintenaceController::class, 'tableMain']);
        Route::post('/tableDetail', [MaintenaceController::class, 'tableDetail']);
        Route::post('/tableDetailMaintenanceee', [MaintenaceController::class, 'tableDetailMaintenance']);
        Route::post('/tableListMaintenance', [MaintenaceController::class, 'tableListMaintenance']);
        //tabel list sudah maintenace
        Route::post('/tableList', [MaintenaceController::class, 'tableList']);
        Route::get('/formAdd', [MaintenaceController::class, 'formAdd']);
        Route::get('/formEdit', [MaintenaceController::class, 'formEdit']);
        Route::get('/formList', [MaintenaceController::class, 'formList']);
        Route::get('/formListMaintenance', [MaintenaceController::class, 'formListMaintenance']);
        Route::get('/formDetail', [MaintenaceController::class, 'formDetail']);

        Route::middleware('can:Update')->post('/validasiData', [MaintenaceController::class, 'validasiData']);
        Route::middleware('can:Insert')->post('/insertData', [MaintenaceController::class, 'insertData']);
        Route::middleware('can:Insert')->post('/submitSubMenu', [MaintenaceController::class, 'submitSubMenu']);    
        Route::middleware('can:Update')->post('/updateData', [MaintenaceController::class, 'updateData']); 
        Route::middleware('can:Update')->post('/clear', [MaintenaceController::class, 'clear']); 
        Route::middleware('can:Delete')->post('/deleteData', [MaintenaceController::class, 'deleteData']);
        Route::middleware('can:Delete')->post('/deleteSubMenu', [MaintenaceController::class, 'deleteSubMenu']);
    });

    Route::group([
        'prefix' => 'trouble',
    ], function () {
        Route::get('/', [TroubleController::class, 'index']);
        Route::post('/tableMain', [TroubleController::class, 'tableMain']);
        Route::post('/tableDetail', [TroubleController::class, 'tableDetail']);
        Route::get('/formAdd', [TroubleController::class, 'formAdd']);
        Route::get('/formEdit', [TroubleController::class, 'formEdit']);
        Route::get('/formTrouble', [TroubleController::class, 'formTrouble']);
       
        Route::middleware('can:Update')->post('/approvedata', [TroubleController::class, 'approvedata']);
        Route::middleware('can:Update')->post('/approvedata1', [TroubleController::class, 'approvedata1']);
        Route::middleware('can:Update')->post('/approvedata2', [TroubleController::class, 'approvedata2']);
        Route::middleware('can:Update')->post('/approvedataInternet', [TroubleController::class, 'approvedataInternet']);
        Route::middleware('can:Update')->post('/batalApprove', [TroubleController::class, 'batalApprove']);

        Route::middleware('can:Insert')->post('/insertData', [TroubleController::class, 'insertData']);
        Route::middleware('can:Insert')->post('/insertBaru', [TroubleController::class, 'insertBaru']);
        Route::middleware('can:Insert')->post('/submitSubMenu', [TroubleController::class, 'submitSubMenu']);    
        Route::middleware('can:Update')->post('/updateData', [TroubleController::class, 'updateData']);  
        Route::middleware('can:Delete')->post('/deleteData', [TroubleController::class, 'deleteData']);
        Route::middleware('can:Delete')->post('/deleteSubMenu', [TroubleController::class, 'deleteSubMenu']);
    });

    Route::group([
        'prefix' => 'troubleData',
    ], function () {
        Route::get('/', [TroubleDataController::class, 'index']);
        Route::post('/tableMain', [TroubleDataController::class, 'tableMain']);
        Route::get('/formTrouble', [TroubleDataController::class, 'formTrouble']);
        Route::get('/formGambar', [TroubleDataController::class, 'formGambar']);
       
        Route::middleware('can:Update')->post('/approvedata', [TroubleDataController::class, 'approvedata']);
        Route::middleware('can:Insert')->post('/insertData', [TroubleDataController::class, 'insertData']);   
        Route::middleware('can:Update')->post('/updateData', [TroubleDataController::class, 'updateData']);  
        Route::middleware('can:Delete')->post('/deleteData', [TroubleDataController::class, 'deleteData']);
    });


    Route::group([
        'prefix' => 'itdaily',
    ], function () {
        Route::get('/', [ItDailyController::class, 'index']);
        Route::post('/tableMain', [ItDailyController::class, 'tableMain']);
        Route::post('/tableDetail', [ItDailyController::class, 'tableDetail']);
        Route::get('/formAdd', [ItDailyController::class, 'formAdd']);
        Route::get('/formGenerateQR', [ItDailyController::class, 'formGenerateQR']);
        Route::get('/formEdit', [ItDailyController::class, 'formEdit']);
        Route::get('/formTrouble', [ItDailyController::class, 'formTrouble']);
        Route::get('/formGambar', [ItDailyController::class, 'formGambar']);
       
        Route::middleware('can:Update')->post('/approvedata', [ItDailyController::class, 'approvedata']);
        Route::middleware('can:Update')->post('/batalApprove', [ItDailyController::class, 'batalApprove']);
        Route::middleware('can:Insert')->post('/insertData', [ItDailyController::class, 'insertData']);   
        Route::middleware('can:Insert')->post('/insertQR', [ItDailyController::class, 'insertQR']);   
        Route::middleware('can:Update')->post('/updateData', [ItDailyController::class, 'updateData']);  
        Route::middleware('can:Delete')->post('/deleteData', [ItDailyController::class, 'deleteData']);
    });

    Route::group([
        'prefix' => 'RptIT',
    ], function () {
        Route::get('/', [RptItController::class, 'index']);
        Route::get('/maintenance', [RptItController::class, 'maintenance']);
        Route::get('/troubleData', [RptItController::class, 'troubleData']);
        Route::get('/daily', [RptItController::class, 'daily']);
        Route::get('/previewDataTrouble', [RptItController::class, 'previewDataTrouble']);
        Route::get('/printDataTrouble', [RptItController::class, 'printDataTrouble']);
        Route::get('/previewDataTroubleData', [RptItController::class, 'previewDataTroubleData']);
        Route::get('/printDataTroubleData', [RptItController::class, 'printDataTroubleData']);
        Route::get('/previewDataMaintenance', [RptItController::class, 'previewDataMaintenance']);
        Route::get('/printDataMaintenance', [RptItController::class, 'printDataMaintenance']);
        Route::get('/previewDataDaily', [RptItController::class, 'previewDataDaily']);
        Route::get('/printDataDaily', [RptItController::class, 'printDataDaily']);
    });

    Route::group([
        'prefix' => 'jenis-aplikasi',
    ], function () {
        Route::get('/', [JenisAplikasiController::class, 'index']);
        Route::post('/tableMain', [JenisAplikasiController::class, 'tableMain']);
        Route::get('/formAdd', [JenisAplikasiController::class, 'formAdd']);
        Route::get('/formEdit', [JenisAplikasiController::class, 'formEdit']);
        Route::middleware('can:Insert')->post('/insertData', [JenisAplikasiController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [JenisAplikasiController::class, 'updateData']);
        Route::middleware('can:Update')->post('/aktifData', [JenisAplikasiController::class, 'aktifData']);
        Route::middleware('can:Update')->post('/nonaktifData', [JenisAplikasiController::class, 'nonaktifData']);
        Route::middleware('can:Delete')->post('/deleteData', [JenisAplikasiController::class, 'deleteData']);
    });

    Route::group([
        'prefix' => 'giziMenuKs',
    ], function () {

        Route::get('/', [GiziMenuKsController::class, 'index']);
        Route::post('/tableMain', [GiziMenuKsController::class, 'tableMain']);
        Route::get('/formAdd', [GiziMenuKsController::class, 'formAdd']);
        Route::get('/formEdit', [GiziMenuKsController::class, 'formEdit']);
        Route::middleware('can:Insert')->post('/insertData', [GiziMenuKsController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [GiziMenuKsController::class, 'updateData']);
        Route::middleware('can:Delete')->post('/deleteData', [GiziMenuKsController::class, 'deleteData']);
        Route::middleware('can:Insert')->post('/submitSubMenu', [GiziMenuKsController::class, 'submitSubMenu']);
        Route::middleware('can:Delete')->post('/deleteSubMenu', [GiziMenuKsController::class, 'deleteSubMenu']);
    });
    

    Route::group([
        'prefix' => 'giziPermintaanKs',
    ], function () {

        Route::get('/', [GiziPermintaanKsController::class, 'index']);
        Route::post('/tableMain', [GiziPermintaanKsController::class, 'tableMain']);
        Route::get('/formAdd', [GiziPermintaanKsController::class, 'formAdd']);
        Route::get('/formEdit', [GiziPermintaanKsController::class, 'formEdit']);
        Route::post('/approveData', [GiziPermintaanKsController::class, 'approveData']);
        Route::middleware('can:Insert')->post('/insertData', [GiziPermintaanKsController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [GiziPermintaanKsController::class, 'updateData']);
        Route::middleware('can:Update')->post('/batalApprove', [GiziPermintaanKsController::class, 'batalApprove']);
        Route::middleware('can:Delete')->post('/deleteData', [GiziPermintaanKsController::class, 'deleteData']);
    });

    

    Route::group([
        'prefix' => 'sosialDetail',
    ], function () {

        Route::get('/', [SosialDetailController::class, 'index']);
        Route::post('/tableMain', [SosialDetailController::class, 'tableMain']);
        Route::post('/tableApp', [SosialDetailController::class, 'tableApp']);
        Route::get('/formAdd', [SosialDetailController::class, 'formAdd']);
        Route::get('/formEdit', [SosialDetailController::class, 'formEdit']);
        Route::get('/formApp', [SosialDetailController::class, 'formApp']);

        Route::middleware('can:Update')->post('/validasiPenerimaan', [SosialDetailController::class, 'validasiPenerimaan']);
        Route::middleware('can:Update')->post('/validasiPenyerahan', [SosialDetailController::class, 'validasiPenyerahan']);
        Route::middleware('can:Insert')->post('/insertData', [SosialDetailController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [SosialDetailController::class, 'updateData']);
        Route::middleware('can:Update')->post('/batalApprove', [SosialDetailController::class, 'batalApprove']);
        Route::middleware('can:Delete')->post('/deleteData', [SosialDetailController::class, 'deleteData']);
    });

    Route::group([
        'prefix' => 'sosial-serah',
    ], function () {

        Route::get('/', [SosialSerahController::class, 'index']);
        Route::post('/tableMain', [SosialSerahController::class, 'tableMain']);
        Route::get('/formAdd', [SosialSerahController::class, 'formAdd']);
        Route::get('/formEdit', [SosialSerahController::class, 'formEdit']);
        Route::get('/formGambar', [SosialSerahController::class, 'formGambar']);

        Route::post('/approveData', [SosialSerahController::class, 'approveData']);
        Route::middleware('can:Insert')->post('/insertData', [SosialSerahController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [SosialSerahController::class, 'updateData']);
        Route::middleware('can:Update')->post('/batalApprove', [SosialSerahController::class, 'batalApprove']);
        Route::middleware('can:Delete')->post('/deleteData', [SosialSerahController::class, 'deleteData']);
    });

    Route::group([
        'prefix' => 'masterSosial',
    ], function () {

        Route::get('/', [SosialMasterController::class, 'index']);
        Route::post('/tableMain', [SosialMasterController::class, 'tableMain']);
        Route::get('/formAdd', [SosialMasterController::class, 'formAdd']);
        Route::get('/formEdit', [SosialMasterController::class, 'formEdit']);
        Route::get('/formGambar', [SosialMasterController::class, 'formGambar']);

        Route::middleware('can:Insert')->post('/insertData', [SosialMasterController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [SosialMasterController::class, 'updateData']);
        Route::middleware('can:Update')->post('/nonaktifData', [SosialMasterController::class, 'nonaktifData']);
        Route::middleware('can:Update')->post('/aktifkanData', [SosialMasterController::class, 'aktifkanData']);
    });

    // Master linen
    Route::group([
        'prefix' => 'linenJenis',
    ], function () {

        Route::get('/', [LinenJenisController::class, 'index'])->name('linenJenis.index');
        Route::post('/tableMain', [LinenJenisController::class, 'tableMain']);
        Route::post('/tableMainBahan', [LinenJenisController::class, 'tableMainBahan']);
        Route::post('/tableMainFormula', [LinenJenisController::class, 'tableMainFormula']);
        Route::post('/tableMainMesin', [LinenJenisController::class, 'tableMainMesin']);
        Route::get('/formAdd', [LinenJenisController::class, 'formAdd']);
        Route::get('/formAddBahan', [LinenJenisController::class, 'formAddBahan']);
        Route::get('/formAddFormula', [LinenJenisController::class, 'formAddFormula']);
        Route::get('/formAddMesin', [LinenJenisController::class, 'formAddMesin']);
        Route::get('/formEdit', [LinenJenisController::class, 'formEdit']);
        Route::get('/formEditBahan', [LinenJenisController::class, 'formEditBahan']);
        Route::get('/formEditFormula', [LinenJenisController::class, 'formEditFormula']);
        Route::get('/formEditMesin', [LinenJenisController::class, 'formEditMesin']);
        Route::get('/formSubMenu', [LinenJenisController::class, 'formSubMenu']);
        Route::get('/formSubBahan', [LinenJenisController::class, 'formSubBahan']);
        Route::get('/formSubFormula', [LinenJenisController::class, 'formSubFormula']);
        Route::post('/tableDetail', [LinenJenisController::class, 'tableDetail']);
        Route::post('/tableDetailBahan', [LinenJenisController::class, 'tableDetailBahan']);
        Route::post('/tableDetailFormula', [LinenJenisController::class, 'tableDetailFormula']);
        Route::post('/getLinenBahan ', [LinenJenisController::class, 'getLinenBahan ']);

        Route::middleware('can:Insert')->post('/insertData', [LinenJenisController::class, 'insertData']);
        Route::middleware('can:Insert')->post('/insertDataBahan', [LinenJenisController::class, 'insertDataBahan']);
        Route::middleware('can:Insert')->post('/insertDataFormula', [LinenJenisController::class, 'insertDataFormula']);
        Route::middleware('can:Insert')->post('/insertDataMesin', [LinenJenisController::class, 'insertDataMesin']);
        Route::middleware('can:Update')->post('/updateData', [LinenJenisController::class, 'updateData']);
        Route::middleware('can:Update')->post('/updateDataBahan', [LinenJenisController::class, 'updateDataBahan']);
        Route::middleware('can:Update')->post('/updateDataFormula', [LinenJenisController::class, 'updateDataFormula']);
        Route::middleware('can:Update')->post('/updateDataMesin', [LinenJenisController::class, 'updateDataMesin']);
        Route::middleware('can:Insert')->post('/submitSubMenu', [LinenJenisController::class, 'submitSubMenu']);
        Route::middleware('can:Insert')->post('/submitSubBahan', [LinenJenisController::class, 'submitSubBahan']); 
        Route::middleware('can:Insert')->post('/submitSubFormula', [LinenJenisController::class, 'submitSubFormula']);
        Route::middleware('can:Update')->post('/aktifkanData', [LinenJenisController::class, 'aktifkanData']);
        Route::middleware('can:Update')->post('/nonaktifData', [LinenJenisController::class, 'nonaktifData']);
        Route::middleware('can:Update')->post('/aktifkanDataBahan', [LinenJenisController::class, 'aktifkanDataBahan']);
        Route::middleware('can:Update')->post('/nonaktifDataBahan', [LinenJenisController::class, 'nonaktifDataBahan']);
        Route::middleware('can:Update')->post('/aktifkanDataFormula', [LinenJenisController::class, 'aktifkanDataFormula']);
        Route::middleware('can:Update')->post('/nonaktifDataFormula', [LinenJenisController::class, 'nonaktifDataFormula']);
        Route::middleware('can:Update')->post('/aktifkanDataMesin', [LinenJenisController::class, 'aktifkanDataMesin']);
        Route::middleware('can:Update')->post('/nonaktifDataMesin', [LinenJenisController::class, 'nonaktifDataMesin']);
        Route::middleware('can:Delete')->post('/deleteSubMenu', [LinenJenisController::class, 'deleteSubMenu']);
        Route::middleware('can:Delete')->post('/deleteSubBahan', [LinenJenisController::class, 'deleteSubBahan']);
        Route::middleware('can:Delete')->post('/deleteSubFormula', [LinenJenisController::class, 'deleteSubFormula']);
    });

    // Route untuk modul input pembelian linen
    Route::group([
        'prefix' => 'linen-pembelian',
    ], function () {
        Route::get('/', [LinenBeliController::class, 'index']);
        Route::post('/tableMain', [LinenBeliController::class, 'tableMain']);
        Route::post('/tableMain_bahan', [LinenBeliController::class, 'tableMain_bahan']);
        Route::post('/tableValidasi', [LinenBeliController::class, 'tableValidasi']);
        Route::post('/tableValidasiBahan', [LinenBeliController::class, 'tableValidasiBahan']);
        Route::post('/tableListLinen', [LinenBeliController::class, 'tableListLinen']);
        Route::post('/tableListLinenBahan', [LinenBeliController::class, 'tableListLinenBahan']);
        Route::post('/tableListLinenHarga', [LinenBeliController::class, 'tableListLinenHarga']);
        Route::get('/formEdit', [LinenBeliController::class, 'formEdit']);
        Route::get('/formValidasi', [LinenBeliController::class, 'formValidasi']);
        Route::get('/formValidasiBahan', [LinenBeliController::class, 'formValidasiBahan']);
        Route::get('/listLinenStok', [LinenBeliController::class, 'listLinenStok']); 
        Route::get('/listLinenStokBahan', [LinenBeliController::class, 'listLinenStokBahan']);
        Route::get('/listLinenHarga', [LinenBeliController::class, 'listLinenHarga']);
        Route::post('/validasiData', [LinenBeliController::class, 'validasiData']);
        Route::post('/validasiDataBahan', [LinenBeliController::class, 'validasiDataBahan']);

        Route::middleware('can:Insert')->post('/insertData', [LinenBeliController::class, 'insertData']);
        Route::middleware('can:Insert')->post('/insertDataBahan', [LinenBeliController::class, 'insertDataBahan']);
        Route::middleware('can:Delete')->post('/deleteData', [LinenBeliController::class, 'deleteData']);
        Route::middleware('can:Delete')->post('/deleteDataBahan', [LinenBeliController::class, 'deleteDataBahan']);
    });


    Route::group([
        'prefix' => 'linen-mutasi',
    ], function () {
        Route::get('/', [LinenMutasiController::class, 'index']);
        Route::get('/formEdit', [LinenMutasiController::class, 'formEdit']);
        Route::post('/tableMain', [LinenMutasiController::class, 'tableMain']);
        Route::post('/tableMainUnit', [LinenMutasiController::class, 'tableMainUnit']);
        Route::post('/tableMainSent', [LinenMutasiController::class, 'tableMainSent']);
        Route::post('/tableStock', [LinenMutasiController::class, 'tableStock']);
        Route::post('/tableStockLinen', [LinenMutasiController::class, 'tableStockLinen']);
        Route::get('/formListBarang', [LinenMutasiController::class, 'formListBarang']);
        Route::get('/formbarangLinen', [LinenMutasiController::class, 'formbarangLinen']);
        Route::get('/formMutasi', [LinenMutasiController::class, 'formMutasi']);
        Route::post('/validasiData', [LinenMutasiController::class, 'validasiData']);
        Route::post('/kirimBalik', [LinenMutasiController::class, 'kirimBalik']);

        Route::middleware('can:Insert')->post('/insertMutasi', [LinenMutasiController::class, 'insertMutasi']);
        Route::middleware('can:Insert')->post('/insertMutasiLinen', [LinenMutasiController::class, 'insertMutasiLinen']);
        Route::middleware('can:Update')->post('/updateData', [LinenMutasiController::class, 'updateData']);
        Route::middleware('can:Delete')->post('/deleteData', [LinenMutasiController::class, 'deleteData']);
    }); 

    Route::group([
        'prefix' => 'linen-cuci',
    ], function () {
        Route::get('/', [LinenCuciController::class, 'index']);
        Route::get('/formEdit', [LinenCuciController::class, 'formEdit']);
        Route::post('/tableMain', [LinenCuciController::class, 'tableMain']);
        Route::post('/tableMainKering', [LinenCuciController::class, 'tableMainKering']);
        Route::get('/formCuci', [LinenCuciController::class, 'formCuci']);
        Route::get('/formKering', [LinenCuciController::class, 'formKering']);
        Route::get('/formDetail', [LinenCuciController::class, 'formDetail']);
        Route::post('/tableDetail', [LinenCuciController::class, 'tableDetail']);


        Route::middleware('can:Insert')->post('/insertCuci', [LinenCuciController::class, 'insertCuci']);
        Route::middleware('can:Insert')->post('/insertKering', [LinenCuciController::class, 'insertKering']);
        Route::middleware('can:Update')->post('/updateData', [LinenCuciController::class, 'updateData']);
        Route::middleware('can:Delete')->post('/deleteData', [LinenCuciController::class, 'deleteData']);
    }); 

    Route::group([
        'prefix' => 'linen-musgan',
    ], function () {
        Route::get('/', [LinenMusganController::class, 'index']);
        Route::post('/tableMain', [LinenMusganController::class, 'tableMain']);
        Route::post('/tablePenggantian', [LinenMusganController::class, 'tablePenggantian']);
        Route::post('/tableValidasi', [LinenMusganController::class, 'tableValidasi']);
        Route::post('/tablePenggantian', [LinenMusganController::class, 'tablePenggantian']);
        Route::post('/tableDetail', [LinenMusganController::class, 'tableDetail']);
        Route::get('/formAdd', [LinenMusganController::class, 'formAdd']);
        Route::get('/formAddNota', [LinenMusganController::class, 'formAddNota']);
        Route::get('/formAddNotaGanti', [LinenMusganController::class, 'formAddNotaGanti']);
        Route::get('/formAddPenggantian', [LinenMusganController::class, 'formAddPenggantian']);
        Route::get('/formEdit', [LinenMusganController::class, 'formEdit']);
        Route::get('/formGambar', [LinenMusganController::class, 'formGambar']);
        Route::get('/formDetail', [LinenMusganController::class, 'formDetail']);
        Route::get('/listGiziStok', [LinenMusganController::class, 'listGiziStok']); 
        Route::post('/validasiData', [LinenMusganController::class, 'validasiData']);
        Route::post('/validasiDataPenggantian', [LinenMusganController::class, 'validasiDataPenggantian']);
        Route::post('/validasiDataPenggantianLinen', [LinenMusganController::class, 'validasiDataPenggantianLinen']);
        Route::post('/validasiDataPenggantianSpi', [LinenMusganController::class, 'validasiDataPenggantianSpi']);
        Route::post('/validasiDataPenggantianKeu', [LinenMusganController::class, 'validasiDataPenggantianKeu']);
        

        Route::middleware('can:Insert')->post('/insertData', [LinenMusganController::class, 'insertData']);
        Route::middleware('can:Insert')->post('/insertDataGanti', [LinenMusganController::class, 'insertDataGanti']);
        Route::middleware('can:Insert')->post('/insertDataNota', [LinenMusganController::class, 'insertDataNota']);
        Route::middleware('can:Update')->post('/updateData', [LinenMusganController::class, 'updateData']);
        Route::middleware('can:Delete')->post('/deleteData', [LinenMusganController::class, 'deleteData']);
        Route::middleware('can:Delete')->post('/deleteSub', [LinenMusganController::class, 'deleteSub']);
        Route::middleware('can:Insert')->post('/insertDataNotaGanti', [LinenMusganController::class, 'insertDataNotaGanti']);
        Route::middleware('can:Update')->post('/updateDataGanti', [LinenMusganController::class, 'updateDataGanti']);
        Route::middleware('can:Delete')->post('/deleteDataGanti', [LinenMusganController::class, 'deleteDataGanti']);
        Route::middleware('can:Delete')->post('/deleteSubGanti', [LinenMusganController::class, 'deleteSubGanti']);

        Route::get('/cetakBerita/{id}', [LinenMusganController::class, 'cetakBerita']);
        Route::get('/cetakBeritaPenggantian/{id}', [LinenMusganController::class, 'cetakBeritaPenggantian']);
     
    }); 


    Route::group([
        'prefix' => 'RptLinen',
    ], function () {
        Route::get('/', [RptLinenController::class, 'index']);
        Route::get('/mutasi', [RptLinenController::class, 'mutasi']);
        Route::get('/linenStock', [RptLinenController::class, 'linenStock']);
        Route::get('/linenBeliBahan', [RptLinenController::class, 'linenBeliBahan']);
        Route::get('/linenCuci', [RptLinenController::class, 'linenCuci']);
        Route::get('/linenKering', [RptLinenController::class, 'linenKering']);
        Route::get('/linenHabisBahan', [RptLinenController::class, 'linenHabisBahan']);

        Route::get('/previewDataLinen', [RptLinenController::class, 'previewDataLinen']);
        Route::get('/printDataTrouble', [RptLinenController::class, 'printDataTrouble']);
        Route::get('/previewLinenStock', [RptLinenController::class, 'previewLinenStock']);
        Route::get('/printLinenStock', [RptLinenController::class, 'printLinenStock']);
        Route::get('/previewDataMutasi', [RptLinenController::class, 'previewDataMutasi']);
        Route::get('/printDataMutasi', [RptLinenController::class, 'printDataMutasi']);
        Route::get('/previewBeliBahan', [RptLinenController::class, 'previewBeliBahan']);
        Route::get('/printBeliBahan', [RptLinenController::class, 'printBeliBahan']);
        Route::get('/previewCuci', [RptLinenController::class, 'previewCuci']);
        Route::get('/printCuci', [RptLinenController::class, 'printCuci']);
        Route::get('/previewKering', [RptLinenController::class, 'previewKering']);
        Route::get('/printKering', [RptLinenController::class, 'printKering']);
        Route::get('/previewHabisBahan', [RptLinenController::class, 'previewHabisBahan']);
        Route::get('/printHabisBahan', [RptLinenController::class, 'printHabisBahan']);
    });

    Route::group([
        'prefix' => 'sarpras-master',
    ], function () {
        Route::get('/', [SarprasMasterController::class, 'index']);
        Route::post('/tableMain', [SarprasMasterController::class, 'tableMain']);
        Route::post('/tableDetail', [SarprasMasterController::class, 'tableDetail']);
        Route::get('/formAdd', [SarprasMasterController::class, 'formAdd']);
        Route::get('/formEdit', [SarprasMasterController::class, 'formEdit']);
        Route::get('/formSubMenu', [SarprasMasterController::class, 'formSubMenu']);
       

        Route::middleware('can:Insert')->post('/insertData', [SarprasMasterController::class, 'insertData']);
        Route::middleware('can:Insert')->post('/submitSubMenu', [SarprasMasterController::class, 'submitSubMenu']);    
        Route::middleware('can:Update')->post('/updateData', [SarprasMasterController::class, 'updateData']);  
        Route::middleware('can:Delete')->post('/deleteData', [SarprasMasterController::class, 'deleteData']);
        Route::middleware('can:Delete')->post('/deleteSubMenu', [SarprasMasterController::class, 'deleteSubMenu']);
    });


    Route::group([
        'prefix' => 'sarpras-maintenace',
    ], function () {
        Route::get('/', [SarprasMaintenaceController::class, 'index']);
        Route::post('/tableMain', [SarprasMaintenaceController::class, 'tableMain']);
        Route::post('/tableDetail', [SarprasMaintenaceController::class, 'tableDetail']);
        Route::post('/tableDetailMaintenanceee', [SarprasMaintenaceController::class, 'tableDetailMaintenance']);
        Route::post('/tableListMaintenance', [SarprasMaintenaceController::class, 'tableListMaintenance']);
        //tabel list sudah maintenace
        Route::post('/tableList', [SarprasMaintenaceController::class, 'tableList']);
        Route::get('/formAdd', [SarprasMaintenaceController::class, 'formAdd']);
        Route::get('/formEdit', [SarprasMaintenaceController::class, 'formEdit']);
        Route::get('/formList', [SarprasMaintenaceController::class, 'formList']);
        Route::get('/formListMaintenance', [SarprasMaintenaceController::class, 'formListMaintenance']);
        Route::get('/formDetail', [SarprasMaintenaceController::class, 'formDetail']);

        Route::middleware('can:Update')->post('/validasiData', [SarprasMaintenaceController::class, 'validasiData']);
        Route::middleware('can:Insert')->post('/insertData', [SarprasMaintenaceController::class, 'insertData']);
        Route::middleware('can:Insert')->post('/submitSubMenu', [SarprasMaintenaceController::class, 'submitSubMenu']);    
        Route::middleware('can:Update')->post('/updateData', [SarprasMaintenaceController::class, 'updateData']);
        Route::middleware('can:Update')->post('/clear', [SarprasMaintenaceController::class, 'clear']);  
        Route::middleware('can:Delete')->post('/deleteData', [SarprasMaintenaceController::class, 'deleteData']);
        Route::middleware('can:Delete')->post('/deleteSubMenu', [SarprasMaintenaceController::class, 'deleteSubMenu']);
    });

    Route::group([
        'prefix' => 'atem-master',
    ], function () {
        Route::get('/', [AtemMasterController::class, 'index']);
        Route::post('/tableMain', [AtemMasterController::class, 'tableMain']);
        Route::post('/tableDetail', [AtemMasterController::class, 'tableDetail']);
        Route::get('/formAdd', [AtemMasterController::class, 'formAdd']);
        Route::get('/formEdit', [AtemMasterController::class, 'formEdit']);
        Route::get('/formSubMenu', [AtemMasterController::class, 'formSubMenu']);
       

        Route::middleware('can:Insert')->post('/insertData', [AtemMasterController::class, 'insertData']);
        Route::middleware('can:Insert')->post('/submitSubMenu', [AtemMasterController::class, 'submitSubMenu']);    
        Route::middleware('can:Update')->post('/updateData', [AtemMasterController::class, 'updateData']);  
        Route::middleware('can:Delete')->post('/deleteData', [AtemMasterController::class, 'deleteData']);
        Route::middleware('can:Delete')->post('/deleteSubMenu', [AtemMasterController::class, 'deleteSubMenu']);
    });

    Route::group([
        'prefix' => 'atem-maintenace',
    ], function () {
        Route::get('/', [AtemMaintenaceController::class, 'index']);
        Route::post('/tableMain', [AtemMaintenaceController::class, 'tableMain']);
        Route::post('/tableDetail', [AtemMaintenaceController::class, 'tableDetail']);
        Route::post('/tableDetailMaintenanceee', [AtemMaintenaceController::class, 'tableDetailMaintenance']);
        Route::post('/tableListMaintenance', [AtemMaintenaceController::class, 'tableListMaintenance']);
        //tabel list sudah maintenace
        Route::post('/tableList', [AtemMaintenaceController::class, 'tableList']);
        Route::get('/formAdd', [AtemMaintenaceController::class, 'formAdd']);
        Route::get('/formEdit', [AtemMaintenaceController::class, 'formEdit']);
        Route::get('/formList', [AtemMaintenaceController::class, 'formList']);
        Route::get('/formListMaintenance', [AtemMaintenaceController::class, 'formListMaintenance']);
        Route::get('/formDetail', [AtemMaintenaceController::class, 'formDetail']);

        Route::middleware('can:Update')->post('/validasiData', [AtemMaintenaceController::class, 'validasiData']);
        Route::middleware('can:Insert')->post('/insertData', [AtemMaintenaceController::class, 'insertData']);
        Route::middleware('can:Insert')->post('/submitSubMenu', [AtemMaintenaceController::class, 'submitSubMenu']);    
        Route::middleware('can:Update')->post('/updateData', [AtemMaintenaceController::class, 'updateData']);
        Route::middleware('can:Update')->post('/clear', [AtemMaintenaceController::class, 'clear']);  
        Route::middleware('can:Delete')->post('/deleteData', [AtemMaintenaceController::class, 'deleteData']);
        Route::middleware('can:Delete')->post('/deleteSubMenu', [AtemMaintenaceController::class, 'deleteSubMenu']);
    });

    Route::group([
        'prefix' => 'sarpras-trouble',
    ], function () {
        Route::get('/', [SarprasTroubleController::class, 'index']);
        Route::post('/tableMain', [SarprasTroubleController::class, 'tableMain']);
        Route::post('/tableDetail', [SarprasTroubleController::class, 'tableDetail']);
        Route::get('/formAdd', [SarprasTroubleController::class, 'formAdd']);
        Route::get('/formEdit', [SarprasTroubleController::class, 'formEdit']);
        Route::get('/formTrouble', [SarprasTroubleController::class, 'formTrouble']);
       
        Route::middleware('can:Update')->post('/approvedata', [SarprasTroubleController::class, 'approvedata']);
        Route::middleware('can:Update')->post('/approvedata1', [SarprasTroubleController::class, 'approvedata1']);
        Route::middleware('can:Update')->post('/approvedata2', [SarprasTroubleController::class, 'approvedata2']);
        Route::middleware('can:Update')->post('/approvedataInternet', [SarprasTroubleController::class, 'approvedataInternet']);
        Route::middleware('can:Update')->post('/batalApprove', [SarprasTroubleController::class, 'batalApprove']);

        Route::middleware('can:Insert')->post('/insertData', [SarprasTroubleController::class, 'insertData']);
        Route::middleware('can:Insert')->post('/insertBaru', [SarprasTroubleController::class, 'insertBaru']);
        Route::middleware('can:Insert')->post('/submitSubMenu', [SarprasTroubleController::class, 'submitSubMenu']);    
        Route::middleware('can:Update')->post('/updateData', [SarprasTroubleController::class, 'updateData']);  
        Route::middleware('can:Delete')->post('/deleteData', [SarprasTroubleController::class, 'deleteData']);
        Route::middleware('can:Delete')->post('/deleteSubMenu', [SarprasTroubleController::class, 'deleteSubMenu']);
    });
    Route::group([
        'prefix' => 'sarpras-trouble-medis',
    ], function () {
        Route::get('/', [SarprasTroubleMedisController::class, 'index']);
        Route::post('/tableMain', [SarprasTroubleMedisController::class, 'tableMain']);
        Route::post('/tableDetail', [SarprasTroubleMedisController::class, 'tableDetail']);
        Route::get('/formAdd', [SarprasTroubleMedisController::class, 'formAdd']);
        Route::get('/formEdit', [SarprasTroubleMedisController::class, 'formEdit']);
        Route::get('/formTrouble', [SarprasTroubleMedisController::class, 'formTrouble']);
       
        Route::middleware('can:Update')->post('/approvedata', [SarprasTroubleMedisController::class, 'approvedata']);
        Route::middleware('can:Update')->post('/approvedata1', [SarprasTroubleMedisController::class, 'approvedata1']);
        Route::middleware('can:Update')->post('/approvedata2', [SarprasTroubleMedisController::class, 'approvedata2']);
        Route::middleware('can:Update')->post('/approvedataInternet', [SarprasTroubleMedisController::class, 'approvedataInternet']);
        Route::middleware('can:Update')->post('/batalApprove', [SarprasTroubleMedisController::class, 'batalApprove']);

        Route::middleware('can:Insert')->post('/insertData', [SarprasTroubleMedisController::class, 'insertData']);
        Route::middleware('can:Insert')->post('/insertBaru', [SarprasTroubleMedisController::class, 'insertBaru']);
        Route::middleware('can:Insert')->post('/submitSubMenu', [SarprasTroubleMedisController::class, 'submitSubMenu']);    
        Route::middleware('can:Update')->post('/updateData', [SarprasTroubleMedisController::class, 'updateData']);  
        Route::middleware('can:Delete')->post('/deleteData', [SarprasTroubleMedisController::class, 'deleteData']);
        Route::middleware('can:Delete')->post('/deleteSubMenu', [SarprasTroubleMedisController::class, 'deleteSubMenu']);
    });


    Route::group([
        'prefix' => 'RptSarpras',
    ], function () {
        Route::get('/', [RptSarprasController::class, 'index']);
        Route::get('/maintenance', [RptSarprasController::class, 'maintenance']);
        Route::get('/maintenanceAtem', [RptSarprasController::class, 'maintenanceAtem']);
        Route::get('/troubleData', [RptSarprasController::class, 'troubleData']);
        Route::get('/troubleDataMedis', [RptSarprasController::class, 'troubleDataMedis']);
        Route::get('/previewDataTrouble', [RptSarprasController::class, 'previewDataTrouble']);
        Route::get('/printDataTrouble', [RptSarprasController::class, 'printDataTrouble']);
        Route::get('/printDataTroubleMedis', [RptSarprasController::class, 'printDataTroubleMedis']);
        Route::get('/previewDataMaintenance', [RptSarprasController::class, 'previewDataMaintenance']);
        Route::get('/printDataMaintenance', [RptSarprasController::class, 'printDataMaintenance']);
        Route::get('/previewDataMaintenanceAtem', [RptSarprasController::class, 'previewDataMaintenanceAtem']);
        Route::get('/printDataMaintenanceAtem', [RptSarprasController::class, 'printDataMaintenanceAtem']);
    });


    Route::group([
        'prefix' => 'mutu_master',
    ], function () {

        Route::get('/', [MutuMasterController::class, 'index'])->name('mutuJenis.index');
        Route::post('/tableMain', [MutuMasterController::class, 'tableMain']);
        Route::post('/tableMainTipe', [MutuMasterController::class, 'tableMainTipe']);
        Route::post('/tableMainUnit', [MutuMasterController::class, 'tableMainUnit']);
        Route::get('/formAdd', [MutuMasterController::class, 'formAdd']);
        Route::get('/formAddTipe', [MutuMasterController::class, 'formAddTipe']);
        Route::get('/formAddUnit', [MutuMasterController::class, 'formAddUnit']);
        Route::get('/formEdit', [MutuMasterController::class, 'formEdit']);
        Route::get('/formEditTipe', [MutuMasterController::class, 'formEditTipe']);
        Route::get('/formEditUnit', [MutuMasterController::class, 'formEditUnit']);

        Route::middleware('can:Insert')->post('/insertData', [MutuMasterController::class, 'insertData']);
        Route::middleware('can:Insert')->post('/insertDataTipe', [MutuMasterController::class, 'insertDataTipe']);
        Route::middleware('can:Update')->post('/updateData', [MutuMasterController::class, 'updateData']);
        Route::middleware('can:Update')->post('/updateDataTipe', [MutuMasterController::class, 'updateDataTipe']);
        Route::middleware('can:Update')->post('/aktifkanData', [MutuMasterController::class, 'aktifkanData']);
        Route::middleware('can:Update')->post('/nonaktifData', [MutuMasterController::class, 'nonaktifData']);
        Route::middleware('can:Update')->post('/aktifkanDataTipe', [MutuMasterController::class, 'aktifkanDataTipe']);
        Route::middleware('can:Update')->post('/nonaktifDataTipe', [MutuMasterController::class, 'nonaktifDataTipe']);
        Route::middleware('can:Insert')->post('/insertDataUnit', [MutuMasterController::class, 'insertDataUnit']);
        Route::middleware('can:Update')->post('/updateDataUnit', [MutuMasterController::class, 'updateDataUnit']);
        Route::middleware('can:Delete')->post('/deleteDataUnit', [MutuMasterController::class, 'deleteDataUnit']);
    });

    Route::group([
        'prefix' => 'indikator',
    ], function () {

        Route::get('/', [MutuIndikatorController::class, 'index'])->name('mutuJenis.index');
        Route::get('/mutuUnit/{id}', [MutuIndikatorController::class, 'mutuUnit']);
        Route::post('/tableMain', [MutuIndikatorController::class, 'tableMain']);
        Route::post('/tableBatalKirim', [MutuIndikatorController::class, 'tableBatalKirim']);
        Route::get('/formAdd', [MutuIndikatorController::class, 'formAdd']);
        Route::get('/formEdit', [MutuIndikatorController::class, 'formEdit']);
        Route::get('/formIndikator', [MutuIndikatorController::class, 'formIndikator']);
        Route::get('/formKirimIndikator', [MutuIndikatorController::class, 'formKirimIndikator']);
        Route::get('/formLaporan', [MutuIndikatorController::class, 'formLaporan']); 
        Route::get('/formValidasiMutu', [MutuIndikatorController::class, 'formValidasiMutu']);
        Route::get('/formIndikatorvalidasi', [MutuIndikatorController::class, 'formIndikatorvalidasi']);
        Route::get('/formDokumenPendukung', [MutuIndikatorController::class, 'formDokumenPendukung']);
        Route::get('/formDokPendukung', [MutuIndikatorController::class, 'formDokPendukung']);
        Route::get('/formBatalKirim', [MutuIndikatorController::class, 'formBatalKirim']);
        

        Route::get('/printData', [MutuIndikatorController::class, 'printData']);
        Route::get('/printDataValidasi', [MutuIndikatorController::class, 'printDataValidasi']);
        

        Route::post('/tableDetail', [MutuIndikatorController::class, 'tableDetail']);

        Route::get('/barIndikator', [MutuIndikatorController::class, 'barIndikator']);
        Route::get('/barIndikatorBulanan', [MutuIndikatorController::class, 'barIndikatorBulanan']);
        Route::get('/barIndikatorMingguan', [MutuIndikatorController::class, 'barIndikatorMingguan']);

        Route::middleware('can:Insert')->post('/insertData', [MutuIndikatorController::class, 'insertData']);
        Route::middleware('can:Insert')->post('/insertIndikator', [MutuIndikatorController::class, 'insertIndikator']);
        Route::middleware('can:Insert')->post('/KirimIndikator', [MutuIndikatorController::class, 'KirimIndikator']);
        Route::middleware('can:Insert')->post('/SimpanIndikator', [MutuIndikatorController::class, 'SimpanIndikator']);
        Route::middleware('can:Insert')->post('/insertDokumenPendukung', [MutuIndikatorController::class, 'insertDokumenPendukung']);
        Route::middleware('can:Insert')->post('/insertDataValidasi', [MutuIndikatorController::class, 'insertDataValidasi']);
            
        Route::middleware('can:Update')->post('/insertValidasi', [MutuIndikatorController::class, 'insertValidasi']);
        Route::middleware('can:Update')->post('/updateData', [MutuIndikatorController::class, 'updateData']);
        Route::middleware('can:Update')->post('/batalKirimKaru', [MutuIndikatorController::class, 'batalKirimKaru']);
        Route::middleware('can:Update')->post('/insertIndikatorvalidasi', [MutuIndikatorController::class, 'insertIndikatorvalidasi']);
        Route::middleware('can:Update')->post('/editKirimKaru', [MutuIndikatorController::class, 'editKirimKaru']);
        Route::middleware('can:Update')->post('/batalKirimPdca', [MutuIndikatorController::class, 'batalKirimPdca']);

        Route::middleware('can:Delete')->post('/deleteData', [MutuIndikatorController::class, 'deleteData']);
        Route::middleware('can:Delete')->post('/deleteDetail', [MutuIndikatorController::class, 'deleteDetail']);
    });

    Route::group([
        'prefix' => 'ppi_master',
    ], function () {

        Route::get('/', [PpiMasterController::class, 'index'])->name('linenJenis.index');
        Route::get('/formAdd', [PpiMasterController::class, 'formAdd']);
        Route::get('/formAddTindakan', [PpiMasterController::class, 'formAddTindakan']);
        Route::get('/formEdit', [PpiMasterController::class, 'formEdit']);
        Route::get('/formEditTindakan', [PpiMasterController::class, 'formEditTindakan']);
        Route::get('/formSubMenu', [PpiMasterController::class, 'formSubMenu']);
        Route::get('/formSubTindakan', [PpiMasterController::class, 'formSubTindakan']);
       
        
        Route::post('/tableDetail', [PpiMasterController::class, 'tableDetail']);
        Route::post('/tableDetailTindakan', [PpiMasterController::class, 'tableDetailTindakan']);
        Route::post('/tableMain', [PpiMasterController::class, 'tableMain']);
        Route::post('/tableMainTindakan', [PpiMasterController::class, 'tableMainTindakan']);

        Route::middleware('can:Insert')->post('/insertData', [PpiMasterController::class, 'insertData']);
        Route::middleware('can:Insert')->post('/submitSubMenu', [PpiMasterController::class, 'submitSubMenu']);
        
        Route::middleware('can:Insert')->post('/insertDataTindakan', [PpiMasterController::class, 'insertDataTindakan']);
        Route::middleware('can:Update')->post('/updateData', [PpiMasterController::class, 'updateData']);
        Route::middleware('can:Update')->post('/updateDataTindakan', [PpiMasterController::class, 'updateDataTindakan']);
        Route::middleware('can:Update')->post('/updateDataFormula', [PpiMasterController::class, 'updateDataFormula']);
        Route::middleware('can:Insert')->post('/submitSubTindakan', [PpiMasterController::class, 'submitSubTindakan']); 
        Route::middleware('can:Update')->post('/aktifkanData', [PpiMasterController::class, 'aktifkanData']);
        Route::middleware('can:Update')->post('/nonaktifData', [PpiMasterController::class, 'nonaktifData']);
        Route::middleware('can:Update')->post('/aktifkanDataTindakan', [PpiMasterController::class, 'aktifkanDataTindakan']);
        Route::middleware('can:Update')->post('/nonaktifDataTindakan', [PpiMasterController::class, 'nonaktifDataTindakan']);
        Route::middleware('can:Delete')->post('/deleteSubMenu', [PpiMasterController::class, 'deleteSubMenu']);
        Route::middleware('can:Delete')->post('/deleteSubTindakan', [PpiMasterController::class, 'deleteSubTindakan']);
    });

    Route::group([
        'prefix' => 'ppi',
    ], function () {

        Route::get('/', [PpiController::class, 'index'])->name('linenJenis.index');
        Route::get('/barPpiCuci', [PpiController::class, 'barPpiCuci']);
        Route::get('/barPpiApd', [PpiController::class, 'barPpiApd']);
        Route::get('/barPpiTangan', [PpiController::class, 'barPpiTangan']);
        Route::get('/barPpiCuciTangan', [PpiController::class, 'barPpiCuciTangan']);
            Route::get('/barPpiSejam', [PpiController::class, 'barPpiSejam']);
        Route::get('/formAdd', [PpiController::class, 'formAdd']);
        Route::get('/formApd', [PpiController::class, 'formApd']);
        Route::get('/formExIdo', [PpiController::class, 'formExIdo']);
            Route::get('/formAddSejam', [PpiController::class, 'formAddSejam']);
            Route::get('/formIdo', [PpiController::class, 'formIdo']); 
        Route::post('/tableMain', [PpiController::class, 'tableMain']);
        Route::post('/tableDetail', [PpiController::class, 'tableDetail']);
        Route::post('/tableDetailKontrol', [PpiController::class, 'tableDetailKontrol']);
        Route::post('/tableNilai', [PpiController::class, 'tableNilai']);
            Route::post('/tableSejam', [PpiController::class, 'tableSejam']);
            Route::post('/tableExIdo', [PpiController::class, 'tableExIdo']);
            Route::post('/tableIdo', [PpiController::class, 'tableIdo']);

        Route::get('/formGambarIdo', [PpiController::class, 'formGambarIdo']);
        
        Route::middleware('can:Insert')->post('/insertData', [PpiController::class, 'insertData']);
        Route::middleware('can:Insert')->post('/export', [PpiController::class, 'export']);
        Route::middleware('can:Insert')->post('/insertExOk', [PpiController::class, 'insertExOk']);
        Route::middleware('can:Insert')->post('/insertExVk', [PpiController::class, 'insertExVk']);
        Route::middleware('can:Insert')->post('/insertExRj', [PpiController::class, 'insertExRj']);
        Route::middleware('can:Insert')->post('/insertTindakanUnit', [PpiController::class, 'insertTindakanUnit']);
        Route::middleware('can:Insert')->post('/insertDataSejam', [PpiController::class, 'insertDataSejam']);
        Route::middleware('can:Insert')->post('/insertIdo', [PpiController::class, 'insertIdo']);
        Route::middleware('can:Update')->post('/updateIdoStatus', [PpiController::class, 'updateIdoStatus']);
        Route::middleware('can:Update')->post('/updateAntibiotik', [PpiController::class, 'updateAntibiotik']);
        Route::middleware('can:Update')->post('/updateKlasifikasiLuka', [PpiController::class, 'updateKlasifikasiLuka']);
        Route::middleware('can:Update')->post('/deleteDetail', [PpiController::class, 'deleteDetail']);
        Route::middleware('can:Delete')->post('/deleteData', [PpiController::class, 'deleteData']);
        
        
        
    });

    Route::group([
        'prefix' => 'pesanmakanan',
    ], function () {
        Route::get('/', [PesanMakananController::class, 'index']);
        Route::post('/tableMain', [PesanMakananController::class, 'tableMain']);
        Route::get('/formAdd', [PesanMakananController::class, 'formAdd']);
        Route::get('/printData', [PesanMakananController::class, 'printData']);
        Route::post('/getList', [PesanMakananController::class, 'getList']);
        Route::post('/doneList', [PesanMakananController::class, 'doneList']);
        Route::middleware('can:Insert')->post('/insertData', [PesanMakananController::class, 'insertData']);   
        Route::middleware('can:Update')->post('/updateData', [PesanMakananController::class, 'updateData']);  
        Route::middleware('can:Delete')->post('/deleteData', [PesanMakananController::class, 'deleteData']);
    });


    Route::group([
        'prefix' => 'rptppi',
    ], function () {
        Route::get('/', [RptPpiController::class, 'index']);
        Route::get('/previewDataApd', [RptPpiController::class, 'previewDataApd']);
        Route::get('/printDataApd', [RptPpiController::class, 'printDataApd']);

        Route::get('/previewDataCuci', [RptPpiController::class, 'previewDataCuci']);
        Route::get('/printDataCuci', [RptPpiController::class, 'printDataCuci']);

        Route::get('/previewDataBenjam', [RptPpiController::class, 'previewDataBenjam']);
        Route::get('/printDataBenjam', [RptPpiController::class, 'printDataBenjam']);
        
        Route::get('/previewDataIdo', [RptPpiController::class, 'previewDataIdo']);
        Route::get('/printDataIdo', [RptPpiController::class, 'printDataIdo']);

        Route::get('/previewDataCucilengkap', [RptPpiController::class, 'previewDataCucilengkap']);
        Route::get('/printCuciLengkap', [RptPpiController::class, 'printCuciLengkap']);
    });

    Route::group([
        'prefix' => 'inputmenujual',
    ], function () {
        Route::get('/', [MenuJualController::class, 'index']);
        Route::post('/tableMain', [MenuJualController::class, 'tableMain']);
        Route::get('/formAdd', [MenuJualController::class, 'formAdd']);
        Route::get('/formEdit', [MenuJualController::class, 'formEdit']);
        Route::middleware('can:Insert')->post('/insertData', [MenuJualController::class, 'insertData']);   
        Route::middleware('can:Update')->post('/updateData', [MenuJualController::class, 'updateData']);  
        Route::middleware('can:Delete')->post('/deleteData', [MenuJualController::class, 'deleteData']);
    });

    Route::group([
        'prefix' => 'rptMutu',
    ], function () {
        Route::get('/', [RptMutuController::class, 'index']);
        Route::post('/tableMain', [RptMutuController::class, 'tableMain']);

        Route::get('/previewData', [RptMutuController::class, 'previewData']);
        Route::get('/printData', [RptMutuController::class, 'printData']);

        Route::get('/previewDataUnit', [RptMutuController::class, 'previewDataUnit']);
        Route::get('/printDataUnit', [RptMutuController::class, 'printDataUnit']);
        Route::get('/formEdit', [RptMutuController::class, 'formEdit']);

        Route::get('/previewDataRekap', [RptMutuController::class, 'previewDataRekap']);
        Route::get('/printDataRekap', [RptMutuController::class, 'printDataRekap']);
        

        Route::get('/previewDataJenis', [RptMutuController::class, 'previewDataJenis']);
        Route::get('/printDataJenis', [RptMutuController::class, 'printDataJenis']);

        Route::get('/barIndikator', [RptMutuController::class, 'barIndikator']);
        
    });

    Route::group([
        'prefix' => 'bhphabis',
    ], function () {
        Route::get('/', [LogistikPakaiController::class, 'index']);
        Route::post('/tableMain', [LogistikPakaiController::class, 'tableMain']);
        Route::get('/formAdd', [LogistikPakaiController::class, 'formAdd']);
        Route::get('/formEdit', [LogistikPakaiController::class, 'formEdit']);

        Route::middleware('can:Insert')->post('/insertQty', [LogistikPakaiController::class, 'insertQty']);   
        Route::middleware('can:Update')->post('/updateData', [LogistikPakaiController::class, 'updateData']);
        Route::middleware('can:Update')->post('/approvalData', [LogistikPakaiController::class, 'approvalData']);  
        Route::middleware('can:Delete')->post('/deleteData', [LogistikPakaiController::class, 'deleteData']);
    });


    Route::group([
        'prefix' => 'RptPasien',
    ], function () {
        Route::get('/', [RptPasienController::class, 'index']);

        Route::get('/previewDataKeKsh', [RptPasienController::class, 'previewDataKeKsh']);
        Route::get('/printDataKeKsh', [RptPasienController::class, 'printDataKeKsh']);

        Route::get('/previewDataDariKsh', [RptPasienController::class, 'previewDataDariKsh']);
        Route::get('/printDataDariKsh', [RptPasienController::class, 'printDataDariKsh']);

        Route::get('/previewDataTindakan', [RptPasienController::class, 'previewDataTindakan']);
        Route::get('/printDataTindakan', [RptPasienController::class, 'printDataTindakan']);
        

        Route::get('/previewDataPasienRj', [RptPasienController::class, 'previewDataPasienRj']); 
        Route::get('/printDataPasienRj', [RptPasienController::class, 'printDataPasienRj']);

        Route::get('/previewDataRujukRi', [RptPasienController::class, 'previewDataRujukRi']);
        Route::get('/printDataRujukRi', [RptPasienController::class, 'printDataRujukRi']);

        Route::get('/previewDataFktp', [RptPasienController::class, 'previewDataFktp']);
        Route::get('/printDataFktp', [RptPasienController::class, 'printDataFktp']);

        Route::get('/previewDataBaru', [RptPasienController::class, 'previewDataBaru']);
        Route::get('/printDataBaru', [RptPasienController::class, 'printDataBaru']);

        Route::get('/previewDataWaktu', [RptPasienController::class, 'previewDataWaktu']);
        Route::get('/printDataWaktu', [RptPasienController::class, 'printDataWaktu']);

        Route::get('/previewDataSummary', [RptPasienController::class, 'previewDataSummary']);
        Route::get('/printDataSummary', [RptPasienController::class, 'printDataSummary']);

        Route::get('/previewDataKia', [RptPasienController::class, 'previewDataKia']);
        Route::get('/printDataKia', [RptPasienController::class, 'printDataKia']);

        Route::get('/previewDataBor', [RptPasienController::class, 'previewDataBor']);
        Route::get('/printDataBor', [RptPasienController::class, 'printDataBor']);

    });

    Route::group([
        'prefix' => 'inputicd',
    ], function () {
        Route::get('/', [InputICDController::class, 'index']);
        Route::post('/tableICD9', [InputICDController::class, 'tableICD9']);
        Route::post('/tableICD10', [InputICDController::class, 'tableICD10']);
        Route::get('/formAdd', [InputICDController::class, 'formAdd']);
        Route::get('/formEdit', [InputICDController::class, 'formEdit']);
        Route::middleware('can:Insert')->post('/insertData', [InputICDController::class, 'insertData']);
        Route::middleware('can:Update')->post('/updateData', [InputICDController::class, 'updateData']);
        Route::middleware('can:Delete')->post('/deleteData', [InputICDController::class, 'deleteData']);
    });
    
    Route::group([
        'prefix' => 'rptlab',
    ], function () {
        Route::get('/', [RptLaboratoriumController::class, 'index']);
        Route::get('/formCetakGDT', [RptLaboratoriumController::class, 'formCetakGDT']);
        Route::post('/tableListPasien', [RptLaboratoriumController::class, 'tableListPasien']);
        Route::get('/previewData', [RptLaboratoriumController::class, 'previewData']);
        Route::get('/printData', [RptLaboratoriumController::class, 'printData']);
        Route::get('/cetakDataGDT', [RptLaboratoriumController::class, 'cetakDataGDT']);
        Route::get('/previewDataWaktuTunggu', [RptLaboratoriumController::class, 'previewDataWaktuTunggu']);

    });

    Route::group([
        'prefix' => 'rptrad',
    ], function () {
        Route::get('/', [RptRadController::class, 'index']);

        Route::get('/previewData', [RptRadController::class, 'previewData']);
        Route::get('/previewDataTotalPas', [RptRadController::class, 'previewDataTotalPas']);
        Route::get('/previewDataPendapatanRad', [RptRadController::class, 'previewDataPendapatanRad']);
        Route::get('/printData', [RptRadController::class, 'printData']);
        Route::get('/printDataTotalPas', [RptRadController::class, 'printDataTotalPas']);
        
    });


    

});

Route::prefix('absensi-rapat')->group(function () {
    Route::get('/getUnit', function (Request $request) {
        $d_arr = [];
        $incomplete_results = false;

        $validator = Illuminate\Support\Facades\Validator::make($request->all(), [
            'q' => 'string|max:100',
            'limit' => 'required|integer',
            'page' => 'required|integer',
            'id_booking' => 'required|string|max:50',
        ]);
        
        if ($validator->fails()) {
            $errors = json_decode($validator->errors(), true);

            return response()->json([
                'metadata' => array(
                    'message' => errorValidasi($validator->errors()),
                    'code' => 202,
                ),
                'response' => $errors
            ], 202);
        }

        $q = $request->q ?? '';
        $limit = $request->limit ?? 5;
        $page = $request->page ?? 1;
        $id_booking = $request->id_booking;

        $offset = ($page - 1) * $limit;

        $row_data = Illuminate\Support\Facades\DB::table('barang_unit')
        ->select(['barang_unit.id', 'barang_unit.nama'])
        ->join('absensi_detail', 'absensi_detail.id_unit', '=', 'barang_unit.id')
        ->where('absensi_detail.id_booking', '=', $id_booking)
        ->groupBy(['barang_unit.id', 'barang_unit.nama']);

        $row_data->where(function ($query) use ($q) {
            if (!empty($q)) {
                $query->whereRaw("lower(barang_unit.id) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(barang_unit.nama) like '%" . strtolower($q) . "%'");
            }
        });

        $total_count = $row_data->count();

        $row_data->orderBy('id', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        
        if (count($items) > 0) {
            foreach ($items as $value) {
                $d_arr[] = array(
                    'id' => $value->id,
                    'text' => $value->nama,
                    'name' => $value->nama,
                );
            }
            $incomplete_results = count($items) < $total_count;
        }

        $data = [
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        ];

        return json_encode($data);
    });

    Route::get('/getPeserta', function (Request $request) {
        $d_arr = [];
        $incomplete_results = false;

        $validator = Illuminate\Support\Facades\Validator::make($request->all(), [
            'q' => 'string|max:100',
            'limit' => 'required|integer',
            'page' => 'required|integer',
            'tipe_peserta' => 'required|integer',
            'id_unit' => 'integer',
            'id_booking' => 'required|string|max:50',
        ]);
        
        if ($validator->fails()) {
            $errors = json_decode($validator->errors(), true);
            
            return response()->json([
                'metadata' => array(
                    'message' => errorValidasi($validator->errors()),
                    'code' => 202,
                ),
                'response' => $errors,
            ], 202);
        }

        $q = $request->q ?? '';
        $limit = $request->limit ?? 5;
        $page = $request->page ?? 1;
        $tipe_peserta = $request->tipe_peserta ?? 0;
        $id_unit = $request->id_unit ?? 0;
        $id_booking = $request->id_booking;

        $offset = ($page - 1) * $limit;

        $row_data = null;
        if ($tipe_peserta == 1) {
            $row_data = Illuminate\Support\Facades\DB::table('absensi_detail')->select([
                'absensi_detail.id', 'absensi_detail.id_user', 'absensi_detail.nama', 'absensi_detail.id_unit', 'absensi_detail.unit_name'
            ])
            ->join('users', 'users.id', '=', 'absensi_detail.id_user')
            ->join('pegawai', 'pegawai.id', '=', 'users.pegawai_id')
            ->where('id_booking', $id_booking)
            ->where('pegawai.tipepegawai', 'Struktural')
            ->whereNull('absen_masuk');
        } else if ($tipe_peserta == 2) {
            $row_data = Illuminate\Support\Facades\DB::table('absensi_detail')->select([
                'absensi_detail.id', 'absensi_detail.id_user', 'absensi_detail.nama', 'absensi_detail.id_unit', 'absensi_detail.unit_name'
            ])
            ->where('id_booking', $id_booking)
            ->where('id_unit', $id_unit)
            ->whereNull('absen_masuk');
        }

        $row_data->where(function ($query) use ($q) {
            if (!empty($q)) {
                $query
                ->WhereRaw("lower(absensi_detail.nama) like '%" . strtolower($q) . "%'")
                ->orWhereRaw("lower(absensi_detail.unit_name) like '%" . strtolower($q) . "%'");
            }
        });

        $total_count = $row_data->count();

        $row_data->orderBy('id', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        
        if (count($items) > 0) {
            foreach ($items as $value) {
                $d_arr[] = array(
                    'id' => $value->id_user,
                    // 'text' => $value->nama,
                    'text' => $value->id_unit ? $value->unit_name . ' - ' . $value->nama : $value->nama,
                    'name' => $value->nama,
                );
            }
            $incomplete_results = count($items) < $total_count;
        }

        $data = [
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        ];

        return json_encode($data);
    });

    Route::get('/{id_booking?}', function ($id_booking = null) {
        if (!preg_match('/^[a-f0-9]{32}$/i', $id_booking)) {
            return redirect('login');
        }

        $data_rapat = App\Models\Rapat::select([
            'id', 'id_booking', 'id_ruangan', 'jenis_rapat', 'tgl', 'jam_mulai', 'jam_selesai', 'pic', 'pembicara', 'tema'
        ])->whereRaw("CONVERT(VARCHAR(32), HashBytes('MD5', id_booking), 2) = '$id_booking'")->first();
        
        return view('rapat.booking.absen_tanpa_login', [
            'url' => url('/absensi-rapat/updateAbsen'),
            'rapat' => $data_rapat,
        ]);
    });

    Route::post('/updateAbsen', function (Request $request) {
        if (!$request->ajax()) {
            return redirect('');
        }

        $code = 202;
        
        $validator = Illuminate\Support\Facades\Validator::make($request->all(), [
            'id_booking' => 'required|string|max:50',
            'peserta_rapat' => [Illuminate\Validation\Rule::when($request->peserta_luar == 0, ['required', 'integer'])],
            'peserta_luar' => [Illuminate\Validation\Rule::when($request->peserta_luar == 1, ['required', 'string'])],
            'signature' => [
                'required',
                function ($attribute, $value, $fail) {
                    // Cek apakah string diawali dengan format data image
                    if (!str_starts_with($value, 'data:image/png;base64,') && 
                        !str_starts_with($value, 'data:image/jpeg;base64,')) {
                        $fail('Format tanda tangan tidak valid.');
                    }
                    // Cek ukuran (Opsional: Misal maksimal 2MB dalam bentuk string)
                    if (strlen($value) > 2000000) {
                        $fail('Ukuran tanda tangan terlalu besar.');
                    }
                },
            ]
        ]);

        if ($validator->fails()) {
            $errors = json_decode($validator->errors(), true);
            $code = 202;
            return response()->json([
                'metadata' => array(
                    'message' => errorValidasi($validator->errors()),
                    'code' => $code,
                ),
                'response' => $errors,
            ], $code);
        }
        
        try {
            Illuminate\Support\Facades\DB::beginTransaction();
            // Cek Rapat
            $rapat = App\Models\Rapat::select([
                'id', 'id_booking', 'id_ruangan', 'jenis_rapat', 'tgl', 'jam_mulai', 'jam_selesai', 'pic', 'pembicara', 'tema'
            ])->where('id_booking', $request->id_booking)->first();

            $jamMulai = $rapat->jam_mulai;
            $jamMasuk = Illuminate\Support\Facades\DB::raw("convert(nvarchar, getdate(), 108)");

            if ($jamMasuk > $jamMulai) {
                $telat = 1;
            } else {
                $telat = 0;
            }

            $signature = str_replace(' ', '+', $request->signature);
            
            if ($request->isOutsideParticipant == 0) {
                // Cek Daftar Peserta Rapat
                $peserta = App\Models\RapatPeserta::select([
                    'id', 'id_user', 'id_group', 'group_nama', 'nama'
                ])->where('id_booking', $request->id_booking)->where('id_user', $request->peserta_rapat)->first();
                
                if(!$peserta){
                    throw new Exception("ID Peserta Tidak Ditemukan!");
                }

                App\Models\RapatPeserta::where('id_booking', $rapat->id_booking)
                ->where('id_user', $peserta->id_user)
                ->update([
                    'absen_masuk'   => Illuminate\Support\Facades\DB::raw("convert(nvarchar, getdate(), 108)"),
                    'telat'         => $telat,
                    'signature'     => $signature,
                ]);
            } else if ($request->isOutsideParticipant == 1) {
                $id_user = App\CustomClass\CodeGenerator::generatePesertaLuar();
                
                $peserta = App\Models\RapatPeserta::create([
                    'id_booking'    => $request->id_booking,
                    'id_user'       => $id_user,
                    'nama'          => $request->peserta_luar,
                    'id_group'      => 15,
                    'group_nama'    => 'LUAR',
                    'absen_masuk'   => Illuminate\Support\Facades\DB::raw("convert(nvarchar, getdate(), 108)"),
                    'telat'         => $telat,
                    'signature'     => $signature,
                    'created_by'    => $id_user,
                ]);
            }

            Illuminate\Support\Facades\DB::commit();
            $message = "Data berhasil disimpan";
        } catch (Exception $e) {
            Illuminate\Support\Facades\DB::rollBack();
            $message = errorMessage($e->getMessage());
            $code = 202;
        }

        return response()->json([
            'metadata' => array(
                'message' => $message,
                'code' => $code,
            ),
            'response' => $peserta,
        ], $code);
    });
});



Route::prefix('rpteklaim')->controller(RptEklaimeController::class)->group(function () {
    Route::get('/', 'index');        // Jadi: /rpteklaim
    Route::get('/data', 'getData');  // Jadi: /rpteklaim/data
    Route::post('/sync', 'syncData'); // Jadi: /rpteklaim/sync
    Route::get('/get-missing', 'getMissingSep'); // Jadi: /rpteklaim/get-missing
    Route::post('/check-single-sep', 'checkSingleSep');
});


// Route untuk modul Billing Customer
    Route::group([
        'prefix' => 'billing-customer',
    ], function () {
        Route::get('/',                [BillingCustomerController::class, 'index']);
        Route::post('/tableMain',      [BillingCustomerController::class, 'tableMain']);
        Route::get('/formAdd',         [BillingCustomerController::class, 'formAdd']);
        Route::get('/formEdit',        [BillingCustomerController::class, 'formEdit']);
        //Route::middleware('can:Insert')->post('/insertData', [BillingCustomerController::class, 'insertData']);
        //Route::middleware('can:Update')->post('/updateData', [BillingCustomerController::class, 'updateData']);
        //Route::middleware('can:Delete')->post('/deleteData', [BillingCustomerController::class, 'deleteData']);

        // Sesudah (sementara, untuk testing)
        Route::post('/insertData', [BillingCustomerController::class, 'insertData']);
        Route::post('/updateData', [BillingCustomerController::class, 'updateData']);
        Route::post('/deleteData', [BillingCustomerController::class, 'deleteData']);
    });


   

    Route::prefix('billing-rawat-jalan')->group(function () {
        Route::get('/',                    [BillingRawatJalanController::class, 'index']);
        Route::post('/tableMain',          [BillingRawatJalanController::class, 'tableMain']);
    
        // Ubah Customer
        Route::get('/formUbahCustomer',    [BillingRawatJalanController::class, 'formUbahCustomer']);
        Route::post('/updateCustomer',     [BillingRawatJalanController::class, 'updateCustomer']);
    
        // Ubah Tanggal
        Route::get('/formUbahTanggal',     [BillingRawatJalanController::class, 'formUbahTanggal']);
        Route::post('/updateTanggal',      [BillingRawatJalanController::class, 'updateTanggal']);
    
        // Hapus Transaksi (NEW)
        Route::get('/formHapusTransaksi',  [BillingRawatJalanController::class, 'formHapusTransaksi']);
        Route::post('/deleteData',         [BillingRawatJalanController::class, 'deleteData']);
    });

    // Route Billing OK (Transfer BOK)
    Route::prefix('billing-ok')->group(function () {
        Route::get('/',                [BillingOkController::class, 'index']);
        Route::post('/tableMain',      [BillingOkController::class, 'tableMain']);
        Route::post('/batalTransfer',  [BillingOkController::class, 'batalTransfer']);
    });
 


    Route::group([
        'prefix' => 'billing-farmasi',
    ], function () {
        Route::get('/',                          [BillingFarmasiController::class, 'index']);
        Route::post('/tableMain',                [BillingFarmasiController::class, 'tableMain']);
        Route::get('/formUbahKelompokPasien',    [BillingFarmasiController::class, 'formUbahKelompokPasien']);
        Route::post('/updateKelompokPasien',     [BillingFarmasiController::class, 'updateKelompokPasien']);
    });
 
 


   
 
    
 