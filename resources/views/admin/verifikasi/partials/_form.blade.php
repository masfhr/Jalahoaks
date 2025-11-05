@csrf
@if(isset($laporan_hoak))
@method('PUT')
@endif

@section('css')
<link rel="stylesheet" href="https://s3-ip.epjlp-yanip.net/jalahoaks-prod/assets/css/bootstrap-datepicker.min.css">
<link rel="stylesheet" href="https://s3-ip.epjlp-yanip.net/jalahoaks-prod/assets/css/image-uploader.min.css">
@endsection

<div style="border-radius: 5px;white-space: nowrap;">
    <div style="display: inline-block; /* not float */width: 40%;margin-inline-end: 10px;">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Slide 1 (Cover)</h3>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label class="">Kesimpulan</label>
                    <div class="">
                        <input class="form-control" type="text" name="section_a_kesimpulan" value="">
                    </div>
                </div>
                <div class="form-group">
                    <label class="">Judul</label>
                    <div class="">
                        <input class="form-control" type="text" name="section_a_judul" value="">
                    </div>
                </div>
                <div class="form-group">
                    <label class="">Gambar</label>
                    <div class="">
                        <textarea class="form-control" type="text" name="section_a_url_gambar"></textarea>
                    </div>
                </div>
                <div class="form-group">
                    <label class="">Sumber</label>
                    <div class="">
                        <textarea class="form-control" type="text" name="section_a_url_sumber"></textarea>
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
                        <input class="form-control" type="text" name="section_b_judul" value="">
                    </div>
                </div>
                <div class="form-group">
                    <label class="">Penjelasan</label>
                    <div class="">
                        <textarea class="form-control" type="text" name="section_b_penjelasan"></textarea>
                    </div>
                </div>
                <div class="form-group">
                    <label class="">Gambar</label>
                    <div class="">
                        <textarea class="form-control" type="text" name="section_b_url_gambar"></textarea>
                    </div>
                </div>
                <div class="form-group">
                    <label class="">Sumber</label>
                    <div class="">
                        <textarea class="form-control" type="text" name="section_b_url_sumber"></textarea>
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
                        <input class="form-control" type="text" name="section_c_judul" value="">
                    </div>
                </div>
                <div class="form-group">
                    <label class="">Penjelasan</label>
                    <div class="">
                        <textarea class="form-control" type="text" name="section_c_penjelasan"></textarea>
                    </div>
                </div>
                <div class="form-group">
                    <label class="">Gambar</label>
                    <div class="">
                        <textarea class="form-control" type="text" name="section_c_url_gambar"></textarea>
                    </div>
                </div>
                <div class="form-group">
                    <label class="">Sumber</label>
                    <div class="">
                        <textarea class="form-control" type="text" name="section_c_url_sumber"></textarea>
                    </div>
                </div>
            </div>
            <!-- /.card-body -->
        </div>
    </div>
    <div @class([ 'd-none'=> $laporan_hoak->hasil_klarifikasi != 'KLARIFIKASI'
        ])
        style="display: inline-block; /* not float */width: 40%;margin-inline-end: 10px;">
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
                        <input class="form-control" type="text" name="section_ci_judul" value="">
                    </div>
                </div>
                <div class="form-group">
                    <label class="">Penjelasan</label>
                    <div class="">
                        <textarea class="form-control" type="text" name="section_ci_penjelasan"></textarea>
                    </div>
                </div>
                <div class="form-group">
                    <label class="">Gambar</label>
                    <div class="">
                        <textarea class="form-control" type="text" name="section_ci_url_gambar"></textarea>
                    </div>
                </div>
                <div class="form-group">
                    <label class="">Sumber</label>
                    <div class="">
                        <textarea class="form-control" type="text" name="section_ci_url_sumber"></textarea>
                    </div>
                </div>
            </div>
            <!-- /.card-body -->
        </div>
    </div>
    <div @class([ 'd-none'=> $laporan_hoak->hasil_klarifikasi != 'KLARIFIKASI'
        ])
        style="display: inline-block; /* not float */width: 40%;margin-inline-end: 10px;">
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
                        <input class="form-control" type="text" name="section_cii_judul" value="">
                    </div>
                </div>
                <div class="form-group">
                    <label class="">Penjelasan</label>
                    <div class="">
                        <textarea class="form-control" type="text" name="section_cii_penjelasan"></textarea>
                    </div>
                </div>
                <div class="form-group">
                    <label class="">Gambar</label>
                    <div class="">
                        <textarea class="form-control" type="text" name="section_cii_url_gambar"></textarea>
                    </div>
                </div>
                <div class="form-group">
                    <label class="">Sumber</label>
                    <div class="form-group">
                        <label for="sumber fakta">Sumber Fakta</label>
                        <div class="tag-container" id="tag-container">

                            @if (!empty($laporan_hoak->JawabanKlarifikasi->link_jawaban) ||
                            $laporan_hoak->JawabanKlarifikasi->link_jawaban != null)
                            @foreach (json_decode($laporan_hoak->JawabanKlarifikasi->link_jawaban) as $item)
                            <div class="tag">
                                {{ $item }}
                                <span class="remove-tag">x</span>
                            </div>
                            @endforeach
                            @else
                            @endif
                            <input type="text" id="tag-input" placeholder="Website Sumber Fakta">
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card-body -->
        </div>
    </div>
</div>
