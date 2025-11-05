<div class="d-flex justify-content-center">


@hasanyrole('admin|editor|staff|kasie|design')
    <div id="btn-action">
        @if (
            ($row->DesignTemplate->config->caption_instagram != null &&
            $row->DesignTemplate->config->thumbnail != null &
            $row->DesignTemplate->config->story_instagram != null )
            && $row->status_laporan == 'DIKIRIM_DESIGNER'
        )
        <div id="action">
            <button onclick="designIsDone(`{{$row->no_laporan}}`)" title="Mark the report as Finished Designing" class="href-button btn-sm btn btn-success {{ $row->hasil_klarifikasi == 'not-defined' ? 'd-none' : '' }}">
                <i class="fa fa-check-circle"></i>
            </button>
        </div>
        @endif
        @if ($row->status_laporan == 'SELESAI_DESIGN' && $row->step_laporan == 'input-design-template')
        <div id="action">
            <button onclick="next(`{{$row->no_laporan}}`)" title="Ajukan Verifikasi Kasie" class="href-button btn-sm btn btn-primary {{ $row->hasil_klarifikasi == 'not-defined' ? 'd-none' : '' }}">
                <i class="fa fa-paper-plane"></i>
            </button>
        </div>
        @endif
        <div id="action">
            <button onclick="edit(`{{$row->no_laporan}}`)" title="Ubah Gambar" class="href-button btn-sm btn btn-warning">
                <i class="fa fa-edit"></i>
            </button>
        </div>
        @include('components.ButtonPreview')
    </div>
@endhasanyrole

</div>
