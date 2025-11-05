<?php
namespace App\Repository\LaporanHoaks;

use App\Models\LaporanHoaks;
use App\Repository\LaporanHoaks\LaporanHoaksInterface;
use App\Traits\LaporanHoaksTrait;

class LaporanHoaksRepository implements LaporanHoaksInterface {

    use LaporanHoaksTrait;
    public function find(int $no_laporan) {
        return LaporanHoaks::whereNoLaporan($no_laporan)->first();
    }

    public function update(int $no_laporan, array $data) {
        $laporan_hoak = LaporanHoaks::find($no_laporan);
        $laporan_hoak->judul_laporan = $data["judul_laporan"];
        $laporan_hoak->isi_laporan = $data["isi_laporan"];
        $laporan_hoak->nama_pelapor = $data["nama_pelapor"];
        $laporan_hoak->kontak_pelapor = $data["kontak_pelapor"];
        $laporan_hoak->tgl_laporan = $data["tgl_laporan"];
        $laporan_hoak->save();
        return $laporan_hoak;
    }

    public function create(array $data) {
        return LaporanHoaks::create([
            'id' => \Str::uuid(),
            'no_laporan' => $this->generateIDLaporan(),
            'judul_laporan' => \Str::title($data['judul_laporan']),
            'isi_laporan' => $data['isi_laporan'],
            'url' => strtolower(\Str::slug($data['judul_laporan'])),
            'nama_pelapor' => $data['nama_pelapor'],
            'kontak_pelapor' => $data['kontak_pelapor'],
            'step_laporan' => 'input-laporan',
            'status_laporan' => 'DRAFT',
            'tgl_laporan' => $data['tgl_laporan'],
            'pic' => \Auth::user()->id,
        ]);
    }

    public function kill(int $no_laporan) {
        return LaporanHoaks::find($no_laporan)->delete();
    }

    public function findByWhateverUWant(array $params) {

    }

    public function setPublish(int $no_laporan) {

    }

    public function setPrivate(int $no_laporan) {

    }
}
