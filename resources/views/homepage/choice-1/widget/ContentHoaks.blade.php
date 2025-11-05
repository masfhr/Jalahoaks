<div class="d-flex justify-content-between align-items-center mb-5">
    <p class="mb-15"><strong><span style="font-size:1.2rem">DISINFORMASI</span></strong></p>
    <span style="font-size: 15px;" class="text-muted">{{
        date_humans($laporan_hoak->tgl_laporan) }}</span>
</div>
{!! $laporan_hoak->isi_laporan !!}
<p><strong><span style='font-size:1.2rem;'>PENJELASAN</span></strong></p>
{!! $laporan_hoak->JawabanKlarifikasi->penjelasan !!}
<p><strong><span style='font-size:1.2rem;'>KESIMPULAN</span></strong></p>
{!! $laporan_hoak->JawabanKlarifikasi->kesimpulan !!}
<p><strong><span style='font-size:1.2rem;'>SUMBER FAKTA:</span></strong></p>
@if ($laporan_hoak->JawabanKlarifikasi->link_jawaban != null)
@php $no = 1; @endphp
@foreach (json_decode($laporan_hoak->JawabanKlarifikasi->link_jawaban) as $item)
<p>{{ $no.'. '.$item }}</p>
@php $no++ @endphp
@endforeach
@endif
