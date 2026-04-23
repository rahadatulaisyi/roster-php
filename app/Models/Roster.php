<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Roster extends Model
{
    protected $fillable = [
    'nama_kelas',
    'hari',
    'jam',
    'mata_pelajaran',
    'guru'
];
}
