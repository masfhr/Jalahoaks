<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\LaporanHoaks;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Models\JawabanKlarifikasi;
use App\Services\JawabanKlarifikasiService;
use App\Transaction\Constants\StepLaporanConstant;
use App\Transaction\Constants\StatusLaporanConstant;

class JawabanKlarifikasiController extends Controller
{
    protected $jawabanKlarifikasiService;
    public function __construct(JawabanKlarifikasiService $jawabanKlarifikasiService)
    {
        $this->jawabanKlarifikasiService = $jawabanKlarifikasiService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = LaporanHoaks::inputPenjelasan()->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('nomor_laporan', function($row) {
                    return 'Laporan '.$row->no_laporan.'<br>Diinput pada: <b>'.$row->date_humans.'</b>'.'<br>PIC: <b>'.User::find($row->pic)->name.'</b>';
                })
                ->addColumn('action', function ($row) {
                    return view('admin.jawaban_klarifikasi_penjelasan.partials._actions', compact('row'))->render();
                })
                ->addColumn('stepNStatus', function($row) {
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
        }else{
            $data = LaporanHoaks::inputPenjelasan()->get();
            return view('admin.jawaban_klarifikasi_penjelasan.index',compact('data'));
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(JawabanKlarifikasi $jawabanKlarifikasi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(JawabanKlarifikasi $jawaban_klarifikasi_penjelasan)
    {
        if (\Auth::user()->hasRole('admin') || \Auth::user()->can('laporan-daily-edit')) {
            $laporan_hoak = $jawaban_klarifikasi_penjelasan->LaporanHoak;
            $laporan_hoak->load('media');
            $laporan_hoak->load('JawabanKlarifikasi');
            return view('admin.jawaban_klarifikasi_penjelasan.edit', compact('laporan_hoak'));
        }

        abort(403, 'Maaf, Anda tidak memiliki akses untuk melihat data ini');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, JawabanKlarifikasi $jawaban_klarifikasi_penjelasan)
    {
        $validateData = $request->validate([
            'penjelasan'        => 'required',
            'hasil_klarifikasi' => 'required',
            'sub_hasil_klarifikasi' => 'required_if:hasil_klarifikasi,HOAKS|KLARIFIKASI'
        ]);

        if (\Auth::user()->hasRole('admin') || \Auth::user()->can('laporan-daily-edit')) {
            $this->jawabanKlarifikasiService->updateJawabanKlarifikasi($jawaban_klarifikasi_penjelasan->no_laporan, $validateData);
            return response()->json(array('status' => true, 'message' => 'Berhasil Tambah Laporan'));
        }

        return response()->json(array('status' => false, 'message' => 'Maaf, Anda tidak memiliki akses untuk ubah data ini'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JawabanKlarifikasi $jawabanKlarifikasi)
    {
        //
    }
}
