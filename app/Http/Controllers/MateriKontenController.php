<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\LaporanHoaks;
use App\Models\MateriKonten;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Repository\MateriKonten\MateriKontenRepository;

class MateriKontenController extends Controller
{
    protected $materiKontenRepository;
    public function __construct(MateriKontenRepository $materiKontenRepository) {
        $this->materiKontenRepository = $materiKontenRepository;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = LaporanHoaks::inputMateriKonten()->get();
            $data->load('MateriKonten');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('nomor_laporan', function($row) {
                    return 'Laporan '.$row->no_laporan.'<br>Diinput pada: <b>'.$row->date_humans.'</b>'.'<br>PIC: <b>'.User::find($row->pic)->name.'</b>';
                })
                ->addColumn('action', function ($row) {
                    return view('admin.materi_konten.partials._actions', compact('row'))->render();
                })
                ->addColumn('stepNStatus', function($row) {
                    return view('admin.materi_konten.partials._status', compact('row'))->render();
                })
                ->rawColumns(['action', 'stepNStatus', 'nomor_laporan'])
                ->make(true);
        }else{
            $data = LaporanHoaks::inputMateriKonten()->get();
            return view('admin.materi_konten.index',compact('data'));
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
    public function show(MateriKonten $materiKonten)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MateriKonten $materi_konten)
    {
        if (\Auth::user()->hasRole('admin') || \Auth::user()->can('laporan-daily-edit')) {
            $laporan_hoak = $materi_konten->LaporanHoak;
            return view('admin.materi_konten.edit', compact('laporan_hoak', 'materi_konten'));
        }

        abort(403, 'Maaf, Anda tidak memiliki akses untuk melihat data ini');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MateriKonten $materi_konten)
    {
        // $materi_konten->load('LaporanHoak');
        $validateData = $request->validate([
            "section_a_kesimpulan" => "required",
            "section_a_penjelasan" => "required",
            "section_a_judul"      => "required",
            "section_a_url_gambar" => "required",
            "section_a_url_sumber" => "required",

            "section_b_judul"      => "required",
            "section_b_penjelasan" => "required",
            "section_b_url_gambar" => "required",
            "section_b_url_sumber" => "required",

            "section_c_judul"      => "required",
            "section_c_penjelasan" => "required",
            "section_c_url_gambar" => "required",
            "section_c_url_sumber" => "required",

            "section_ci_judul" => [function($attribute, $value, $fail) use ($request, $materi_konten) {
                // $fail($materi_konten->LaporanHoak->hasil_klarifikasi);
                if ($materi_konten->LaporanHoak->hasil_klarifikasi == 'KLARIFIKASI' && empty($value)) {
                    $fail('The '.$attribute. ' is required.');
                }
            }],

            "section_ci_penjelasan" => [function($attribute, $value, $fail) use ($request, $materi_konten) {
                // $fail($materi_konten->LaporanHoak->hasil_klarifikasi);
                if ($materi_konten->LaporanHoak->hasil_klarifikasi == 'KLARIFIKASI' && empty($value)) {
                    $fail('The '.$attribute. ' is required.');
                }
            }],

            "section_ci_url_gambar" => [function($attribute, $value, $fail) use ($request, $materi_konten) {
                // $fail($materi_konten->LaporanHoak->hasil_klarifikasi);
                if ($materi_konten->LaporanHoak->hasil_klarifikasi == 'KLARIFIKASI' && empty($value)) {
                    $fail('The '.$attribute. ' is required.');
                }
            }],

            "section_ci_url_sumber" => [function($attribute, $value, $fail) use ($request, $materi_konten) {
                // $fail($materi_konten->LaporanHoak->hasil_klarifikasi);
                if ($materi_konten->LaporanHoak->hasil_klarifikasi == 'KLARIFIKASI' && empty($value)) {
                    $fail('The '.$attribute. ' is required.');
                }
            }],

            "section_cii_judul" => [function($attribute, $value, $fail) use ($request, $materi_konten) {
                // $fail($materi_konten->LaporanHoak->hasil_klarifikasi);
                if ($materi_konten->LaporanHoak->hasil_klarifikasi == 'KLARIFIKASI' && empty($value)) {
                    $fail('The '.$attribute. ' is required.');
                }
            }],

            "section_cii_penjelasan" => [function($attribute, $value, $fail) use ($request, $materi_konten) {
                // $fail($materi_konten->LaporanHoak->hasil_klarifikasi);
                if ($materi_konten->LaporanHoak->hasil_klarifikasi == 'KLARIFIKASI' && empty($value)) {
                    $fail('The '.$attribute. ' is required.');
                }
            }],

            "section_cii_url_gambar" => [function($attribute, $value, $fail) use ($request, $materi_konten) {
                // $fail($materi_konten->LaporanHoak->hasil_klarifikasi);
                if ($materi_konten->LaporanHoak->hasil_klarifikasi == 'KLARIFIKASI' && empty($value)) {
                    $fail('The '.$attribute. ' is required.');
                }
            }],

            "section_cii_url_sumber" => [function($attribute, $value, $fail) use ($request, $materi_konten) {
                // $fail($materi_konten->LaporanHoak->hasil_klarifikasi);
                if ($materi_konten->LaporanHoak->hasil_klarifikasi == 'KLARIFIKASI' && empty($value)) {
                    $fail('The '.$attribute. ' is required.');
                }
            }],

            "section_e_caption" => "required"
        ]);

        if (\Auth::user()->hasRole('admin') || \Auth::user()->can('laporan-daily-edit')) {
            $this->materiKontenRepository->update($materi_konten->no_laporan, $validateData);
            return response()->json(array('status' => true, 'message' => 'Berhasil Tambah Materi Konten'));
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MateriKonten $materiKonten)
    {
        //
    }
}
