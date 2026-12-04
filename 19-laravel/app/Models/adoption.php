<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class adoption extends Model
{
    # Relationship: One adoption belongs to user

    public function user () {
        return $this->belongsTo(User::class);
    }

    # Relationship: One adoption belongs to pet
    public function pet () {
        return $this->belongsTo(Pet::class);
    }
}
