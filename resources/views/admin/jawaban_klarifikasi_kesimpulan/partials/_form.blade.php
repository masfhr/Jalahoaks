@csrf
@if(isset($laporan_hoak))
@method('PUT')
@endif

@section('css')
<link rel="stylesheet" href="https://s3-ip.epjlp-yanip.net/jalahoaks-prod/assets/css/bootstrap-datepicker.min.css">
<link rel="stylesheet" href="https://s3-ip.epjlp-yanip.net/jalahoaks-prod/assets/css/image-uploader.min.css">
<style>
    .image-uploader .uploaded .uploaded-image {
        width: 150px !important;
        height: 150px !important;
        cursor: pointer;
    }
</style>
<style>
    .img-laporan:hover {
        cursor: pointer;
    }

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
    <div class="col-lg-6 col-sm-12">
        <div class="form-group">
            <label>Nama Pelapor</label>
            <input readonly type="text" required="required" name="nama_pelapor"
                value="{{isset($laporan_hoak) ? old('nama_pelapor', $laporan_hoak->nama_pelapor) : $fakername}}"
                class="form-control">
        </div>
        <div class="form-group">
            <label>No Telepon / Akun Sosial Media</label>
            <input readonly type="text" required="required" name="kontak_pelapor"
                value="{{isset($laporan_hoak) ? old('kontak_pelapor', $laporan_hoak->kontak_pelapor) : ''}}"
                class="form-control">
        </div>
        <div class="form-group">
            <label>Judul Laporan</label>
            <input readonly type="text" required="required" name="judul_laporan"
                value="{{isset($laporan_hoak) ? old('judul_laporan', $laporan_hoak->judul_laporan) : ''}}"
                class="form-control">
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Tanggal Input Laporan</label>
                    <input required="required" readonly="readonly"
                        value="{{isset($laporan_hoak) ? old('tgl_laporan', date_humans($laporan_hoak->tgl_laporan)) : ''}}"
                        name="tgl_laporan" class="form-control datepickerdefault">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Waktu Laporan (Jam:Menit)</label>
                    <input required="required" readonly="readonly"
                        value="{{isset($laporan_hoak) ? old('waktu_laporan', date('H:i',strtotime($laporan_hoak->created_at))) : ''}}"
                        name="waktu_laporan" class="form-control timepicker">
                </div>
            </div>
        </div>
        <div class="form-group">
            <label>File Laporan Hoaks</label>
            <div class="row">
                @if (isset($laporan_hoak) && $laporan_hoak->media)
                @php
                $images = json_decode($laporan_hoak->media)
                @endphp
                @if (is_array($images))
                @foreach ($images as $key => $image)
                <div class="col-md-6 mb-2">
                    <img class="img-laporan" onclick="preview('{{ asset($image->view_image) }}')"
                        src="{{ asset($image->view_image) }}" class="img-thumbnail" style="width: 100%;height: auto;"
                        alt="" srcset="">
                </div>
                @endforeach
                @endif
                @endif
            </div>
        </div>
        <div class="form-group">
            <label>File Klarifikasi Hoaks</label>
            <div class="input-field">
                <div class="input-images" style="padding-top: .5rem;"></div>
            </div>
            <span id="file" class="d-none text-xs text-danger"> Wajib Diisi</span>
        </div>
        <div class="tmp_file"></div>
        <input type="hidden" name="img_klarifikasi_hoaks" id="" value="{{ $laporan_hoak->JawabanKlarifikasi->media ? 'exists' : '' }}">
    </div>
    <div class="col-lg-6 col-sm-12">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Hasil Klarifikasi</label>
                    <select name="hasil_klarifikasi" class="select2 form-control hasil" required="required">
                        <option value="">Pilih</option>
                        <option {{ $laporan_hoak->hasil_klarifikasi == 'FAKTA' ? 'selected' : ''}} value="FAKTA">Fakta
                        </option>
                        <option {{ $laporan_hoak->hasil_klarifikasi == 'HOAKS' ? 'selected' : ''}}
                            value="HOAKS">Disinformasi</option>
                        <option {{ $laporan_hoak->hasil_klarifikasi == 'OPINI' ? 'selected' : ''}} value="OPINI">Opini
                        </option>
                        <option {{ $laporan_hoak->hasil_klarifikasi == 'KLARIFIKASI' ? 'selected' : ''}}
                            value="KLARIFIKASI">Klarifikasi</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Sub Kategori Hasil Klarifikasi</label>
                    <select name="sub_hasil_klarifikasi" class="select2 form-control sub_hasil" disabled="disabled">
                        <option value="">Pilih</option>
                        @foreach (App\Transaction\Constants\GlobalConstant::SUB_HASIL_KLARIFIKASI as $value => $key)
                        <option {{ $laporan_hoak->sub_hasil_klarifikasi == $value ? 'selected' : ''}}
                            value="{{$value}}">{{$key}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="form-group" style="border: 3px dotted red; padding: 10px;">
            <label>Isi Laporan</label>
            <br>
            {{strip_tags($laporan_hoak->isi_laporan)}}
        </div>
        <div class="form-group">
            <label for="penjelasan" rows="100" cols="300">Penjelasan</label>
            <textarea id="penjelasan" name="penjelasan">{{ $laporan_hoak->JawabanKlarifikasi->penjelasan }}</textarea>
        </div>
        <div class="form-group">
            <label for="kesimpulan" rows="100" cols="300">Kesimpulan</label>
            <textarea id="kesimpulan" name="kesimpulan">{{ $laporan_hoak->hasil_klarifikasi == 'KLARIFIKASI' ? '-' : $laporan_hoak->JawabanKlarifikasi->kesimpulan }}</textarea>
        </div>
        <div class="form-group">
            <label for="sumber fakta">Sumber Fakta</label>
            @include('admin.jawaban_klarifikasi_kesimpulan.partials._link_jawaban')
        </div>
        <div id="result" style="margin-top: 15px; font-weight: bold;"></div>
        <input id="simpan" class="btn btn-block btn-primary" name="simpan" value="Simpan Data" type="submit" />

    </div>
</div>

<div class="modal fade" id="image-preview-modal" tabindex="-1" role="dialog" aria-labelledby="image-preview-modal-label"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-body text-center">
                <img src="" id="modal-preview-image" class="img-fluid">
            </div>
        </div>
    </div>
</div>
