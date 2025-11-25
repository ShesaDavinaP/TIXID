<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cinema extends Model
{
    // mendaftarkan softdeletes
    use SoftDeletes;

    // mendaftarkan detail data (column) agar data data tersebut bisa diisi
    protected $fillable = ['name', 'location'];

    // mendefinisikan relasi, karena ke schedule nya itu many jadi jama (s)
    public function schedules() {
        // hasMany() : one to many
        // hasOne() : one to one
        return $this->hasMany(Schedule::class);
    }
}
