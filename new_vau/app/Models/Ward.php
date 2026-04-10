<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ward extends Model
{
    use HasFactory;

    protected $table = 'ward';
    public $timestamps = false;
    protected $guarded = [];

    public function province()
    {
        return $this->belongsTo(Province::class, 'id_city');
    }
}
