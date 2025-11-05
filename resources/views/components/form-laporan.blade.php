@csrf
@section('css')
<style>
    /* Wadah utama */
    .tag-container {
        border: 1px solid #ccc;
        padding: 10px;
        border-radius: 5px;
        display: flex;
        /* Membuat item di dalamnya sejajar */
        flex-wrap: wrap;
        /* Izinkan tag untuk pindah ke baris baru */
        align-items: center;
    }

    /* Style untuk setiap tag */
    .tag {
        background-color: #007bff;
        color: white;
        padding: 5px 10px;
        margin: 5px;
        border-radius: 5px;
        display: flex;
        align-items: center;
        font-size: 14px;
    }

    /* Tombol hapus (x) pada setiap tag */
    .remove-tag {
        margin-left: 8px;
        cursor: pointer;
        font-weight: bold;
    }

    /* Input field */
    #tag-input {
        border: none;
        outline: none;
        flex-grow: 1;
        /* Membuat input mengisi sisa ruang */
        padding: 5px;
        font-size: 16px;
    }
</style>
@endsection
<div class="row">
    <div class="col-md-3">
        <ul class="nav flex-column nav-tabs" id="vert-tabs-tab" role="tablist" aria-orientation="vertical">
            <li class="nav-item">
                <a style="padding: 20px;" class="nav-link active" id="vert-tabs-home-tab" data-toggle="pill"
                    href="#vert-tabs-home" role="tab" aria-controls="vert-tabs-home" aria-selected="true">Laporan</a>
            </li>
            <li class="nav-item">
                <a style="padding: 20px;" class="nav-link" id="vert-tabs-profile-tab" data-toggle="pill"
                    href="#vert-tabs-profile" role="tab" aria-controls="vert-tabs-profile"
                    aria-selected="false">Klairifikasi</a>
            </li>
            <li class="nav-item">
                <a style="padding: 20px;" class="nav-link" id="vert-tabs-messages-tab" data-toggle="pill"
                    href="#vert-tabs-messages" role="tab" aria-controls="vert-tabs-messages"
                    aria-selected="false">Jawaban
                    Laporan</a>
            </li>
            <li class="nav-item">
                <a style="padding: 20px;" class="nav-link" id="vert-tabs-settings-tab" data-toggle="pill"
                    href="#vert-tabs-settings" role="tab" aria-controls="vert-tabs-settings"
                    aria-selected="false">Materi
                    Konten</a>
            </li>
            <li class="nav-item">
                <a style="padding: 20px;" class="nav-link" id="vert-tabs-socmed-tab" data-toggle="pill"
                    href="#vert-tabs-socmed" role="tab" aria-controls="vert-tabs-socmed"
                    aria-selected="false">Socmed</a>
            </li>
        </ul>
    </div>
    <div class="col-md-9">
        <div class="tab-content" id="vert-tabs-tabContent">
            <div class="tab-pane text-left fade show active" id="vert-tabs-home" role="tabpanel"
                aria-labelledby="vert-tabs-home-tab">
                <div class="card card-warning">
                    <div class="card-header">
                        <h3 class="card-title">Laporan [ {{ $data->no_laporan }} ]
                        </h3>

                    </div>
                    <!-- /.card-header -->
                    <!-- form start -->

                    <div class="card-body">
                        <div class="panel-body">

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="clearfix">Judul Laporan</label>
                                        <p class="pharagraph-underline-input">
                                            {{ $data->judul_laporan }}
                                        </p>
                                    </div>

                                    <div class="form-group">
                                        <label>Isi Laporan</label>
                                        {!! $data->isi_laporan !!}
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>File Laporan Hoaks</label>
                                        <div>
                                            @if (!empty($data->media))
                                            @foreach ($data->media as $media)
                                            <a target="laporan_hoaks" data-fancybox="gallery" href="">
                                                <img style="width: 100%" src="{{$media->view_image}}">
                                            </a>
                                            @endforeach
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <!-- /.card-body -->

                </div>
            </div>
            <div class="tab-pane fade" id="vert-tabs-profile" role="tabpanel" aria-labelledby="vert-tabs-profile-tab">
                <div class="card card-warning">
                    <div class="card-header">
                        <h3 class="card-title">Hasil Pencarian Fakta Laporan [{{
                            $data->no_laporan }}]
                        </h3>

                    </div>
                    <!-- /.card-header -->
                    <!-- form start -->

                    <div class="card-body">
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Hasil Klarifikasi</label>
                                        <select name="laporan_hoak[hasil_klarifikasi]"
                                            class="select2 form-control hasil" required="required">
                                            <option {{ $data->hasil_klarifikasi == 'FAKTA' ? 'selected' : ''}}
                                                value="FAKTA">Fakta</option>
                                            <option {{ $data->hasil_klarifikasi == 'HOAKS' ? 'selected' : ''}}
                                                value="HOAKS">Disinformasi</option>
                                            <option {{ $data->hasil_klarifikasi == 'OPINI' ? 'selected' : ''}}
                                                value="OPINI">Opini</option>
                                            <option {{ $data->hasil_klarifikasi == 'KLARIFIKASI' ? 'selected' : ''}}
                                                value="KLARIFIKASI">Klarifikasi</option>
                                        </select>


                                    </div>
                                    <div class="form-group">
                                        <label>Sub Kategori Hasil Klarifikasi</label>
                                        <select name="laporan_hoak[sub_hasil_klarifikasi]"
                                            class="select2 form-control sub_hasil">
                                            <option value="">Pilih</option>

                                            @foreach (App\Transaction\Constants\GlobalConstant::SUB_HASIL_KLARIFIKASI as $value => $key)
                                            <option {{ $data->sub_hasil_klarifikasi == $value ? 'selected' : ''}}
                                                value="{{$value}}">{{$key}}</option>
                                            @endforeach
                                        </select>


                                    </div>
                                    <div class="form-group">
                                        <label>Isi Klarifikasi</label>
                                        <div class="pharagraph-underline-input">
                                            @if(is_string($data->JawabanKlarifikasi->link_jawaban))
                                            <p>{{$data->JawabanKlarifikasi->link_jawaban}}</p>
                                            @else
                                            <ol style="padding: 15px">
                                            @if ($data->JawabanKlarifikasi->link_jawaban != null)
                                                @foreach (json_decode($data->JawabanKlarifikasi->link_jawaban) as $item)
                                                    <li><div class="pharagraph-underline-input">{{ $item }}</div></li>
                                                @endforeach
                                            @endif
                                            </ol>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>File Hasil Klarifikasi</label>
                                        <div class="row">
                                            @if (!empty($data->JawabanKlarifikasi->media))
                                            @foreach ($data->JawabanKlarifikasi->media as $item)
                                            <div class="col-md-6">
                                                <a target="hasil_klarifikasi" data-fancybox="gallery"
                                                    href="{{ $item->view_image }}">
                                                    <img style="width: 100%" src="{{$item->view_image}}">
                                                </a>
                                            </div>
                                            @endforeach
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /.card-body -->

                </div>
            </div>
            <div class="tab-pane fade" id="vert-tabs-messages" role="tabpanel" aria-labelledby="vert-tabs-messages-tab">
                <div class="card card-warning">
                    <div class="card-header">
                        <h3 class="card-title">Draft Jawaban Laporan [{{ $data->no_laporan
                            }}]
                        </h3>

                    </div>
                    <!-- /.card-header -->
                    <!-- form start -->
                    <div class="card-body">
                        <div class="panel-body">
                            <div class="form-group" style="border: 3px dotted red; padding: 10px;">
                                <label>Isi Laporan</label>
                                {!! $data->isi_laporan !!}
                            </div>
                            <div class="form-group">
                                <label>Penjelasan</label>
                                <textarea name="jawaban_klarifikasi[penjelasan]"
                                    id="penjelasan">{!! $data->JawabanKlarifikasi->penjelasan !!}</textarea>
                            </div>
                            <div class="form-group">
                                <label>Kesimpulan</label>
                                <textarea name="jawaban_klarifikasi[kesimpulan]"
                                    id="kesimpulan">{!! $data->JawabanKlarifikasi->kesimpulan !!}</textarea>
                            </div>
                            <div class="form-group">
                                <label for="sumber fakta">Sumber Fakta</label>
                                <div class="tag-container" id="tag-container">

                                    @if (!empty($data->JawabanKlarifikasi->link_jawaban) || $data->JawabanKlarifikasi->link_jawaban != null)
                                        @foreach (json_decode($data->JawabanKlarifikasi->link_jawaban) as $item)
                                        <div class="tag">
                                            {{ $item }}
                                            <span class="remove-tag">x</span>
                                        </div>
                                        @endforeach
                                        <input type="text" id="tag-input" placeholder="Website Sumber Fakta">
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /.card-body -->

                </div>
            </div>
            <div class="tab-pane fade" id="vert-tabs-settings" role="tabpanel" aria-labelledby="vert-tabs-settings-tab"
                style="overflow-y: auto;">

                <input type="hidden" name="laporan_hoak[no_laporan]" value="{{ $data->no_laporan }}">
                <div style="border-radius: 5px;white-space: nowrap;">
                    <div style="display: inline-block; /* not float */width: 40%;margin-inline-end: 10px;">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Slide 1 (Cover)</h3>
                            </div>
                            <!-- /.card-header -->
                            <!-- form start -->
                            <div class="card-body">
                                <div class="form-group">
                                    <label class="">Kesimpulan</label>
                                    <div class="">
                                        <input class="form-control" type="text"
                                            name="materi_konten[section_a_kesimpulan]"
                                            value="{{$data->MateriKonten->section_a_kesimpulan}}">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="">Judul</label>
                                    <div class="">
                                        <input class="form-control" type="text" name="materi_konten[section_a_judul]"
                                            value="{{$data->MateriKonten->section_a_judul}}">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="">Penjelasan</label>
                                    <div class="">
                                        <input class="form-control" type="text" name="materi_konten[section_a_penjelasan]"
                                            value="{{$data->MateriKonten->section_a_penjelasan}}">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="">Gambar</label>
                                    <div class="">
                                        <textarea class="form-control" type="text"
                                            name="materi_konten[section_a_url_gambar]">{{$data->MateriKonten->section_a_url_gambar}}</textarea>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="">Sumber</label>
                                    <div class="">
                                        <textarea class="form-control" type="text"
                                            name="materi_konten[section_a_url_sumber]">{{$data->MateriKonten->section_a_url_sumber}}</textarea>
                                    </div>
                                </div>
                            </div>
                            <!-- /.card-body -->
                        </div>
                    </div>
                    <div style="display: inline-block; /* not float */width: 40%;margin-inline-end: 10px;">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Slide 2 (Laporan Hoaks)</h3>
                            </div>
                            <!-- /.card-header -->
                            <!-- form start -->
                            <div class="card-body">
                                <div class="form-group">
                                    <label class="">Judul</label>
                                    <div class="">
                                        <input class="form-control" type="text" name="materi_konten[section_b_judul]"
                                            value="{{$data->MateriKonten->section_b_judul}}">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="">Penjelasan</label>
                                    <div class="">
                                        <textarea class="form-control" type="text"
                                            name="materi_konten[section_b_penjelasan]">{{$data->MateriKonten->section_b_penjelasan}}</textarea>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="">Gambar</label>
                                    <div class="">
                                        <textarea class="form-control" type="text"
                                            name="materi_konten[section_b_url_gambar]">{{$data->MateriKonten->section_b_url_gambar}}</textarea>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="">Sumber</label>
                                    <div class="">
                                        <textarea class="form-control" type="text"
                                            name="materi_konten[section_b_url_sumber]">{{$data->MateriKonten->section_b_url_sumber}}</textarea>
                                    </div>
                                </div>
                            </div>
                            <!-- /.card-body -->
                        </div>
                    </div>
                    <div style="display: inline-block; /* not float */width: 40%;margin-inline-end: 10px;">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Slide 3 (Klarifikasi)</h3>
                            </div>
                            <!-- /.card-header -->
                            <!-- form start -->
                            <div class="card-body">
                                <div class="form-group">
                                    <label class="">Judul</label>
                                    <div class="">
                                        <input class="form-control" type="text" name="materi_konten[section_c_judul]"
                                            value="{{$data->MateriKonten->section_c_judul}}">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="">Penjelasan</label>
                                    <div class="">
                                        <textarea class="form-control" type="text"
                                            name="materi_konten[section_c_penjelasan]">{{$data->MateriKonten->section_c_penjelasan}}</textarea>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="">Gambar</label>
                                    <div class="">
                                        <textarea class="form-control" type="text"
                                            name="materi_konten[section_c_url_gambar]">{{$data->MateriKonten->section_c_url_gambar}}</textarea>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="">Sumber</label>
                                    <div class="">
                                        <textarea class="form-control" type="text"
                                            name="materi_konten[section_c_url_sumber]">{{$data->MateriKonten->section_c_url_sumber}}</textarea>
                                    </div>
                                </div>
                            </div>
                            <!-- /.card-body -->
                        </div>
                    </div>
                    <div @class(['d-none'=> $data->hasil_klarifikasi != 'KLARIFIKASI'])
                        style="display: inline-block; /* not float */width:
                        40%;margin-inline-end: 10px;">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Slide 3 (Lanjutan)</h3>
                            </div>
                            <!-- /.card-header -->
                            <!-- form start -->
                            <div class="card-body">
                                <div class="form-group">
                                    <label class="">Judul</label>
                                    <div class="">
                                        <input class="form-control" type="text" name="materi_konten[section_ci_judul]"
                                            value="{{$data->MateriKonten->section_ci_judul}}">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="">Penjelasan</label>
                                    <div class="">
                                        <textarea class="form-control" type="text"
                                            name="materi_konten[section_ci_penjelasan]"> {{$data->MateriKonten->section_ci_penjelasan}}</textarea>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="">Gambar</label>
                                    <div class="">
                                        <textarea class="form-control" type="text"
                                            name="materi_konten[section_ci_url_gambar]">{{$data->MateriKonten->section_ci_url_gambar}}</textarea>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="">Sumber</label>
                                    <div class="">
                                        <textarea class="form-control" type="text"
                                            name="materi_konten[section_ci_url_sumber]">{{$data->MateriKonten->section_ci_url_sumber}}</textarea>
                                    </div>
                                </div>
                            </div>
                            <!-- /.card-body -->
                        </div>
                    </div>
                    <div @class(['d-none'=> $data->hasil_klarifikasi != 'KLARIFIKASI'])
                        style="display: inline-block; /* not float */width:
                        40%;margin-inline-end: 10px;">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Slide 3 (Lanjutan)</h3>
                            </div>
                            <!-- /.card-header -->
                            <!-- form start -->
                            <div class="card-body">
                                <div class="form-group">
                                    <label class="">Judul</label>
                                    <div class="">
                                        <input class="form-control" type="text" name="materi_konten[section_cii_judul]"
                                            value="{{$data->MateriKonten->section_cii_judul}}">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="">Penjelasan</label>
                                    <div class="">
                                        <textarea class="form-control" type="text"
                                            name="materi_konten[section_cii_penjelasan]">{{$data->MateriKonten->section_cii_penjelasan}}</textarea>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="">Gambar</label>
                                    <div class="">
                                        <textarea class="form-control" type="text"
                                            name="materi_konten[section_cii_url_gambar]">{{$data->MateriKonten->section_cii_url_gambar}}</textarea>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="">Sumber</label>
                                    <div class="">
                                        <textarea class="form-control" type="text"
                                            name="materi_konten[section_cii_url_sumber]">{{$data->MateriKonten->section_cii_url_sumber}}</textarea>
                                    </div>
                                </div>
                            </div>
                            <!-- /.card-body -->
                        </div>
                    </div>
                </div>

            </div>
            <div class="tab-pane fade" id="vert-tabs-socmed" role="tabpanel" aria-labelledby="vert-tabs-socmed-tab">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Sosial Media</h3>
                    </div>
                    <!-- /.card-header -->
                    <!-- form start -->
                    <div class="card-body">
                        <div class="form-group">
                            <label>Caption</label>
                            <textarea class="form-control" rows="50" type="text" id="section_e_caption"
                                name="materi_konten[section_e_caption]">{{$data->MateriKonten->section_caption}}</textarea>
                        </div>
                    </div>
                    <div class="d-flex flex-row-reverse">
                        <button class="m-2 btn btn-danger">Tolak</button>
                        <button onclick="saveChangeApprove('change-approve')" class="m-2 btn btn-success">Simpan & Setujui</button>
                        <button onclick="saveChangeApprove('change')" class="m-2 btn btn-primary">Simpan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
