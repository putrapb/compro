<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $table = 'services'; // Pastikan nama tabel sesuai
    protected $guarded = ['id'];
}