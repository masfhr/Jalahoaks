<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Traits\LaporanHoaksTrait;
use Illuminate\Http\Request;
use App\Models\Verifications;
use Yajra\DataTables\DataTables;
use App\Services\VerificationService;

class VerificationsController extends Controller
{
    use LaporanHoaksTrait;

    protected $verificationService;
    public function __construct(VerificationService $verificationService) {
        $this->verificationService = $verificationService;
        $this->middleware(['permission:verifikasi-editor|verifikasi-staff|verifikasi-kasie']);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data = $this->verificationService->lists();
        if ($request->ajax()) {
            return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('nomor_laporan', function($row) {
                return 'Laporan '.$row->no_laporan.'<br>Diinput pada: <b>'.$row->date_humans.'</b>'.'<br>PIC: <b>'.User::find($row->pic)->name.'</b>';
            })
            ->addColumn('action', function ($row) {
                return view('admin.verifikasi.partials._actions', compact('row'))->render();
            })
            ->addColumn('stepNStatus', function($row) {
                return view('admin.verifikasi.partials._status', compact('row'))->render();
            })
            ->rawColumns(['action', 'stepNStatus', 'nomor_laporan'])
            ->make(true);
        }else{
            return view('admin.verifikasi.index', compact('data'));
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

        $request->merge(['jawaban_klarifikasi' => [
            'link_jawaban' => $this->exlpodeSumberFakta($request->tags),
            'penjelasan' => $request->jawaban_klarifikasi['penjelasan'],
            'kesimpulan' => $request->jawaban_klarifikasi['kesimpulan'],
        ]]);
        unset($request->tags);

        $action = $request->action;
        if (
            \Auth::user()->hasRole('admin') ||
            \Auth::user()->hasRole('editor') ||
            \Auth::user()->hasRole('staff') ||
            \Auth::user()->hasRole('kasie')

        ) {
            $verification = $this->verificationService->init($action, $request);
            return response()->json($verification);
        }

        abort(403, 'Maaf, Anda tidak memiliki akses untuk melihat data ini');
    }

    /**
     * Display the specified resource.
     */
    public function show(Verifications $verification_editor)
    {
        try {
            return response()->json(['status' => true, 'data' => $verification_editor]);
        } catch (\Throwable $th) {
            return response()->json(['status' => false, 'data' => $th->getMessage()]);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Verifications $verification_editor)
    {
        $verification_editor->load(['LaporanHoak']);
        $data = $verification_editor->LaporanHoak;
        return view('admin.verifikasi.edit',compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Verifications $verifications)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Verifications $verifications)
    {
        //
    }
}
