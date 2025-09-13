<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class categoria extends Model
{
     use hasfactory;

        public function productos(){
        return $this->BelongsToMany(producto::class)->withtimestamps();
}
 public function caracteristica(){
        return $this->hasOne(caracteristica::class);
}
}
