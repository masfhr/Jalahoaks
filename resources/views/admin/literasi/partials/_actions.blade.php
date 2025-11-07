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

@hasanyrole('admin|kasie')
<div id="btn-action">
    @include('components.ButtonPreview')
    <div id="action">
        <button class="d-none" onclick="decline(`{{$row->no_laporan}}`)" title="Decline" class="href-button btn-sm btn btn-warning">
            <i class="fas fa-times-circle"></i>
        </button>
    </div>
</div>
@endhasanyrole

</div>
