<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tema extends Model
{
    protected $table = 'temak';
    protected $fillable = ['temanev'];

    public function szavak() {
        return $this->hasMany(Szavak::class, 'temaId');
    }
}
