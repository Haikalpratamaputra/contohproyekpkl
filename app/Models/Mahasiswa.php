<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswa';
    protected $primaryKey = 'id';

    protected $fillable = [
        'nim',
        'nama',
        'jk',
        'prodi'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            // Contoh auto generate nim jika diperlukan
            if (empty($model->nim)) {
                $model->nim = 'MHS' . strtoupper(substr(uniqid(), -5));
            }
        });
    }
}
