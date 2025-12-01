<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quote extends Model
{
    use HasFactory;

    // Definisikan kolom yang dapat diisi secara massal
    protected $fillable = ['content'];
}
