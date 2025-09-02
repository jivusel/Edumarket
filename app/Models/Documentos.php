<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Documentos extends Model
{
    use hasfactory;

    public function persona(){
       return $this->hasone(persona::class); 
    }
}
 