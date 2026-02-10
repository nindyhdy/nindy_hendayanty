<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Siswa;

class siswa extends Model
{
    protected $table = 'siswa';
    protected $fillable = [
        'kelas_id',
        'nis',
        'nama_siswa',
        'jenis_kelamin',
        'tanggal_lahir',
        'alamat',
        'email',
        'no_telepon',
    ];

    public function kelas()
    {
        return $this->belongsTo(kelas::class, 'kelas_id');
    }
}
