<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Birthplace extends Model
{
    /** @use HasFactory<\Database\Factories\BirthplaceFactory> */
    use HasFactory;

    protected $fillable = ['district','country'];

    public function students():HasMany{
        return $this->hasMany(Student::class);
    }
}
