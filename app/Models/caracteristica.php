<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class caracteristica extends Model
{
     use hasfactory;

        public function categoria(){
        return $this->hasOne(categorias::class);
}
        public function marca(){
        return $this->hasOne(marca::class);
}
    public function presentacione(){
        return $this->hasOne(presentacione::class);
    }
}