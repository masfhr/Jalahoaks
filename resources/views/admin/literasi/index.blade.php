<x-admin>
    @section('css')
    <style>
        img.img-th {
            height: 25px;
            width: auto;
        }

        #btn-action {
            display: flex;
        }

        #btn-action>div {
            margin: 0px;
            padding: 5px;
        }

        #example_processing {
            background: white;
            z-index: 9;
        }

        .modal-dialog {
            max-width: 100%;
            margin: 9px 30px;
            top: 0;
            bottom: 0;
            left: 10px;
            right: 0;
            display: flex
        }

        .modal-dialog {
            overflow-y: initial !important
        }

        .modal-body {
            height: 80vh;
            overflow-y: auto;
        }

        .modal-body {
            height: 80vh;
            overflow-y: auto;
            padding: 20px 50px;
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
    @section('title','Manajemen Literasi')

    <div class="alert alert-dismissible" role="alert" id="alert" style="display: none;">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                aria-hidden="true">&times;</span></button>
        <p id="alert-message"></p>
    </div>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">List Data Literasi</h3>
            <div class="card-tools">
                <a href="{{ route('admin.literasi.create') }}" class="btn btn-sm btn-success"><i class="fa fa-plus"></i> Tambah Data</a>
            </div>
        </div>
        <div class="card-body">
            <table class="table table-bordered data-table">
                <thead>
                    <tr>
                        <th width="25px"></th>
                        <th width="200px">Judul Literasi</th>
                        <th>Kategori</th>
                        <th>Konten</th>
                        <th>Status Laporan</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>

            <form id="next-step" action="{{ route('admin.change-status-laporan.store') }}" method="POST"
                class="d-inline">
                @csrf
                <input type="hidden" name="id" value="">
                <input type="hidden" name="action" value="next-step">
            </form>

            <div id="container-html">

            </div>
            <x-modal-error />
        </div>
    </div>
    {{--
    <x-modal-laporan /> --}}


    @section('js')
    <script>

            var table = $('.data-table').DataTable({
                processing: true,
                serverSide: true,
                dom: 'Bfrtip',
                ajax: "{{ route('admin.literasi.index') }}",
                columns: [
                    {data: 'action', name: 'action', orderable: false, searchable: false},
                    {data: 'judul_laporan', name: 'judul_laporan'},
                    {data: 'kategori', name: 'kategori'},
                    {data: 'konten', name: 'konten'},
                    {data: 'stepNStatus', name: 'stepNStatus'},
                ],
                buttons: [
                    {
                        text: '<i class="fa-solid fa-arrows-rotate"></i> Refresh', // Icon and text for the button
                        action: function ( e, dt, node, config ) {
                            dt.ajax.reload(null, false); // Reloads the table
                        }
                    }
                ]
            });

            function edit(id) {
                let url = "{{ route('admin.verification-editor.edit', ':id') }}";
                url = url.replace(':id', id);
                console.log(url);
                window.location.href = url;
            }

            function next(no_laporan, action = 'nex-step') {

                if (confirm('Yakin melanjutkan pengisian Kesimpulan dan Sumber Fakta pada Laporan Ini?')) {
                    $.post("{{route('admin.change-status-laporan.store')}}", {no_laporan, action},
                        function (data, textStatus, jqXHR) {
                            var status_class = data.status ? 'success' : 'danger';
                            $('#alert').show();
                            $('#alert').addClass('alert-'+status_class);
                            $('#alert-message').html(data.message);
                            table.ajax.reload(null, false);
                            setTimeout(function() {
                                $('#alert').removeClass('alert-'+status_class);
                                $('#alert').hide();
                            }, 3000);
                        },
                        "JSON"
                    );
                }
            }

            function prev(no_laporan, action = 'previous-step') {
                if (confirm('Yakin mengembalikan Laporan Ini?')) {
                    $.post("{{route('admin.change-status-laporan.store')}}", {no_laporan, action},
                        function (data, textStatus, jqXHR) {
                            var status_class = '';
                            if (data.status) {
                                status_class = 'success'
                            }else{
                                status_class = 'danger'
                            }
                            $('#alert').show();
                            $('#alert').addClass('alert-'+status_class);
                            $('#alert-message').html(data.message);
                            table.ajax.reload(null, false);
                        },
                        "JSON"
                    );
                }
            }

            function destroy(no_laporan) {
                var url = "{{route('admin.jawaban-klarifikasi-penjelasan.destroy', ':id')}}";
                url = url.replace(':id', no_laporan);
                if (confirm('Yakin menghapus Laporan Ini?')) {
                    $.ajax({
                        type: "DELETE",
                        url: url,
                        data: {"_token": $('meta[name="csrf-token"]').attr('content')},
                        dataType: "JSON",
                        success: function (response) {
                            $('#alert').show();
                            $('#alert-message').html(response.message);
                            $('#alert').addClass('alert-success');
                            table.ajax.reload(null, false);
                        },
                        error: function (xhr, ajaxOptions, thrownError) {
                            $('#alert').show();
                            $('#alert').addClass('alert-danger');
                            $('#alert-message').html(xhr.responseJSON.message);
                        }
                    });
                }
            }

            function show(no_laporan) {
                $('#button-show').attr('disabled', true)
                toastr.success('Sedang Mencari Laporan ...', 'Mohon tunggu!', { timeOut: 2500 });
                var url = "{{route('admin.verification-editor.show', ':any')}}";
                url = url.replace(':any', no_laporan);

                var url_edit = "{{route('admin.verification-editor.edit', ':any')}}";
                url_edit = url_edit.replace(':any', no_laporan);

                $.get(url,
                    function (data, textStatus, jqXHR) {
                        setTimeout(function() {
                            if (data.status) {
                                toastr.success('Mohon Tunggu! Laporan sedang disiapkan', 'Laporan Ditemukan!', { timeOut: 2500 });
                                window.location.replace(url_edit)
                            }else{
                                toastr.error('Maaf! Laporan Tidak Ditemukan atau sudah Diverifikasi', 'Laporan Tidak Ditemukan!', { timeOut: 2500 });
                            }

                        }, 2500);
                        $('#button-show').attr('disabled', true)
                    },
                    "JSON"
                );

            }

            function initializeTinyMce() {
                // Daftar ID dari semua textarea yang ingin Anda ubah menjadi editor TinyMCE.
                const editorIds = [
                    'penjelasan',
                    'kesimpulan',
                    'link_jawaban',
                    'section_e_caption'
                ];

                // Loop melalui setiap ID untuk inisialisasi
                editorIds.forEach(id => {
                    // PENTING: Hancurkan instance TinyMCE yang mungkin sudah ada pada elemen ini.
                    // Ini mencegah error "This editor instance has already been initialized".
                    if (tinymce.get(id)) {
                        tinymce.remove('#' + id);
                    }

                    // Konfigurasi default untuk semua editor
                    let config = {
                        selector: `textarea#${id}`,
                        plugins: "link paste",
                        paste_as_text: true,
                        height: 300, // Tinggi default
                    };

                    // Kustomisasi konfigurasi untuk editor tertentu (jika perlu)
                    if (id === 'penjelasan' || id === 'section_e_caption') {
                        config.height = 500;
                    } else if (id === 'link_jawaban') {
                        config.height = 250;
                    }

                    // Kustomisasi toolbar untuk editor caption
                    if (id === 'section_e_caption') {
                        config.toolbar = "copytextformat | undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent";
                        config.setup = (editor) => {
                            editor.ui.registry.addButton('copytextformat', {
                                text: 'Copy Format Sosmed',
                                tooltip: 'Salin format untuk sosial media',
                                onAction: () => {
                                    // (Isi dengan template teks Anda)
                                    editor.insertContent('Halo Sobat Jalahoaks!<br><br>...');
                                }
                            });
                        };
                    }

                    // Inisialisasi TinyMCE dengan konfigurasi yang telah ditentukan
                    tinymce.init(config);
                });
            }


    </script>

    @endsection
</x-admin>
