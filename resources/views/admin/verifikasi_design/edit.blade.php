<x-admin>
    @section('title','Verifikasi Editor ')
    <div class="alert alert-dismissible" role="alert" id="alert" style="display: none;">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                aria-hidden="true">&times;</span></button>
        <p id="alert-message"></p>
    </div>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Verifikasi Editor [Fake Check: <b>{{ $data->User->name }}</b>]</h3>
            <div class="card-tools">
                <a href="{{ route('admin.laporan-hoaks.edit', $data->id) }}" class="btn btn-sm btn-success"><i
                        class="fas fa-arrow-circle-left"></i> Pergi ke Form Laporan Hoaks</a>
                <button onclick="history.back()" class="btn btn-sm btn-success"><i
                        class="fas fa-list"></i> Kembali ke Lists</button>
                {{-- <a href="{{ route('admin.verifikasi.index') }}" class="btn btn-sm btn-success"><i
                        class="fas fa-list"></i> Kembali ke Lists</a> --}}
            </div>
        </div>
        <div class="card-body">
            <div class="">
                <form id="form-submit" action="{{ route('admin.verification-editor.store') }}" method="POST" enctype="multipart/form-data }}">
                    <input type="hidden" name="action" id="action">
                    @include('components.form-laporan')
                </form>
            </div>
        </div>
    </div>



    @section('js')
    <script src="https://s3-ip.epjlp-yanip.net/jalahoaks-prod/assets/js/bootstrap-datepicker.min.js "></script>
    <script src="https://s3-ip.epjlp-yanip.net/jalahoaks-prod/assets/js/bootstrap-timepicker.min.js "></script>
    <script src="https://s3-ip.epjlp-yanip.net/jalahoaks-prod/assets/js/image-uploader.min.js "></script>
    <script src="{{ asset('admin/dist/js/tinymce.min.js') }}"></script>
    @include('admin.jawaban_klarifikasi_kesimpulan.partials._pluginsJS')

    <script>
        $(function () {
            // FUNGSI BARU: Menangani event 'paste'
                $('#tag-input').on('paste', function(e) {
                    // 1. Mencegah teks langsung tertempel di input
                    e.preventDefault();

                    // 2. Ambil data teks dari clipboard
                    let pastedText = (e.originalEvent || e).clipboardData.getData('text/plain');

                    // 3. Pecah teks menjadi beberapa kata berdasarkan spasi (atau lebih)
                    // Regex /\s+/ akan menangani spasi tunggal, ganda, atau bahkan tab
                    let words = pastedText.split(/\s+/);

                    // 4. Looping untuk setiap kata dan buat tag-nya
                    words.forEach(function(word) {
                        let tagValue = word.trim();
                        if (tagValue !== '') {
                            const tagHtml = `
                                <div class="tag">
                                    ${tagValue}
                                    <span class="remove-tag">&times;</span>
                                </div>
                            `;
                            $(tagHtml).insertBefore('#tag-input');
                        }
                    });
                });

                // FUNGSI LAMA (tetap ada): Menangani ketikan manual dengan spasi
                $('#tag-input').on('keyup', function(e) {
                    if (e.key === ' ' || e.keyCode === 32) {
                        e.preventDefault();
                        let tagValue = $(this).val().trim();

                        if (tagValue !== '') {
                            const tagHtml = `
                                <div class="tag">
                                    ${tagValue}
                                    <span class="remove-tag">&times;</span>
                                </div>
                            `;
                            $(tagHtml).insertBefore('#tag-input');
                            $(this).val('');
                        }
                    }
                });

                // FUNGSI HAPUS TAG (tidak berubah)
                $(document).on('click', '.remove-tag', function() {
                    $(this).parent('.tag').remove();
                });

                // FUNGSI FOKUS (tidak berubah)
                $('#tag-container').on('click', function() {
                    $('#tag-input').focus();
                });

        });

        tinymce.init({
            selector: "textarea#section_e_caption",
            plugins: "link, paste",
            paste_as_text: true,
            height: 500, // Sets the height to 500 pixels
            toolbar: "copytextformat | undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent ', // Add your custom button name here",
            setup: (editor) => {
                editor.ui.registry.addButton('copytextformat', {
                    text: 'Copy Format Sosmed', // Text displayed on the button
                    tooltip: 'Copy me!', // Optional: Tooltip on hover
                    onAction: () => {
                        // Define the action to perform when the button is clicked
                        editor.insertContent(`Halo Sobat Jalahoaks!
                                                <br><br>
                                                Benarkah [JUDUL]? Faktanya, [FAKTA].
                                                <br><br>
                                                Informasi di atas merupakan HOAKS dengan jenis [KATEGORI].
                                                <br><br>
                                                Ingat selalu 2L: Lihat dan Laporkan
                                                <br>
                                                Kirim aduan kamu ke: 081350005331 (WhatsApp)
                                                <br><br>
                                                #Jalahoaks
                                                <br>
                                                #JakartaKotaGlobal
                                                <br>
                                                #[HASTAG]
                                                <br>
                                                ---
                                                <br>
                                                Benarkah [JUDUL]? Buka tautan untuk lihat faktanya:
                                                <br><br>
                                                #Jalahoaks<br>
                                                #JakartaKotaGlobal<br>
                                                #[HASTAG]
                        `);
                    }
                });
            }
        });

        function saveChangeApprove(action) {
            $('#action').val(action);
        }

        $('#form-submit').on('submit', function (e) {
            tinymce.triggerSave(true, true);
            e.preventDefault();
            let formData = new FormData(this);

            const allTags = [];

            // 2. Loop setiap elemen '.tag' untuk mendapatkan nilainya
            $('.tag').each(function() {
                // Ambil teks dari tag (contoh: "html×")
                const fullText = $(this).text().trim();
                // Hapus karakter "×" di bagian akhir
                const cleanValue = fullText.slice(0, -1);
                // Masukkan value yang sudah bersih ke dalam array
                allTags.push(cleanValue);
            });

            // 3. Tambahkan array tag ke dalam FormData
            // Kita akan menggabungkannya menjadi satu string yang dipisahkan koma.
            // Ini adalah format yang sangat umum dan mudah diolah di sisi server.
            if (allTags.length > 0) {
                formData.append('tags', allTags.join(','));
            }

            // --- AKHIR BAGIAN TAMBAHAN ---


            // SEKARANG formData SUDAH BERISI SEMUA DATA, TERMASUK TAGS
            // Anda bisa melanjutkan proses pengiriman data dengan AJAX di sini.

            // Untuk memeriksa isinya, Anda bisa gunakan loop seperti ini:
            console.log("Mengecek isi FormData sebelum dikirim:");
            for (let [key, value] of formData.entries()) {
                console.log(key + ': ' + value);
            }

            $.ajax({
                url: $(this).attr('action'), // URL dari atribut action form
                type: 'POST',
                data: formData,
                processData: false, // Jangan proses data
                contentType: false, // Jangan set tipe konten
                dataType: 'json', // Respons berupa JSON
                beforeSend: function() {
                    $('button').attr('disabled', true); // Disable tombol submit
                    toastr.success('Proses Menyimpan data...', 'Mohon tunggu!', { timeOut: 2500 });
                },
                success: function(response) {
                    $('#simpan').attr('disabled', false); // Enable tombol submit
                    setTimeout(function() {
                        toastr.success(response.message, 'Berhasil!', { timeOut: 2000 });

                        window.location.href = "{{route('admin.verification-editor.index')}}";
                    }, 5000); // Tunggu 3 detik sebelum redirect
                },
                error: function(xhr, ajaxOptions, thrownError) {
                    console.log(xhr);
                    // $('input[name="simpan"]').attr('disabled', false); // Enable tombol submit
                    alert('Terjadi kesalahan pada server. Silakan coba lagi.');
                }
            });
        });
    </script>
    @endsection
</x-admin>
