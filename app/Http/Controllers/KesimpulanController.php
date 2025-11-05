<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\LaporanHoaks;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Models\JawabanKlarifikasi;
use App\Services\KesimpulanService;
use App\Services\JawabanKlarifikasiService;
use App\Traits\JawabanKlarifikasiKesimpulanTrait;
use App\Transaction\Constants\StepLaporanConstant;


class KesimpulanController extends Controller
{
    use JawabanKlarifikasiKesimpulanTrait;
    protected $kesimpulanService;
    public function __construct(KesimpulanService $kesimpulanService)
    {
        $this->kesimpulanService = $kesimpulanService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = LaporanHoaks::inputKesimpulan()->get();
            $data->load('JawabanKlarifikasi');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('nomor_laporan', function($row) {
                    return 'Laporan '.$row->no_laporan.'<br>Diinput pada: <b>'.$row->date_humans.'</b>'.'<br>PIC: <b>'.User::find($row->pic)->name.'</b>';
                })
                ->addColumn('action', function ($row) {
                    return view('admin.jawaban_klarifikasi_kesimpulan.partials._actions', compact('row'))->render();
                })
                ->addColumn('stepNStatus', function($row) {
                    return view('admin.jawaban_klarifikasi_kesimpulan.partials._status', compact('row'))->render();
                })
                ->rawColumns(['action', 'stepNStatus', 'nomor_laporan'])
                ->make(true);
        }else{
            $data = LaporanHoaks::inputKesimpulan()->get();
            return view('admin.jawaban_klarifikasi_kesimpulan.index',compact('data'));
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
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(JawabanKlarifikasi $jawaban_klarifikasi_kesimpulan)
    {
        if (\Auth::user()->hasRole('admin') || \Auth::user()->can('laporan-daily-edit')) {
            $laporan_hoak = $jawaban_klarifikasi_kesimpulan->LaporanHoak;
            $jawaban_klarifikasi_kesimpulan->load('media');
            return view('admin.jawaban_klarifikasi_kesimpulan.edit', compact('laporan_hoak', 'jawaban_klarifikasi_kesimpulan'));
        }

        abort(403, 'Maaf, Anda tidak memiliki akses untuk melihat data ini');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, JawabanKlarifikasi $jawaban_klarifikasi_kesimpulan)
    {
        // TODO:
        $request['link_jawaban'] = $this->exlpodeSumberFakta($request->tags);

        unset($request->tags);
        $validateData = $request->validate([
            'penjelasan' => 'required',
            'kesimpulan' => 'required',
            'link_jawaban' => 'required',
            'file' => 'required_if:img_klarifikasi_hoaks,!=,NULL',
            'hasil_klarifikasi' => 'required',
            'sub_hasil_klarifikasi' => 'required_if:hasil_klarifikasi,HOAKS'
        ]);

        if (\Auth::user()->hasRole('admin') || \Auth::user()->can('laporan-daily-edit')) {
            $this->kesimpulanService->update($jawaban_klarifikasi_kesimpulan->no_laporan, $validateData);
            return response()->json(array('status' => true, 'message' => 'Berhasil Ubah Laporan'));
        }

        return response()->json(array('status' => false, 'message' => 'Maaf, Anda tidak memiliki akses untuk ubah data ini'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
