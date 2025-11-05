<?php
namespace App\Repository\MateriKonten;

use App\Models\MateriKonten;

class MateriKontenRepository implements MateriKontenInterface
{
    protected $materiKonten;
    public function __construct(MateriKonten $materiKonten) {
        $this->materiKonten = $materiKonten;
    }

    /**
     * Finding data Materi Konten By Nomor Laporan
     * @param mixed $no_laporan
     * @return void
     */
    public function find($no_laporan) {
        return $this->materiKonten->find($no_laporan);
    }

    /**
     * Update data Materi Konten By Nomor Laporan
     * @param mixed $no_laporan
     * @param mixed $data
     * @return void
     */
    public function update($no_laporan, $data) {
        $materi_konten = $this->materiKonten->whereNoLaporan($no_laporan)->first();
        $materi_konten->section_a_judul      = $data["section_a_judul"];
        $materi_konten->section_a_kesimpulan = $data["section_a_kesimpulan"];
        $materi_konten->section_a_penjelasan = $data["section_a_penjelasan"];
        $materi_konten->section_a_url_gambar = $data["section_a_url_gambar"];
        $materi_konten->section_a_url_sumber = $data["section_a_url_sumber"];
        $materi_konten->section_b_judul      = $data["section_b_judul"];
        $materi_konten->section_b_penjelasan = $data["section_b_penjelasan"];
        $materi_konten->section_b_url_gambar = $data["section_b_url_gambar"];
        $materi_konten->section_b_url_sumber = $data["section_b_url_sumber"];
        $materi_konten->section_c_judul      = $data["section_c_judul"];
        $materi_konten->section_c_penjelasan = $data["section_c_penjelasan"];
        $materi_konten->section_c_url_gambar = $data["section_c_url_gambar"];
        $materi_konten->section_c_url_sumber = $data["section_c_url_sumber"];
        $materi_konten->section_d_judul      = $data["section_ci_judul"];
        $materi_konten->section_d_penjelasan = $data["section_ci_penjelasan"];
        $materi_konten->section_d_url_gambar = $data["section_ci_url_gambar"];
        $materi_konten->section_d_url_sumber = $data["section_ci_url_sumber"];
        $materi_konten->section_e_judul      = $data["section_cii_judul"];
        $materi_konten->section_e_penjelasan = $data["section_cii_penjelasan"];
        $materi_konten->section_e_url_gambar = $data["section_cii_url_gambar"];
        $materi_konten->section_e_url_sumber = $data["section_cii_url_sumber"];
        $materi_konten->section_caption      = $data['section_e_caption'];
        $materi_konten->save();
    }

    /**
     * Creating data Materi Konten
     * @param mixed $data
     * @return void
     */
    public function create($data) {
        $this->materiKonten->create($data);
    }

    /**
     * Killing data Materi Konten by Nomor Laporan
     * @param mixed $no_laporan
     * @return void
     */
    public function kill($no_laporan) {

    }
}
