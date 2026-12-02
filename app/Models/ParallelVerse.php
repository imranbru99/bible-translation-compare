<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParallelVerse extends Model
{
    protected $table = 'parallel_verses';

    protected $fillable = ['verse_ref', 'left_text', 'right_name', 'compared_on', 'difference', 'teach', 'comment'];

    protected $casts = ['compared_on' => 'date', 'teach' => 'boolean'];
}
