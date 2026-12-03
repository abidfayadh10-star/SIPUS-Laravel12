<?php

namespace App\Models;

class Laboratorium
{
    private static array $data = [
        ['kode_lab'=>'LAB001','nama_lab'=>'Lab Pemrograman Dasar','penanggung_jawab'=>'Andi Saputra, S.Kom.','kapasitas_pc'=>30,'status'=>'Tersedia','fasilitas'=>'30 PC, proyektor, AC, jaringan internet'],
        ['kode_lab'=>'LAB002','nama_lab'=>'Lab Jaringan Komputer','penanggung_jawab'=>'Budi Santoso, M.Kom.','kapasitas_pc'=>25,'status'=>'Tersedia','fasilitas'=>'25 PC, router, switch, access point'],
        ['kode_lab'=>'LAB003','nama_lab'=>'Lab Multimedia','penanggung_jawab'=>'Citra Lestari, S.Kom.','kapasitas_pc'=>20,'status'=>'Sedang Maintenance','fasilitas'=>'20 PC, kamera, perangkat audio'],
        ['kode_lab'=>'LAB004','nama_lab'=>'Lab Basis Data','penanggung_jawab'=>'Dedi Kurniawan, M.Kom.','kapasitas_pc'=>28,'status'=>'Tersedia','fasilitas'=>'28 PC, server database, proyektor'],
        ['kode_lab'=>'LAB005','nama_lab'=>'Lab Sistem Operasi','penanggung_jawab'=>'Eka Putri, S.Kom.','kapasitas_pc'=>24,'status'=>'Sedang Maintenance','fasilitas'=>'24 PC, perangkat instalasi jaringan'],
    ];

    public static function ambilSemuaLab(): array { return self::$data; }

    public static function cariKodeLab(string $kode): ?array
    {
        foreach (self::$data as $lab) {
            if ($lab['kode_lab'] === $kode) return $lab;
        }
        return null;
    }

    public static function filterBerdasarkanStatus(string $status): array
    {
        return array_values(array_filter(self::$data, fn ($lab) => $lab['status'] === $status));
    }
}
