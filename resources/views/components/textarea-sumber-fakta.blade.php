@php
    $url = json_decode($data->JawabanKlarifikasi->link_jawaban);
    $htmlOutput = array_map(function ($url) {
        return "<p>".htmlspecialchars($url, ENT_QUOTES, 'UTF-8')."</p>";
    }, $url);
    $htmlOutput = implode('', $htmlOutput);
@endphp
<textarea name="link_jawaban" id="link_jawaban">{!! $htmlOutput !!}</textarea>
