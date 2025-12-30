<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Student;

class Ide extends Model
{
    /** @use HasFactory<\Database\Factories\IdeFactory> */
    use HasFactory;

    protected $fillable = ['name'];

    public function students():BelongsToMany{
        return $this->belongsToMany(Student::class);
    }
}


