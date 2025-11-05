<x-admin>
    @section('title','Form Jawaban Klarifikasi (Kesimpulan & Link)')
    <div class="alert alert-dismissible" role="alert" id="alert" style="display: none;">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <p id="alert-message"></p>
    </div>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Form Jawaban Klarifikasi (Kesimpulan & Link)</h3>
            <div class="card-tools">
                <a href="{{ route('admin.laporan-hoaks.edit', $laporan_hoak->id) }}" class="btn btn-sm btn-success"><i class="fas fa-arrow-circle-left"></i> Pergi ke Form Laporan Hoaks</a>
                <a href="{{ route('admin.jawaban-klarifikasi-kesimpulan.index') }}" class="btn btn-sm btn-success"><i class="fas fa-list"></i> Kembali ke Lists</a>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.jawaban-klarifikasi-kesimpulan.update', $laporan_hoak->no_laporan) }}" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="no_laporan" value="{{$laporan_hoak->no_laporan}}">
                @include('admin.jawaban_klarifikasi_kesimpulan.partials._form')
            </form>
        </div>
    </div>



    @section('js')
    <script src="https://s3-ip.epjlp-yanip.net/jalahoaks-prod/assets/js/bootstrap-datepicker.min.js "></script>
    <script src="https://s3-ip.epjlp-yanip.net/jalahoaks-prod/assets/js/bootstrap-timepicker.min.js "></script>
    <script src="https://s3-ip.epjlp-yanip.net/jalahoaks-prod/assets/js/image-uploader.min.js "></script>
    <script src="{{ asset('admin/dist/js/tinymce.min.js') }}"></script>
    @include('admin.jawaban_klarifikasi_kesimpulan.partials._pluginsJS')

    <script>
        function generate(params) {
            $.get("{{route('admin.generateFakeName')}}",
                function (data, textStatus, jqXHR) {
                    $('input[name="'+params+'"]').val(data[params]);
                },
                "JSON"
            );
        }

        function preview(image) {
            // alert(image);
            $('#image-preview-modal').modal('show');
            $('#modal-preview-image').attr('src', image)
        }


        $(function() {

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

            $('.delete-image').on('click', function (e) {
                e.preventDefault();
                let uploadedImageContainer = $(this).closest('.uploaded-image');
                let oldFileInput = uploadedImageContainer.find('input[name^="old_file"]');
                let fileName = oldFileInput.val();
                var url_delete_image = "{{route('admin.media.destroy', ':any')}}"
                url_delete_image = url_delete_image.replace(':any', fileName);

                if (confirm("Are you sure you want to delete this item?")) {
                    $.ajax({
                        url: url_delete_image, // Your API endpoint
                        type: "DELETE",
                        data: {
                            _token: "{{ csrf_token() }}" // CSRF token for security
                        },
                        success: function(response) {
                            // Handle successful deletion (e.g., remove the row from the table)
                            console.log(response);
                            // $(`#item-row-${itemId}`).remove(); // Example: remove row with specific ID
                        },
                        error: function(xhr) {
                            // Handle errors
                            console.error("Error deleting item:", xhr.responseText);
                        }
                    });
                }

                // alert('The file to be deleted is: ' + fileName);
            })


            $('form').on('submit', function(e) {
                tinymce.triggerSave(true, true);
                e.preventDefault(); // Mencegah form melakukan submit langsung

                // Ambil data form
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

                // Kirim data menggunakan AJAX
                $.ajax({
                    url: $(this).attr('action'), // URL dari atribut action form
                    type: 'POST',
                    data: formData,
                    processData: false, // Jangan proses data
                    contentType: false, // Jangan set tipe konten
                    dataType: 'json', // Respons berupa JSON
                    beforeSend: function() {
                        $('#simpan').attr('disabled', true); // Disable tombol submit
                    },
                    success: function(response) {
                        $('#simpan').attr('disabled', false); // Enable tombol submit

                        if (response.status) {
                            // Jika berhasil, tampilkan pesan sukses dan kosongkan form
                            $('#alert').show();
                            $('#alert-message').html(response.message+' Halaman akan otomatis dialihkan dalam 3 detik.');
                            $('#alert').addClass('alert-success');
                            $('form')[0].reset();
                            $("html, body").animate({scrollTop: 0}, 1000);
                            $('form')[0].reset();
                            setTimeout(function() {
                                window.location.href = "{{route('admin.jawaban-klarifikasi-kesimpulan.index')}}";
                            }, 3000); // Tunggu 2 detik sebelum redirect
                        } else {
                            // Jika gagal, tampilkan pesan error
                            $('#alert').show();
                            $('#alert').addClass('alert-danger');
                            $.each(response.errors, function(key, value) {
                                $('#alert-message').html(value).css('color', 'white');
                            });
                        }
                    },
                    error: function(xhr, ajaxOptions, thrownError) {
                        console.log(xhr);

                        $('input[name="simpan"]').attr('disabled', false); // Enable tombol submit
                            alert('Terjadi kesalahan pada server. Silakan coba lagi.');
                        }
                    });
                });

            $(".hasil").on("change", function() {
                var hasil = $(this).val();
                if (hasil == "HOAKS") {
                    $(".sub_hasil").removeAttr("disabled");
                    $(".sub_hasil").attr("required", "required");
                } else {
                    $(".sub_hasil").attr("disabled", "disabled");
                    $(".sub_hasil").removeAttr("required");
                    $(".sub_hasil").val("");
                }
            });

            if("{{$laporan_hoak->hasil_klarifikasi}}" == "HOAKS"){
                $(".sub_hasil").removeAttr("disabled");
                $(".sub_hasil").attr("required","required");
                }else{
                $(".sub_hasil").attr("disabled", "disabled");
                $(".sub_hasil").removeAttr("required");
                $(".sub_hasil").val("");
            }
        });
    </script>
    @endsection
</x-admin>
