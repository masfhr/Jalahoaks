<x-admin>
    @section('title','Form Tambah Laporan Hoaks')
    <div class="alert alert-dismissible" role="alert" id="alert" style="display: none;">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <p id="alert-message"></p>
    </div>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Form Tambah Laporan Hoaks</h3>
            <div class="card-tools">
                <a href="{{ route('admin.laporan-hoaks.index') }}" class="btn btn-sm btn-success"><i
                        class="fa fa-arrow-left"></i> Kembali ke Lists</a>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.laporan-hoaks.store') }}" method="post" enctype="multipart/form-data">
                @include('admin.laporan_hoaks.partials._form')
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
    @include('admin.laporan_hoaks.partials._pluginsJS')

    <script>
        function generate(params) {
            $.get("{{route('admin.generateFakeName')}}",
                function (data, textStatus, jqXHR) {
                    $('input[name="'+params+'"]').val('Sabar lagi dibuatin ..');
                    setTimeout(() => {
                        $('input[name="'+params+'"]').val(data.no_hp);
                    }, 2000);
                },
                "JSON"
            );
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
                        $('#simpan').attr('value', 'Mohon tunggu ..');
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
                            $('#simpan').attr('value', 'Simpan Data');
                            setTimeout(function() {
                                window.location.href = "{{route('admin.laporan-hoaks.index')}}";
                            }, 3000); // Tunggu 2 detik sebelum redirect
                        } else {
                            // Jika gagal, tampilkan pesan error
                            $('#alert').show();
                            $('#alert').addClass('alert-danger');
                            $.each(response.errors, function(key, value) {
                                $('#alert-message').html(value).css('color', 'white');
                            });
                            $('#simpan').attr('value', 'Simpan Data');
                            $('input[name="simpan"]').attr('disabled', false); // Enable tombol submit

                        }
                    },
                    error: function(xhr, ajaxOptions, thrownError) {

                        for (const [key, value] of Object.entries(xhr.responseJSON.errors)) {
                            console.table(key, value);
                            $('#'+key).removeClass('d-none')
                        }


                        $('input[name="simpan"]').attr('disabled', false); // Enable tombol submit
                        $('input[name="simpan"]').attr('value', 'Simpan Data'); // Enable tombol submit
                        // alert('Terjadi kesalahan pada server. Silakan coba lagi.');
                    }

                });
            });

        });
    </script>
    @endsection
</x-admin>
