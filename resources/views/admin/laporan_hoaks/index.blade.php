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
    @section('title','Manajemen Laporan Hoaks')

    <div class="alert alert-dismissible" role="alert" id="alert" style="display: none;">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <p id="alert-message"></p>
    </div>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">List Data Laporan Hoaks</h3>
            <div class="card-tools">
                <a href="{{ route('admin.laporan-hoaks.create') }}" class="btn btn-sm btn-success"><i class="fa fa-plus"></i> Tambah Data</a>
            </div>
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
                ajax: "{{ route('admin.laporan-hoaks.index') }}",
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
                let url = "{{ route('admin.laporan-hoaks.edit', ':id') }}";
                url = url.replace(':id', id);
                window.location.href = url;
            }

            function next(no_laporan, action = 'nex-step') {
                if (confirm('Yakin melanjutkan Pencarian Fakta pada Laporan Ini?')) {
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
                            setTimeout(function() {
                                $('#alert').removeClass('alert-'+status_class);
                                $('#alert').hide();
                            }, 3000);
                        },
                        "JSON"
                    );
                }
            }

            function destroy(no_laporan) {
                var url = "{{route('admin.laporan-hoaks.destroy', ':id')}}";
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



        </script>
    @endsection
</x-admin>
