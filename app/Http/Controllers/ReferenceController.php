<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangJenis;
use App\Models\BarangKategori;
use App\Models\BarangRak;
use App\Models\BarangSatuan;
use App\Models\Supplier;
use App\Models\RapatJenis;
use App\Models\Pasien;
use App\Models\Inputlogistik;
use App\Models\Pegawai;
use App\Models\Poli;
use App\Models\PpiJenis;
use App\Models\PpiJenisSub;
use App\Models\PoliSub;
use App\Models\Registrasi;
use App\Models\Tindakan;
use App\Models\Groups;
use App\Models\Inputaset;
use App\Models\MutuIndikator;
use App\Models\MutuJenis;
use App\Models\MutuUnit;
use App\Models\PpiTindakan;
use App\Models\PpiTindakanSub;
use App\Models\Prosesdicom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

use function PHPUnit\Framework\returnSelf;

class ReferenceController extends Controller
{
    //
    public function getBarangHiasan(Request $request)
    {
        $d_arr = [];
        $q     = $request->get('q', '');
        $limit = $request->get('limit', 10);
        $page  = $request->get('page', 1);
        $offset = ($page - 1) * $limit;

        $query = DB::table('baranglogistik')
            ->join('barang_golongan', 'barang_golongan.id', '=', 'baranglogistik.brgGol')
            ->select('baranglogistik.brgId', 'baranglogistik.brgKode', 'baranglogistik.brgNama')
            ->where('baranglogistik.brgGol', 35);

        if (!empty($q)) {
            $query->where(function ($sub) use ($q) {
                $sub->whereRaw("lower(baranglogistik.brgNama) like ?", ['%' . strtolower($q) . '%'])
                    ->orWhereRaw("lower(baranglogistik.brgKode) like ?", ['%' . strtolower($q) . '%']);
            });
        }

        if ($request->has('id') && $request->id) {
            $query->where('baranglogistik.brgId', $request->id);
        }

        $total_count = $query->count();
        $items = $query->orderBy('baranglogistik.brgNama', 'ASC')->offset($offset)->limit($limit)->get();

        foreach ($items as $v) {
            $d_arr[] = ['id' => $v->brgId, 'kode' => $v->brgKode, 'text' => $v->brgKode . ' - ' . $v->brgNama];
        }

        return response()->json([
            'total_count'        => $total_count,
            'incomplete_results' => false,
            'results'            => $d_arr,
        ]);
    }

    public function getLogistik(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;


        $num_data = DB::table('baranglogistik')->select(['brgId']);


        if (isset($request->id) && $request->id) {
            $num_data->where('brgId', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(brgid) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(brgkode) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("brgnama like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = DB::table('baranglogistik')->select('*');

        if (isset($request->id) && $request->id) {
            $row_data->where('brgId', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(brgid) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(brgKode) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("brgnama like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('brgId', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseLogistik($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        );
        return json_encode($data);
    }

    protected function pharseLogistik($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id'        => $value->brgKode,
                'stok'      => $value->brgStok,
                'text'      => $value->brgId . ' - ' . $value->brgKode.'-'.$value->brgNama.'-'.$value->brgTipe.'-stok='.$value->brgStok,
            );
        }
        return $res_array;
    }

    public function getLogistikUnit(Request $request)
    {
        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit = (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;

        $num_data = DB::table('logistik_keluar')
            ->join('baranglogistik', 'logistik_keluar.brgKode', '=', 'baranglogistik.brgKode')
            ->join('barang_unit', 'logistik_keluar.unitTujuan', '=', 'barang_unit.id')
            ->where('logistik_keluar.approval', '=', 3)
            ->where('logistik_keluar.qty_sisa', '>', 0);

        $user = Auth::user();
        if ($user->group_id != 1 && $user->group_id != 5 && $user->group_id != 6) {
            $num_data->where('logistik_keluar.unitTujuan', '=', Auth::user()->unit);
        }

        if (isset($request->id) && isset($request->unit_id)) {
            $num_data->where('logistik_keluar.brgKode', '=', $request->id)
                     ->where('logistik_keluar.unitTujuan', '=', $request->unit_id);
        } else {
            // Jika parameter tidak lengkap, pencarian menggunakan query
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(logistik_keluar.brgKode) like '%" . strtolower($q) . "%'")
                      ->orWhereRaw("lower(barang_unit.nama) like '%" . strtolower($q) . "%'")
                      ->orWhereRaw("lower(baranglogistik.brgNama) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();

        $row_data = DB::table('logistik_keluar')
            ->select(
                'logistik_keluar.brgKode',
                DB::raw('SUM(logistik_keluar.qty_sisa) AS qty'),
                'logistik_keluar.unitTujuan',
                'baranglogistik.brgNama',
                'barang_unit.nama AS nama_unit'
            )
            ->join('baranglogistik', 'logistik_keluar.brgKode', '=', 'baranglogistik.brgKode')
            ->join('barang_unit', 'logistik_keluar.unitTujuan', '=', 'barang_unit.id')
            ->where('logistik_keluar.approval', '=', 3)
            ->where('logistik_keluar.qty_sisa', '>', 0)
            ->groupBy('logistik_keluar.brgKode', 'logistik_keluar.unitTujuan', 'baranglogistik.brgNama', 'barang_unit.nama');

        if ($user->group_id != 1 && $user->group_id != 5 && $user->group_id != 6) {
            $row_data->where('logistik_keluar.unitTujuan', '=', Auth::user()->unit);
        }

        if (isset($request->id) && isset($request->unit_id)) {
            $row_data->where('logistik_keluar.brgKode', '=', $request->id)
                     ->where('logistik_keluar.unitTujuan', '=', $request->unit_id);
        } else {
            // Jika parameter tidak lengkap, pencarian menggunakan query
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(logistik_keluar.brgKode) like '%" . strtolower($q) . "%'")
                      ->orWhereRaw("lower(barang_unit.nama) like '%" . strtolower($q) . "%'")
                      ->orWhereRaw("lower(baranglogistik.brgNama) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('logistik_keluar.brgKode', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();

        if (count($items) > 0) {
            $d_arr = $this->pharseLogistikUnit($items);
            $incomplete_results = true;
        }

        $data = [
            'total_count'           => $total_count,
            'incomplete_results'    => $incomplete_results,
            'results'               => $d_arr,
        ];

        return json_encode($data);
    }

    protected function pharseLogistikUnit($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = [
                'id'                => $value->brgKode,
                'qty'               => $value->qty,
                'brgKode'           => $value->brgKode,
                'unit_id'           => $value->unitTujuan,
                'nmBarang'          => $value->brgNama,
                'text'              => $value->nama_unit . ' - ' . $value->brgNama . ' - stok = ' . $value->qty,
            ];
        }
        return $res_array;
    }




    public function getIcd9(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;


        $num_data = DB::table('icd9')->select(['code']);


        if (isset($request->id) && $request->id) {
            $num_data->where('code', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(code) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(short_description) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(description) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = DB::table('icd9')->select('*');

        if (isset($request->id) && $request->id) {
            $row_data->where('code', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(code) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(short_description) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(description) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('code', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseIcd9($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharseIcd9($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id' => $value->code,
                'text' => $value->code . ' - ' . $value->short_description,
            );
        }
        return $res_array;
    }

    public function getIcd10(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;


        $num_data = DB::table('icd10')->select(['code_icd']);


        if (isset($request->id) && $request->id) {
            $num_data->where('code_icd', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(code_icd) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(title_icd) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(title_id) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = DB::table('icd10')->select('*');

        if (isset($request->id) && $request->id) {
            $row_data->where('code_icd', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(code_icd) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(title_icd) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(title_id) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('code_icd', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseIcd10($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharseIcd10($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id' => $value->code_icd,
                'text' => $value->code_icd . ' - ' . $value->title_icd,
                'title_id' => $value->title_id,
            );
        }
        return $res_array;
    }

    public function getPasien(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;


        $num_data = Pasien::select(['id']);


        if (isset($request->id) && $request->id) {
            $num_data->where('id', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(no_rm) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(nama_pasien) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = Pasien::select('*');

        if (isset($request->id) && $request->id) {
            $row_data->where('id', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(no_rm) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(nama_pasien) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('no_rm', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharsePasien($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharsePasien($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id' => $value->id,
                'text' => $value->no_rm . ' - ' . $value->nama_pasien,
                'alamat' => $value->alamat,
                'tgl_lahir' => $value->tgl_lahir,
                'usia' => hitung_umur($value->tgl_lahir),
            );
        }
        return $res_array;
    }

    public function getPoli(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;


        $num_data = Poli::select(['id']);
        $num_data->where('stat', 'Aktif');

        if (isset($request->id) && $request->id) {
            $num_data->where('id', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(kode) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = Poli::select('*');
        $row_data->where('stat', 'Aktif');

        if (isset($request->id) && $request->id) {
            $row_data->where('id', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(kode) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('kode', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharsePoli($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharsePoli($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id' => $value->id,
                'text' => $value->nama,
                'kode' => $value->kode,
            );
        }
        return $res_array;
    }

    public function getPoliSub(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;


        $num_data = PoliSub::select(['id']);
        $num_data->where('stat', 'Aktif');

        if (isset($request->id) && $request->id) {
            $num_data->where('id', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(kode) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
            $num_data->where('poli_id', $request->poli_id);
        }
        $total_count = $num_data->count();
        $row_data = PoliSub::select('*');
        $row_data->where('stat', 'Aktif');

        if (isset($request->id) && $request->id) {
            $row_data->where('id', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(kode) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
            $row_data->where('poli_id', $request->poli_id);
        }

        $row_data->orderBy('kode', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharsePoliSub($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharsePoliSub($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id' => $value->id,
                'text' => $value->nama,
                'kode' => $value->kode,
            );
        }
        return $res_array;
    }

    public function getDokter(Request $request)
    {
        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;

        $num_data = Pegawai::join('jenis_pegawai', 'jenis_pegawai.id', '=', 'pegawai.jenis_pegawai_id')
            ->select(['pegawai.id'])
            ->whereRaw("lower(jenis_pegawai.nama) = 'dokter'");

        if ($request->poli_id) {
            $num_data->where('pegawai.poli_id', $request->poli_id);
        }
        if (isset($request->id) && $request->id) {
            $num_data->where('pegawai.id', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(pegawai.kode) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(pegawai.nama) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = Pegawai::join('jenis_pegawai', 'jenis_pegawai.id', '=', 'pegawai.jenis_pegawai_id')
            ->select([
                'pegawai.*',
                DB::raw('jenis_pegawai.nama AS jenis_pegawai')
            ])
            ->whereRaw("lower(jenis_pegawai.nama) = 'dokter'");

        if (isset($request->id) && $request->id) {
            $row_data->where('pegawai.id', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(pegawai.kode) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(pegawai.nama) like '%" . strtolower($q) . "%'");
            });
        }

        if ($request->poli_id) {
            $row_data->where('pegawai.poli_id', $request->poli_id);
        }

        $row_data->orderBy('pegawai.kode', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseDokter($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharseDokter($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id' => $value->id,
                'text' => $value->nama,
            );
        }
        return $res_array;
    }

    public function getPoliRegistrasi(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $table = Registrasi::with(['pasien', 'pegawai', 'poli'])->select([
            'registrasi.*',
        ]);
        $table->whereRaw("( CONVERT(NVARCHAR, tgl_daftar, 112) BETWEEN '" . str_replace('-','',dateconvert($request->tgl_mulai)). "' AND '" . str_replace('-','',dateconvert($request->tgl_selesai)) . "' )");
       // $table->whereRaw("( date_format(registrasi.tgl_daftar, '%Y-%m-%d') BETWEEN '" . dateconvert($request->tgl_mulai) . "' AND '" . dateconvert($request->tgl_selesai) . "' )");
        $table->where("registrasi.poli_id", $request->poli_id);
        $table->where("registrasi.stat_kunjungan", 'Konfirmasi');
        $table->where("registrasi.pegawai_id", Auth::user()->pegawai_id);
        return DataTables::of($table)
            ->addColumn('btn', function ($data) {
                if (!$data->tgl_batal) {
                    $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                        '<a href="' . url('/assesment/poli-' . strtolower($data->poli->kode) . '?id=' . $data->id . '&booking=' . $data->kode_booking) . '" class="btn btn-primary btn-sm">' .
                        'Pilih' .
                        '</a>' .
                        '</div>' .
                        '</center>';
                    return $btn;
                } else {
                    return 'Dibatalkan' .
                        '<br><small>' . $data->keterangan_batal . '</small>';
                }
            })
            ->rawColumns(['btn'])
            ->make(true);
    }

    public function getKasir(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $table = Registrasi::with(['pasien', 'pegawai', 'poli'])->select([
            'registrasi.*',
        ]);
        $table->whereRaw("( CONVERT(NVARCHAR, tgl_daftar, 112) BETWEEN '" . str_replace('-','',dateconvert($request->tgl_mulai)). "' AND '" . str_replace('-','',dateconvert($request->tgl_selesai)) . "' )");
        //$table->whereRaw("( date_format(registrasi.tgl_daftar, '%Y-%m-%d') BETWEEN '" . dateconvert($request->tgl_mulai) . "' AND '" . dateconvert($request->tgl_selesai) . "' )");
        $table->whereIn("registrasi.stat_kunjungan", ['Pemeriksaan', 'Selesai']);
        return DataTables::of($table)
            ->addColumn('btn', function ($data) {
                if (!$data->tgl_batal) {
                    if ($data->stat_kunjungan =='Pemeriksaan') {
                        $btn = '<center>' .
                            '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<a href="' . url('/kasir/bayar?id=' . $data->id . '&booking=' . $data->kode_booking) . '" class="btn btn-info btn-sm">' .
                            'Bayar' .
                            '</a>' .
                            '</div>' .
                            '</center>';
                    } else {
                        $btn = '<center>' .
                            '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<a href="' . url('/kasir/bayar?id=' . $data->id . '&booking=' . $data->kode_booking) . '" class="btn btn-primary btn-sm">' .
                            'Edit' .
                            '</a>' .
                            '<a target="_blank" href="' . url('/kasir/print?id=' . $data->id . '&booking=' . $data->kode_booking) . '" class="btn btn-success btn-sm">' .
                            'Cetak' .
                            '</a>' .
                            '</div>' .
                            '</center>';
                    }
                    return $btn;
                } else {
                    return 'Dibatalkan' .
                        '<br><small>' . $data->keterangan_batal . '</small>';
                }
            })
            ->rawColumns(['btn'])
            ->make(true);
    }

    public function getTindakan(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;


        $num_data = Tindakan::select(['id']);


        if (isset($request->id) && $request->id) {
            $num_data->where('id', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(kode) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = Tindakan::select('*');

        if (isset($request->id) && $request->id) {
            $row_data->where('id', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(kode) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('nama', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseTindakan($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharseTindakan($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id' => $value->id,
                'text' => $value->nama,
            );
        }
        return $res_array;
    }

    public function getBarangJenis(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;


        $num_data = BarangJenis::select(['id']);


        if (isset($request->id) && $request->id) {
            $num_data->where('id', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = BarangJenis::select('*');

        if (isset($request->id) && $request->id) {
            $row_data->where('id', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('nama', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseBarangJenis($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharseBarangJenis($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id' => $value->id,
                'text' => $value->nama,
            );
        }
        return $res_array;
    }


    public function getBarangKategori(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;


        $num_data = BarangKategori::select(['id']);


        if (isset($request->id) && $request->id) {
            $num_data->where('id', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = BarangKategori::select('*');

        if (isset($request->id) && $request->id) {
            $row_data->where('id', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('nama', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseBarangKategori($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharseBarangKategori($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id' => $value->id,
                'text' => $value->nama,
            );
        }
        return $res_array;
    }

    public function getBarangSatuan(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;


        $num_data = BarangSatuan::select(['id']);


        if (isset($request->id) && $request->id) {
            $num_data->where('satuan', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(satuan) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = BarangSatuan::select('*');

        if (isset($request->id) && $request->id) {
            $row_data->where('satuan', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(satuan) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('satuan', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseBarangSatuan($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharseBarangSatuan($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id' => $value->satuan,
                'text' => $value->satuan,
            );
        }
        return $res_array;
    }

    public function getBarang(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;

        $num_data = Barang::join('barang_kategori', 'barang_kategori.id', '=', 'barang.barang_kategori_id')
            ->select(['barang.id']);

        if ($request->kategori) {
            $num_data->where('barang_kategori.nama', $request->kategori);
        }

        if (isset($request->id) && $request->id) {
            $num_data->where('barang.id', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(barang.nama) like '%" . strtolower($q) . "%'")
                    ->whereRaw("lower(barang.kode) like '%" . strtolower($q) . "%'")
                    ->whereRaw("lower(barang.id) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = Barang::join('barang_kategori', 'barang_kategori.id', '=', 'barang.barang_kategori_id')
            ->select(['barang.*']);

        if ($request->kategori) {
            $row_data->where('barang_kategori.nama', $request->kategori);
        }
        if (isset($request->id) && $request->id) {
            $row_data->where('barang.id', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(barang.nama) like '%" . strtolower($q) . "%'")
                    ->whereRaw("lower(barang.kode) like '%" . strtolower($q) . "%'")
                    ->whereRaw("lower(barang.id) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('barang.nama', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseBarang($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharseBarang($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id' => $value->id,
                'text' => $value->nama,
                'satuan' => $value->satuan,
            );
        }
        return $res_array;
    }

    public function getKategoriaset(Request $request)
    {
        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;


        $num_data = DB::table('barang_kategori')->select(['id']);


        if (isset($request->id) && $request->id) {
            $num_data->where('id', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = DB::table('barang_kategori')->select('*');

        if (isset($request->id) && $request->id) {
            $row_data->where('id', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('id', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseKategoriaset($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharseKategoriaset($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id' => $value->id,
                'text' => $value->id . ' - ' . $value->nama,
            );
        }
        return $res_array;
    }

    public function getGolonganaset(Request $request)
    {
        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $r = (isset($request->r)) ? $request->r : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;


        $num_data = DB::table('barang_golongan')->select(['id']);


        if (isset($request->id) && $request->id) {
            $num_data->where('id', $request->id);
        } else {
            $num_data->where(function ($query) use ($q, $r) {
                $query->where('kat_id', '=', $r)
                      ->WhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = DB::table('barang_golongan')->select('*');

        if (isset($request->id) && $request->id) {
            $row_data->where('id', $request->id);
        } else {
            $row_data->where(function ($query) use ($q, $r) {
                $query->where('kat_id', '=', $r)
                      ->WhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('id', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseGolonganaset($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharseGolonganaset($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id' => $value->id,
                'text' => $value->id . ' - ' . $value->nama,
            );
        }
        return $res_array;
    }

    public function getJenisaset(Request $request)
    {
        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;


        $num_data = DB::table('barang_jenis')->select(['id']);


        if (isset($request->id) && $request->id) {
            $num_data->where('id', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->WhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = DB::table('barang_jenis')->select('*');

        if (isset($request->id) && $request->id) {
            $row_data->where('id', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->WhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('id', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseJenisaset($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharseJenisaset($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id' => $value->id,
                'text' => $value->id . ' - ' . $value->nama,
                'kat' =>  $value->kat_id,
                'gol' =>  $value->gol_id,
            );
        }
        return $res_array;
    }

    public function getUnit(Request $request)
    {
        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;


        $is_ri = (isset($request->is_ri)) ? $request->is_ri : '';

        $num_data = DB::table('barang_unit')->select(['id']);

        if ($is_ri) {
            $num_data->whereNotNull('id_kamar_ri')->where('id_kamar_ri', '!=', '');
        }

        if (isset($request->id) && $request->id) {
            $num_data->where('id', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = DB::table('barang_unit')->select('*');

        if ($is_ri) {
            $row_data->whereNotNull('id_kamar_ri')->where('id_kamar_ri', '!=', '');
        }

        if (isset($request->id) && $request->id) {
            $row_data->where('id', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('id', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseUnit($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        );

        return json_encode($data);
    }



    protected function pharseUnit($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id' => $value->id,
                'text' => $value->id . ' - ' . $value->nama,
                'name' => $value->nama,
            );
        }
        return $res_array;
    }

    public function getUnitPpi(Request $request)
    {
        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;


        $num_data = DB::table('barang_unit')->select(['id']);
        if (Auth::user()->group_id == 14) {
            $num_data->whereIn('id', [38, 11, 12, 37,54,55,17, 7]);
        } elseif (Auth::user()->group_id == 11) {
            $num_data->whereIn('id', [1, 23, 5,6,36]);
        }

        if (isset($request->id) && $request->id) {
            $num_data->where('id', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = DB::table('barang_unit')->select('*');
        if (Auth::user()->group_id == 14) {
            $row_data->whereIn('id', [38, 11, 12, 37,54,55,17, 7]);
        } elseif (Auth::user()->group_id == 11) {
            $row_data->whereIn('id', [1, 23, 5,6,36]);
        }
        if (isset($request->id) && $request->id) {
            $row_data->where('id', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('id', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseUnitPpi($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        );

        return json_encode($data);
    }



    protected function pharseUnitPpi($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id' => $value->id,
                'text' => $value->id . ' - ' . $value->nama,
                'name' => $value->nama,
            );
        }
        return $res_array;
    }

    public function getUnitLinen(Request $request)
    {
        $d_arr = [];
        $incomplete_results = false;
        $q = $request->input('q', '');
        $limit = $request->input('limit', 10);
        $page = $request->input('page', 1);
        $exclude_unit_id = $request->input('exclude_unit_id', 0);

        $offset = ($page - 1) * $limit;

        $num_data = DB::table('barang_unit')
            ->select(['id'])
            ->where('id', '!=', $exclude_unit_id)
            ->where(function ($query) use ($q) {
                $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });

        $total_count = $num_data->count();

        $row_data = DB::table('barang_unit')
            ->select('*')
            ->where('id', '!=', $exclude_unit_id)
            ->where(function ($query) use ($q) {
                $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });

        $row_data->orderBy('id', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();

        if ($items->count() > 0) {
            $d_arr = $this->pharseUnitLinen($items);
            $incomplete_results = true;
        }

        $data = [
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        ];

        return response()->json($data);
    }
    protected function pharseUnitLinen($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id' => $value->id,
                'text' => $value->id . ' - ' . $value->nama,
                'name' => $value->nama,
            );
        }
        return $res_array;
    }


    public function getRuangan(Request $request)
    {
        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $r = (isset($request->r)) ? $request->r : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;

        if($r == ''){
            $num_data = DB::table('ruangan')->select(['id']);
        }
        else{
            $num_data = DB::table('ruangan')->select(['id'])->where('unit_id', '=', $r);
        }

        if (isset($request->id) && $request->id) {
            $num_data->where('id', $request->id);
        } else {
            $num_data->where(function ($query) use ($q, $r) {
                $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        if($r == ''){
            $row_data = DB::table('ruangan')->select('*');
        }
        else{
            $row_data = DB::table('ruangan')->select('*')->where('unit_id', '=', $r);
        }

        if (isset($request->id) && $request->id) {
            $row_data->where('id', $request->id);
        } else {
            $row_data->where(function ($query) use ($q, $r) {
                $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('id', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseRuangan($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharseRuangan($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id'     => $value->id,
                'text'   => $value->id . ' - ' . $value->nama,
                'idunit' => $value->unit_id,
                'nmunit' => $value->nama,
            );
        }
        return $res_array;
    }

    public function getSupplier(Request $request)
    {
        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;


        $num_data = DB::table('barang_supplier')->select(['id']);


        if (isset($request->id) && $request->id) {
            $num_data->where('id', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = DB::table('barang_supplier')->select('*');

        if (isset($request->id) && $request->id) {
            $row_data->where('id', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('id', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseSupplier($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharseSupplier($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id' => $value->id,
                'text' => $value->id . ' - ' . $value->nama,
            );
        }
        return $res_array;
    }

    public function getKategori(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;


        $num_data = DB::table('barang_kategori')->select(['nama']);

        if (isset($request->id) && $request->id) {
            $num_data->where('nama', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = DB::table('barang_kategori')->select('*');

        if (isset($request->id) && $request->id) {
            $row_data->where('nama', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
        }
        $row_data->orderBy('nama', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseKategori($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharseKategori($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id' => $value->id,
                'text' => $value->id . ' - ' . $value->nama,
            );
        }
        return $res_array;
    }


    public function getGolongan(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;

        $query = DB::table('barang_golongan')
                    ->join('barang_unit', 'barang_unit.id', '=', 'barang_golongan.created_unit')
                    ->select('barang_golongan.*', 'barang_unit.nama as nama_unit');

        $unituser = Auth::user()->unit;
        if ($unituser == 5 || $unituser == 6) {
                $query->where('barang_golongan.created_unit', '=', $unituser);
            }


        if ($request->has('id') && $request->id) {
            $query->where('barang_golongan.id', $request->id);
        } else {
            if (!empty($q)) {
                $query->where(function ($sub) use ($q) {
                    $sub->whereRaw("lower(barang_golongan.nama) like ?", ['%' . strtolower($q) . '%']);
                });
            }
        }

        $total_count = $query->count();

        $items = $query->orderBy('barang_golongan.nama', 'ASC')
                    ->offset($offset)
                    ->limit($limit)
                    ->get();

        if ($items->count() > 0) {
            $d_arr = $this->pharseGolongan($items);
            $incomplete_results = true;
        }

        $data = [
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        ];

        return json_encode($data);
    }

    protected function pharseGolongan($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id' => $value->id,
                'text' => $value->id . ' - ' . $value->nama. ' - ' . $value->nama_unit,
            );
        }
        return $res_array;
    }

    public function getRptGolongan(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;

        $query = DB::table('barang_golongan')
                    ->join('barang_unit', 'barang_unit.id', '=', 'barang_golongan.created_unit')
                    ->select('barang_golongan.*', 'barang_unit.nama as nama_unit')
                    ->where(function($q) {
                        $q->where('barang_unit.id', 6)
                          ->orWhere('barang_golongan.id', 35);
                    });

        $unituser = Auth::user()->unit;


        if ($request->has('id') && $request->id) {
            $query->where('barang_golongan.id', $request->id);
        } else {
            if (!empty($q)) {
                $query->where(function ($sub) use ($q) {
                    $sub->whereRaw("lower(barang_golongan.nama) like ?", ['%' . strtolower($q) . '%']);
                });
            }
        }

        $total_count = $query->count();

        $items = $query->orderBy('barang_golongan.nama', 'ASC')
                    ->offset($offset)
                    ->limit($limit)
                    ->get();

        if ($items->count() > 0) {
            $d_arr = $this->pharseRptGolongan($items);
            $incomplete_results = true;
        }

        $data = [
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        ];

        return json_encode($data);
    }

    protected function pharseRptGolongan($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id' => $value->id,
                'text' => $value->id . ' - ' . $value->nama. ' - ' . $value->nama_unit,
            );
        }
        return $res_array;
    }


    public function getJenis(Request $request)
    {
        $d_arr = [];
        $incomplete_results = false;
        $q = $request->get('q', '');
        $limit = $request->get('limit', 10);
        $page = $request->get('page', 1);
        $offset = ($page - 1) * $limit;

        $query = DB::table('barang_jenis')
            ->join('barang_unit', 'barang_unit.id', '=', 'barang_jenis.created_unit')
            ->select('barang_jenis.*', 'barang_unit.nama as nama_unit');

        $user = Auth::user();
        if ($user->group_id == 3 || $user->group_id == 4) {
            $query->where('barang_jenis.created_unit', '=', $user->unit);
        }

        if ($request->filled('id')) {
            $query->where('barang_jenis.id', $request->id);
        } else {
            if (!empty($q)) {
                $query->where(function ($sub) use ($q) {
                    $sub->whereRaw("lower(barang_jenis.nama) like ?", ['%' . strtolower($q) . '%']);
                });
            }
        }

        $total_count = $query->count();

        $items = $query->orderBy('barang_jenis.id', 'ASC')
                    ->offset($offset)
                    ->limit($limit)
                    ->get();

        if ($items->count() > 0) {
            $d_arr = $this->pharseJenis($items);
            $incomplete_results = true;
        }

        $data = [
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        ];

        return response()->json($data);
    }

    protected function pharseJenis($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id' => $value->id,
                'text' => $value->id . ' - ' . $value->nama.'-'.$value->nama_unit,
                'kat' =>  $value->kat_id,
                'gol' =>  $value->gol_id,
            );
        }
        return $res_array;
    }

    public function getBarangformutasi(Request $request)
    {
        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;


        $num_data = Inputaset::select(['brgId'])->leftjoin('barang_unit', 'id', '=', 'brgUnit')->where('brgValidasi', '=', 1)->where('brgSudahMutasi', '=', 0);


        if (isset($request->id) && $request->id) {
            $num_data->where('brgId', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->WhereRaw("LOWER(CAST(brgNama AS VARCHAR(MAX))) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(brgMerk) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(brgTipe) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(brgSN) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = Inputaset::leftjoin('barang_unit', 'id', '=', 'brgUnit')->where('brgValidasi', '=', 1)->where('brgSudahMutasi', '=', 0);

        if (isset($request->id) && $request->id) {
            $row_data->where('brgId', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->WhereRaw("LOWER(CAST(brgNama AS VARCHAR(MAX))) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(brgMerk) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(brgTipe) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(brgSN) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('brgId', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseBarangformutasi($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharseBarangformutasi($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id'      => $value->brgId,
                'text'    => 'N : ' . $value->brgNama . ' - M : ' . $value->brgMerk. ' - T : ' . $value->brgTipe. ' - K : ' . $value->brgKode. ' - SN :  ' . $value->brgSN,
                'name'    => $value->brgNama,
                'kode'    => $value->brgKode,
                'idunit'  => $value->brgUnit,
                'nmunit'  => $value->nama,
            );
        }
        return $res_array;
    }

    public function getBarangperunit(Request $request)
    {
        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';
        $unitasl = (isset($request->unitasl)) ? $request->unitasl : '999999';

        $offset = ($page - 1) * $limit;

        $num_data = DB::table('listbarangaset')->leftjoin('barangaset', 'brgKode', '=', 'lbBrgKode')->select(['lbId'])->where('lbUnit', '=', $unitasl)->where('lbTempApprove', '=', 0);

        if (isset($request->id) && $request->id) {
            $num_data->where('lbId', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->WhereRaw("LOWER(CAST(lbBrgNama AS VARCHAR(MAX))) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(brgMerk) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(brgTipe) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(brgSN) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(lbBrgKode) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = DB::table('listbarangaset')->leftjoin('barangaset', 'brgKode', '=', 'lbBrgKode')->select('*')->where('lbUnit', '=', $unitasl)->where('lbTempApprove', '=', 0);

        if (isset($request->id) && $request->id) {
            $row_data->where('lbId', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->WhereRaw("LOWER(CAST(lbBrgNama AS VARCHAR(MAX))) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(brgMerk) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(brgTipe) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(brgSN) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(lbBrgKode) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('lbId', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseBarangperunit($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharseBarangperunit($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id'      => $value->lbId,
                'text'    => 'N : ' . $value->brgNama . ' - M : ' . $value->brgMerk. ' - T : ' . $value->brgTipe. ' - K : ' . $value->brgKode. ' - SN :  ' . $value->brgSN,
                'name'    => $value->lbBrgNama,
                'kdlm'    => $value->lbBrgKode,
                'kode'    => $value->lbBrgKodeMutasi,
                'idunit'  => $value->lbUnit,
                'nmunit'  => $value->lbUnitNama,
            );
        }
        return $res_array;
    }

    // public function getLogistikformutasi(Request $request)
    // {
    //     $d_arr = [];
    //     $incomplete_results = false;
    //     $q = (isset($request->q)) ? $request->q : '';
    //     $limit =  (isset($request->limit)) ? $request->limit : '5';
    //     $page = (isset($request->page)) ? $request->page : '1';

    //     $offset = ($page - 1) * $limit;
    //     $user = Auth::user();
    //     $group = Groups::where('id', $user->group_id)
    //                 ->first();
    //         $num_data = DB::table('vwBaranglogistik')
    //                     ->select(['brgId'])
    //                     ->where('qty_sisa', '>', 0)
    //                     ->where('brgvalidasi','=',1 );

    //     if (isset($request->id) && $request->id) {
    //         $num_data->where('id_masuk', $request->id);
    //     } else {
    //         $num_data->where(function ($query) use ($q) {
    //             $query->WhereRaw("LOWER(CAST(brgNama AS VARCHAR(MAX))) like '%" . strtolower($q) . "%'");
    //         });
    //     }
    //     $total_count = $num_data->count();


    //     $row_data = DB::table('vwBaranglogistik')->select('*')
    //                 ->where('qty_sisa', '>', 0)
    //                 ->where('brgvalidasi','=',1 );

    //     if (isset($request->id) && $request->id) {
    //         $row_data->where('id_masuk', $request->id);
    //     } else {
    //         $row_data->where(function ($query) use ($q) {
    //             $query->WhereRaw("LOWER(CAST(brgNama AS VARCHAR(MAX))) like '%" . strtolower($q) . "%'");
    //         });
    //     }

    //     $row_data->orderBy('id_masuk', 'ASC');
    //     $row_data->offset($offset)->limit($limit);

    //     $items = $row_data->get();
    //     if (count($items) > 0) {
    //         $d_arr = $this->pharseLogistikformutasi($items);
    //         $incomplete_results = true;
    //     }
    //     $data = array(
    //         'total_count' => $total_count,
    //         'incomplete_results' => $incomplete_results,
    //         'results' => $d_arr,
    //     );

    //     return json_encode($data);
    // }

    // protected function pharseLogistikformutasi($items)
    // {
    //     $res_array = [];
    //     foreach ($items as $value) {
    //         $res_array[] = array(
    //             'id'        => $value->brgId,
    //             'id_keluar' => $value->id,
    //             'text'      => $value->brgNama . ' - ' . $value->brgMerk . ' - ' . $value->brgHarga . ' - ' . $value->brgTipe . ' - Stock=' . $value->qty_sisa,
    //             'name'      => $value->brgNama,
    //             'kode'      => $value->brgKode,
    //             'qty'       => $value->qty,
    //             'brgStok'   => $value->qty_sisa,
    //             'harga'     => $value->brgHarga,
    //             'id_masuk'  =>$value->id_masuk,
    //             'image'     =>$value->image,
    //         );
    //     }
    //     return $res_array;
    // }

    public function getLogistikformutasi(Request $request)
    {
        $response = [
            'total_count' => 0,
            'incomplete_results' => false,
            'results' => [],
        ];

        try {
            $q = $request->get('q', '');
            $limit = $request->get('limit', 5);
            $page = $request->get('page', 1);
            $offset = ($page - 1) * $limit;
            $user = Auth::user();

            // Initial query setup
            $num_data = DB::table('baranglogistik')
                ->select('baranglogistik.brgId')
                ->where('baranglogistik.brgStok', '>', 0);

            // Filter by ID or query string
            if ($request->filled('id')) {
                $num_data->where('baranglogistik.brgId', $request->id);
            } else {
                $num_data->whereRaw("LOWER(CAST(baranglogistik.brgNama AS VARCHAR(MAX))) LIKE ?", ['%' . strtolower($q) . '%']);
            }

            // Count total records
            $total_count = $num_data->count();

            // Fetch data with join and filter
            $row_data = DB::table('baranglogistik')
                ->select('baranglogistik.*', 'logistik_masuk.brgHarga as harga', 'logistik_masuk.rak_id', 'barang_rak.nama as rak_nama')
                ->leftJoin(DB::raw('(SELECT brgKode, brgHarga, brgTanggalTerima, rak_id, ROW_NUMBER() OVER (PARTITION BY brgKode ORDER BY brgTanggalTerima DESC) as rn
                                    FROM logistik_masuk) as logistik_masuk'),
                        function ($join) {
                            $join->on('logistik_masuk.brgKode', '=', 'baranglogistik.brgKode')
                                    ->where('logistik_masuk.rn', '=', 1);
                        })
                ->leftJoin('barang_rak', 'barang_rak.id', '=', 'logistik_masuk.rak_id')
                ->where('baranglogistik.brgStok', '>', 0);

            // Apply filters based on request
            if ($request->filled('id')) {
                $row_data->where('baranglogistik.brgId', $request->id);
            } else {
                $row_data->whereRaw("LOWER(CAST(baranglogistik.brgNama AS VARCHAR(MAX))) LIKE ?", ['%' . strtolower($q) . '%']);
            }

            // Apply pagination and sorting
            $row_data->orderBy('baranglogistik.brgId', 'ASC')
                ->offset($offset)
                ->limit($limit);

            $items = $row_data->get();

            // Process items
            if ($items->isNotEmpty()) {
                $response['results'] = $this->pharseLogistikformutasi($items);
                $response['incomplete_results'] = true;
            }

            $response['total_count'] = $total_count;
        } catch (\Exception $e) {
            // Log the error
            \Log::error('Error fetching logistik data: ' . $e->getMessage());
            return response()->json(['error' => 'An error occurred while fetching data'], 500);
        }

        return response()->json($response);
    }

protected function pharseLogistikformutasi($items)
    {
        return $items->map(function ($value) {
            return [
                'id' => $value->brgId,
                'rak' => $value->rak_id,
                'rak_id' => $value->rak_nama,
                'text' => "{$value->brgNama} - {$value->brgMerk} - {$value->brgTipe} - Stock={$value->brgStok} - Rak={$value->rak_nama}",
                'name' => $value->brgNama,
                'kode' => $value->brgKode,
                'harga' => $value->harga,
                'brgStok' => $value->brgStok,
                'qty' => $value->qty,
            ];
        })->toArray();
    }



    // public function getLogistikformutasi(Request $request)
    // {
    //     $d_arr = [];
    //     $incomplete_results = false;
    //     $q = (isset($request->q)) ? $request->q : '';
    //     $limit = (isset($request->limit)) ? $request->limit : '5';
    //     $page = (isset($request->page)) ? $request->page : '1';

    //     $offset = ($page - 1) * $limit;
    //     $user = Auth::user();
    //     $group = Groups::where('id', $user->group_id)->first();

    //     $num_data = DB::table('baranglogistik')
    //                     ->select(['baranglogistik.brgId'])
    //                     ->where('baranglogistik.brgStok', '>', 0);

    //     if (isset($request->id) && $request->id) {
    //         $num_data->where('baranglogistik.brgId', $request->id);
    //     } else {
    //         $num_data->where(function ($query) use ($q) {
    //             $query->WhereRaw("LOWER(CAST(baranglogistik.brgNama AS VARCHAR(MAX))) like '%" . strtolower($q) . "%'");
    //         });
    //     }
    //     $total_count = $num_data->count();

    //     $row_data = DB::table('baranglogistik')
    //                     ->select('baranglogistik.*', 'logistik_masuk.brgHarga as harga','logistik_masuk.rak_id')
    //                     ->leftJoin(DB::raw('(SELECT brgKode, brgHarga, brgTanggalTerima,rak_id, ROW_NUMBER() OVER (PARTITION BY brgKode ORDER BY brgTanggalTerima DESC) as rn
    //                                         FROM logistik_masuk) as logistik_masuk'),
    //                             function($join) {
    //                                 $join->on('logistik_masuk.brgKode', '=', 'baranglogistik.brgKode')
    //                                     ->where('logistik_masuk.rn', '=', 1); // Hanya ambil yang paling terbaru
    //                             })
    //                     ->where('baranglogistik.brgStok', '>', 0);

    //     if (isset($request->id) && $request->id) {
    //         $row_data->where('baranglogistik.brgId', $request->id);
    //     } else {
    //         $row_data->where(function ($query) use ($q) {
    //             $query->WhereRaw("LOWER(CAST(baranglogistik.brgNama AS VARCHAR(MAX))) like '%" . strtolower($q) . "%'");
    //         });
    //     }

    //     $row_data->orderBy('baranglogistik.brgId', 'ASC');
    //     $row_data->offset($offset)->limit($limit);

    //     $items = $row_data->get();
    //     if (count($items) > 0) {
    //         $d_arr = $this->pharseLogistikformutasi($items);
    //         $incomplete_results = true;
    //     }

    //     $data = array(
    //         'total_count' => $total_count,
    //         'incomplete_results' => $incomplete_results,
    //         'results' => $d_arr,
    //     );

    //     return json_encode($data);
    // }

    // protected function pharseLogistikformutasi($items)
    // {
    //     $res_array = [];
    //     foreach ($items as $value) {
    //         $res_array[] = array(
    //             'id'        => $value->brgId,
    //             'rak_id'    => $value->rak_id,
    //             'text'      => $value->brgNama . ' - ' . $value->brgMerk . ' - ' . $value->brgTipe . ' - Stock=' . $value->brgStok. ' - Rak=' . $value->rak_id,
    //             'name'      => $value->brgNama,
    //             'kode'      => $value->brgKode,
    //             'harga'     => $value->harga,
    //             'brgStok'   => $value->brgStok,
    //             'qty'       => $value->qty,
    //         );
    //     }
    //     return $res_array;
    // }



    public function getLogistikperunit(Request $request)
    {
        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;

        $user = Auth::user();
        $group = Groups::where('id', $user->group_id)
        ->first();
        if($group->id == 1|| $group->id == 5 || $group->id == 6 ){
            $num_data = DB::table('vwHistoriLogistik')->select(['id'])
            ->where('statusid', '=', 1 )
            ->where('approvalid', '=', 3 );
        }
        else{
            $num_data = DB::table('vwHistoriLogistik')->select(['id'])
            ->where('unitTujuanId', '=', $group->id)
            ->where('status', '=', 1 )
            ->where('approvalid', '=', 3 );
        }


        if (isset($request->id) && $request->id) {
            $num_data->where('id', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->WhereRaw("LOWER(CAST(brgNama AS VARCHAR(MAX))) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();

        if($group->id == 1|| $group->id == 5 || $group->id == 6 ){
            $row_data = DB::table('vwHistoriLogistik')->select('*')
            ->where('statusid', '=', 1 )
            ->where('approvalid', '=', 3 );
        }
        else{
            $row_data = DB::table('vwHistoriLogistik')->select('*')->where('unitTujuanId', '=', $user->unit
            ->where('unitTujuanId', '=', $group->id))
            ->where('statusid', '=', 1 )
            ->where('approvalid', '=', 3 );
        }

        if (isset($request->id) && $request->id) {
            $row_data->where('id', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->WhereRaw("LOWER(CAST(brgNama AS VARCHAR(MAX))) like '%" . strtolower($q) . "%'");
            });
        }


        $row_data->orderBy('id', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseLogistikperunit($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        );

        return json_encode($data);
    }


    // cari barang mutasi in logistik
    protected function pharseLogistikperunit($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id'            => $value->brgId,
                'id_keluar'     => $value->id,
                'text'          => $value->unitTujuan . ' - ' .$value->brgNama . ' - ' . $value->brgHarga . ' - Stock=' . $value->brgStok,
                'name'          => $value->brgNama,
                'unit'          => $value->unitTujuanId,
                'namaunit'      => $value->unitTujuan,
                'kode'          => $value->brgKode,
                'qty'           => $value->qty,
                'brgStok'       => $value->brgStok,
                'harga'         => $value->brgHarga,
                'mutasilama'    => $value->idMutasi,
            );
        }
        return $res_array;
    }

    public function getUser(Request $request)
    {
        $d_arr = [];
        $incomplete_results = false;
        $q = $request->q ?? '';
        $limit = $request->limit ?? 5;
        $page = $request->page ?? 1;
        $unit_id = $request->unit_id; // Retrieve the unit_id from the request

        $offset = ($page - 1) * $limit;

        // Base query for counting total results
        $num_data = DB::table('users')->select(['id']);

        if (isset($request->id) && $request->id) {
            $num_data->where('id', $request->id);
        } else {
            // Apply search and unit filter
            $num_data->where(function ($query) use ($q, $unit_id) {
                if (!empty($q)) {
                    $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(name) like '%" . strtolower($q) . "%'");
                }
                if (!empty($unit_id)) {
                    $query->where('unit', $unit_id);
                }
            });
        }

        $total_count = $num_data->count();

        // Query to get the actual data
        $row_data = DB::table('users')->select('*');

        if (isset($request->id) && $request->id) {
            $row_data->where('id', $request->id);
        } else {
            // Apply search and unit filter
            $row_data->where(function ($query) use ($q, $unit_id) {
                if (!empty($q)) {
                    $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(name) like '%" . strtolower($q) . "%'");
                }
                if (!empty($unit_id)) {
                    $query->where('unit', $unit_id);
                }
            });
        }

        $row_data->orderBy('id', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();

        if (count($items) > 0) {
            $d_arr = $this->pharseUser($items);
            $incomplete_results = count($items) < $total_count;
        }

        $data = [
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        ];

        return json_encode($data);
    }




    protected function pharseUser($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id' => $value->id,
                'text' => $value->id . ' - ' . $value->name,
                'name' => $value->name,
            );
        }
        return $res_array;
    }




    public function getUserMutu(Request $request)
    {
        $d_arr = [];
        $incomplete_results = false;

        $q        = $request->q ?? '';
        $limit    = $request->limit ?? 5;
        $page     = $request->page ?? 1;
        $unit_id  = $request->unit_id;

        $offset = ($page - 1) * $limit;

        $num_data = DB::table('users')->select(['id'])->where('is_active', 1);

        if (isset($request->id) && $request->id) {
            $num_data->where('id', $request->id);
        } else {
            // Apply search and unit filter
            if (!empty($q)) {
                $num_data->where(function ($query) use ($q) {
                    $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(name) like '%" . strtolower($q) . "%'");
                });
            }
            if (!empty($unit_id)) {
                $num_data->whereRaw("unit_mutu LIKE '%" . $unit_id . "%'");
            }
        }

        $total_count = $num_data->count();

        $row_data = DB::table('users')->select('*')->where('is_active', 1);

        if (isset($request->id) && $request->id) {
            $row_data->where('id', $request->id);
        } else {
            // Apply search and unit filter
            if (!empty($q)) {
                $row_data->where(function ($query) use ($q) {
                    $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(name) like '%" . strtolower($q) . "%'");
                });
            }
            if (!empty($unit_id)) {
                $row_data->whereRaw("unit_mutu LIKE '%" . $unit_id . "%'");
            }
        }

        $row_data->orderBy('id', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();

        if (count($items) > 0) {
            $d_arr = $this->pharseUserMutu($items);
            $incomplete_results = ($offset + $limit) < $total_count;
        }

        return response()->json([
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        ]);
    }




    protected function pharseUserMutu($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id' => $value->id,
                'text' => $value->id . ' - ' . $value->name,
                'name' => $value->name,
            );
        }
        return $res_array;
    }


    public function getJenisRapat(Request $request)
    {
        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;

                    $num_data = DB::table('rapat_jenis')->select(['id']);





        if (isset($request->id) && $request->id) {
            $num_data->where('id', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->WhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();

        $row_data = DB::table('rapat_jenis')->select('*');


        if (isset($request->id) && $request->id) {
            $row_data->where('id', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->WhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('id', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseJenisRapat($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharseJenisRapat($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id'            => $value->id,
                'text'          => $value->id . ' - ' . $value->nama,
                'nama_jenis'    =>  $value->nama,
            );
        }
        return $res_array;
    }

    public function getGizibahan(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;


        $num_data = DB::table('gizibahan_sub')->select(['nama']);


        if (isset($request->id) && $request->id) {
            $num_data->where('id', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(nama) like '%" . strtolower($q) . "%'")
                    //->orWhereRaw("lower(kode) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(id) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = DB::table('gizibahan_sub')->select('*');

        if (isset($request->id) && $request->id) {
            $row_data->where('id', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(nama) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(id) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('nama', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseGizibahan($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count'           => $total_count,
            'incomplete_results'    => $incomplete_results,
            'results'               => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharseGizibahan($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id'                    => $value->id,
                'gizibahan_id'          =>$value->gizibahan_id,
                'nama'                  =>$value->nama,
                'satuan'                =>$value->satuan,
                'text'                  => $value->id . ' - ' . $value->nama,
            );
        }
        return $res_array;
    }

    public function getSatuan(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;


        $num_data = DB::table('barang_satuan')->select(['id']);


        if (isset($request->id) && $request->id) {
            $num_data->where('satuan', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(satuan) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(id) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = DB::table('barang_satuan')->select('*');

        if (isset($request->id) && $request->id) {
            $row_data->where('satuan', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(satuan) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(id) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('satuan', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseSatuan($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count'           => $total_count,
            'incomplete_results'    => $incomplete_results,
            'results'               => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharseSatuan($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id'            => $value->id,
                'satuan'        =>$value->satuan,
                'text'          => $value->id . ' - ' . $value->satuan,
            );
        }
        return $res_array;
    }

    // public function getBahanStok(Request $request)
    // {
    //     $d_arr = [];
    //     $incomplete_results = false;
    //     $q = (isset($request->q)) ? $request->q : '';
    //     $limit =  (isset($request->limit)) ? $request->limit : '5';
    //     $page = (isset($request->page)) ? $request->page : '1';

    //     $offset = ($page - 1) * $limit;
    //     $user = Auth::user();
    //     $group = Groups::where('id', $user->group_id)
    //                 ->first();
    //         $num_data = DB::table('VwGiziStock')
    //                     ->select('gizibahan_sub_id')
    //                     ->where('qty_sisa', '>', 0)
    //                     ->where('validasi','=',1 );

    //     if (isset($request->id) && $request->id) {
    //         $num_data->where('gizibahan_sub_id', $request->id);
    //     } else {
    //         $num_data->where(function ($query) use ($q) {
    //             $query->WhereRaw("LOWER(CAST(nama AS VARCHAR(MAX))) like '%" . strtolower($q) . "%'");
    //         });
    //     }
    //     $total_count = $num_data->count();


    //     $row_data = DB::table('VwGiziStock')->select('*')
    //                 ->where('qty_sisa', '>', 0)
    //                 ->where('validasi','=',1 );

    //     if (isset($request->id) && $request->id) {
    //         $row_data->where('validasi', $request->id);
    //     } else {
    //         $row_data->where(function ($query) use ($q) {
    //             $query->WhereRaw("LOWER(CAST(nama AS VARCHAR(MAX))) like '%" . strtolower($q) . "%'");
    //         });
    //     }

    //     $row_data->orderBy('gizibahan_sub_id', 'ASC');
    //     $row_data->offset($offset)->limit($limit);

    //     $items = $row_data->get();
    //     if (count($items) > 0) {
    //         $d_arr = $this->pharseBahanStok($items);
    //         $incomplete_results = true;
    //     }
    //     $data = array(
    //         'total_count' => $total_count,
    //         'incomplete_results' => $incomplete_results,
    //         'results' => $d_arr,
    //     );

    //     return json_encode($data);
    // }
    // protected function pharseBahanStok($items)
    // {
    //     $res_array = [];
    //     foreach ($items as $value) {
    //         $res_array[] = array(
    //             'id' => $value->gizibahan_sub_id,
    //             'gizibahan_id' => $value->gizibahan_id,
    //             'input_id' => $value->id,
    //             'text' => $value->nama . ' , Stock=' . $value->qty_sisa . ' , Harga=' . $value->harga,
    //             'nama' => $value->nama,
    //             'satuan'=>$value->satuan,
    //             'stock' => $value->stock,
    //             'stock_masuk' => $value->stock,
    //             'jenis'=>$value->jenis,
    //             'harga' => $value->harga,
    //         );
    //     }
    //     return $res_array;
    // }


    public function getBahanStok(Request $request)
    {
        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;
        $user = Auth::user();
        $group = Groups::where('id', $user->group_id)
                    ->first();
            $num_data = DB::table('gizi_stock')
                        ->select('id')
                        ->where('stock', '>', 0);

        if (isset($request->id) && $request->id) {
            $num_data->where('id', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->WhereRaw("LOWER(CAST(nama AS VARCHAR(MAX))) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();


        $row_data = DB::table('gizi_stock')->select('*')
                    ->where('stock', '>', 0);

        if (isset($request->id) && $request->id) {
            $row_data->where('validasi', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->WhereRaw("LOWER(CAST(nama AS VARCHAR(MAX))) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('nama', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseBahanStok($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        );

        return json_encode($data);
    }
    protected function pharseBahanStok($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id' => $value->id,
                'gizibahan_id' => $value->gizibahan_id,
                'gizibahan_sub_id'  =>$value->gizibahan_sub_id,
                'input_id' => $value->id,
                'text' => $value->nama . ' - Stock=' . $value->stock ,
                'nama' => $value->nama,
                'satuan'=>$value->satuan_id,
                'stock' => $value->stock,
            );
        }
        return $res_array;
    }

    public function getGiziMenu(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;


        $num_data = DB::table('gizimenu')->select(['id']);


        if (isset($request->id) && $request->id) {
            $num_data->where('id', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(nama) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(id) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = DB::table('gizimenu')->select('*');

        if (isset($request->id) && $request->id) {
            $row_data->where('id', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(nama) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(id) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('nama', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharsegetGiziMenu($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count'           => $total_count,
            'incomplete_results'    => $incomplete_results,
            'results'               => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharsegetGiziMenu($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id'            => $value->id,
                'nama'          =>$value->nama,
                'text'          => $value->id . ' - ' . $value->nama,
            );
        }
        return $res_array;
    }

    public function getBoga(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;


        $num_data = DB::table('users')->select(['id'])
                ->where("unit",7);


        if (isset($request->id) && $request->id) {
            $num_data->where('id', $request->id)
                        ->where("unit",7);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(name) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(id) like '%" . strtolower($q) . "%'")
                    ->whereRaw("unit=7");
            });

        }
        $total_count = $num_data->count();
        $row_data = DB::table('users')->select('*')
                    ->where("unit",7);

        if (isset($request->id) && $request->id) {
            $row_data->where('id', $request->id)
                    ->whereRaw("unit=7");
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(name) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(id) like '%" . strtolower($q) . "%'")
                    ->whereRaw("unit=7");
            });

        }

        $row_data->orderBy('name', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharsegetBoga($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count'           => $total_count,
            'incomplete_results'    => $incomplete_results,
            'results'               => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharsegetBoga($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id'            => $value->id,
                'nama'          =>$value->name,
                'text'          => $value->id . ' - ' . $value->name,
            );
        }
        return $res_array;
    }




    public function getAsetTrouble(Request $request)
    {
        $d_arr = [];
        $incomplete_results = false;
        $q = $request->input('q', '');
        $limit = $request->input('limit', 5);
        $page = $request->input('page', 1);

        $offset = ($page - 1) * $limit;
        $user = Auth::user();

        if($user->unit== 1 ){
            $num_data = DB::table('vwTrackData')
                ->where(function ($query)
                {
                    $query->where('lbBrgNama', 'like', '%CPU%')
                        ->orWhere('lbBrgNama', 'like', 'monitor%')
                        ->orWhere('lbBrgNama', 'like', '%printer%')
                        ->orWhere('lbBrgNama', 'like', '%ups%')
                        ->orWhere('lbBrgNama', 'like', '%keyboa%')
                        ->orWhere('lbBrgNama', 'like', '%router%')
                        ->orWhere('lbBrgNama', 'like', '%FINGERSPOT%')
                        ->orWhere('lbBrgNama', 'like', '%SWITCH%')
                        ->orWhere('lbBrgNama', 'like', '%SCANNER%')
                        ->orWhere('lbBrgNama', 'like', '%Laptop%')
                        ->orWhere('lbBrgNama', 'like', '%SERVER%');
                })
                ->select('lbId');
        } else {
            $num_data = DB::table('vwTrackData')
                ->where ('lbUnit',$user->unit)
                ->where(function ($query)
                {
                    $query->where('lbBrgNama', 'like', '%CPU%')
                        ->orWhere('lbBrgNama', 'like', 'monitor%')
                        ->orWhere('lbBrgNama', 'like', '%printer%')
                        ->orWhere('lbBrgNama', 'like', '%ups%')
                        ->orWhere('lbBrgNama', 'like', '%keyboa%')
                        ->orWhere('lbBrgNama', 'like', '%router%')
                        ->orWhere('lbBrgNama', 'like', '%FINGERSPOT%')
                        ->orWhere('lbBrgNama', 'like', '%SWITCH%')
                        ->orWhere('lbBrgNama', 'like', '%SCANNER%')
                        ->orWhere('lbBrgNama', 'like', '%Laptop%')
                        ->orWhere('lbBrgNama', 'like', '%SERVER%');
                })
                ->select('lbId');
        }

        if ($request->has('id')) {
            $num_data->where('brgId', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(lbBrgNama) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(brgSN) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(ip) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(lbUnitNama) like '%" . strtolower($q) . "%'");
            });
        }

        $total_count = $num_data->count();

        if($user->unit== 1 )
        {
            $row_data = DB::table('vwTrackData')
                ->where(function ($query)
                {
                    $query->where('lbBrgNama', 'like', '%CPU%')
                        ->orWhere('lbBrgNama', 'like', 'monitor%')
                        ->orWhere('lbBrgNama', 'like', '%printer%')
                        ->orWhere('lbBrgNama', 'like', '%ups%')
                        ->orWhere('lbBrgNama', 'like', '%keyboa%')
                        ->orWhere('lbBrgNama', 'like', '%router%')
                        ->orWhere('lbBrgNama', 'like', '%FINGERSPOT%')
                        ->orWhere('lbBrgNama', 'like', '%SWITCH%')
                        ->orWhere('lbBrgNama', 'like', '%SCANNER%')
                        ->orWhere('lbBrgNama', 'like', '%Laptop%')
                        ->orWhere('lbBrgNama', 'like', '%SERVER%');
                });
        }
        else{
            $row_data = DB::table('vwTrackData')
                ->where ('lbUnit',$user->unit)
                ->where(function ($query)
                {
                    $query->where('lbBrgNama', 'like', '%CPU%')
                        ->orWhere('lbBrgNama', 'like', 'monitor%')
                        ->orWhere('lbBrgNama', 'like', '%printer%')
                        ->orWhere('lbBrgNama', 'like', '%ups%')
                        ->orWhere('lbBrgNama', 'like', '%keyboa%')
                        ->orWhere('lbBrgNama', 'like', '%router%')
                        ->orWhere('lbBrgNama', 'like', '%FINGERSPOT%')
                        ->orWhere('lbBrgNama', 'like', '%SWITCH%')
                        ->orWhere('lbBrgNama', 'like', '%Laptop%')
                        ->orWhere('lbBrgNama', 'like', '%SCANNER%')
                        ->orWhere('lbBrgNama', 'like', '%SERVER%');
                });
        }

        if ($request->has('id'))
        {
            $row_data->where('brgId', $request->id);
        }
        else {
            if($user->unit== 1 ){
                $row_data->where(function ($query) use ($q) {
                    $query->whereRaw("lower(lbBrgNama) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(brgSN) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(ip) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(lbUnitNama) like '%" . strtolower($q) . "%'");
                });
            }
        }

        $row_data->orderBy('lbBrgNama', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();

        if ($items->isNotEmpty()) {
            $d_arr = $this->pharsegetAsetTrouble($items);
            $incomplete_results = true;
        }

        $data = [
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        ];

        return response()->json($data);
    }


    protected function pharsegetAsetTrouble($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id'            => $value->brgId,
                'nama_barang'   => $value->lbBrgNama,
                'unit_id'       => $value->lbUnit,
                'ruangan_id'    => $value->lbRuangan,
                'barang_sn'     => $value->brgSN,
                'text'          => $value->lbBrgNama . ' - ' . $value->lbUnitNama.' - ' . $value->lbRuanganNama . ' - ' . $value->brgSN. ' - ' . $value->ip,
            );
        }
        return $res_array;
    }

    public function getSarprasAsetTrouble(Request $request)
    {
        $d_arr = [];
        $incomplete_results = false;
        $q = $request->input('q', '');
        $limit = $request->input('limit', 5);
        $page = $request->input('page', 1);

        $offset = ($page - 1) * $limit;
        $user = Auth::user();

        if($user->unit== 1 ||$user->unit== 23 ){
            $num_data = DB::table('vwTrackDataSarpras')
                ->select('lbId')
                ->where ('is_atem',2);
        } else {
            $num_data = DB::table('vwTrackDataSarpras')
                ->where ('lbUnit',$user->unit)
                ->where ('is_atem',2)
                ->select('lbId');
        }

        if ($request->has('id')) {
            $num_data->where('brgId', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(lbBrgNama) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(brgSN) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(lbUnitNama) like '%" . strtolower($q) . "%'");
            });
        }

        $total_count = $num_data->count();

        if($user->unit== 1 ||$user->unit== 23 )
        {
            $row_data = DB::table('vwTrackDataSarpras')
            ->where ('is_atem',2);
        }
        else{
            $row_data = DB::table('vwTrackDataSarpras')
                ->where ('lbUnit',$user->unit)
                ->where ('is_atem',2);
        }

        if ($request->has('id'))
        {
            $row_data->where('brgId', $request->id);
        }
        else {
            if($user->unit== 1 ){
                $row_data->where(function ($query) use ($q) {
                    $query->whereRaw("lower(lbBrgNama) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(brgSN) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(lbUnitNama) like '%" . strtolower($q) . "%'");
                });
            }
        }

        $row_data->orderBy('lbBrgNama', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();

        if ($items->isNotEmpty()) {
            $d_arr = $this->pharsegetSarprasAsetTrouble($items);
            $incomplete_results = true;
        }

        $data = [
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        ];

        return response()->json($data);
    }

    protected function pharsegetSarprasAsetTrouble($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id'            => $value->brgId,
                'nama_barang'   => $value->lbBrgNama,
                'unit_id'       => $value->lbUnit,
                'ruangan_id'    => $value->lbRuangan,
                'barang_sn'     => $value->brgSN,
                'text'          => $value->lbBrgNama . ' - ' . $value->lbUnitNama.' - ' . $value->lbRuanganNama . ' - ' . $value->brgSN. ' - ' . $value->ip,
            );
        }
        return $res_array;
    }

    public function getSarprasAsetTroubleMedis(Request $request)
    {
        $d_arr = [];
        $incomplete_results = false;
        $q = $request->input('q', '');
        $limit = $request->input('limit', 5);
        $page = $request->input('page', 1);

        $offset = ($page - 1) * $limit;
        $user = Auth::user();

        $baseQuery = DB::table('vwTrackDataSarpras')
            ->where('is_atem', 1);

        if (!in_array($user->unit, [1, 23])) {
            $baseQuery->where('lbUnit', $user->unit);
        }

        if ($request->has('id')) {
            $baseQuery->where('brgId', $request->id);
        } else {
            $baseQuery->where(function ($query) use ($q) {
                $q = strtolower($q);
                $query->whereRaw("LOWER(lbBrgNama) LIKE ?", ["%$q%"])
                    ->orWhereRaw("LOWER(brgSN) LIKE ?", ["%$q%"])
                    ->orWhereRaw("LOWER(lbUnitNama) LIKE ?", ["%$q%"]);
            });
        }

        // clone untuk total count
        $total_count = (clone $baseQuery)->count();

        // ambil data paginasi
        $items = $baseQuery
            ->orderBy('lbBrgNama', 'ASC')
            ->offset($offset)
            ->limit($limit)
            ->get();

        if ($items->isNotEmpty()) {
            $d_arr = $this->pharsegetSarprasAsetTroubleMedis($items);
            $incomplete_results = true;
        }

        return response()->json([
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        ]);
    }


    protected function pharsegetSarprasAsetTroubleMedis($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id'            => $value->brgId,
                'nama_barang'   => $value->lbBrgNama,
                'unit_id'       => $value->lbUnit,
                'ruangan_id'    => $value->lbRuangan,
                'barang_sn'     => $value->brgSN,
                'text'          => $value->lbBrgNama . ' - ' . $value->lbUnitNama.' - ' . $value->lbRuanganNama . ' - ' . $value->brgSN. ' - ' . $value->ip,
            );
        }
        return $res_array;
    }


    public function getPegawai(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;


        $num_data = DB::table('pegawai')->select(['id']);


        if (isset($request->id) && $request->id) {
            $num_data->where('nama', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(nama) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(id) like '%" . strtolower($q) . "%'");
            });

        }
        $total_count = $num_data->count();
        $row_data = DB::table('pegawai')->select('*');


        if (isset($request->id) && $request->id) {
            $row_data->where('nama', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(nama) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(id) like '%" . strtolower($q) . "%'");
            });

        }

        $row_data->orderBy('nama', 'ASC');
        $row_data->offset($offset)->limit($limit);


        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharsegetPegawai($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count'           => $total_count,
            'incomplete_results'    => $incomplete_results,
            'results'               => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharsegetPegawai($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id'            => $value->id,
                'nama'          => $value->nama,
                'text'          => $value->id . ' - ' . $value->nama,
            );
        }
        return $res_array;
    }
    public function getTroubleFaktor(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;


        $num_data = DB::table('itTrouble_faktor')->select(['nama'])
                                                ->where('aktif',1);

        if (isset($request->id) && $request->id) {
            $num_data->where('nama', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(nama) like '%" . strtolower($q) . "%'")->where('aktif',1);
            });
        }
        $total_count = $num_data->count();
        $row_data = DB::table('itTrouble_faktor')->select('*')->where('aktif',1);

        if (isset($request->id) && $request->id) {
            $row_data->where('nama', $request->id)->where('aktif',1);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
        }
        $row_data->orderBy('id', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharsegetTroubleFaktor($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count'           => $total_count,
            'incomplete_results'    => $incomplete_results,
            'results'               => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharsegetTroubleFaktor($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id'                => $value->id,
                'nama'              => $value->nama,
                'text'              => $value->id . ' - ' . $value->nama,
            );
        }
        return $res_array;
    }



    public function getGiziPermintaan(Request $request)
    {
        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;


        $num_data = DB::table('GiziMenuKs')->select(['nama']);

        if (isset($request->id) && $request->id) {
            $num_data->where('nama', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(nama) like '%" . strtolower($q) . "%'")
                            ->orWhereRaw("lower(id) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = DB::table('GiziMenuKs')->select('*');

        if (isset($request->id) && $request->id) {
            $row_data->where('nama', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
        }
        $row_data->orderBy('id', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharsegetGiziPermintaan($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count'           => $total_count,
            'incomplete_results'    => $incomplete_results,
            'results'               => $d_arr,
        );

        return json_encode($data);


    }

    protected function pharsegetGiziPermintaan($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id'            => $value->id,
                'nama'          =>$value->nama,
                'hpp'           =>$value->hpp,
                'harga'         =>$value->harga_jual,
                'text'          => $value->id . ' - ' . $value->nama.'-'.$value->harga_jual,
            );
        }
        return $res_array;
    }


    public function getPermintaanERM(Request $request)

    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;



        $num_data = DB::connection('sqlsrv_ri')
        ->table('RE_ERM_REQ_LABRAD')
        ->leftjoin('simksh3_prod.dbo.ERM_RADIOLOGY', 'RE_ERM_REQ_LABRAD.TRANS', '=', 'simksh3_prod.dbo.ERM_RADIOLOGY.idPerm')
        ->select('RE_ERM_REQ_LABRAD.TRANS','RE_ERM_REQ_LABRAD.ORDER_LABRAD_ID', 'RE_ERM_REQ_LABRAD.IS_LABORAT',
                'RE_ERM_REQ_LABRAD.PASIEN','RE_ERM_REQ_LABRAD.KD_PASIEN', 'RE_ERM_REQ_LABRAD.TANGGAL_PERMINTAAN','RE_ERM_REQ_LABRAD.STATUS','simksh3_prod.dbo.ERM_RADIOLOGY.idBilling',
        )
        ->groupBy('RE_ERM_REQ_LABRAD.TRANS','RE_ERM_REQ_LABRAD.ORDER_LABRAD_ID', 'RE_ERM_REQ_LABRAD.IS_LABORAT',
                'RE_ERM_REQ_LABRAD.PASIEN','RE_ERM_REQ_LABRAD.KD_PASIEN', 'RE_ERM_REQ_LABRAD.TANGGAL_PERMINTAAN','RE_ERM_REQ_LABRAD.STATUS','simksh3_prod.dbo.ERM_RADIOLOGY.idBilling',
        )
        ->where('RE_ERM_REQ_LABRAD.IS_LABORAT', '=', 0);
        // ->whereIn('RE_ERM_REQ_LABRAD.STATUS', ['1']);

        $num_data->where(function ($query) use ($q) {
            $query->whereRaw("lower(TRANS) like '%" . strtolower($q) . "%'")
                ->orWhereRaw("lower(PASIEN) like '%" . strtolower($q) . "%'");
        });

        $total_count = $num_data->count();

        $row_data = DB::connection('sqlsrv_ri')
        ->table('RE_ERM_REQ_LABRAD')
        ->leftjoin('simksh3_prod.dbo.ERM_RADIOLOGY', 'RE_ERM_REQ_LABRAD.TRANS', '=', 'simksh3_prod.dbo.ERM_RADIOLOGY.idPerm')
        ->select('RE_ERM_REQ_LABRAD.TRANS','RE_ERM_REQ_LABRAD.ORDER_LABRAD_ID', 'RE_ERM_REQ_LABRAD.IS_LABORAT',
                'RE_ERM_REQ_LABRAD.PASIEN','RE_ERM_REQ_LABRAD.KD_PASIEN', 'RE_ERM_REQ_LABRAD.TANGGAL_PERMINTAAN','RE_ERM_REQ_LABRAD.STATUS','simksh3_prod.dbo.ERM_RADIOLOGY.idBilling',
        )
        ->groupBy('RE_ERM_REQ_LABRAD.TRANS','RE_ERM_REQ_LABRAD.ORDER_LABRAD_ID', 'RE_ERM_REQ_LABRAD.IS_LABORAT',
                'RE_ERM_REQ_LABRAD.PASIEN','RE_ERM_REQ_LABRAD.KD_PASIEN', 'RE_ERM_REQ_LABRAD.TANGGAL_PERMINTAAN','RE_ERM_REQ_LABRAD.STATUS','simksh3_prod.dbo.ERM_RADIOLOGY.idBilling',
        )
        ->where('RE_ERM_REQ_LABRAD.IS_LABORAT', '=', 0);
        // ->whereIn('RE_ERM_REQ_LABRAD.STATUS', ['1']);

        $row_data->where(function ($query) use ($q) {
            $query->whereRaw("lower(TRANS) like '%" . strtolower($q) . "%'")
                ->orWhereRaw("lower(PASIEN) like '%" . strtolower($q) . "%'");
        });

        $row_data->orderBy('ORDER_LABRAD_ID', 'ASC');
        $row_data->offset($offset)->limit($limit);


        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseGetPermintaanERM($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count'           => $total_count,
            'incomplete_results'    => $incomplete_results,
            'results'               => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharseGetPermintaanERM($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id'            => $value->ORDER_LABRAD_ID,
                'nama'          => $value->TRANS,
                'nobilling'     => $value->idBilling,
                'namapas'       => $value->PASIEN,
                'normpas'       => $value->KD_PASIEN,
                'tglperm'       => date('Y-m-d', strtotime($value->TANGGAL_PERMINTAAN)),
                'text'          => 'Nomor : '.$value->TRANS . ', Pasien : ' . $value->PASIEN. ', Tanggal Permintaan : ' .date('d-m-Y', strtotime($value->TANGGAL_PERMINTAAN)),
            );
        }
        return $res_array;
    }

    public function getDetailProduk(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';
        $ID = (isset($request->ID)) ? $request->ID : '';

        $offset = ($page - 1) * $limit;


        $num_data = DB::connection('sqlsrv_ri')
        ->table('RE_ERM_REQ_LABRAD_DETAIL')
        ->select('RE_ERM_REQ_LABRAD_DETAIL.TRANS','RE_ERM_REQ_LABRAD_DETAIL.ORDER_ID','RE_ERM_REQ_LABRAD_DETAIL.REQ_LABRAD_ID', 'RE_ERM_REQ_LABRAD_DETAIL.IS_LABORAT',
                'RE_ERM_REQ_LABRAD_DETAIL.PRODUK','RE_ERM_REQ_LABRAD_DETAIL.KODE_PRODUK',
        )
        ->groupBy('RE_ERM_REQ_LABRAD_DETAIL.TRANS','RE_ERM_REQ_LABRAD_DETAIL.ORDER_ID','RE_ERM_REQ_LABRAD_DETAIL.REQ_LABRAD_ID', 'RE_ERM_REQ_LABRAD_DETAIL.IS_LABORAT',
                'RE_ERM_REQ_LABRAD_DETAIL.PRODUK','RE_ERM_REQ_LABRAD_DETAIL.KODE_PRODUK',
        )
        ->where('RE_ERM_REQ_LABRAD_DETAIL.TRANS', '=', $ID)
        ->where('RE_ERM_REQ_LABRAD_DETAIL.IS_LABORAT', '=', 0);


        if (isset($request->id) && $request->id) {
            $num_data->where('KODE_PRODUK', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(TRANS) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(PRODUK) like '%" . strtolower($q) . "%'");
            });

        }
        $total_count = $num_data->count();
        $row_data = DB::connection('sqlsrv_ri')
        ->table('RE_ERM_REQ_LABRAD_DETAIL')
        ->select('RE_ERM_REQ_LABRAD_DETAIL.TRANS','RE_ERM_REQ_LABRAD_DETAIL.ORDER_ID','RE_ERM_REQ_LABRAD_DETAIL.REQ_LABRAD_ID', 'RE_ERM_REQ_LABRAD_DETAIL.IS_LABORAT',
                'RE_ERM_REQ_LABRAD_DETAIL.PRODUK','RE_ERM_REQ_LABRAD_DETAIL.KODE_PRODUK','RE_ERM_REQ_LABRAD_DETAIL.STATUS',
        )
        ->groupBy('RE_ERM_REQ_LABRAD_DETAIL.TRANS','RE_ERM_REQ_LABRAD_DETAIL.ORDER_ID','RE_ERM_REQ_LABRAD_DETAIL.REQ_LABRAD_ID', 'RE_ERM_REQ_LABRAD_DETAIL.IS_LABORAT',
                'RE_ERM_REQ_LABRAD_DETAIL.PRODUK','RE_ERM_REQ_LABRAD_DETAIL.KODE_PRODUK','RE_ERM_REQ_LABRAD_DETAIL.STATUS',
        )
        ->where('RE_ERM_REQ_LABRAD_DETAIL.TRANS', '=', $ID)
        // ->where('RE_ERM_REQ_LABRAD_DETAIL.STATUS', '=', 1)
        ->where('RE_ERM_REQ_LABRAD_DETAIL.IS_LABORAT', '=', 0);


        if (isset($request->id) && $request->id) {
            $row_data->where('KODE_PRODUK', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(TRANS) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(PRODUK) like '%" . strtolower($q) . "%'");
            });

        }

        $row_data->orderBy('ORDER_ID', 'ASC');
        $row_data->offset($offset)->limit($limit);


        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseGetDetailProduk($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count'           => $total_count,
            'incomplete_results'    => $incomplete_results,
            'results'               => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharseGetDetailProduk($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id'            => $value->KODE_PRODUK,
                'nomerurut'     => $value->ORDER_ID,
                'nama'          => $value->PRODUK,
                'text'          => $value->TRANS . ' - ' . $value->PRODUK,
            );
        }
        return $res_array;
    }

    public function getDataPermintaan(Request $request)
    {
        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';
        $where = (isset($request->ID)) ? $request->ID : '';
        $tgl = (isset($request->tgl)) ? $request->tgl : date('Y-m-d');

        $offset = ($page - 1) * $limit;
        $row_data = DB::connection('sqlsrv_bill')
            ->table('TRANSAKSIPASIEND')
            ->join('TRANSAKSIPASIEN', 'TRANSAKSIPASIEN.FTNO_TRANSAKSI', '=', 'TRANSAKSIPASIEND.FDTNO_TRANSAKSI')
            ->join('PASIEN', 'PASIEN.KD_PASIEN', '=', 'TRANSAKSIPASIEN.FTKD_PASIEN')
            // ->leftjoin('RAD_HASIL', 'TRANSAKSIPASIEN.FTNO_TRANSAKSI', '=', 'RAD_HASIL.MRHNO_TRANSAKSI')
            ->select('FDTNO_TRANSAKSI', 'FDTNOMER',
                    'FDTTGL_TRANSAKSI', 'FDTKD_PRODUK', 'FDTKDPRODUKN', 'FDTJENISTRANSAKSI',
                    'FDTKD_UNIT', 'FDTTGL_BERLAKU', 'FTNO_TRANSAKSI',
                    'FTKD_PASIEN', 'FKUNCI', 'KD_PASIEN',
                    'NAMAPASIEN', 'TGL_LAHIR', 'ALAMAT'
                    )
            ->groupBy(
                'FDTNO_TRANSAKSI', 'FDTNOMER',
                'FDTTGL_TRANSAKSI', 'FDTKD_PRODUK', 'FDTKDPRODUKN', 'FDTJENISTRANSAKSI',
                'FDTKD_UNIT', 'FDTTGL_BERLAKU', 'FTNO_TRANSAKSI',
                'FTKD_PASIEN', 'FKUNCI', 'KD_PASIEN',
                'NAMAPASIEN', 'TGL_LAHIR', 'ALAMAT'
            )
            ->where('FDTKD_UNIT', '=', 'PK019')
            ->where('FDTKDPRODUKN', 'not like', '%BIAYA%')
            ->where('FTKD_PASIEN', '=', $where)
            // ->where('FDTTGL_TRANSAKSI', '=', $tgl)
            ->whereBetween('FDTTGL_TRANSAKSI', [
                \Carbon\Carbon::parse($tgl)->subDays(3)->startOfDay()->format('Y-m-d H:i:s'),
                \Carbon\Carbon::parse($tgl)->addDay()->endOfDay()->format('Y-m-d H:i:s')
            ])
            ->where('FDTJENISTRANSAKSI', '=', 'DB');


        if (isset($request->FDTNO_TRANSAKSI) && $request->FDTNO_TRANSAKSI) {
            $row_data->where('FDTNO_TRANSAKSI', $request->FDTNO_TRANSAKSI);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(NAMAPASIEN) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(KD_PASIEN) like '%" . strtolower($q) . "%'");
            });

        }

        $row_data->orderBy('FDTNO_TRANSAKSI', 'DESC');
        $row_data->offset($offset)->limit($limit);

        $total_count = $row_data->count();
        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseGetDataPermintaan($items);

            $incomplete_results = true;
        }
        $data = array(
            'total_count'           => $total_count,
            'incomplete_results'    => $incomplete_results,
            'results'               => $d_arr,
        );


        return json_encode($data);
    }

    protected function pharseGetDataPermintaan($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id'            => $value->FDTNO_TRANSAKSI . ' - ' . $value->FDTNOMER,
                'no'            => $value->FDTNOMER,
                'nama'          => $value->NAMAPASIEN,
                'notrans'       => $value->FDTNO_TRANSAKSI,
                'tglmasuk'      => $value->FDTTGL_TRANSAKSI,
                'kdbilling'     => $value->FDTKD_PRODUK,
                'kdbillingn'    => $value->FDTKDPRODUKN,
                'unit'          => $value->FDTKD_UNIT,
                'text'          => $value->FDTNO_TRANSAKSI . ' - ' . $value->KD_PASIEN . ' - ' . date('Y-m-d', strtotime($value->FDTTGL_TRANSAKSI)) . ' - ' . $value->NAMAPASIEN. ' - ' . $value->FDTKDPRODUKN,
            );
        }
        return $res_array;
    }

    public function getDataStudy(Request $request)
    {
        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;

            $apiUrl1 = 'http://53.2.0.8:8042/studies';
            $username = 'KSHSEMARANG';
            $password = 'Ksh3sm12g';

            $credentials = base64_encode($username . ':' . $password);

            $ch = curl_init($apiUrl1);


            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Authorization: Basic ' . $credentials,
            ));

            $response = curl_exec($ch);
            $res = json_decode($response, true);

            curl_close($ch);
            $study = [];
            foreach ($res as $key => $r) {
                $ch1= curl_init('http://53.2.0.8:8042/studies/'.$r);

                curl_setopt($ch1, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch1, CURLOPT_HTTPHEADER, array(
                    'Authorization: Basic ' . $credentials,
                ));

                $response1 = curl_exec($ch1);
                $res1 = json_decode($response1, true);
                array_push($study, $res1);
            }

        $row_data = collect($study);

            if (isset($request->ID) && $request->ID) {
                $row_data = $row_data->where('ID', $request->ID);
            } else {
                // $row_data = $row_data->filter(function ($item) use ($q) {
                    $row_data = $row_data->filter(function ($item) use ($q) {
                    return (stripos($item['PatientMainDicomTags']['PatientName'], $q) !== false) || (stripos($item['MainDicomTags']['StudyDescription'], $q) !== false);
                });
            }

            $row_data = $row_data->sortByDesc(function ($item) {
                return $item['MainDicomTags']['StudyDate'];
            })->splice($offset, $limit);

            $total_count = $row_data->count();
            $items = $row_data->values()->all();
            if (count($items) > 0) {
                $d_arr = $this->pharseGetDataStudy($items);
                $incomplete_results = true;
            }
            $data = array(
                'total_count'           => $total_count,
                'incomplete_results'    => $incomplete_results,
                'results'               => $d_arr,
            );


        return json_encode($data);
    }

    protected function pharseGetDataStudy($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id'   => $value['ID'],
                'nama' => $value['PatientMainDicomTags']['PatientName'],
                'norm' => $value['PatientMainDicomTags']['PatientID'],
                'text' => $value['PatientMainDicomTags']['PatientID'] . ' - ' . $value['PatientMainDicomTags']['PatientName'] . ' - ' . $value['MainDicomTags']['StudyDescription'],
            );
        }
        return $res_array;
    }

    public function getDataSeries(Request $request)
    {
        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';
        $where = (isset($request->where)) ? $request->where : '';

        $offset = ($page - 1) * $limit;

        $apiUrl1 = 'http://53.2.0.8:8042/series';
            $username = 'KSHSEMARANG';
            $password = 'Ksh3sm12g';

            $credentials = base64_encode($username . ':' . $password);

            $ch = curl_init($apiUrl1);

            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Authorization: Basic ' . $credentials,
            ));

            $response = curl_exec($ch);
            $res = json_decode($response, true);

            curl_close($ch);
            $series = [];
            foreach ($res as $key => $r) {
                $ch1= curl_init('http://53.2.0.8:8042/series/'.$r);

                curl_setopt($ch1, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch1, CURLOPT_HTTPHEADER, array(
                    'Authorization: Basic ' . $credentials,
                ));

                $response1 = curl_exec($ch1);
                $res1 = json_decode($response1, true);
                array_push($series, $res1);
            }

        $row_data = collect($series);

        if ($where != '') {
            if (isset($request->ID) && $request->ID) {
                $row_data = $row_data->where('ID', $request->ID);
            } else {
                $row_data = $row_data->filter(function ($item) use ($q, $where) {
                    return ((stripos($item['MainDicomTags']['SeriesDescription'], $q) !== false || stripos($item['MainDicomTags']['StationName'], $q) !== false)) && $item['ParentStudy'] == $where;
                });
            }

            $row_data = $row_data->sortByDesc(function ($item) {
                return $item['MainDicomTags']['SeriesDate'];
            })->splice($offset, $limit);

            $total_count = $row_data->count();
            $items = $row_data->values()->all();
            if (count($items) > 0) {
                $d_arr = $this->pharseGetDataSeries($items);
                $incomplete_results = true;
            }
            $data = array(
                'total_count'           => $total_count,
                'incomplete_results'    => $incomplete_results,
                'results'               => $d_arr,
            );
        }
        else{
            $data = array(
                'total_count'           => 0,
                'incomplete_results'    => false,
                'results'               => [],
            );
        }

        return json_encode($data);
    }

    protected function pharseGetDataSeries($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id'        => $value['ID'],
                'nama'      => $value['MainDicomTags']['SeriesDescription'],
                'instances' => $value['Instances'],
                'text'      => $value['MainDicomTags']['SeriesNumber'] . ' - ' . $value['MainDicomTags']['SeriesDescription'] . ' - ' . $value['MainDicomTags']['StationName'],
            );
        }
        return $res_array;
    }



    public function getAlat(Request $request)
    {
        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';
        $where = (isset($request->where)) ? $request->where : 'ITKSH3SMG';

        $offset = ($page - 1) * $limit;

        $num_data = DB::table('RAD_BACA')->select(['idBaca'])->where('patIdBaca', '=', $where);

        if (isset($request->id) && $request->id) {
            $num_data->where('idBaca', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(patNmBaca) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(idBaca) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = DB::table('RAD_BACA')->select('*')->where('patIdBaca', '=', $where);

        if (isset($request->id) && $request->id) {
            $row_data->where('idBaca', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(patNmBaca) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(idBaca) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('stuDateBaca', 'DESC');
        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseAlat($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count'           => $total_count,
            'incomplete_results'    => $incomplete_results,
            'results'               => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharseAlat($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id'      => $value->idBaca,
                'idpas'   => $value->patIdBaca,
                'nama'    => $value->patNmBaca,
                'text'    => $value->idBaca . ' - ' . $value->patIdBaca . ' - ' . $value->patNmBaca,
            );
        }
        return $res_array;

    }

    public function getLinenBahan(Request $request)
    {
        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;

        $num_data = DB::table('linenBahanSub')->select(['bahan_nama_sub']);

        if (isset($request->id) && $request->id) {
            $num_data->where('id', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(bahan_nama_sub) like '%" . strtolower($q) . "%'")
                    //->orWhereRaw("lower(kode) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(id) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = DB::table('linenBahanSub')->select('*');

        if (isset($request->id) && $request->id) {
            $row_data->where('id', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(bahan_nama_sub) like '%" . strtolower($q) . "%'")
                    //->orWhereRaw("lower(kode) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(id) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('bahan_nama_sub', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseLinenBahan($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count'           => $total_count,
            'incomplete_results'    => $incomplete_results,
            'results'               => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharseLinenBahan($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id'            => $value->id,
                'nama'          =>$value->bahan_nama_sub,
                'bahan_id'      =>$value->linenBahan_kode,
                'text'          => $value->id . ' - ' . $value->bahan_nama_sub,
            );
        }
        return $res_array;
    }



    public function getLinenJenis(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;


        $num_data = DB::table('linenJenisSub')->select(['jenis_nama_sub']);


        if (isset($request->id) && $request->id) {
            $num_data->where('id', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(jenis_nama_sub) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(id) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = DB::table('linenJenisSub')->select('*');

        if (isset($request->id) && $request->id) {
            $row_data->where('id', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(jenis_nama_sub) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(id) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('jenis_nama_sub', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseLinenJenis($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count'           => $total_count,
            'incomplete_results'    => $incomplete_results,
            'results'               => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharseLinenJenis($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id'            => $value->id,
                'jenis_id'      =>$value->linenJenis_kode,
                'ukuran'        =>$value->ukuran,
                'nama'          =>$value->jenis_nama_sub,
                'golongan_id'   =>$value->golongan_id,
                'text'          => $value->id . ' - ' . $value->jenis_nama_sub. ' - ' . $value->ukuran,
            );
        }
        return $res_array;
    }

    // public function getLinenJenisStock(Request $request)
    // {

    //     $d_arr = [];
    //     $incomplete_results = false;
    //     $q = (isset($request->q)) ? $request->q : '';
    //     $limit =  (isset($request->limit)) ? $request->limit : '5';
    //     $page = (isset($request->page)) ? $request->page : '1';

    //     $offset = ($page - 1) * $limit;
    //     $user = Auth::user();

    //     if($user->unit== 1 ||$user->unit== 36){

    //     $num_data = DB::table('vwLinenStockUnit')->select(['jenis_nama_sub'])
    //                 ->where('unit_id',36)
    //                 ->where('qty', '>', 0)
    //                 ->where('status',1);
    //     }
    //     else{
    //         $num_data = DB::table('vwLinenStockUnit')
    //                         ->select(['jenis_nama_sub'])
    //                         ->where('qty', '>', 0)
    //                         ->where('unit_id',$user->unit)
    //                         ->where('status',1);
    //     }

    //     if (isset($request->id) && $request->id) {
    //         $num_data->where('id', $request->id);
    //     } else {
    //         $num_data->where(function ($query) use ($q) {
    //             $query->whereRaw("lower(jenis_nama_sub) like '%" . strtolower($q) . "%'")
    //                 ->orWhereRaw("lower(id) like '%" . strtolower($q) . "%'");
    //         });
    //     }
    //     if (isset($request->jenis_sub_id) && isset($request->unit_id)) {
    //         $num_data->where('jenis_sub_id', $request->jenis_sub_id)
    //                  ->where('unit_id', $request->unit_id);
    //     } else {
    //         if (isset($request->jenis_sub_id)) {
    //             $num_data->where('jenis_sub_id', $request->jenis_sub_id);
    //         }
    //         if (isset($request->unit_id)) {
    //             $num_data->where('unit_id', $request->unit_id);
    //         }
    //     }

    //     $total_count = $num_data->count();
    //     if($user->unit== 1 ||$user->unit== 36){
    //         $row_data = DB::table('vwLinenStockUnit')->select('*')
    //         ->where('unit_id',36)
    //         ->where('qty', '>', 0)
    //         ->where('status',1);
    //     }
    //     else{
    //         $row_data = DB::table('vwLinenStockUnit')->select('*')
    //                         ->where('unit_id',$user->unit)
    //                         ->where('qty', '>', 0)
    //                         ->where('status',1);
    //     }


    //     if (isset($request->id) && $request->id) {
    //         $row_data->where('id', $request->id)
    //                 ->where('status',1);
    //     } else {
    //         $row_data->where(function ($query) use ($q) {
    //             $query->whereRaw("lower(jenis_nama_sub) like '%" . strtolower($q) . "%'")
    //                 ->orWhereRaw("lower(id) like '%" . strtolower($q) . "%'");
    //         });
    //     }

    //     $row_data->orderBy('jenis_nama_sub', 'ASC');
    //     $row_data->offset($offset)->limit($limit);

    //     $items = $row_data->get();
    //     if (count($items) > 0) {
    //         $d_arr = $this->pharseLinenJenisStock($items);
    //         $incomplete_results = true;
    //     }
    //     $data = array(
    //         'total_count'           => $total_count,
    //         'incomplete_results'    => $incomplete_results,
    //         'results'               => $d_arr,
    //     );

    //     return json_encode($data);
    // }

    public function getLinenJenisStock(Request $request)
    {
        $d_arr = [];
        $incomplete_results = false;
        $q = $request->get('q', '');
        $limit = $request->get('limit', 5);
        $page = $request->get('page', 1);

        $offset = ($page - 1) * $limit;
        $user = Auth::user();

        $baseQuery = DB::table('vwLinenStockUnit')
                    ->where('qty', '>', 0)
                    ->where('status', 1);

        if ($user->unit == 1 || $user->unit == 36) {
            $baseQuery->where('unit_id', 36);
        } else {
            $baseQuery->where('unit_id', $user->unit);
        }

        if ($request->filled('jenis_sub_id') && $request->filled('unit_id')) {
            $baseQuery->where('jenis_sub_id', $request->jenis_sub_id)
                    ->where('unit_id', $request->unit_id);
        } else {
            if ($request->filled('jenis_sub_id')) {
                $baseQuery->where('jenis_sub_id', $request->jenis_sub_id);
            }
            if ($request->filled('unit_id')) {
                $baseQuery->where('unit_id', $request->unit_id);
            }
        }

        if ($request->filled('id')) {
            $baseQuery->where('id', $request->id);
        } else {
            $baseQuery->where(function ($query) use ($q) {
                $query->whereRaw("lower(jenis_nama_sub) like ?", ['%' . strtolower($q) . '%'])
                    ->orWhereRaw("lower(id) like ?", ['%' . strtolower($q) . '%']);
            });
        }

        $total_count = $baseQuery->count();

        $items = $baseQuery->select('*')
                        ->orderBy('jenis_nama_sub', 'ASC')
                        ->offset($offset)
                        ->limit($limit)
                        ->get();

        if ($items->isNotEmpty()) {
            $d_arr = $this->pharseLinenJenisStock($items);
            $incomplete_results = true;
        }

        $data = [
            'total_count'           => $total_count,
            'incomplete_results'    => $incomplete_results,
            'results'               => $d_arr,
        ];

        return response()->json($data);
    }


    protected function pharseLinenJenisStock($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $text = '';
            if ($value->pinjam == 0) {
                $text = $value->id . ' - ' . $value->jenis_nama_sub . ' - ' . $value->ukuran . ' - ' . $value->qty;
            } else {
                $text = $value->id . ' - ' . $value->jenis_nama_sub . ' - ' . $value->ukuran . ' - ' . $value->qty . '-' . $value->ket . '-' . $value->unit_pinjam_nama;
            }

            $res_array[] = array(
                'id' => $value->id,
                'unit' => $value->unit_id,
                'jenis_sub_id' => $value->jenis_sub_id,
                'jenis_id' => $value->jenis_id,
                'ukuran' => $value->ukuran,
                'nama' => $value->jenis_nama_sub,
                'harga'         =>$value->harga,
                'qty' => $value->qty,
                'text' => $text,
            );
        }
        return $res_array;
    }

    public function getLinenJenisStock2(Request $request)
    {
        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';
        $unitId = $request->input('unit_id'); // Get unit_id from request

        $offset = ($page - 1) * $limit;
        $user = Auth::user();

        $num_data = DB::table('vwLinenStockUnit')
                    ->select(['jenis_nama_sub'])
                    ->where('qty', '>', 0)
                    ->where('status', 1);

        if ($user->unit != 1 && $user->unit != 36) {
            $num_data->where('unit_id', $user->unit);
        } elseif ($unitId) {
            $num_data->where('unit_id', $unitId);
        }

        if (isset($request->id) && $request->id) {
            $num_data->where('id', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(jenis_nama_sub) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(id) like '%" . strtolower($q) . "%'");
            });
        }

        $total_count = $num_data->count();

        $row_data = DB::table('vwLinenStockUnit')
                    ->select('*')
                    ->where('qty', '>', 0)
                    ->where('status', 1);

        if ($user->unit != 1 && $user->unit != 36) {
            $row_data->where('unit_id', $user->unit);
        } elseif ($unitId) {
            $row_data->where('unit_id', $unitId);
        }

        if (isset($request->id) && $request->id) {
            $row_data->where('id', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(jenis_nama_sub) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(id) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('jenis_nama_sub', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseLinenJenisStock($items);
            $incomplete_results = true;
        }

        $data = array(
            'total_count'           => $total_count,
            'incomplete_results'    => $incomplete_results,
            'results'               => $d_arr,
        );

        return json_encode($data);
    }
    protected function pharseLinenJenisStock2($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $text = '';
            if ($value->pinjam == 0) {
                $text = $value->id . ' - ' . $value->jenis_nama_sub . ' - ' . $value->ukuran . ' - ' . $value->qty;
            } else {
                $text = $value->id . ' - ' . $value->jenis_nama_sub . ' - ' . $value->ukuran . ' - ' . $value->qty . '-' . $value->ket . '-' . $value->unit_pinjam_nama;
            }

            $res_array[] = array(
                'id' => $value->id,
                'jenis_sub_id' => $value->jenis_sub_id,
                'jenis_id' => $value->jenis_id,
                'ukuran' => $value->ukuran,
                'nama' => $value->jenis_nama_sub,
                'harga'         =>$value->harga,
                'qty' => $value->qty,
                'text' => $text,
            );
        }
        return $res_array;
    }



    public function getLinenFormula(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;


        $num_data = DB::table('linenFormula')->select(['formula_nama']);


        if (isset($request->id) && $request->id) {
            $num_data->where('id', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(formula_nama) like '%" . strtolower($q) . "%'")
                    //->orWhereRaw("lower(kode) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(id) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = DB::table('linenFormula')->select('*');

        if (isset($request->id) && $request->id) {
            $row_data->where('id', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(formula_nama) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(id) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('formula_nama', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseLinenFormula($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count'           => $total_count,
            'incomplete_results'    => $incomplete_results,
            'results'               => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharseLinenFormula($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id'            => $value->id,
                'nama'          =>$value->formula_nama,
                'formula_kode'  =>$value->kode,
                'text'          => $value->id . ' - ' . $value->formula_nama,
            );
        }
        return $res_array;
    }

    public function getLinenMesin(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';

        $jenis_mesin = $request->input('jenis', '');

        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;


        $num_data = DB::table('linenMesin')->select(['mesin_nama']);


        if (isset($request->id) && $request->id) {
            $num_data->where('id', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(mesin_nama) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(id) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = DB::table('linenMesin')->select('*');

        if (!empty($jenis_mesin)) {
            if ($jenis_mesin == 'cuci') {
                $row_data->where('mesin_nama', 'like', '%cuci%');
            } elseif ($jenis_mesin == 'kering') {
                $row_data->where('mesin_nama', 'like', '%pengering%');
            }
        }


        if (isset($request->id) && $request->id) {
            $row_data->where('id', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(mesin_nama) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(id) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('mesin_nama', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseLinenMesin($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count'           => $total_count,
            'incomplete_results'    => $incomplete_results,
            'results'               => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharseLinenMesin($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id'            => $value->id,
                'nama'          =>$value->mesin_nama,
                'mesin_kode'    =>$value->mesin_kode,
                'text'          => $value->id . ' - ' . $value->mesin_nama,
            );
        }
        return $res_array;
    }

  public function getTemplateRadiologi(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;

        $num_data = DB::table('TEMPLATE_RADIOLOGY')->select(['nmTemplate']);

        if (isset($request->id) && $request->id) {
            $num_data->where('nmTemplate', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(nmTemplate) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = DB::table('TEMPLATE_RADIOLOGY')->select('*');

        if (isset($request->id) && $request->id) {
            $row_data->where('nmTemplate', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(nmTemplate) like '%" . strtolower($q) . "%'");
            });
        }
        $row_data->orderBy('nmTemplate', 'DESC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseTemplateRadiologi($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count'           => $total_count,
            'incomplete_results'    => $incomplete_results,
            'results'               => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharseTemplateRadiologi($items)
        {
            $res_array = [];
            foreach ($items as $value) {
                $res_array[] = array(
                    'id'                => $value->idTemp,
                    'nama'              => $value->nmTemplate,
                    'templ'             => $value->template,
                    'text'              => $value->nmTemplate,
                );
            }
            return $res_array;
        }


    public function getPpiJenis(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;

            $num_data = PpiJenis::select(['id']);
            $num_data->where('aktif', 1);

            if (isset($request->id) && $request->id) {
                $num_data->where('id', $request->id);
            } else {
                $num_data->where(function ($query) use ($q) {
                    $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
                });
            }
            $total_count = $num_data->count();
            $row_data = PpiJenis::select('*');
            $row_data->where('aktif', 1);

            if (isset($request->id) && $request->id) {
                $row_data->where('id', $request->id);
            } else {
                $row_data->where(function ($query) use ($q) {
                    $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
                });
            }

            $row_data->orderBy('id', 'ASC');
            $row_data->offset($offset)->limit($limit);

            $items = $row_data->get();
            if (count($items) > 0) {
                $d_arr = $this->pharsePpiJenis($items);
                $incomplete_results = true;
            }
            $data = array(
                'total_count' => $total_count,
                'incomplete_results' => $incomplete_results,
                'results' => $d_arr,
            );

            return json_encode($data);
    }

    protected function pharsePpiJenis($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id' => $value->id,
                'text' => $value->nama,
                'id' => $value->id,
            );
        }
        return $res_array;
    }

    public function getPpiJenisSub(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;


        $num_data = PpiJenisSub::select(['id']);
        $num_data->where('aktif', 1);

        if (isset($request->id) && $request->id) {
            $num_data->where('id', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower( jenis_nama_sub) like '%" . strtolower($q) . "%'");
            });
            $num_data->where('jenis_id', $request->jenis_id);
        }
        $total_count = $num_data->count();
        $row_data = PpijenisSub::select('*');
        $row_data->where('aktif', 1);

        if (isset($request->id) && $request->id) {
            $row_data->where('id', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower( jenis_nama_sub) like '%" . strtolower($q) . "%'");
            });
            $row_data->where('jenis_id', $request->jenis_id);
        }

        $row_data->orderBy('id', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharsePpiJenisSub($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharsePpiJenisSub($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id' => $value->id,
                'text' => $value-> jenis_nama_sub,
                'id' => $value->id,
                'nama' => $value->jenis_nama_sub,
            );
        }
        return $res_array;
    }


    public function getPpiTindakan(Request $request){

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;

            $num_data = PpiTindakan::select(['id']);
            $num_data->where('aktif', 1);

            if (isset($request->id) && $request->id) {
                $num_data->where('id', $request->id);
            } else {
                $num_data->where(function ($query) use ($q) {
                    $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
                });
            }
            $total_count = $num_data->count();
            $row_data = PpiTindakan::select('*');
            $row_data->where('aktif', 1);

            if (isset($request->id) && $request->id) {
                $row_data->where('id', $request->id);
            } else {
                $row_data->where(function ($query) use ($q) {
                    $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
                });
            }

            $row_data->orderBy('id', 'ASC');
            $row_data->offset($offset)->limit($limit);

            $items = $row_data->get();
            if (count($items) > 0) {
                $d_arr = $this->pharsePpiTindakan($items);
                $incomplete_results = true;
            }
            $data = array(
                'total_count' => $total_count,
                'incomplete_results' => $incomplete_results,
                'results' => $d_arr,
            );

            return json_encode($data);
    }

    protected function pharsePpiTindakan($items)
        {
            $res_array = [];
            foreach ($items as $value) {
                $res_array[] = array(
                    'id'        => $value->id,
                    'text'      => $value->nama,
                    'id'        => $value->id,
                    'nama'      =>$value->nama
                );
            }
            return $res_array;
    }


    public function getPpiTindakanSub(Request $request)
    {
        $q = $request->q ?? '';
        $limit = $request->limit ?? 5;
        $page = $request->page ?? 1;

        $offset = ($page - 1) * $limit;

        $num_data = PpiTindakanSub::where('aktif', 1);

        if ($request->filled('id')) {
            $num_data->where('tindakan_id', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(tindakan_id) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(tindakan_nama_sub) like '%" . strtolower($q) . "%'");
            });
        }

        $total_count = $num_data->count();

        $row_data = PpiTindakanSub::with('jenis')
            ->select('*') // Select specific columns
            ->where('aktif', 1);

        if ($request->filled('id')) {
            $row_data->where('tindakan_id', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(tindakan_id) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(tindakan_nama_sub) like '%" . strtolower($q) . "%'");
            });
        }
        if ($request->filled('jenis_id')) {
            $row_data->where('jenis_id', $request->jenis_id);
        }

        $row_data->orderBy('id', 'ASC')
            ->offset($offset)
            ->limit($limit);

        $items = $row_data->get();

        $d_arr = [];
        $incomplete_results = false;
        if ($items->isNotEmpty()) {
            $d_arr = $this->pharsePpiTindakanSub($items);
            $incomplete_results = true;
        }

        $data = [
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        ];

        return json_encode($data);
    }


    protected function pharsePpiTindakanSub($items)
    {
                $res_array = [];
                foreach ($items as $value) {
                    $res_array[] = array(
                        'id'                => $value->id,
                        'text'              => $value->tindakan_nama_sub,
                        'jenis_nama'        =>$value->jenis->nama,
                        'tindakan_nama_sub' => $value->tindakan_nama_sub,
                        'jenis_id'          =>$value->jenis_id,
                        'jenis_id_sub'       =>$value->jenis_id_sub
                    );
                }
                return $res_array;
    }

    public function getPpiPetugas(Request $request)
    {

                $d_arr = [];
                $incomplete_results = false;
                $q = (isset($request->q)) ? $request->q : '';
                $limit =  (isset($request->limit)) ? $request->limit : '5';
                $page = (isset($request->page)) ? $request->page : '1';

                $offset = ($page - 1) * $limit;

                    $num_data = Pegawai::select(['id']);

                    if (isset($request->id) && $request->id) {
                        $num_data->where('nama', $request->id);
                    } else {
                        $num_data->where(function ($query) use ($q) {
                            $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                                ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
                        });
                    }
                    $total_count = $num_data->count();
                    $row_data = Pegawai::with(['pegawaijenis'])
                                                ->select('*');

                    if (isset($request->id) && $request->id) {
                        $row_data->where('nama', $request->id);
                    } else {
                        $row_data->where(function ($query) use ($q) {
                            $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                                ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
                        });
                    }

                    $row_data->orderBy('id', 'ASC');
                    $row_data->offset($offset)->limit($limit);

                    $items = $row_data->get();
                    if (count($items) > 0) {
                        $d_arr = $this->pharsePpiPetugas($items);
                        $incomplete_results = true;
                    }
                    $data = array(
                        'total_count' => $total_count,
                        'incomplete_results' => $incomplete_results,
                        'results' => $d_arr,
                    );

                    return json_encode($data);
    }

    protected function pharsePpiPetugas($items)
    {
                    $res_array = [];
                    foreach ($items as $value) {
                        $res_array[] = array(
                            'id'                => $value->id,
                            'text'              => $value->pegawaijenis->nama.'-'.$value->nama,
                            'jenis_pegawai'     =>$value->pegawaijenis->nama,
                            'jenis_pegawai_id'     =>$value->pegawaijenis->id,
                        );
                    }
                    return $res_array;
    }

    public function getPpiTindakanKepatuhan(Request $request)
    {
        $d_arr = [];
        $incomplete_results = false;
        $q = $request->has('q') ? $request->q : '';
        $limit = $request->has('limit') ? $request->limit : '5';
        $page = $request->has('page') ? $request->page : '1';

        $offset = ($page - 1) * $limit;

        $num_data = PpiTindakanSub::select(['id']);

        if ($request->has('id') && $request->id) {
            $num_data->where('tindakan_id', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(tindakan_id) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(tindakan_nama_sub) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();

        $row_data = PpiTindakanSub::with(['jenis'])
                                    ->selectRaw('dbo.ppiJenis.nama AS jenis_nama, dbo.ppiJenis.id AS jenis_id')
                                    ->join('dbo.ppiJenis', 'dbo.ppiTindakanSub.jenis_id', '=', 'dbo.ppiJenis.id')
                                    ->groupBy('dbo.ppiTindakanSub.jenis_id', 'dbo.ppiJenis.nama', 'dbo.ppiJenis.id')
                                    ;

        if ($request->has('id') && $request->id) {
            $row_data->where('tindakan_id', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(tindakan_id) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(tindakan_nama_sub) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('dbo.ppiJenis.id', 'ASC');

        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();

        if ($items->isNotEmpty()) {
            $d_arr = $this->pharsePpiTindakanKepatuhan($items);
            $incomplete_results = true;
        }

        $data = [
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        ];

        return json_encode($data);
    }


    protected function pharsePpiTindakanKepatuhan($items)
    {
                $res_array = [];
                foreach ($items as $value) {
                    $res_array[] = array(
                        'id'            => $value->jenis_id,
                        'text'          => $value->jenis_nama,
                       'jenis_nama'     =>$value->jenis_nama,
                    );
                }
                return $res_array;
    }


    public function getUnitMutu(Request $request)
    {
        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;


        $num_data = DB::table('mutuUnit')->select(['id']);


        if (isset($request->id) && $request->id) {
            $num_data->where('id', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = DB::table('mutuUnit')->select('*');

        if (isset($request->id) && $request->id) {
            $row_data->where('id', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('id', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseUnitMutu($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        );

        return json_encode($data);
    }



    protected function pharseUnitMutu($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id' => $value->id,
                'text' => $value->id . ' - ' . $value->nama,
                'name' => $value->nama,
            );
        }
        return $res_array;
    }
    public function getIndikator(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;

            $num_data = MutuIndikator::select(['id']);
            $num_data->where('stat', 'Aktif');

            if (isset($request->id) && $request->id) {
                $num_data->where('id', $request->id);
            } else {
                $num_data->where(function ($query) use ($q) {
                    $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
                });
            }
            $total_count = $num_data->count();
            $row_data = MutuIndikator::select('*');
            $row_data->where('stat', 'Aktif');

            if (isset($request->id) && $request->id) {
                $row_data->where('id', $request->id);
            } else {
                $row_data->where(function ($query) use ($q) {
                    $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
                });
            }

            $row_data->orderBy('id', 'ASC');
            $row_data->offset($offset)->limit($limit);

            $items = $row_data->get();
            if (count($items) > 0) {
                $d_arr = $this->pharseIndikator($items);
                $incomplete_results = true;
            }
            $data = array(
                'total_count' => $total_count,
                'incomplete_results' => $incomplete_results,
                'results' => $d_arr,
            );

            return json_encode($data);
    }

    protected function pharseIndikator($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id' => $value->id,
                'text' => $value->nama,
                'nama' => $value->nama,
            );
        }
        return $res_array;
    }
    public function getIndikatorJenis(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;

            $num_data = MutuJenis::select(['id']);
            $num_data->where('aktif', 1);

            if (isset($request->id) && $request->id) {
                $num_data->where('id', $request->id);
            } else {
                $num_data->where(function ($query) use ($q) {
                    $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
                });
            }
            $total_count = $num_data->count();
            $row_data = MutuJenis::select('*');
            $row_data->where('aktif', 1);

            if (isset($request->id) && $request->id) {
                $row_data->where('id', $request->id);
            } else {
                $row_data->where(function ($query) use ($q) {
                    $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
                });
            }

            $row_data->orderBy('id', 'ASC');
            $row_data->offset($offset)->limit($limit);

            $items = $row_data->get();
            if (count($items) > 0) {
                $d_arr = $this->pharseIndikatorJenis($items);
                $incomplete_results = true;
            }
            $data = array(
                'total_count' => $total_count,
                'incomplete_results' => $incomplete_results,
                'results' => $d_arr,
            );

            return json_encode($data);
    }

    protected function pharseIndikatorJenis($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id' => $value->id,
                'text' => $value->nama,
                'nama' => $value->nama,
            );
        }
        return $res_array;
    }

    public function getMutuUnit(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;

            $num_data = MutuUnit::select(['id']);
            if (Auth::user()->group_id == 14) {
                $num_data->whereIn('id', [11, 12, 13, 14, 15]);
            } elseif (Auth::user()->group_id == 11) {
                $num_data->whereIn('id', [19, 16, 18]);
            }
            if (isset($request->id) && $request->id) {
                $num_data->where('id', $request->id);
            } else {
                if (!empty($q)) {
                    if (preg_match('/[a-zA-Z]/', $q)) {
                        $num_data->where(function ($query) use ($q) {
                            $query->whereRaw("lower(nama) like '%" . strtolower($q) . "%'");
                        });
                    } else {
                        $num_data->where(function ($query) use ($q) {
                            $query->whereRaw("lower(id) IN ($q)");
                        });
                    }
                    // $num_data->where(function ($query) use ($q) {
                    //     $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                    //         ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
                    // });
                }
            }
            $total_count = $num_data->count();
            $row_data = MutuUnit::select('*');
            if (Auth::user()->group_id == 14) {
                $row_data->whereIn('id', [11, 12, 13, 14, 15]);
            } elseif (Auth::user()->group_id == 11) {
                $row_data->whereIn('id', [19, 16, 18]);
            }

            if (isset($request->id) && $request->id) {
                $row_data->where('id', $request->id);
            } else {
                if (!empty($q)) {
                    if (preg_match('/[a-zA-Z]/', $q)) {
                        $row_data->where(function ($query) use ($q) {
                            $query->whereRaw("lower(nama) like '%" . strtolower($q) . "%'");
                        });
                    } else {
                        $row_data->where(function ($query) use ($q) {
                            $query->whereRaw("lower(id) IN ($q)");
                        });
                    }
                    // $row_data->where(function ($query) use ($q) {
                    //     $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                    //         ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
                    // });
                }
            }

            $row_data->orderBy('id', 'ASC');
            $row_data->offset($offset)->limit($limit);

            $items = $row_data->get();
            if (count($items) > 0) {
                $d_arr = $this->pharseMutuUnit($items);
                $incomplete_results = true;
            }
            $data = array(
                'total_count' => $total_count,
                'incomplete_results' => $incomplete_results,
                'results' => $d_arr,
            );

            return json_encode($data);
    }

    protected function pharseMutuUnit($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id' => $value->id,
                'text' => $value->nama,
                'nama' => $value->nama,
            );
        }
        return $res_array;
    }

    public function getRak(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;


        $num_data = BarangRak::select(['id']);


        if (isset($request->id) && $request->id) {
            $num_data->where('id', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(id) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(nama) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = BarangRak::select('*');

        if (isset($request->id) && $request->id) {
            $row_data->where('id', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(nama) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(id) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('nama', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseRak($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharseRak($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id'         => $value->id,
                'text'      => $value->id . ' - ' . $value->nama,
                'nama'      => $value->nama,
            );
        }
        return $res_array;
    }


    public function getPoliklinik(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;
        $num_data = DB::connection('sqlsrv_bill')
                        ->table('POLIKLINIK')
                        ->select('FMPKLINIK_ID');


        if (isset($request->id) && $request->id) {
            $num_data->where('FMPKLINIK_ID', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query  ->whereRaw("lower(FMPKLINIK_ID) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(FMPKLINIKN) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(FMPKODEBPJS) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = DB::connection('sqlsrv_bill')
                    ->table('POLIKLINIK')
                    ->select('*');
        //$row_data = BarangRak::select('*');

        if (isset($request->id) && $request->id) {
            $row_data->where('FMPKLINIK_ID', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(FMPKLINIK_ID) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(FMPKLINIKN) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(FMPKODEBPJS) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('FMPKLINIKN', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharsePoliklinik($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharsePoliklinik($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id'            => $value->FMPKLINIK_ID,
                'text'          => $value->FMPKLINIK_ID . ' - ' . $value->FMPKLINIKN. ' - ' . $value->FMPKODEBPJS,
                'nama'          => $value->FMPKLINIKN,
            );
        }
        return $res_array;
    }


    public function getMitra(Request $request)
    {
        $d_arr = [];
        $incomplete_results = false;
        $q = $request->get('q', '');
        $limit = $request->get('limit', 5);
        $page = $request->get('page', 1);
        $offset = ($page - 1) * $limit;

        $existingNik = Pegawai::pluck('kode')->toArray();

        $query = DB::connection('sqlsrv_hrd')
                    ->table('TbSdm')
                    ->leftJoin('TbSdmTelepon', 'TbSdm.Nik', '=', 'TbSdmTelepon.TLPNik');

        if (!empty($existingNik)) {
            $query->whereNotIn('TbSdm.Nik', $existingNik);
        }

        if ($request->filled('id')) {
            $query->where('TbSdm.Nik', $request->id);
        } else {
            $query->where(function ($query) use ($q) {
                $query->whereRaw("lower(TbSdm.Nik) like ?", ["%" . strtolower($q) . "%"])
                    ->orWhereRaw("lower(TbSdm.Nama) like ?", ["%" . strtolower($q) . "%"])
                    ->orWhereRaw("lower(TbSdm.Alamat) like ?", ["%" . strtolower($q) . "%"]);
            });
        }

        $total_count = $query->count();

        $items = $query->select('TbSdm.Nik', 'TbSdm.Nama', 'TbSdm.Alamat', 'TbSdmTelepon.TLPNoTlp')
                    ->orderBy('TbSdm.Nama', 'ASC')
                    ->offset($offset)
                    ->limit($limit)
                    ->get();

        if ($items->count() > 0) {
            $d_arr = $this->pharseMitra($items);
            $incomplete_results = true;
        }

        return response()->json([
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        ]);
    }

    protected function pharseMitra($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id'     => $value->Nama,
                'nik'   => $value->Nik,
                'alamat' => $value->Alamat,
                'notlp'  => $value->TLPNoTlp,
                'text'   => $value->Nik . ' - ' . $value->Nama,
            );
        }
        return $res_array;
    }

    public function getBank(Request $request)
    {

        $d_arr = [];
        $incomplete_results = false;
        $q = (isset($request->q)) ? $request->q : '';
        $limit =  (isset($request->limit)) ? $request->limit : '5';
        $page = (isset($request->page)) ? $request->page : '1';

        $offset = ($page - 1) * $limit;
        $num_data = DB::connection('sqlsrv_bill')
                        ->table('BANK')
                        ->select('ID');


        if (isset($request->id) && $request->id) {
            $num_data->where('ID', $request->id);
        } else {
            $num_data->where(function ($query) use ($q) {
                $query  ->whereRaw("lower(ID) like '%" . strtolower($q) . "%'")
                        ->orWhereRaw("lower(NAMA) like '%" . strtolower($q) . "%'");
            });
        }
        $total_count = $num_data->count();
        $row_data = DB::connection('sqlsrv_bill')
                    ->table('BANK')
                    ->select('*');

        if (isset($request->id) && $request->id) {
            $row_data->where('ID', $request->id);
        } else {
            $row_data->where(function ($query) use ($q) {
                $query->whereRaw("lower(ID) like '%" . strtolower($q) . "%'")
                    ->orWhereRaw("lower(NAMA) like '%" . strtolower($q) . "%'");
            });
        }

        $row_data->orderBy('NAMA', 'ASC');
        $row_data->offset($offset)->limit($limit);

        $items = $row_data->get();
        if (count($items) > 0) {
            $d_arr = $this->pharseBank($items);
            $incomplete_results = true;
        }
        $data = array(
            'total_count' => $total_count,
            'incomplete_results' => $incomplete_results,
            'results' => $d_arr,
        );

        return json_encode($data);
    }

    protected function pharseBank($items)
    {
        $res_array = [];
        foreach ($items as $value) {
            $res_array[] = array(
                'id'            => $value->ID,
                'text'          => $value->ID . ' - ' . $value->NAMA,
                'nama'          => $value->NAMA,
            );
        }
        return $res_array;
    }
}


