<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Student extends Model
{
    /** @use HasFactory<\Database\Factories\StudentFactory> */
    use HasFactory;

    protected $fillable = ['name','email','birthplace_id'];

    public function courses():BelongsToMany{
        return $this->belongsToMany(Course::class);
    }

    public function profile():HasOne
    {
        return $this->hasOne(StudentProfile::class);
    }

    public function birthplace():BelongsTo{
        return $this->belongsTo(Birthplace::class);
    }

    public function ides():BelongsToMany{
        return $this->belongsToMany(Ide::class);
    }
    
}
