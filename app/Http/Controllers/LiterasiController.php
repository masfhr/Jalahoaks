<?php

namespace App\Http\Controllers;

use App\Models\Literasi;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Repository\Literasi\LiterasiRepository;

class LiterasiController extends Controller
{
    protected $literasiRepository;
    public function __construct(LiterasiRepository $literasiRepository) {
        $this->middleware('permission:literasi|literasi-edit');
        $this->literasiRepository = $literasiRepository;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data = $this->literasiRepository->lists();
        if ($request->ajax()) {
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('nomor_laporan', function($row) {
                    return 'Laporan '.$row->no_laporan.'<br>Diinput pada: <b>'.$row->date_humans.'</b>'.'<br>PIC: <b>'.User::find($row->pic)->name.'</b>';
                })
                ->addColumn('action', function ($row) {
                    return view('admin.literasi.partials._actions', compact('row'))->render();
                })
                ->addColumn('stepNStatus', function($row) {
                    return view('admin.literasi.partials._status', compact('row'))->render();
                })
                ->rawColumns(['action', 'stepNStatus', 'nomor_laporan'])
                ->make(true);
        }else{
            return view('admin.literasi.index', compact('data'));
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.literasi.create');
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
    public function show(Literasi $literasi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Literasi $literasi)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Literasi $literasi)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Literasi $literasi)
    {
        //
    }
}
