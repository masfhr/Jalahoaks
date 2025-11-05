<x-admin>
    @section('title','Form Materi Konten')
    <div class="alert alert-dismissible" role="alert" id="alert" style="display: none;">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                aria-hidden="true">&times;</span></button>
        <p id="alert-message"></p>
    </div>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Form Materi Konten</h3>
            <div class="card-tools">
                <a href="{{ route('admin.laporan-hoaks.edit', $laporan_hoak->id) }}" class="btn btn-sm btn-success"><i
                        class="fas fa-arrow-circle-left"></i> Pergi ke Form Laporan Hoaks</a>
                <a href="{{ route('admin.jawaban-klarifikasi-kesimpulan.index') }}" class="btn btn-sm btn-success"><i
                        class="fas fa-list"></i> Kembali ke Lists</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <ul style="margin-bottom: 10px;" class="nav nav-tabs" id="vert-tabs-tab" role="tablist">
                        <li class="nav-item">
                            <a style="padding: 20px;" class="nav-link active" id="vert-tabs-home-tab" data-toggle="pill"
                                href="#vert-tabs-home" role="tab" aria-controls="vert-tabs-home"
                                aria-selected="true">Laporan</a>
                        </li>
                        <li class="nav-item">
                            <a style="padding: 20px;" class="nav-link" id="vert-tabs-profile-tab" data-toggle="pill"
                                href="#vert-tabs-profile" role="tab" aria-controls="vert-tabs-profile"
                                aria-selected="false">Klairifikasi</a>
                        </li>
                        <li class="nav-item">
                            <a style="padding: 20px;" class="nav-link" id="vert-tabs-messages-tab" data-toggle="pill"
                                href="#vert-tabs-messages" role="tab" aria-controls="vert-tabs-messages"
                                aria-selected="false">Jawaban Laporan</a>
                        </li>
                        <li class="nav-item">
                            <a style="padding: 20px;" class="nav-link" id="vert-tabs-settings-tab" data-toggle="pill"
                                href="#vert-tabs-settings" role="tab" aria-controls="vert-tabs-settings"
                                aria-selected="false">Materi Konten</a>
                        </li>
                        <li class="nav-item">
                            <a style="padding: 20px;" class="nav-link" id="vert-tabs-socmed-tab" data-toggle="pill"
                                href="#vert-tabs-socmed" role="tab" aria-controls="vert-tabs-socmed"
                                aria-selected="false">Socmed</a>
                        </li>
                    </ul>
                    <div class="tab-content" id="vert-tabs-tabContent">
                        <div class="tab-pane text-left fade show active" id="vert-tabs-home" role="tabpanel"
                            aria-labelledby="vert-tabs-home-tab">
                            <div class="card card-warning">
                                <div class="card-header">
                                    <h3 class="card-title">Laporan [
                                        <?= $laporan_hoak->no_laporan ?>]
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
                                                        <?= $laporan_hoak->judul_laporan; ?>
                                                    </p>
                                                </div>

                                                <div class="form-group">
                                                    <label>Isi Laporan</label>
                                                    <p class="pharagraph-underline-input">
                                                        <?= $laporan_hoak->isi_laporan; ?>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>File Laporan Hoaks</label>
                                                    <div>
                                                        @if (!empty($laporan_hoak->media))
                                                            <div id="carouselLaporanHoaks" class="carousel slide" data-ride="carousel">
                                                                <div class="carousel-inner">
                                                                    @foreach ($laporan_hoak->media as $key => $item)
                                                                        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                                                            <a target="laporan_hoaks" data-fancybox="gallery" href="<?= $item->view_image ?>">
                                                                                <img style="width: 100%;" src="<?= $item->view_image ?>" class="d-block w-100">
                                                                            </a>
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                                @if (count($laporan_hoak->media) > 1)
                                                                    <a class="carousel-control-prev" href="#carouselLaporanHoaks" role="button" data-slide="prev">
                                                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                                        <span class="sr-only">Previous</span>
                                                                    </a>
                                                                    <a class="carousel-control-next" href="#carouselLaporanHoaks" role="button" data-slide="next">
                                                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                                        <span class="sr-only">Next</span>
                                                                    </a>
                                                                @endif
                                                            </div>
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
                        <div class="tab-pane fade" id="vert-tabs-profile" role="tabpanel"
                            aria-labelledby="vert-tabs-profile-tab">
                            <div class="card card-warning">
                                <div class="card-header">
                                    <h3 class="card-title">Hasil Pencarian Fakta Laporan [
                                        <?= $laporan_hoak->no_laporan ?>]
                                    </h3>

                                </div>
                                <!-- /.card-header -->
                                <!-- form start -->

                                <div class="card-body">
                                    <div class="panel-body">
                                        <div class="form-group">
                                            <label>Hasil Klarifikasi</label>
                                            <p class="pharagraph-underline-input">{{ $laporan_hoak->hasil_klarifikasi }}</p>

                                        </div>
                                        <div class="form-group">
                                            <label>Sub Kategori Hasil Klarifikasi</label>
                                            <p class="pharagraph-underline-input">{{ $laporan_hoak->sub_hasil_klarifikasi }}</p>

                                        </div>
                                        <div class="form-group">
                                            <label>Isi Klarifikasi</label>
                                            <ol>
                                            @if ($laporan_hoak->JawabanKlarifikasi->link_jawaban != null)
                                                @foreach (json_decode($laporan_hoak->JawabanKlarifikasi->link_jawaban) as $item)
                                                    <li><div class="pharagraph-underline-input">{{ $item }}</div></li>
                                                @endforeach
                                            @endif
                                            </ol>

                                        </div>

                                        <div class="form-group">
                                            <label>File Hasil Klarifikasi</label>
                                            <div>
                                                @if (!empty($laporan_hoak->JawabanKlarifikasi->media))
                                                    @foreach ($laporan_hoak->JawabanKlarifikasi->media as $item)
                                                        <a target="hasil_klarifikasi" data-fancybox="gallery"
                                                            href="<?= $item->view_image ?>">
                                                            <img style="width: 120px" src="<?= $item->view_image ?>">
                                                        </a>
                                                    @endforeach
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /.card-body -->



                            </div>
                        </div>
                        <div class="tab-pane fade" id="vert-tabs-messages" role="tabpanel"
                            aria-labelledby="vert-tabs-messages-tab">
                            <div class="card card-warning">
                                <div class="card-header">
                                    <h3 class="card-title">Draft Jawaban Laporan [
                                        <?= $laporan_hoak->no_laporan ?>]
                                    </h3>

                                </div>
                                <!-- /.card-header -->
                                <!-- form start -->
                                <div class="card-body">
                                    <div class="panel-heading">
                                        <h4 style="margin:0">Draft Jawaban</h4>
                                    </div>
                                    <div class="panel-body">
                                        <div class="form-group">
                                            <label>Penjelasan</label>
                                            {!! $laporan_hoak->JawabanKlarifikasi->penjelasan !!}
                                        </div>
                                        <div class="form-group">
                                            <label>Keismpulan</label>
                                            <p>{!! $laporan_hoak->JawabanKlarifikasi->kesimpulan !!}</p>
                                        </div>
                                        <div class="form-group">
                                            <label>Sumber Fakta</label>
                                            @if(is_string($laporan_hoak->JawabanKlarifikasi->link_jawaban))
                                            <p>{{$laporan_hoak->JawabanKlarifikasi->link_jawaban}}</p>
                                            @else
                                            <ol style="padding-left: 15px;">
                                            @if ($laporan_hoak->JawabanKlarifikasi->link_jawaban != null)
                                                @foreach (json_decode($laporan_hoak->JawabanKlarifikasi->link_jawaban) as $item)
                                                    <li><div class="pharagraph-underline-input">{{ $item }}</div></li>
                                                @endforeach
                                            @endif
                                            </ol>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <!-- /.card-body -->


                            </div>
                        </div>
                        <div class="tab-pane fade" id="vert-tabs-settings" role="tabpanel"
                            aria-labelledby="vert-tabs-settings-tab" style="overflow-y: auto;">
                            <form id="form-submit" action="{{ route('admin.materi-konten.update', $laporan_hoak->no_laporan) }}" method="POST" enctype="multipart/form-data }}">
                                @include('admin.materi_konten.partials._form')
                            </form>
                        </div>
                        <div class="tab-pane fade" id="vert-tabs-socmed" role="tabpanel"
                            aria-labelledby="vert-tabs-socmed-tab">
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
                                            name="section_e_caption">{{ $materi_konten->section_caption }}</textarea>

                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-block btn-success" id="simpan"
                                                form="form-submit"> Simpan</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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

        $(function() {

            $('form').on('submit', function(e) {
                tinymce.triggerSave(true, true);
                e.preventDefault(); // Mencegah form melakukan submit langsung

                // Ambil data form
                // let formData = new FormData(this);
                // formData.append('section_e_caption', tinymce.get('section_e_caption').getContent());
                var data = {
                    section_e_caption: tinymce.get('section_e_caption').getContent(),

                    section_a_kesimpulan: $('input[name=section_a_kesimpulan]').val(),
                    section_a_penjelasan: $('input[name=section_a_penjelasan]').val(),
                    section_a_judul: $('input[name=section_a_judul]').val(),
                    section_a_url_gambar: $('textarea[name=section_a_url_gambar]').val(),
                    section_a_url_sumber: $('textarea[name=section_a_url_sumber]').val(),

                    section_b_judul: $('input[name=section_b_judul]').val(),
                    section_b_penjelasan: $('textarea[name=section_b_penjelasan]').val(),
                    section_b_url_gambar: $('textarea[name=section_b_url_gambar]').val(),
                    section_b_url_sumber: $('textarea[name=section_b_url_sumber]').val(),

                    section_c_judul: $('input[name=section_c_judul]').val(),
                    section_c_penjelasan: $('textarea[name=section_c_penjelasan]').val(),
                    section_c_url_gambar: $('textarea[name=section_c_url_gambar]').val(),
                    section_c_url_sumber: $('textarea[name=section_c_url_sumber]').val(),

                    section_ci_judul: $('input[name=section_ci_judul]').val(),
                    section_ci_penjelasan: $('textarea[name=section_ci_penjelasan]').val(),
                    section_ci_url_gambar: $('textarea[name=section_ci_url_gambar]').val(),
                    section_ci_url_sumber: $('textarea[name=section_ci_url_sumber]').val(),

                    section_cii_judul: $('input[name=section_cii_judul]').val(),
                    section_cii_penjelasan: $('textarea[name=section_cii_penjelasan]').val(),
                    section_cii_url_gambar: $('textarea[name=section_cii_url_gambar]').val(),
                    section_cii_url_sumber: $('textarea[name=section_cii_url_sumber]').val(),

                    _method: 'PUT'
                }

                $.post($(this).attr('action'), data,
                    function (data, textStatus, jqXHR) {
                        console.log(data);
                        if (data.status) {
                            $('#alert').show();
                            $('#alert-message').html(data.message+' Halaman akan otomatis dialihkan dalam 3 detik.');
                            $('#alert').addClass('alert-success');
                            $('form')[0].reset();
                            $("html, body").animate({scrollTop: 0}, 1000);
                            $('form')[0].reset();
                            setTimeout(function() {
                                window.location.href = "{{route('admin.materi-konten.index')}}";
                            }, 3000); // Tunggu 2 detik sebelum redirect
                        } else {
                            // Jika gagal, tampilkan pesan error
                            $('#alert').show();
                            $('#alert').addClass('alert-danger');
                            $.each(data.errors, function(key, value) {
                                $('#alert-message').html(value).css('color', 'white');
                            });
                        }
                    },
                    "JSON"
                ).fail(function(jqXHR, textStatus, errorThrown) {
                    console.log(jqXHR);
                    $("html, body").animate({scrollTop: 0}, 1000);
                    // Cek jika status error adalah 422 (Validation Error)
                    if (jqXHR.status === 422) {

                        // Siapkan variabel untuk menampung semua pesan error dalam format list HTML
                        let errorList = '<ul>';

                        // Lakukan iterasi pada setiap error yang dikembalikan server
                        $.each(jqXHR.responseJSON.errors, function(key, value) {
                            // Ambil pesan error pertama dari array (value[0])
                            // dan tambahkan sebagai list item (<li>) ke variabel errorList
                            errorList += '<li>' + value[0] + '</li>';
                        });

                        // Tutup tag <ul>
                        errorList += '</ul>';

                        // Tampilkan semua pesan error yang sudah terkumpul ke dalam #alert-message
                        $('#alert-message').html(errorList).css('color', 'white');

                        // Tampilkan elemen alert
                        $('#alert').show();
                        $('#alert').addClass('alert-danger');

                    } else {
                        // Untuk error server lainnya
                        alert('Terjadi kesalahan pada server!');
                    }
                })


                // Kirim data menggunakan AJAX
                // $.ajax({
                //     url: $(this).attr('action'), // URL dari atribut action form
                //     type: 'PUT',
                //     data: {
                //         section_a_kesimpulan: $('input[name=section_a_kesimpulan]').val(),
                //         section_a_judul: $('input[name=section_a_judul]').val(),
                //     },
                //     processData: false, // Jangan proses data
                //     contentType: false, // Jangan set tipe konten
                //     dataType: 'json', // Respons berupa JSON
                //     beforeSend: function() {
                //         $('#simpan').attr('disabled', false); // Disable tombol submit
                //     },
                //     success: function(response) {
                //         $('#simpan').attr('disabled', false); // Enable tombol submit

                //         if (response.status) {
                //             // Jika berhasil, tampilkan pesan sukses dan kosongkan form
                //             $('#alert').show();
                //             $('#alert-message').html(response.message+' Halaman akan otomatis dialihkan dalam 3 detik.');
                //             $('#alert').addClass('alert-success');
                //             $('form')[0].reset();
                //             $("html, body").animate({scrollTop: 0}, 1000);
                //             $('form')[0].reset();
                //             setTimeout(function() {
                //                 window.location.href = "{{route('admin.materi-konten.index')}}";
                //             }, 3000); // Tunggu 2 detik sebelum redirect
                //         } else {
                //             // Jika gagal, tampilkan pesan error
                //             $('#alert').show();
                //             $('#alert').addClass('alert-danger');
                //             $.each(response.errors, function(key, value) {
                //                 $('#alert-message').html(value).css('color', 'white');
                //             });
                //         }
                //     },
                //     error: function(xhr, ajaxOptions, thrownError) {
                //         console.log(xhr);

                //         $('input[name="simpan"]').attr('disabled', false); // Enable tombol submit
                //         alert('Terjadi kesalahan pada server. Silakan coba lagi.');
                //     }
                // });
            });
        });

    </script>
    @endsection
</x-admin>
