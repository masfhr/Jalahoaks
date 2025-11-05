@csrf
@if(isset($laporan_hoak))
@method('PUT')
@endif

<div class="row">
    <div class="col-lg-6 col-sm-12">
        <div class="form-group">
            <label>Nama Pelapor</label>
            <input type="text" name="nama_pelapor" value="{{isset($laporan_hoak) ? old('nama_pelapor', $laporan_hoak->nama_pelapor) : $fakername}}" class="form-control">
            <span id="nama_pelapor" class="d-none text-xs text-danger"> Wajib Diisi</span>
        </div>
        <div class="form-group">
            <label>No Telepon / Akun Sosial Media</label>
            <div class="input-group">
                <input type="text" name="kontak_pelapor" value="{{isset($laporan_hoak) ? old('kontak_pelapor', $laporan_hoak->kontak_pelapor) : ''}}" class="form-control">
                <div class="input-group-append">
                    <button class="btn btn-primary" type="button" onclick="generate('kontak_pelapor')" style="cursor: pointer;">generate</button>
                </div>
            </div>
            <span id="kontak_pelapor" class="d-none text-xs text-danger"> Wajib Diisi</span>
        </div>
        <div class="form-group">
            <label>Judul Laporan</label>
            <input type="text" name="judul_laporan" value="{{isset($laporan_hoak) ? old('judul_laporan', $laporan_hoak->judul_laporan) : ''}}" class="form-control">
            <span id="judul_laporan" class="d-none text-xs text-danger"> Wajib Diisi</span>
        </div>
        <div class="form-group">
            <label>Isi Laporan</label>
            <textarea class="form-control" rows="20" data-tagret="#textarea" name="isi_laporan">{{isset($laporan_hoak) ? old('isi_laporan', $laporan_hoak->isi_laporan) : ''}}</textarea>
            <span id="isi_laporan" class="d-none text-xs text-danger"> Wajib Diisi</span>
        </div>

    </div>
    <div class="col-lg-6 col-sm-12">
        <div class="form-group">
            <label>Tanggal Laporan (Tahun-Bulan-Tanggal)</label>
            <input required="required" readonly="readonly" value="{{isset($laporan_hoak) ? old('tgl_laporan', $laporan_hoak->tgl_laporan) : ''}}" name="tgl_laporan"
                class="form-control datepickerdefault">
            <span id="tgl_laporan" class="d-none text-xs text-danger"> Wajib Diisi</span>
        </div>
        <div class="form-group">
            <label>Waktu Laporan (Jam:Menit)</label>
            <input required="required" readonly="readonly" value="{{isset($laporan_hoak) ? old('waktu_laporan', $laporan_hoak->waktu_laporan) : ''}}" name="waktu_laporan"
                class="form-control timepicker">
        </div>
        <div class="form-group">
            <label>File Laporan Hoaks</label>
            <div class="input-field">
                <div class="input-images" style="padding-top: .5rem;"></div>
            </div>
            <span id="file" class="d-none text-xs text-danger"> Wajib Diisi</span>
        </div>
        <div class="tmp_file">
        </div>

        <div class="form-group">
            <input id="simpan" class="btn btn-block btn-primary" name="simpan" value="Simpan Data" type="submit" />
        </div>
    </div>
</div>
