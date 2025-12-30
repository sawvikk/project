<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Programmer extends Model
{
    /** @use HasFactory<\Database\Factories\ProgrammerFactory> */
    use HasFactory;

    protected $fillable = ['name', 'email','birthplace_id'];

    public function ide():HasOne{
        return $this->hasOne(Ide::class);
    }

    public function birthplace():BelongsTo{
        return $this->belongsTo(Birthplace::class);
    }
}
