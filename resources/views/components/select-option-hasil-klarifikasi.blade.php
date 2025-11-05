<select name="hasil_klarifikasi" class="select2 form-control hasil" required="required">
    <option {{ $data->hasil_klarifikasi == 'FAKTA' ? 'selected' : ''}} value="FAKTA">Fakta</option>
    <option {{ $data->hasil_klarifikasi == 'HOAKS' ? 'selected' : ''}} value="HOAKS">Disinformasi</option>
    <option {{ $data->hasil_klarifikasi == 'OPINI' ? 'selected' : ''}} value="OPINI">Opini</option>
    <option {{ $data->hasil_klarifikasi == 'KLARIFIKASI' ? 'selected' : ''}} value="KLARIFIKASI">Klarifikasi</option>
</select>
