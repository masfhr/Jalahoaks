<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\LaporanHoaksService;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Services\VerificationDesignService;
use App\Services\VerificationService;

class VerificationDesignController extends Controller
{
    protected $verificationDesignService, $verificationService;
    public function __construct(VerificationDesignService $verificationDesignService, VerificationService $verificationService) {
        $this->middleware(['role: admin|kasie']);
        $this->verificationDesignService = $verificationDesignService;
        $this->verificationService = $verificationService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data = $this->verificationDesignService->listsMix();
        $data->load(['JawabanKlarifikasi', 'MateriKonten', 'media']);
        if ($request->ajax()) {
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('nomor_laporan', function($row) {
                    return 'Laporan '.$row->no_laporan.'<br>Diinput pada: <b>'.$row->date_humans.'</b>'.'<br>PIC: <b>'.User::find($row->pic)->name.'</b>';
                })
                ->addColumn('action', function ($row) {
                    return view('admin.verifikasi_design.partials._actions', compact('row'))->render();
                })
                ->addColumn('stepNStatus', function($row) {
                    return view('admin.verifikasi_design.partials._status', compact('row'))->render();
                })
                ->rawColumns(['action', 'stepNStatus', 'nomor_laporan'])
                ->make(true);
        }else{
            return view('admin.verifikasi_design.index', compact('data'));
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
        $this->verificationService->approvePublish($request->id);
        return response()->json(array('status' => true, 'message' => 'Berhasil publish laporan!'));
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
