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
    <div id="btn-action" class="d-flex flex-column" style="gap: 0.25rem;">
        <div class="d-flex" style="gap: 0.25rem;">
            <button onclick="next(`{{$row->no_laporan}}`)" title="Next Step" class="href-button btn-sm btn btn-success {{ $row->step_laporan != 'input-laporan' ? 'd-none' : ''}}">
                <i class="fa fa-paper-plane"></i>
            </button>
            <button onclick="prev(`{{$row->no_laporan}}`)" title="Prev Step" class="href-button btn-sm btn btn-primary">
                <i class="fas fa-undo-alt"></i>
            </button>
        </div>
        <div class="d-flex" style="gap: 0.25rem;">
            <button onclick="edit(`{{$row->id}}`)" title="Edit Form" class="href-button btn-sm btn btn-warning">
                <i class="fa fa-edit"></i>
            </button>
            <button onclick="destroy(`{{$row->id}}`)" title="Next Step" class="href-button btn-sm btn btn-danger">
                <i class="fa fa-trash"></i>
            </button>
        </div>
    </div>
@endcan

</div>
