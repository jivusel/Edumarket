<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class marca extends Model
{
    use hasfactory;
    
    public function productos(){
        return $this->hasmany(producto::class);
    }
     public function caracteristica(){
        return $this->hasOne(caracteristica::class);
}
}
