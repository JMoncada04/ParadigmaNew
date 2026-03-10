<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Enrrollment;


class Grade extends Model
{
    use HasFactory;
    public function enrollment()
    {
        return $this->belongsTo(Enrrollment::class);
    }
}
