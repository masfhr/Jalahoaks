@csrf
@if(isset($laporan_hoak))
@method('PUT')
@endif

<div class="row">
    <div class="col-lg-6 col-sm-12">
        <div class="form-group">
            <label>Judul Literasi</label>
            <input type="text" name="judul" value="" class="form-control">
            <span id="judul" class="d-none text-xs text-danger"> Wajib Diisi</span>
        </div>

        <div class="form-group">
            <label>Pilih Kategori</label>
            <select name="kategori" id="" class="form-control">
                <option value="">Pilih Kategori</option>
                <option value="Artikel">Artikel</option>
                <option value="Berita">Berita</option>
            </select>
            <span id="kategori" class="d-none text-xs text-danger"> Wajib Diisi</span>
        </div>

    </div>
    <div class="col-lg-6 col-sm-12">
        <div class="card card-primary card-tabs">
            <div class="card-header p-0 pt-1">
                <ul class="nav nav-tabs" id="custom-tabs-one-tab" role="tablist">
                    <li class="nav-item" style="width: 50%;">
                        <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill"
                            href="#custom-tabs-one-home" role="tab" aria-controls="custom-tabs-one-home"
                            aria-selected="true">Cover</a>
                    </li>
                    <li class="nav-item" style="width: 50%;">
                        <a class="nav-link" id="custom-tabs-one-profile-tab" data-toggle="pill"
                            href="#custom-tabs-one-profile" role="tab" aria-controls="custom-tabs-one-profile"
                            aria-selected="false">Thumbnail</a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content" id="custom-tabs-one-tabContent">
                    <div class="tab-pane fade show active" id="custom-tabs-one-home" role="tabpanel"
                        aria-labelledby="custom-tabs-one-home-tab">
                        <div class="form-group">
                            <label>Cover</label>
                            <input type="file" name="cover" id="coverInput" accept="image/*">
                            <div class="mt-2">
                                <img id="coverPreview" alt="Preview Cover" style="max-width:100%;max-height:100%;display:none;border:1px solid #e2e8f0;padding:4px;border-radius:4px;" />
                            </div>
                            <span id="cover" class="d-none text-xs text-danger"> Wajib Diisi</span>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="custom-tabs-one-profile" role="tabpanel"
                        aria-labelledby="custom-tabs-one-profile-tab">
                        <div class="form-group">
                            <label>Thumbnail</label>
                            <input type="file" name="thumbnail" id="thumbnailInput" accept="image/*">
                            <div class="mt-2">
                                <img id="thumbnailPreview" alt="Preview Thumbnail" style="max-width:100%;max-height:100%;display:none;border:1px solid #e2e8f0;padding:4px;border-radius:4px;" />
                            </div>
                            <span id="thumbnail" class="d-none text-xs text-danger"> Wajib Diisi</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
    </div>

    <div class="col-12">
        <div class="form-group">
            <label>Isi Literasi</label>
            <textarea name="isi_literasi" id="isi_literasi"></textarea>
            <span id="isi_literasi" class="d-none text-xs text-danger"> Wajib Diisi</span>
        </div>
        <div class="form-group">
            <input id="preview" class="btn btn-block btn-primary" name="preview" value="Preview" type="button" />
        </div>
    </div>
</div>
<script>
    (function () {

        function readImage(input, previewSelector) {
            const preview = document.getElementById(previewSelector);
            if (!input || !preview) return;
            const file = input.files && input.files[0];
            if (!file) {
                preview.src = '';
                preview.style.display = 'none';
                return;
            }
            if (!file.type.startsWith('image/')) {
                alert('File harus berupa gambar.');
                input.value = '';
                preview.style.display = 'none';
                return;
            }
            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }

        document.addEventListener('DOMContentLoaded', function () {
            const coverInput = document.getElementById('coverInput');
            const thumbInput = document.getElementById('thumbnailInput');
            const previewBtn = document.getElementById('preview');
            if (coverInput) coverInput.addEventListener('change', function () { readImage(this, 'coverPreview'); });
            if (thumbInput) thumbInput.addEventListener('change', function () { readImage(this, 'thumbnailPreview'); });

            // Preview handler: send form data to server route and open response in new window
            if (previewBtn) {
                previewBtn.addEventListener('click', function (ev) {
                    ev.preventDefault();
                    // collect data
                    const url = "{{ route('choice-1.article') }}";
                    const token = "{{ csrf_token() }}";
                    const formData = new FormData();
                    formData.append('_token', token);

                    // include fields if present
                    // If a rich text editor is active, make sure its content is synced to the textarea
                    if (typeof tinyMCE !== 'undefined' && tinyMCE) {
                        try { tinyMCE.triggerSave(); } catch (e) { console.warn('tinyMCE.triggerSave failed', e); }
                    }
                    // CKEditor classic instance sync (fallback)
                    if (typeof CKEDITOR !== 'undefined' && CKEDITOR && CKEDITOR.instances && CKEDITOR.instances['isi_literasi']) {
                        try { CKEDITOR.instances['isi_literasi'].updateElement(); } catch (e) { console.warn('CKEDITOR.updateElement failed', e); }
                    }

                    const judul = document.querySelector('input[name=judul]');
                    const kategori = document.querySelector('select[name=kategori]');
                    const isi = document.getElementById('isi_literasi');
                    if (judul) formData.append('judul', judul.value || '');
                    if (kategori) formData.append('kategori', kategori.value || '');
                    if (isi) formData.append('isi_literasi', isi.value || '');

                    // files
                    if (coverInput && coverInput.files && coverInput.files[0]) {
                        formData.append('cover', coverInput.files[0]);
                    }
                    if (thumbInput && thumbInput.files && thumbInput.files[0]) {
                        formData.append('thumbnail', thumbInput.files[0]);
                    }

                    // optional: indicate preview mode
                    formData.append('preview', '1');

                    // show simple loading
                    previewBtn.disabled = true;
                    previewBtn.value = 'Mempersiapkan preview...';

                    fetch(url, {
                        method: 'POST',
                        body: formData,
                        credentials: 'same-origin'
                    }).then(function (res) {
                        if (!res.ok) throw new Error('Network response was not ok');
                        return res.text();
                    }).then(function (html) {
                        const newWin = window.open('', '_blank');
                        if (!newWin) {
                            alert('Pop-up diblokir. Izinkan pop-up untuk melihat preview.');
                            return;
                        }
                        // write response HTML into new window
                        newWin.document.open();
                        newWin.document.write(html);
                        newWin.document.close();
                    }).catch(function (err) {
                        console.error(err);
                        alert('Gagal membuat preview. Cek konsol untuk detail.');
                    }).finally(function () {
                        previewBtn.disabled = false;
                        previewBtn.value = 'Preview';
                    });
                });
            }
        });
    })();
</script>
