<div id="action">
    <a  target="_preview-{{ $row->hasil_klarifikasi }}"
        id="button-show"
        href="{{route('admin.choice-1.detail.share.preview', ['url' => $row->url, 'id' => $row->id])}}" title="Preview"
        class="href-button btn-sm btn btn-primary {{ $row->hasil_klarifikasi == 'not-defined' ? 'd-none' : '' }}">
        <i class="fa fa-eye"></i>
    </a>
</div>
