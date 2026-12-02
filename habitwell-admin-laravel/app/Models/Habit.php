<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Habit extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'user', 'name', 'email', 'cat', 'target', 'done', 'total', 'status', 'icon',
        'description', 'target_value', 'unit', 'frequency_type', 'times_per_period',
        'start_date', 'end_date', 'is_active', 'sort_order', 'archived_at',
    ];
}
