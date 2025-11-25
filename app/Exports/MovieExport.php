<?php

namespace App\Exports;

use App\Models\Movie;
use Maatwebsite\Excel\Concerns\FromCollection; // ngambil data yang bakal munculin di excel
use Maatwebsite\Excel\Concerns\WithHeadings;    // buat bikin th
use Maatwebsite\Excel\Concerns\WithMapping;     // buat bikin td
// class laravel untuk memanipulasi datetime
use Carbon\Carbon;

class MovieExport implements FromCollection, WithHeadings, WithMapping
{
    // membuat property untuk no urutan data
    private $key = 0;

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // memanggil data yang bakal dimunculin di excel
        return Movie::all();
    }

    // menentukan header data (th)
    public function headings(): array
    {
        return ['No', 'Judul Film', 'Durasi', 'Genre', 'Sutradara', 'Usia Minimal', 'Poster', 'Sinopsis'];
    }

    // menentukan isi data (td)
    public function map($movie): array
    {
        return [
            // menambahkan sebanyak 1 setiap data dari $key = 0 diatas
            ++$this->key,
            $movie->title,
            // format : 01 Jam 30 Menit, data asal : 01:30:00
            // parse() : mengambil data tanggal/jam yang akan di manipulasi
            // format() : menentukan format tanggal/jam
            Carbon::parse($movie->duration)->format("H") . " Jam " . Carbon::parse($movie->duration)->format('i') . " Menit",
            $movie->genre,
            $movie->director,
            // format : usia+ -> 17+
            $movie->age_rating . "+",
            // asset() : link buat liat gambar
            asset('storage/') . "/" . $movie->poster,
            $movie->description
        ];
    }
}
