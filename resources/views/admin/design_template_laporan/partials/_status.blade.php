@php
$penjelasan_is_exists = $row->JawabanKlarifikasi != null && $row->JawabanKlarifikasi->penjelasan;
$is_input_laporan = $row->step_laporan == 'input-laporan';
$icon_status = App\Transaction\Constants\StepLaporanConstant::ICON_STATUS_LAPORAN[$row->step_laporan];
$label_status = App\Transaction\Constants\StepLaporanConstant::STEP_LAPORAN_LABEL[$row->step_laporan];
$badge_status = App\Transaction\Constants\StatusLaporanConstant::BADGE_STATUS_LAPORAN[$row->status_laporan];
@endphp

<i class="{{ $icon_status }}" ></i> {{ $label_status }}<br>
<span class="badge badge-{{ $badge_status }}">{{$row->status_laporan}}</span>

{{-- <table>
  <tr>
    <th style="border-collapse: collapse; border: none;">Design Template</th>
    <td style="border-collapse: collapse; border: none;"><i class="fas fa-{{ $row->media_design_template->count() > 0 ? 'check' : '' }}-square"></i></td>
  </tr>
  <tr>
    <th style="border-collapse: collapse; border: none;">Story Instagram</th>
    <td style="border-collapse: collapse; border: none;"><i class="fas fa-{{ $row->media_story_instagram->count() > 0 ? 'check' : '' }}-square"></i></td>
  </tr>
  <tr>
    <th style="border-collapse: collapse; border: none;">Thumbnail Twitter</th>
    <td style="border-collapse: collapse; border: none;"><i class="fas fa-{{ $row->media_thumbnail_twitter->count() > 0 ? 'check' : '' }}-square"></i></td>
  </tr>
</table> --}}
