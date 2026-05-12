<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'age', 'length_of_work', 'qr_token'];

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
