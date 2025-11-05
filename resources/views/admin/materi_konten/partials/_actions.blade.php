<div class="d-flex justify-content-center">

@can(['set-laporan-private', 'set-laporan-publish'])
    <div id="btn-action">
        <div id="action">
            <button href="#" title="To Private" class="href-button btn-sm btn btn-warning">
                <i class="fa fa-lock"></i>
            </button>
        </div>
        <div id="action">
            <button href="#" title="To Publish" class="href-button btn-sm btn btn-success">
                <i class="fa fa-unlock"></i>
            </button>
        </div>
    </div>
@endcan

@can(['laporan-daily', 'laporan-daily-create', 'laporan-daily-edit', 'laporan-daily-kill'])
    <div id="btn-action">
        @if ($row->MateriKonten->section_a_kesimpulan != null || $row->MateriKonten->section_caption != null)
        <div id="action">
            <button onclick="next(`{{$row->no_laporan}}`)" title="Next Step" class="href-button btn-sm btn btn-primary {{ $row->hasil_klarifikasi == 'not-defined' ? 'd-none' : '' }}">
                <i class="fa fa-paper-plane"></i>
            </button>
        </div>
        @endif
        <div id="action">
            <button onclick="prev(`{{$row->no_laporan}}`)" title="Prev Step" class="href-button btn-sm btn btn-primary">
                <i class="fas fa-undo-alt"></i>
            </button>
        </div>
        <div id="action">
            <button onclick="edit(`{{$row->no_laporan}}`)" title="Input Penjelasan" class="href-button btn-sm btn btn-warning">
                <i class="fa fa-edit"></i>
            </button>
        </div>
    </div>
@endcan

</div>
