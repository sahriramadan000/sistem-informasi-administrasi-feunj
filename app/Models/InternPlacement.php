<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InternPlacement extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'supervisor_name', 'supervisor_nip'];

    public function interns()
    {
        return $this->hasMany(Intern::class);
    }
}
