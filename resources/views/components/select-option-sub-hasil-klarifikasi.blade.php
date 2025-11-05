<select name="sub_hasil_klarifikasi" class="select2 form-control sub_hasil">
    <option value="">Pilih</option>
    @foreach (App\Transaction\Constants\GlobalConstant::SUB_HASIL_KLARIFIKASI as $value => $key)
    <option {{ $data->sub_hasil_klarifikasi == $value ? 'selected' : ''}} value="{{$value}}">{{$key}}</option>
    @endforeach
</select>
