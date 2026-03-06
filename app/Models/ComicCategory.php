<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ComicCategory extends Pivot
{
    use HasFactory;

    protected $table = 'comic_category';
}