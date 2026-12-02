<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnalyticSnap extends Model
{
    protected $table = 'analytic_snaps';

    protected $fillable = ['label', 'week_of', 'number', 'note'];

    protected $casts = ['week_of' => 'date', 'number' => 'decimal:2'];
}
