<div class="tag-container" id="tag-container">
    @if (!empty($laporan_hoak->JawabanKlarifikasi->link_jawaban) ||
    $laporan_hoak->JawabanKlarifikasi->link_jawaban != null)
    @foreach (json_decode($laporan_hoak->JawabanKlarifikasi->link_jawaban) as $item)
    <div class="tag">
        {{ $item }}
        <span class="remove-tag">x</span>
    </div>
    @endforeach
    @else
    @endif
    <input type="text" id="tag-input" placeholder="Website Sumber Fakta">
</div>
