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

@hasanyrole('admin|editor|staff|kasie')
<div id="btn-action">
    <div id="action">
        <button
            id="button-show"
            onclick="show(`{{$row->no_laporan}}`)"
            title="Lihat Laporan"
            class="href-button btn-sm btn btn-primary {{ $row->hasil_klarifikasi == 'not-defined' ? 'd-none' : '' }}"
            {{-- data-toggle="modal" data-target="#modal-xl" --}}
        >
            <i class="fa fa-eye"></i>
        </button>
    </div>
    <div id="action">
        <button class="d-none" onclick="prev(`{{$row->no_laporan}}`)" title="Prev Step" class="href-button btn-sm btn btn-warning">
            <i class="fas fa-undo-alt"></i>
        </button>
    </div>
    <div id="action">
        <a
            id="button-show"
            href="{{ route('admin.choice-1.detail.share.preview', ['url' => $row->url, 'id' => $row->id]) }}"
            title="Preview"
            target="_preview"
            class="href-button btn-sm btn btn-primary {{ $row->hasil_klarifikasi == 'not-defined' ? 'd-none' : '' }}"
        >
            <i class="fa fa-globe"></i>
        </a>
    </div>
</div>
@endhasanyrole

{{-- @can(['laporan-daily', 'laporan-daily-create', 'laporan-daily-edit', 'laporan-daily-kill'])

@endcan --}}

</div>
