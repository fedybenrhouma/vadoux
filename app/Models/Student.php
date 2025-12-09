<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = [
        'name',
        'email',
    ];

    /**
     * Get all loans for this student.
     */
    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }
}
