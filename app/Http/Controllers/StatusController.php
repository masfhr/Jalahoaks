<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\StepLaporanService;

class StatusController extends Controller
{
    protected $stepLaporanService;
    public function __construct(StepLaporanService $stepLaporanService) {
        $this->stepLaporanService = $stepLaporanService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
        $return = [];
        switch ($request->action) {
            case 'previous-step':
                $current_step = $this->stepLaporanService->previousStep($request->no_laporan);
                if ($current_step['status'] == false) {
                    return ['status' => false, 'message' => 'Gagal mengembalikan Laporan, Tidak ada step sebelumnya!'];
                } $return = ['status' => true, 'message' => 'Laporan Sudah dikembalkan pada step: '. $current_step['step']];
                break;
            case 'go-to-step':

                break;

            default:
                $current_step = $this->stepLaporanService->nextStep($request->no_laporan);
                $return = $current_step;
                break;
        }
        return $return;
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
