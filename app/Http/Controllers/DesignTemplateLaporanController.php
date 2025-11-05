<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\DesignTemplateService;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Models\DesignTemplateLaporan;
use App\Repository\DesignTemplateLaporan\DesignTemplateLaporanRepository;
use App\Services\MediaService;

class DesignTemplateLaporanController extends Controller
{
    protected $designTemplateLaporanService, $designTemplateLaporanRepository, $mediaService;
    public function __construct(DesignTemplateService $designTemplateLaporanService, DesignTemplateLaporanRepository $designTemplateLaporanRepository, MediaService $mediaService) {
        $this->designTemplateLaporanRepository = $designTemplateLaporanRepository;
        $this->designTemplateLaporanService = $designTemplateLaporanService;
        $this->mediaService = $mediaService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, String $type)
    {
        $data = $this->designTemplateLaporanRepository->filterByKategori($type);
        if ($request->ajax()) {
            return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('nomor_laporan', function($row) {
                return 'Laporan '.$row->no_laporan.'<br>Diinput pada: <b>'.$row->date_humans.'</b>'.'<br>PIC: <b>'.User::find($row->pic)->name.'</b>';
            })
            ->addColumn('action', function ($row) {
                return view('admin.design_template_laporan.partials._actions', compact('row'))->render();
            })
            ->addColumn('stepNStatus', function($row) {
                return view('admin.design_template_laporan.partials._status', compact('row'))->render();
            })
            ->rawColumns(['action', 'stepNStatus', 'nomor_laporan'])
            ->make(true);
        }else{
            return view('admin.design_template_laporan.index', compact('data', 'type'));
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
    public function store(String $type, Request $request)
    {
        $mediaTemplateLaporan = $this->designTemplateLaporanRepository->find($request->no_laporan);
        if ($mediaTemplateLaporan->mediaTemplate->count() == 0) {
            $this->designTemplateLaporanService->createTemplate($request->post(), $request->file('file'));
            $this->designTemplateLaporanService->createStoryInstagram($request->post(), $request->file('instagram'));
            $this->designTemplateLaporanService->createThumbnailTwitter($request->post(),  $request->file('twitter'));
        }else if($mediaTemplateLaporan->mediaTemplate->count() > 0) {

        }
        return response()->json(array('status' => true, 'message' => 'Berhasil Tambah Design Template'));
    }

    /**
     * Display the specified resource.
     */
    public function show(String $type, DesignTemplateLaporan $design_template_laporan)
    {
        try {
            return response()->json(['status' => true, 'data' => $design_template_laporan]);
        } catch (\Throwable $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()]);
        }
    }

    /**
     * AJAX upload images (drag & drop)
     */
    public function uploadImage(String $type, Request $request)
    {
        try {
            $no = $request->post('no_laporan');
            $files = $request->file('files'); // expecting files[]
            if (empty($no) || empty($files)) {
                return response()->json(['status' => false, 'message' => 'No laporan or files provided']);
            }

            // The DesignTemplateService expects files under 'file' key for createTemplate
            $this->designTemplateLaporanService->createTemplate(['no_laporan' => $no], ['file' => $files]);

            $design_template = $this->designTemplateLaporanRepository->find($no);
            $media = [];
            if ($design_template) {
                $items = $design_template->mediaTemplate()->get();
                foreach ($items as $m) {
                    $media[] = [
                        'id' => $m->id,
                        'filename' => $m->filename,
                        'view_image' => $m->view_image,
                    ];
                }
            }

            return response()->json(['status' => true, 'data' => $media]);
        } catch (\Throwable $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()]);
        }
    }

    /**
     * AJAX delete image by filename
     */
    public function deleteImage(String $type, Request $request)
    {
        try {
            $no = $request->post('no_laporan');
            $mediaId = $request->post('id');
            if (empty($mediaId)) {
                return response()->json(['status' => false, 'message' => 'Media id is required']);
            }

            // find media record to get filename
            $mediaModel = \App\Models\Media::find($mediaId);
            if (!$mediaModel) {
                return response()->json(['status' => false, 'message' => 'Media not found']);
            }

            $filename = $mediaModel->filename;

            // Use MediaService to destroy on storage and remove media row
            $res = $this->mediaService->destroy('design_template_hoaks_image', $filename);

            // also update design template config order if exists (remove id)
            if ($no) {
                $design_template = $this->designTemplateLaporanRepository->find($no);
                if ($design_template && isset($design_template->config)) {
                    $config = $design_template->config;
                    if (isset($config->urutan) && is_array($config->urutan)) {
                        $config->urutan = array_values(array_filter($config->urutan, function ($id) use ($mediaId) {
                            return $id !== $mediaId;
                        }));
                        $design_template->config = $config;
                        $design_template->save();
                    }
                }
            }

            return response()->json(['status' => $res['status'] ?? false, 'message' => $res['message'] ?? '']);
        } catch (\Throwable $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()]);
        }
    }

    /**
     * AJAX reorder images (store order in design template config)
     */
    public function reorderImages(String $type, Request $request)
    {
        try {
            $no = $request->post('no_laporan');
            $order = $request->post('order'); // expected array of filenames
            if (empty($no) || !is_array($order)) {
                return response()->json(['status' => false, 'message' => 'Invalid request']);
            }
            $design_template = $this->designTemplateLaporanRepository->find($no);
            if (!$design_template) {
                return response()->json(['status' => false, 'message' => 'Design template not found']);
            }
            $config = $design_template->config;
            if (!isset($config)) $config = new \stdClass();
            // store under key 'urutan' as requested (array of media ids)
            $config->urutan = $order;
            $design_template->config = $config;
            $design_template->save();

            return response()->json(['status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()]);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(String $type, DesignTemplateLaporan $design_template_laporan)
    {
        $design_template_laporan->load(['LaporanHoak']);
        $laporan_hoak = $design_template_laporan->LaporanHoak;
        $materi_konten = $laporan_hoak->MateriKonten;
        return view('admin.design_template_laporan.edit', compact('laporan_hoak', 'materi_konten', 'type'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DesignTemplateLaporan $designTemplateLaporan)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DesignTemplateLaporan $designTemplateLaporan)
    {
        //
    }

    /**
     * AJAX upload images Instagram (drag & drop)
     */
    public function uploadImageStoryThumbnail(Request $request)
    {
        try {
            $request->validate([
                'no_laporan' => 'required'
            ]);

            if ($request->type == 'instagram') {
                $design_template = $this->designTemplateLaporanService->createStoryInstagram(array(
                    'no_laporan' => $request->post('no_laporan')),
                    $request->file('instagram'),
                );
            } else{
                $design_template = $this->designTemplateLaporanService->createThumbnailTwitter(array(
                    'no_laporan' => $request->post('no_laporan')),
                    $request->file('twitter'),
                );
            }
            return response()->json(['status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['status' => false]);
        }
    }

    /**
     * Summary of markDesignAsDone
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function markDesignAsDone(Request $request) {
        if ($this->designTemplateLaporanService->markDesignAsDone($request->no_laporan)) {
            return response()->json(['status' => true]);
        } else{
            return response()->json(['status' => false]);
        }
    }

}
