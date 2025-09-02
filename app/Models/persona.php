<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class persona extends Model
{
    use hasfactory;

    public function documento(){
        return $this->belongsto(documento::class);
    }
    public function proveedore(){
        return $this->hasone(proveedore::class);
    }
    
    public function cliente(){
        return $this->hasone(cliente::class);

    }
}
