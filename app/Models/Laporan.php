<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'laporan';

    protected $fillable = [
        'task_id',
        'keterangan',
        'tanggal_laporan'
    ];

    public function task()
    {
        return $this->belongsTo(Task::class);
    }
}
