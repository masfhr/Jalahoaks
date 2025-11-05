@php
$penjelasan_is_exists = $row->JawabanKlarifikasi != null && $row->JawabanKlarifikasi->penjelasan;
$is_input_laporan = $row->step_laporan == 'input-laporan';
$icon_status = App\Transaction\Constants\StepLaporanConstant::ICON_STATUS_LAPORAN[$row->step_laporan];
$label_status = App\Transaction\Constants\StepLaporanConstant::STEP_LAPORAN_LABEL[$row->step_laporan];
$badge_status = App\Transaction\Constants\StatusLaporanConstant::BADGE_STATUS_LAPORAN[$row->status_laporan];
@endphp

<i class="{{ $icon_status }}" ></i>{{ $label_status }}<br>
<span class="badge badge-{{ $badge_status }} }}">{{$row->status_laporan}}</span>

{{-- @if ($row->step_laporan == 'input-laporan')
    &nbsp;
@else
    <span @class([
        'badge',
        'badge-warning' => $penjelasan_is_exists,
        'badge-success' => !$penjelasan_is_exists,
    ])>{{ $penjelasan_is_exists ? 'Sudah' : 'Belum'}} Input Penjelasan</span>
@endif --}}
