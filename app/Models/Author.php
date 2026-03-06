<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'bio'];

    // Relationships
    public function comics()
    {
        return $this->hasMany(Comic::class);
    }
}