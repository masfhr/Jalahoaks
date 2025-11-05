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
        </style>
    @endsection
    @section('title','Manajemen Design Template')

    <div class="alert alert-dismissible" role="alert" id="alert" style="display: none;">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <p id="alert-message"></p>
    </div>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">List Data Design Template</h3>
        </div>
        <div class="card-body">
            <table class="table table-bordered data-table">
                <thead>
                    <tr>
                        <th width="25px"></th>
                        <th width="200px">Nomor Laporan</th>
                        <th>Judul Laporan</th>
                        <th>Isi Laporan</th>
                        <th>Status Laporan</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>

            <form id="next-step" action="{{ route('admin.change-status-laporan.store') }}" method="POST" class="d-inline">
                @csrf
                <input type="hidden" name="id" value="">
                <input type="hidden" name="action" value="next-step">
            </form>


        </div>
    </div>



    @section('js')
        <script>

            var table = $('.data-table').DataTable({
                processing: true,
                serverSide: true,
                dom: 'Bfrtip',
                ajax: "{{ route('admin.design-template-laporan.index', ['type' => $type]) }}",
                columns: [
                    {data: 'action', name: 'action', orderable: false, searchable: false},
                    {data: 'nomor_laporan', name: 'nomor_laporan'},
                    {data: 'judul_ellipsis', name: 'judul_ellipsis'},
                    {data: 'isi_laporan_ellipsis', name: 'isi_laporan_ellipsis'},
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
                $('button').attr('disabled', true)
                toastr.success('Sedang Mencari Laporan ...', 'Mohon tunggu!', { timeOut: 2500 });

                let url = "{{ route('admin.design-template-laporan.show', ['type' => $type, 'design_template_laporan' => ':any']) }}";
                url = url.replace(':any', id);

                let url_edit = "{{ route('admin.design-template-laporan.edit', ['type' => $type, 'design_template_laporan' => ':any']) }}";
                url_edit = url_edit.replace(':any', id);
                console.log(url_edit);


                $.get(url,
                    function (data, textStatus, jqXHR) {
                        setTimeout(() => {
                            if (data.status) {
                                toastr.success('Mohon Tunggu! Laporan sedang disiapkan', 'Laporan Ditemukan!', { timeOut: 2500 });
                                window.location.replace(url_edit)
                            }else{
                            console.log(data);

                                alert(data.message)
                            }
                        }, 2500);
                    },
                    "JSON"
                );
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
                            Livewire.dispatch('ajax-sukses');
                        },
                        "JSON"
                    );
                }
            }

            function designIsDone(no_laporan) {
                $.post("{{ route('admin.design-template-laporan.mark-design-as-done') }}", {no_laporan},
                    function (data, textStatus, jqXHR) {
                        if (data.status) {
                            toastr.success('Laporan Berhasil Ditandai Selesai', 'Berhasil!', { timeOut: 2500 });
                            table.ajax.reload(null, false);
                            Livewire.dispatch('ajax-sukses');
                        } else {

                        }
                    },
                    "JSON"
                );
            }
        </script>
    @endsection
</x-admin>
