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
                        <input class="form-control" type="text" name="section_a_kesimpulan" value="{{ isset($materi_konten->section_a_kesimpulan) ? old('section_a_kesimpulan', $materi_konten->section_a_kesimpulan) : ''}}">
                    </div>
                </div>
                <div class="form-group">
                    <label class="">Penjelasan</label>
                    <div class="">
                        <input class="form-control" type="text" name="section_a_penjelasan" value="{{ isset($materi_konten->section_a_kesimpulan) ? old('section_a_kesimpulan', $materi_konten->section_a_penjelasan) : ''}}">
                    </div>
                </div>
                <div class="form-group">
                    <label class="">Judul</label>
                    <div class="">
                        <input class="form-control" type="text" name="section_a_judul" value="{{ isset($materi_konten->section_a_judul) ? old('section_a_judul', $materi_konten->section_a_judul) : ''}}">
                    </div>
                </div>
                <div class="form-group">
                    <label class="">Gambar</label>
                    <div class="">
                        <textarea class="form-control" type="text" name="section_a_url_gambar">{{ isset($materi_konten->section_a_url_gambar) ? old('section_a_url_gambar', $materi_konten->section_a_url_gambar) : ''}}</textarea>
                    </div>
                </div>
                <div class="form-group">
                    <label class="">Sumber</label>
                    <div class="">
                        <textarea class="form-control" type="text" name="section_a_url_sumber">{{ isset($materi_konten->section_a_url_sumber) ? old('section_a_url_sumber', $materi_konten->section_a_url_sumber) : ''}}</textarea>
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
                        <input class="form-control" type="text" name="section_b_judul" value="{{ isset($materi_konten->section_b_judul) ? old('section_b_judul', $materi_konten->section_b_judul) : ''}}">
                    </div>
                </div>
                <div class="form-group">
                    <label class="">Penjelasan</label>
                    <div class="">
                        <textarea class="form-control" type="text" name="section_b_penjelasan">{{ isset($materi_konten->section_b_penjelasan) ? old('section_b_penjelasan', $materi_konten->section_b_penjelasan) : ''}}</textarea>
                    </div>
                </div>
                <div class="form-group">
                    <label class="">Gambar</label>
                    <div class="">
                        <textarea class="form-control" type="text" name="section_b_url_gambar">{{ isset($materi_konten->section_b_url_gambar) ? old('section_b_url_gambar', $materi_konten->section_b_url_gambar) : ''}}</textarea>
                    </div>
                </div>
                <div class="form-group">
                    <label class="">Sumber</label>
                    <div class="">
                        <textarea class="form-control" type="text" name="section_b_url_sumber">{{ isset($materi_konten->section_b_url_sumber) ? old('section_b_url_sumber', $materi_konten->section_b_url_sumber) : ''}}</textarea>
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
                        <input class="form-control" type="text" name="section_c_judul" value="{{ isset($materi_konten->section_c_judul) ? old('section_c_judul', $materi_konten->section_c_judul) : ''}}">
                    </div>
                </div>
                <div class="form-group">
                    <label class="">Penjelasan</label>
                    <div class="">
                        <textarea class="form-control" type="text" name="section_c_penjelasan">{{ isset($materi_konten->section_c_penjelasan) ? old('section_c_penjelasan', $materi_konten->section_c_penjelasan) : ''}}</textarea>
                    </div>
                </div>
                <div class="form-group">
                    <label class="">Gambar</label>
                    <div class="">
                        <textarea class="form-control" type="text" name="section_c_url_gambar">{{ isset($materi_konten->section_c_url_gambar) ? old('section_c_url_gambar', $materi_konten->section_c_url_gambar) : ''}}</textarea>
                    </div>
                </div>
                <div class="form-group">
                    <label class="">Sumber</label>
                    <div class="">
                        <textarea class="form-control" type="text" name="section_c_url_sumber">{{ isset($materi_konten->section_c_url_sumber) ? old('section_c_url_sumber', $materi_konten->section_c_url_sumber) : ''}}</textarea>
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
                        <input class="form-control" type="text" name="section_ci_judul" value="{{ isset($materi_konten->section_d_judul) ? old('section_d_judul', $materi_konten->section_d_judul) : ''}}">
                    </div>
                </div>
                <div class="form-group">
                    <label class="">Penjelasan</label>
                    <div class="">
                        <textarea class="form-control" type="text" name="section_ci_penjelasan">{{ isset($materi_konten->section_d_penjelasan) ? old('section_d_penjelasan', $materi_konten->section_d_penjelasan) : ''}}</textarea>
                    </div>
                </div>
                <div class="form-group">
                    <label class="">Gambar</label>
                    <div class="">
                        <textarea class="form-control" type="text" name="section_ci_url_gambar">{{ isset($materi_konten->section_d_url_gambar) ? old('section_d_url_gambar', $materi_konten->section_d_url_gambar) : ''}}</textarea>
                    </div>
                </div>
                <div class="form-group">
                    <label class="">Sumber</label>
                    <div class="">
                        <textarea class="form-control" type="text" name="section_ci_url_sumber">{{ isset($materi_konten->section_d_url_sumber) ? old('section_d_url_sumber', $materi_konten->section_d_url_sumber) : ''}}</textarea>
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
                        <input class="form-control" type="text" name="section_cii_judul" value="{{ isset($materi_konten->section_e_judul) ? old('section_e_judul', $materi_konten->section_e_judul) : ''}}">
                    </div>
                </div>
                <div class="form-group">
                    <label class="">Penjelasan</label>
                    <div class="">
                        <textarea class="form-control" type="text" name="section_cii_penjelasan">{{ isset($materi_konten->section_e_penjelasan) ? old('section_e_penjelasan', $materi_konten->section_e_penjelasan) : ''}}</textarea>
                    </div>
                </div>
                <div class="form-group">
                    <label class="">Gambar</label>
                    <div class="">
                        <textarea class="form-control" type="text" name="section_cii_url_gambar">{{ isset($materi_konten->section_e_url_gambar) ? old('section_e_url_gambar', $materi_konten->section_e_url_gambar) : ''}}</textarea>
                    </div>
                </div>
                <div class="form-group">
                    <label class="">Sumber</label>
                    <div class="">
                        <textarea class="form-control" type="text" name="section_cii_url_sumber">{{ isset($materi_konten->section_e_url_sumber) ? old('section_e_url_sumber', $materi_konten->section_e_url_sumber) : ''}}</textarea>
                    </div>
                </div>
            </div>
            <!-- /.card-body -->
        </div>
    </div>
</div>
