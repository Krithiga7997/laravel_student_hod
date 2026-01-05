<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['user_id', 'name', 'register_number', 'email', 'department', 'semester', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
