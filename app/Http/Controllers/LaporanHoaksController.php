<?php

namespace App\Http\Controllers;

use App\Models\User;
use Faker\Factory as Faker;
use App\Models\LaporanHoaks;
use Illuminate\Http\Request;

use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;
use App\Services\LaporanHoaksService;
use App\Transaction\Constants\StepLaporanConstant;
use App\Transaction\Constants\StatusLaporanConstant;

class LaporanHoaksController extends Controller
{
    protected $laporanHoaksService;
    public function __construct(LaporanHoaksService $laporanHoaksService) {
        $this->laporanHoaksService = $laporanHoaksService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = LaporanHoaks::Active()->get()->sortByDesc('no_laporan');
            $data->load('JawabanKlarifikasi');
            $data->load('media');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('nomor_laporan', function($row) {
                    return 'Laporan '.$row->no_laporan.'<br>Diinput pada: <b>'.$row->date_humans.'</b>'.'<br>PIC: <b>'.User::find($row->pic)->name.'</b>';
                })
                ->addColumn('action', function ($row) {
                    return view('admin.laporan_hoaks.partials._actions', compact('row'))->render();
                })
                ->addColumn('stepNStatus', function($row) {
                    return view('admin.laporan_hoaks.partials._status', compact('row'))->render();
                    $penjelasan_is_exists = $row->JawabanKlarifikasi != null && $row->JawabanKlarifikasi->penjelasan;
                    $html = $penjelasan_is_exists ?
                                '&nbsp;<span class="badge badge-success">Sudah Input Penjelasan</span>' :
                                '&nbsp;<span class="badge badge-warning">Belum Input Penjelasan</span>';
                    $html = $row->step_laporan == 'input-laporan' ? '&nbsp;' : $html;
                    return '<i class="'.StepLaporanConstant::ICON_STATUS_LAPORAN[$row->step_laporan].'" ></i>'.StepLaporanConstant::STEP_LAPORAN_LABEL[$row->step_laporan].'<br>'.
                            '<span class="badge badge-'.StatusLaporanConstant::BADGE_STATUS_LAPORAN[$row->status_laporan].'">'.$row->status_laporan.'</span>'.
                            $html;
                })
                ->rawColumns(['action', 'stepNStatus', 'nomor_laporan'])
                ->make(true);
        } else {
            $data = LaporanHoaks::orderBy('tgl_laporan','DESC')->get();
            return view('admin.laporan_hoaks.index',compact('data'));
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $faker = Faker::create('id_ID');
        $fakername = $faker->firstName().' '.$faker->lastName();
        return view('admin.laporan_hoaks.create', compact('fakername'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'judul_laporan'  => 'required',
            'isi_laporan' => 'required',
            'nama_pelapor' => 'required',
            'kontak_pelapor' => 'required',
            'tgl_laporan' => 'required|date',
            'file' => 'required'
        ]);

        $this->laporanHoaksService->createLaporan($validateData, $request->file('file'));
        return response()->json(array('status' => true, 'message' => 'Berhasil Tambah Laporan'));
    }

    /**
     * Display the specified resource.
     */
    public function show(LaporanHoaks $laporan_hoak)
    {
        if (Auth::user()->hasRole('admin') || Auth::user()->can('laporan-daily-edit')) {
            if (!empty($laporan_hoak)) {
                return ['status' => true, 'data' => $laporan_hoak];
            } else {
                return ['status' => false, 'message' => 'Data tidak ditemukan'];
            }
        } return ['status' => false, 'message' => 'Maaf, Anda tidak memiliki akses untuk melihat data ini'];
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LaporanHoaks $laporan_hoak)
    {
        if (Auth::user()->hasRole('admin') || Auth::user()->can('laporan-daily-edit')) {
            $laporan_hoak->load('media');
            return view('admin.laporan_hoaks.edit', compact('laporan_hoak'));
        }

        abort(403, 'Maaf, Anda tidak memiliki akses untuk melihat data ini');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LaporanHoaks $laporan_hoak)
    {
        $this->laporanHoaksService->updateLaporan($request->post(), $request->file('file'));
        return response()->json(array('status' => true, 'message' => 'Berhasil Ubah Laporan'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LaporanHoaks $laporan_hoak)
    {
        $this->laporanHoaksService->deleteLaporan($laporan_hoak->no_laporan);
        return response()->json(array('status' => true, 'message' => 'Berhasil Hapus Laporan'));
    }

    /**
     * Generate Fake Name
     * @return bool|string
     */
    public function generateFakeName() {
        $faker = Faker::create('id_ID');
        return json_encode([
            'nama_pelapor' => $faker->firstName().' '.$faker->lastName(),
            'no_hp' => $faker->userName(),
        ]);
    }

}
