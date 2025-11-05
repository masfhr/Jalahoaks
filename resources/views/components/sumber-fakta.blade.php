<ol style="padding: 15px">
    @foreach (json_decode($data->JawabanKlarifikasi->link_jawaban) as $link)
    <li>{{ $link }}</li>
    @endforeach
</ol>
