<x-admin>
    @section('css')
    <link rel="stylesheet" href="https://s3-ip.epjlp-yanip.net/jalahoaks-prod/assets/css/bootstrap-datepicker.min.css">
    <link rel="stylesheet" href="https://s3-ip.epjlp-yanip.net/jalahoaks-prod/assets/css/image-uploader.min.css">
    <style>
        .image-uploader .uploaded .uploaded-image {
            width: 150px !important;
            height: 150px !important;
            cursor: pointer;
        }

        .table-no-border {
            border-collapse: collapse; border: none;
        }

        .floating-btn {
            position: fixed; /* Fixes the button's position relative to the viewport */
            bottom: 20px;    /* Positions the button 20px from the bottom of the viewport */
            right: 20px;     /* Positions the button 20px from the right of the viewport */
            background-color: #007bff; /* Example background color */
            color: white;          /* Example text color */
            padding: 15px 25px;    /* Adds padding inside the button */
            border: none;          /* Removes default button border */
            border-radius: 50px;   /* Makes the button rounded */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Adds a subtle shadow */
            cursor: pointer;       /* Changes cursor to a pointer on hover */
            z-index: 1000;         /* Ensures the button stays on top of other content */
        }

        .floating-btn:hover {
            background-color: #0056b3; /* Changes background on hover */
        }
    </style>
    @endsection
    @section('title','Form Design Template')
    <div class="alert alert-dismissible" role="alert" id="alert" style="display: none;">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                aria-hidden="true">&times;</span></button>
        <p id="alert-message"></p>
    </div>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Form Design Template</h3>
            <div class="card-tools">
                <a href="{{ route('admin.laporan-hoaks.edit', $laporan_hoak->id) }}" class="btn btn-sm btn-success"><i
                        class="fas fa-arrow-circle-left"></i> Pergi ke Form Laporan Hoaks</a>
                <a href="{{ route('admin.design-template-laporan.index', ['type' => $type]) }}" class="btn btn-sm btn-success"><i
                        class="fas fa-list"></i> Kembali ke Lists</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">

                        <div class="row">
                            <div class="col-lg-6 col-sm-12 " style="height: 100vh; overflow-y: auto;">
                                <div class="card card-primary collapsed-card">
                                    <div class="card-header">
                                        <h3 class="card-title">Laporan</h3>
                                        <div class="card-tools">
                                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <button type="button" class="btn btn-tool" data-card-widget="remove">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <!-- /.card-header -->
                                    <!-- form start -->
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label>Judul Laporan</label>
                                            <span class="form-control">
                                                {{ $laporan_hoak->judul_laporan }}
                                            </span>
                                        </div>
                                        <div class="form-group" style="border: 3px dotted red; padding: 10px;">
                                            <label>Isi Laporan</label>
                                            <br>
                                            {{strip_tags($laporan_hoak->isi_laporan)}}
                                        </div>

                                        <div class="form-group">
                                            <label>Tanggal Laporan (Tahun-Bulan-Tanggal)</label>
                                            <span class="form-control">
                                                {{ date_humans($laporan_hoak->tgl_laporan) }}
                                            </span>
                                        </div>
                                        <div class="form-group">
                                            <label>File Laporan Hoaks</label>
                                            <div class="d-flex flex-wrap" style="gap: 5px;">
                                                @foreach ($laporan_hoak->media as $item)
                                                <img style="height: 200px; width: auto; object-fit: cover; border-radius: 4px;"
                                                    src="{{$item->view_image}}">
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card card-primary collapsed-card">
                                    <div class="card-header">
                                        <h3 class="card-title">Klarifikasi</h3>
                                        <div class="card-tools">
                                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <button type="button" class="btn btn-tool" data-card-widget="remove">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <!-- /.card-header -->
                                    <!-- form start -->
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label for="hasil_klarifikasi">Hasil Klarifikasi</label>
                                            <p>{{ $laporan_hoak->hasil_klarifikasi }}</p>
                                        </div>
                                        <div class="form-group">
                                            <label for="sub_hasil_klarifikasi">Sub Hasil Klarifikasi</label>
                                            <p>{{ $laporan_hoak->sub_hasil_klarifikasi }}</p>
                                        </div>
                                        <div class="form-group">
                                            <label>Isi Klarifikasi</label>
                                            <ol>
                                                @if ($laporan_hoak->JawabanKlarifikasi->link_jawaban != null)
                                                    @foreach (json_decode($laporan_hoak->JawabanKlarifikasi->link_jawaban) as $item)
                                                <li>{{ $item }}</li>
                                                @endforeach
                                                @endif
                                            </ol>
                                        </div>

                                        <div class="form-group">
                                            <label>File Laporan Hoaks</label>
                                            <div class="d-flex flex-wrap" style="gap: 5px;">
                                                @foreach ($laporan_hoak->JawabanKlarifikasi->media as $item)
                                                <img style="height: 200px; width: auto; object-fit: cover; border-radius: 4px;"
                                                    src="{{$item->view_image}}">
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card card-primary collapsed-card">
                                    <div class="card-header">
                                        <h3 class="card-title">Jawaban Klarifikasi</h3>
                                        <div class="card-tools">
                                            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                                            <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <p><strong><span style="font-size:1.2rem;">PENJELASAN</span></strong></p>
                                        {!! $laporan_hoak->JawabanKlarifikasi->penjelasan !!}
                                        <p><strong><span style="font-size:1.2rem;">KESIMPULAN</span></strong></p>
                                        {!! $laporan_hoak->JawabanKlarifikasi->kesimpulan !!}
                                        <p><strong><span style="font-size:1.2rem;">SUMBER FAKTA</span></strong></p>
                                        <ol style="padding-left: 15px;">
                                            @if ($laporan_hoak->JawabanKlarifikasi->link_jawaban != null)
                                            @foreach (json_decode($laporan_hoak->JawabanKlarifikasi->link_jawaban) as $item)
                                            <li>{{ $item }}</li>
                                            @endforeach
                                            @endif
                                        </ol>
                                    </div>
                                </div>

                                <div class="card card-primary collapsed-card">
                                    <div class="card-header">
                                        <h3 class="card-title">Slide1 </h3>
                                        <div class="card-tools">
                                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <button type="button" class="btn btn-tool" data-card-widget="remove">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <!-- /.card-header -->
                                    <!-- form start -->
                                    <div class="card-body">
                                        <div class="form-group row">
                                            <label class="col-lg-3">Kesimpulan</label>
                                            <div class="col-md-9">
                                                <div class="pharagraph-underline-input">
                                                    {{$materi_konten->section_a_kesimpulan}}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3">Judul</label>
                                            <div class="col-md-9">
                                                <div class="pharagraph-underline-input">
                                                    {{$materi_konten->section_a_judul}}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3">Gambar</label>
                                            <div class="col-md-9">
                                                <div class="pharagraph-underline-input">
                                                    {{$materi_konten->section_a_url_gambar}}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3">Sumber</label>
                                            <div class="col-md-9">
                                                <div class="pharagraph-underline-input">
                                                    {{$materi_konten->section_a_url_sumber}}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card card-primary collapsed-card">
                                    <div class="card-header">
                                        <h3 class="card-title">Slide2 </h3>
                                        <div class="card-tools">
                                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <button type="button" class="btn btn-tool" data-card-widget="remove">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <!-- /.card-header -->
                                    <!-- form start -->
                                    <div class="card-body">
                                        <div class="form-group row">
                                            <label class="col-lg-3">Judul</label>
                                            <div class="col-md-6">
                                                <div class="pharagraph-underline-input">
                                                    {{$materi_konten->section_b_judul}}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3">Penjelasan</label>
                                            <div class="col-md-9">
                                                <div class="pharagraph-underline-input">
                                                    {{$materi_konten->section_b_penjelasan}}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3">Gambar</label>
                                            <div class="col-md-9">
                                                <div class="pharagraph-underline-input">
                                                    {{$materi_konten->section_b_url_gambar}}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3">Sumber</label>
                                            <div class="col-md-9">
                                                <div class="pharagraph-underline-input">
                                                    {{$materi_konten->section_b_url_sumber}}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card card-primary collapsed-card">
                                    <div class="card-header">
                                        <h3 class="card-title">Slide3</h3>
                                        <div class="card-tools">
                                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <button type="button" class="btn btn-tool" data-card-widget="remove">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group row">
                                            <label class="col-lg-3">Judul</label>
                                            <div class="col-md-9">
                                                <div class="pharagraph-underline-input">
                                                    {{$materi_konten->section_c_judul}}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3">Penjelasan</label>
                                            <div class="col-md-9">
                                                <div class="pharagraph-underline-input">
                                                    {{$materi_konten->section_c_penjelasan}}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3">Gambar</label>
                                            <div class="col-md-9">
                                                <div class="pharagraph-underline-input">
                                                    {{$materi_konten->section_c_url_gambar}}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3">Sumber</label>
                                            <div class="col-md-9">
                                                <div class="pharagraph-underline-input">
                                                    {{$materi_konten->section_c_url_sumber}}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card card-primary collapsed-card {{ $laporan_hoak->hasil_klarifikasi != 'KLARIFIKASI' ? 'd-none' : '' }}">
                                    <div class="card-header">
                                        <h3 class="card-title">Slide3 (Lanjutan)</h3>
                                        <div class="card-tools">
                                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <button type="button" class="btn btn-tool" data-card-widget="remove">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group row">
                                            <label class="col-lg-3">Judul</label>
                                            <div class="col-md-9">
                                                <div class="pharagraph-underline-input">
                                                    {{$materi_konten->section_d_judul}}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3">Penjelasan</label>
                                            <div class="col-md-9">
                                                <div class="pharagraph-underline-input">
                                                    {{$materi_konten->section_d_penjelasan}}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3">Gambar</label>
                                            <div class="col-md-9">
                                                <div class="pharagraph-underline-input">
                                                    {{$materi_konten->section_d_url_gambar}}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3">Sumber</label>
                                            <div class="col-md-9">
                                                <div class="pharagraph-underline-input">
                                                    {{$materi_konten->section_d_url_sumber}}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card card-primary collapsed-card {{ $laporan_hoak->hasil_klarifikasi != 'KLARIFIKASI' ? 'd-none' : '' }}">
                                    <div class="card-header">
                                        <h3 class="card-title">Slide3 (Lanjutan)</h3>
                                        <div class="card-tools">
                                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <button type="button" class="btn btn-tool" data-card-widget="remove">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group row">
                                            <label class="col-lg-3">Judul</label>
                                            <div class="col-md-9">
                                                <div class="pharagraph-underline-input">
                                                    {{$materi_konten->section_e_judul}}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3">Penjelasan</label>
                                            <div class="col-md-9">
                                                <div class="pharagraph-underline-input">
                                                    {{$materi_konten->section_e_penjelasan}}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3">Gambar</label>
                                            <div class="col-md-9">
                                                <div class="pharagraph-underline-input">
                                                    {{$materi_konten->section_e_url_gambar}}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3">Sumber</label>
                                            <div class="col-md-9">
                                                <div class="pharagraph-underline-input">
                                                    {{$materi_konten->section_e_url_sumber}}
                                                </div>
                                            </div>
                                        </div>
                                        {{-- <div class="form-group row">
                                            <label class="col-lg-3">Caption</label>
                                            <div class="col-md-9">
                                                <div class="pharagraph-underline-input">
                                                    {!! $materi_konten->section_caption !!}
                                                </div>
                                            </div>
                                        </div> --}}
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12" style="height: 100vh; overflow-y: auto;">
                                {{-- <form action="{{ route('admin.design-template-laporan.store', ['type' => $type, 'design_template_laporan' => $laporan_hoak->id]) }}" method="post" enctype="multipart/form-data"> --}}
                                    <input type="hidden" name="no_laporan" value="{{ $laporan_hoak->no_laporan }}" />
                                    <div class="card card-success">
                                        <div class="card-header">
                                            <h3 class="card-title">Upload Gambar Template</h3>
                                        </div>
                                        <div class="card-body">

                                            <div class="card card-success card-tabs">
                                                <div class="card-header p-0 pt-1">
                                                    <ul class="nav nav-tabs" id="design-template-tab" role="tablist">
                                                        <li class="nav-item" style="width: 33%; padding: 10px;">
                                                            <a style="padding-left: 10px;" class="nav-link active"
                                                                id="design-template-home-tab" data-toggle="pill"
                                                                href="#design-template-home" role="tab"
                                                                aria-controls="design-template-home"
                                                                aria-selected="false">Design Template</a>
                                                        </li>
                                                        <li class="nav-item" style="width: 33%; padding: 10px;">
                                                            <a style="padding-left: 10px;" class="nav-link"
                                                                id="custom-tabs-one-home-tab" data-toggle="pill"
                                                                href="#custom-tabs-one-home" role="tab"
                                                                aria-controls="custom-tabs-one-home"
                                                                aria-selected="false">Instagram</a>
                                                        </li>
                                                        <li class="nav-item" style="width: 33%; padding: 10px;">
                                                            <a style="padding-left: 10px;" class="nav-link"
                                                                id="custom-tabs-one-profile-tab" data-toggle="pill"
                                                                href="#custom-tabs-one-profile" role="tab"
                                                                aria-controls="custom-tabs-one-profile"
                                                                aria-selected="false">Twitter</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <div class="card-body">
                                                    <div class="tab-content" id="custom-tabs-one-tabContent">
                                                        <div class="tab-pane fade" id="custom-tabs-one-home"
                                                            role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">

                                                            <input id='files' type='file'
                                                                style="border-radius: 0;box-shadow: none;border: 1px solid #d3d3d3;padding: 10px;width: 100%;"
                                                                name="instagram" accept="image/*" />
                                                            <img id="thumbnail_instagram" src="{{ !empty($laporan_hoak->media_story_instagram->view_image) ? $laporan_hoak->media_story_instagram->view_image : '' }}"
                                                                @class([
                                                                    "thumbnail",
                                                                    "hidden d-none" => empty($laporan_hoak->media_story_instagram)
                                                                ]) style="width: 100%;" />
                                                            <output id='result' />
                                                        </div>
                                                        <div class="tab-pane fade" id="custom-tabs-one-profile"
                                                            role="tabpanel" aria-labelledby="custom-tabs-one-profile-tab">
                                                            <input id='files_twitter' type='file'
                                                                style="border-radius: 0;box-shadow: none;border: 1px solid #d3d3d3;padding: 10px;width: 100%;"
                                                                name="twitter" accept="image/*" />
                                                            <img id="thumbnail_twitter" src="{{ !empty($laporan_hoak->media_thumbnail_twitter->view_image) ? $laporan_hoak->media_thumbnail_twitter->view_image : ''}}"
                                                                @class([
                                                                    "thumbnail",
                                                                    "hidden d-none" => empty($laporan_hoak->media_thumbnail_twitter)
                                                                ]) style="width: 100%;" />
                                                        </div>
                                                        <div class="tab-pane fade active show" id="design-template-home"
                                                            role="tabpanel" aria-labelledby="design-template-home-tab">
                                                            <label for="">Gambar pertama akan dijadikan sampul (bisa digeser dan diurutkan)</label>
                                                            <div class="form-group">
                                                                <input type="file" id="file-input" multiple accept="image/*" style="display: none;">
                                                                <div id="image-preview-container" class="d-flex flex-wrap" style="gap: 10px; min-height: 150px; border: 1px solid #ddd; padding: 10px; border-radius: 5px;">
                                                                    {{-- Existing images will be loaded here by JS --}}
                                                                </div>
                                                                <div id="image-drop-zone" class="mt-2" style="border: 2px dashed #ccc; padding: 20px; text-align: center; cursor: pointer;">
                                                                    Seret & lepas gambar di sini atau klik untuk memilih
                                                                </div>
                                                                <div id="upload-status" class="mt-2" style="display: none; font-style: italic;"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- /.card -->
                                            </div>
                                            <div class="form-group">
                                                <a target="_preview" @class([
                                                    'btn btn-block btn-primary',
                                                    'd-none' => ($laporan_hoak->media_thumbnail_twitter == null || $laporan_hoak->media_story_instagram == null)
                                                ]) href="{{route('admin.choice-1.detail.share.preview', ['url' => $laporan_hoak->url, 'id' => $laporan_hoak->id])}}">Preview Halaman</a>
                                            </div>
                                        </div>
                                    </div>
                                {{-- </form> --}}
                            </div>
                        </div>
                        <button onclick="window.location.reload();" class="floating-btn">Simpan</button>
                </div>
            </div>
        </div>
    </div>



    @section('js')
        <script src="https://s3-ip.epjlp-yanip.net/jalahoaks-prod/assets/js/bootstrap-datepicker.min.js "></script>
        <script src="https://s3-ip.epjlp-yanip.net/jalahoaks-prod/assets/js/bootstrap-timepicker.min.js "></script>
        <script src="{{ asset('admin/dist/js/tinymce.min.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>

        <script>
            (function() {



                function readURL(input, name) {
                    if (input.files && input.files[0]) {
                        let reader = new FileReader();

                        reader.onload = function(e) {
                            $('#thumbnail_'+name).attr('src', e.target.result).show();
                            $('#thumbnail_'+name).removeClass(['d-none', 'hidden'])
                            console.log('#thumbnail_'+name);

                        }

                        reader.readAsDataURL(input.files[0]); // Baca file sebagai Data URL
                    } else {
                        $('#thumbnail_'+name).attr('src', '#').hide(); // Sembunyikan jika tidak ada file
                    }
                }

                function sendImage(formData, image, params) {
                    $.ajax({
                        type: "POST",
                        url: "{{ route('admin.design-template-laporan.upload-image-story-thumbnail', ['type' => $type]) }}",
                        data: formData,
                        dataType: "JSON",
                        success: function (response) {
                            if (response.status) {
                                readURL(image, params)
                            } else{
                                alert('Something Went Wrong')
                            }
                        },
                        cache: false,
                        contentType: false,
                        processData: false
                    });
                }

                // Pastikan Anda memiliki meta tag CSRF di layout utama Anda, contoh: <meta name="csrf-token" content="{{ csrf_token() }}">
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $('input[name=instagram]').change(function() {
                    var file = this.files[0]
                    if (file) {
                        var formData = new FormData()
                        formData.append('instagram', file)
                        formData.append('type', 'instagram')
                        formData.append('no_laporan', {{ $laporan_hoak->no_laporan }})
                        sendImage(formData, this, 'instagram')
                    }
                })

                $('input[name=twitter]').change(function() {
                    var file = this.files[0]
                    if (file) {
                        var formData = new FormData()
                        formData.append('twitter', file)
                        formData.append('type', 'twitter')
                        formData.append('no_laporan', {{ $laporan_hoak->no_laporan }})
                        sendImage(formData, this, 'twitter')
                    }
                })

                const uploadUrl = "{{ route('admin.design-template-laporan.upload-image', ['type' => $type]) }}";
                const deleteUrl = "{{ route('admin.design-template-laporan.delete-image', ['type' => $type]) }}";
                const reorderUrl = "{{ route('admin.design-template-laporan.reorder-images', ['type' => $type]) }}";
                const noLaporan = $('input[name="no_laporan"]').val();

                const fileInput = $('#file-input');
                const dropZone = $('#image-drop-zone');
                const container = $('#image-preview-container');

                // Load existing images from server (blade-provided)
                let existing = @json($laporan_hoak->media_design_template ?? []);

                function renderImages(list) {
                    container.empty();
                    list.forEach(item => {
                        const el = $(
                            `<div class="image-item" style="position:relative;width:150px;">
                                <img src="${item.view_image}" style="width:150px;height:150px;object-fit:cover;border-radius:4px;" />
                                <button class="btn btn-sm btn-danger btn-delete" data-filename="${item.filename}" style="position:absolute;top:6px;right:6px;">&times;</button>
                            </div>`
                        );
                        el.attr('data-filename', item.filename || '');
                        el.attr('data-id', item.id || '');
                        container.append(el);
                    });
                }

                // initial render
                renderImages(existing);

                // Initialize Sortable
                const sortable = Sortable.create(container[0], {
                    animation: 150,
                    onEnd: function () {
                        // collect order by media ids and post to server
                        const order = [];
                        container.find('.image-item').each(function() {
                            const mid = $(this).data('id');
                            if (mid) order.push(mid);
                        });
                        if (order.length) {
                            $.post(reorderUrl, { no_laporan: noLaporan, order: order }, function(res) {
                                // optional: show status
                            });
                        }
                    }
                });

                // Click drop zone triggers input
                dropZone.on('click', function() { fileInput.trigger('click'); });

                // Handle files from input or drop
                function handleFiles(files) {
                    if (!files || files.length === 0) return;
                    const fd = new FormData();
                    fd.append('no_laporan', noLaporan);
                    // append as files[] so PHP receives array under 'files'
                    for (let i = 0; i < files.length; i++) {
                        fd.append('files[]', files[i]);
                    }

                    $('#upload-status').show().text('Mengunggah...');

                    $.ajax({
                        url: uploadUrl,
                        type: 'POST',
                        data: fd,
                        processData: false,
                        contentType: false,
                        success: function(resp) {
                            $('#upload-status').text(resp.status ? 'Selesai' : (resp.message || 'Gagal'));
                            if (resp.status && Array.isArray(resp.data)) {
                                renderImages(resp.data);
                            }
                            setTimeout(function(){ $('#upload-status').fadeOut(); }, 1500);
                        },
                        error: function(xhr) {
                            $('#upload-status').text('Gagal mengunggah');
                            setTimeout(function(){ $('#upload-status').fadeOut(); }, 1500);
                        }
                    });
                }

                fileInput.on('change', function(e) {
                    handleFiles(e.target.files);
                    // clear
                    $(this).val('');
                });

                // Drag & drop events
                dropZone.on('dragover', function(e) { e.preventDefault(); e.originalEvent.dataTransfer.dropEffect = 'copy'; $(this).addClass('dragover'); });
                dropZone.on('dragleave', function(e) { e.preventDefault(); $(this).removeClass('dragover'); });
                dropZone.on('drop', function(e) {
                    e.preventDefault(); $(this).removeClass('dragover');
                    const dt = e.originalEvent.dataTransfer;
                    handleFiles(dt.files);
                });

                // Delegate delete click
                container.on('click', '.btn-delete', function(e) {
                    e.preventDefault();
                    const mediaId = $(this).closest('.image-item').data('id');
                    if (!mediaId) {
                        // If not uploaded yet, just remove from DOM
                        $(this).closest('.image-item').remove();
                        return;
                    }
                    if (!confirm('Hapus gambar ini?')) return;
                    $.post(deleteUrl, { no_laporan: noLaporan, id: mediaId }, function(resp) {
                        if (resp.status) {
                            // remove element
                            container.find(`[data-id='${mediaId}']`).remove();
                        } else {
                            alert(resp.message || 'Gagal menghapus');
                        }
                    }).fail(function(){ alert('Gagal menghapus'); });
                });
            })();
        </script>
    @endsection
</x-admin>
