<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;
use App\Models\Orderpesanan;
use Exception;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class PesanMakananController extends Controller
{
     //
     protected $message = 'Data berhasil di proses';
     protected $code = 200;
     protected $response = array();
 
     public function __construct()
     {
         $this->middleware('auth');
     }
 
     public function index()
     {
         return view('order.pesanmakanan.index', []);
     }
 
     public function formAdd(Request $request)
     {
         if (!$request->ajax()) {
             return redirect('');
         }
         return view('order.pesanmakanan.form', [
             'url' => url('/pesanmakanan/insertData'),
         ]);
     }
 
     public function formEdit(Request $request)
     {
         if (!$request->ajax()) {
             return redirect('');
         }
         $data = Orderpesanan::where('id', $request->id)->first();
         return view('order.pesanmakanan.form', [
             'url' => url('/pesanmakanan/updateData'),
             'data' => $data,
         ]);
     }

     public function getList(Request $request){
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'id' => 'required|string',
            ]);

            if ($validator->fails()) {
                $errors = json_decode($validator->errors(), true);
                $this->code = 202;
                return response()->json([
                    'metadata' => array(
                        'message' => errorValidasi($validator->errors()),
                        'code' => $this->code,
                    ),
                    'response' => $errors,
                ], $this->code);
            }
            DB::beginTransaction();
            $this->response = Orderpesanan::where('idPesan', '=', $request->id)->first();
            $this->message = "Data berhasil didapat";
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->code = 202;
        }


        return response()->json([
            'metadata' => array(
                'message' => $this->message,
                'code' => $this->code,
            ),
            'response' => $this->response,
        ], $this->code);
     }

     public function doneList(Request $request)
     {
         try {
             if (!$request->ajax()) {
                 return redirect('');
             }
             $validator = Validator::make($request->all(), [
                 'id'      => 'required',
             ]);
 
             if ($validator->fails()) {
                 $errors = json_decode($validator->errors(), true);
                 $this->code = 202;
                 return response()->json([
                     'metadata' => array(
                         'message' => errorValidasi($validator->errors()),
                         'code' => $this->code,
                     ),
                     'response' => $errors,
                 ], $this->code);
             }
             DB::beginTransaction();
 
             $this->response = Orderpesanan::where('idPesan', '=', $request->id)->update([
                 'statuspesanan'    => 3, // 3 siap di print, 0 baru masuk, 1 verif pembayaran, 2 proses masak
                 'last_updated'     => now(),
                 'last_by'          => auth::user()->name,
             ]);
 
             $this->message = "Data berhasil diupdate";
             DB::commit();
         } catch (Exception $e) {
             DB::rollBack();
             $this->message = errorMessage($e->getMessage());
             $this->code = 202;
         }
 
 
         return response()->json([
             'metadata' => array(
                 'message' => $this->message,
                 'code' => $this->code,
             ),
             'response' => $this->response,
         ], $this->code);
     }

     public function printData(Request $request)
    {
        $data = $this->getData($request);
        if (!$data) {
            // Mengarahkan pengguna ke halaman yang relevan atau menampilkan pesan kesalahan
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }

        $title = 'Invoice-' . $data[0]->invoicenu;
        $mpdf = new \Mpdf\Mpdf([
            'tempDir' => storage_path('framework'),
            'default_font' => 'Arial',
            'format' => [48, 210]
        ]);

        // $header = headerPdf($title, 'My RS', 'Jl. puri anjasmoro', 'Semarang');
        // $mpdf->setTitle($title);
        // $mpdf->SetHTMLHeader($header);

        // // Menambahkan gambar watermark dengan transparansi 0.1
        // $mpdf->SetWatermarkImage(public_path('/storage/image/image-14.png'), 0.1);
        // $mpdf->showWatermarkImage = true;

        // Menentukan footer dengan format tanggal dan halaman
        // $mpdf->SetHTMLFooter('
        // <table width="100%">
        //     <tr>
        //         <td width="70%"><i><small>Dicetak Tanggal : {DATE d-m-Y H:i:s} , Oleh : ' . Auth::user()->name . '</small></i></td>
        //         <td width="30%" style="text-align: right;"><i><small>Halaman {PAGENO} / Dari {nbpg}</small></i></td>
        //     </tr>
        // </table>');

        // Menentukan margin dan layout halaman
        $margin_left = 5;
        $margin_right = 5;
        $margin_top = 25;
        $margin_bottom = 5;

        // Menambahkan halaman dengan ukuran dan margin yang telah ditentukan
        $mpdf->AddPage('P', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5);

        $items = json_decode($data[0]->item);
    
        // Hitung totalBayar
        $totalBayar = array_reduce($items, function($carry, $item) {
            return $carry + ($item->price * $item->quantity);
        }, 0);

        // Menulis konten HTML ke dalam PDF
        $mpdf->WriteHTML(view('order.pesanmakanan.pdf', [
            'data' => $data,
            'items' => $items,
            'totalBayar' => $totalBayar,
        ])->render());

        // Output PDF ke browser
        $mpdf->Output('Invoice-' . $data[0]->invoicenu . '.pdf', 'I');
    }
 
     public function insertData(Request $request)
     {
         try {
             if (!$request->ajax()) {
                 return redirect('');
             }
             $validator = Validator::make($request->all(), [
                 'nama_unit_barang'     => 'required',
             ]);
 
             if ($validator->fails()) {
                 $errors = json_decode($validator->errors(), true);
                 $this->code = 202;
                 return response()->json([
                     'metadata' => array(
                         'message' => errorValidasi($validator->errors()),
                         'code' => $this->code,
                     ),
                     'response' => $errors,
                 ], $this->code);
             }
             DB::beginTransaction();
 
             $this->response = Orderpesanan::create([
                 'nama'    => $request->nama_unit_barang,
                 'user_input'=>Auth::user()->name,
                 'created_unit'  =>auth::user()->unit,
             ]);
 
             $this->message = "Data berhasil disimpan";
             DB::commit();
         } catch (Exception $e) {
             DB::rollBack();
             $this->message = errorMessage($e->getMessage());
             $this->code = 202;
         }
 
 
         return response()->json([
             'metadata' => array(
                 'message' => $this->message,
                 'code' => $this->code,
             ),
             'response' => $this->response,
         ], $this->code);
     }
 
     public function updateData(Request $request)
     {
         try {
             if (!$request->ajax()) {
                 return redirect('');
             }
             $validator = Validator::make($request->all(), [
                 'id_unit_barang'      => 'required|numeric',
                 'nama_unit_barang'    => 'required',
             ]);
 
             if ($validator->fails()) {
                 $errors = json_decode($validator->errors(), true);
                 $this->code = 202;
                 return response()->json([
                     'metadata' => array(
                         'message' => errorValidasi($validator->errors()),
                         'code' => $this->code,
                     ),
                     'response' => $errors,
                 ], $this->code);
             }
             DB::beginTransaction();
 
             $this->response = Orderpesanan::where('id', '=', $request->id_unit_barang)->update([
                 'nama'    => $request->nama_unit_barang,
                 'user_edit'=>auth::user()->name,
             ]);
 
             $this->message = "Data berhasil diupdate";
             DB::commit();
         } catch (Exception $e) {
             DB::rollBack();
             $this->message = errorMessage($e->getMessage());
             $this->code = 202;
         }
 
 
         return response()->json([
             'metadata' => array(
                 'message' => $this->message,
                 'code' => $this->code,
             ),
             'response' => $this->response,
         ], $this->code);
     }
 
     public function deleteData(Request $request)
     {
        try {
             if (!$request->ajax()) {
                 return redirect('');
             }
             $validator = Validator::make($request->all(), [
                 'id' => 'required|string',
             ]);
 
             if ($validator->fails()) {
                 $errors = json_decode($validator->errors(), true);
                 $this->code = 202;
                 return response()->json([
                     'metadata' => array(
                         'message' => errorValidasi($validator->errors()),
                         'code' => $this->code,
                     ),
                     'response' => $errors,
                 ], $this->code);
             }
             DB::beginTransaction();
             $this->response = Orderpesanan::where('id', '=', $request->id)->delete();
             $this->message = "Data berhasil dihapus";
             DB::commit();
         } catch (Exception $e) {
             DB::rollBack();
             $this->message = errorMessage($e->getMessage());
             $this->code = 202;
         }
 
 
         return response()->json([
             'metadata' => array(
                 'message' => $this->message,
                 'code' => $this->code,
             ),
             'response' => $this->response,
         ], $this->code);
     }
 
     public function tableMain(Request $request)
     {
         if (!$request->ajax()) {
             return redirect('');
         }
         // Fetch all data
        $items = Orderpesanan::all();
        $setgroup = Auth::user();
        
        // Filter data based on the conditions
        $data = $items->filter(function ($item) use ($setgroup) {
            $itemData = json_decode($item->item, true);
            if ($setgroup->group_id == 5 || $setgroup->group_id == 13) {
                return isset($itemData['kategori']) && $itemData['kategori'] == 1;
            } else if ($setgroup->unit_name == 'KS Mart') {
                return isset($itemData['kategori']) && $itemData['kategori'] == 2;
            }
            return true;
        });

         return DataTables::of($data)
             ->addColumn('btn', function ($data) {
                if($data->statuspesanan == 0){
                    $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-success btn-sm"' .
                    ' onclick="showList(\'' . $data->idPesan . '\');">' .
                    'List' .
                    '</button>' .
                    '<button class="btn btn-danger btn-sm"' .
                    ' onclick="doneList(\'' . $data->idPesan . '\');">' .
                    'Selesai' .
                    '</button>' .
                    '</div>' .
                    '</center>';
                }
                else{
                    $btn = '<center>-</center>';
                }
                 
                 return $btn;
             })
             ->rawColumns(['btn'])
             ->make(true);
     }


     private function getData($request){
        $pesanan = Orderpesanan::select('*')
            ->where("invoicenu", '=', $request->invoicenu)
            ->get();
        return $pesanan;
    }
}
