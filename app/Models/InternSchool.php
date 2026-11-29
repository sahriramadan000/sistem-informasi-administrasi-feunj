<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InternSchool extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'type'];

    public function interns()
    {
        return $this->hasMany(Intern::class);
    }
}
