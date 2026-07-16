<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = ['title', 'subject', 'description', 'deadline', 'status'];

    public function scopeFilterStatus($query, ?string $status)
    {
        if ($status && in_array($status, ['Belum Selesai', 'Selesai'])) {
            return $query->where('status', $status);
        }

        return $query;
    }
}
