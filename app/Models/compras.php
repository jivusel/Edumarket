<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class compras extends Model
{
    use hasfactory;
    
    public function proveedore(){
        return $this->belongsto(proveedore::class);
}
}
