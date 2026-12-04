<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pet extends Model
{
    #Relationships: one user has many Adoptions (1:1)

    public function adoption () {
        return $this->hasOne(Adoption::class);
    }
}
