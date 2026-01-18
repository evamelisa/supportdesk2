<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model {
    
    // menentukan kolom yang bisa diisi (mass assigment)
    protected $fillable = [
        'user_id', 'title', 'description', 'photo', 'status'
    ];
}
