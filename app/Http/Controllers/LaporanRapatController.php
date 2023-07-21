<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Twilio\Rest\Client;
use App\Models\Rapat;
use App\Models\User;
use App\Models\Pegawai;
use App\Models\Ruangan;
use App\Models\RapatPeserta;
use App\Models\RapatJenis;
use App\Models\BookingRapat;
use Carbon\Carbon;
use App\Models\Groups;
use Exception;
use Yajra\DataTables\DataTables;
use Mpdf\Mpdf;

class LaporanRapatController extends Controller
{
    //
    protected $message = 'Data berhasil di proses';
    protected $code = 200;
    protected $res_code = 200;
    protected $response = array();

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
       

        return view('laporan.rapat.index');
    }

    public function absensi( $id_booking)
    {

        $data = Rapat::with(['rapatpeserta', 'booking'])
            ->where('id_booking', $id_booking)
            ->first();

        return view('rapat.booking.absen', [
            'url'           => url('/bookingrapat/updateabsen'),
            'absensi'       => $data,
            'id_booking'    =>$id_booking,
            'qr' => $this->generateQr($id_booking),
        ]);
    }

    public function formHasil(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = Rapat::where('id_booking', $request->id)->first();
        // dd($request->id);
        return view('rapat.booking.hasil_rapat', [
            'url'           => url('/bookingrapat/downloadRingkasanRapat'),
            'data'          => $data,
        ]);
    }



    public function tableMain(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user    = Auth::user();
        if(($user->group_id == 1 || $user->group_id == 9) ){
            $data = Rapat::select('*')
            ->with(['jenisrapat', 'ruangrapat', 'booking'])
            ->where('aktif',0)
            ->get();
        }
        else{
            $data = Rapat::select('*')
            ->with(['jenisrapat', 'ruangrapat', 'booking'])
            ->where('aktif',0)
            ->where('created_by',Auth::user()->name)
            ->get();
        }
       

        return DataTables::of($data)


          
            

            ->addColumn('btn', function ($data) {
                $btn = '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">';
               

                    $btn .= '<div class="btn-group btn-group-sm" role="group">';
                    $btn .= '<button type="button" class="btn btn-sm btn-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Absen</button>';
                    $btn .= '<div class="dropdown-menu">';
                    $btn .= '<a class="dropdown-item" href="' . url('bookingrapat/absensi/' . $data->id_booking) . '" target="_blank">Masuk</a>';
                    
                    $btn .= '</div>';

                    $btn .= '<button type="button" class="btn btn-sm btn-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-bs-target="#form-modal">Aksi</button>';
                    $btn .= '<div class="dropdown-menu">';
                    $btn .= '<a class="dropdown-item" data-bs-toggle="modal"  data-title="Peserta Rapat"  data-post-id="' . $data->id_booking . '" data-action-url="bookingrapat/formPeserta" data-bs-target="#form-modal">Peserta</a>';
                    $btn .= '<a class="dropdown-item" data-bs-toggle="modal"  data-title="Undangan Rapat"  data-post-id="' . $data->id_booking . '" data-action-url="bookingrapat/formUndangan" data-bs-target="#form-modal">Undangan</a>';
                    $btn .= '<a class="dropdown-item" href="' . url('bookingrapat/absensiPdf/' . $data->id_booking) . '">PDF Absen</a>';
                    $btn .= '<a class="dropdown-item" data-bs-toggle="modal"  data-title="Izin Peserta"  data-post-id="' . $data->id_booking . '" data-action-url="bookingrapat/formPermohonanIzin" data-bs-target="#form-modal">Lihat Permohonan Izin</a>';

                    if ($data->pembicara != null) {
                        //$btn .= '<a class="dropdown-item" href="' . url('bookingrapat/download/' . $data->id_booking) . '">Unduh Ringkasan Rapat</a>';
                        $btn .= '<a class="dropdown-item" data-bs-toggle="modal"  data-title="Hasil Rapat"  data-post-id="' . $data->id_booking . '" data-action-url="bookingrapat/formHasil" data-bs-target="#form-modal">Hasil Rapat</a>';
                    }
                    $btn .= '</div>';
                

                return $btn;
            })
            ->rawColumns([ 'btn'])
            ->make(true);
    }



    public function suket($id)
    {
        $data = RapatPeserta::find($id);

        if ($data) {
            $fileName = $data->suket;
            $filePath = 'storage/izin/' . $fileName;
            if (file_exists($filePath)) {
                return response()->download($filePath);
            }
        }

        abort(404);
    }

    public function downloadRingkasanRapat($id_booking)
    {
        $rapat = Rapat::where('id_booking', $id_booking)->first();

        if ($rapat) {
            $fileName = $rapat->ringkasan_rapat;
            $filePath = public_path('rapat/' . $fileName);

            if (file_exists($filePath)) {
                return response()->download($filePath);
            }
        }

        abort(404);
    }


    public function absensiPdf(Request $request)
    {
        $data = $this->getData($request);
        

        if (!$data) {
            return redirect('');
        }
        $title = 'Presensi';
        $mpdf = new Mpdf([
            'tempDir' =>  storage_path('framework'),
            'default_font' => 'Arial',
        ]);

        $header = headerPdf($title, 'My RS', 'Jl. puri anjasmoro', 'Semarang');
        $mpdf->setTitle($title);
        $mpdf->SetHTMLHeader($header);

        $mpdf->SetWatermarkImage(public_path('/storage/image/image-14.png'), 0.1);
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

        $mpdf->AddPage('L', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', '', $paper_type);
        $mpdf->WriteHTML(view('rapat.booking.data_absen_pdf', [
            'data' => $data,
     
        ]));

        $mpdf->Output();
    }



    private function getData($request){

            $absen_rapat = RapatPeserta::with(['group', 'user', 'rapat'])
                ->whereRaw("id_booking = '".$request->id_booking."'")
                ->get();
                return $absen_rapat;
        }
       
        
    
} 
