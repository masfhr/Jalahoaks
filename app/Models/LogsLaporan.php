<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogsLaporan extends Model
{
    use HasFactory, HasUuids;
    protected $table = 'logs_laporans';
    protected $guarded = [];
}
