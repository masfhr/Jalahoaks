<x-admin>
    @section('title','Form Input Jawaban Klarifikasi (Penjelasan)')
    <div class="alert alert-dismissible" role="alert" id="alert" style="display: none;">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <p id="alert-message"></p>
    </div>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Form Input Jawaban Klarifikasi (Penjelasan)</h3>
            <div class="card-tools">
                <a href="{{ route('admin.laporan-hoaks.edit', $laporan_hoak->id) }}" class="btn btn-sm btn-success"><i class="fas fa-arrow-circle-left"></i> Pergi ke Form Laporan Hoaks</a>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.jawaban-klarifikasi-penjelasan.update', $laporan_hoak->no_laporan) }}" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="no_laporan" value="{{$laporan_hoak->no_laporan}}">
                @include('admin.jawaban_klarifikasi_penjelasan.partials._form')
            </form>
        </div>
    </div>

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
    @endsection

    @section('js')
    <script src="https://s3-ip.epjlp-yanip.net/jalahoaks-prod/assets/js/bootstrap-datepicker.min.js "></script>
    <script src="https://s3-ip.epjlp-yanip.net/jalahoaks-prod/assets/js/bootstrap-timepicker.min.js "></script>
    <script src="https://s3-ip.epjlp-yanip.net/jalahoaks-prod/assets/js/image-uploader.min.js "></script>
    <script src="{{ asset('admin/dist/js/tinymce.min.js') }}"></script>
    @include('admin.jawaban_klarifikasi_penjelasan.partials._pluginsJS')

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

            $('form').on('submit', function(e) {
                tinymce.triggerSave(true, true);
                e.preventDefault(); // Mencegah form melakukan submit langsung

                // Ambil data form
                let formData = new FormData(this);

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
                                window.location.href = "{{route('admin.jawaban-klarifikasi-penjelasan.index')}}";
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
