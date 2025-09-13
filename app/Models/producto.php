<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class producto extends Model
{   
    use HasFactory;

    public function compras(){
        return $this->BelongsToMany(compra::class)->withtimestamps()
        ->withpivot('cantidad','precio_compra','precio_venta');
}
    public function ventas(){
        return $this->BelongsToMany(venta::class)->withtimestamps()
        ->withpivot('cantidad','precio_venta','descuento');
}
    public function categorias(){
        return $this->BelongsToMany(categoria::class)->withtimestamps();
}
    public function marca(){
        return $this->BelongsToMany(marca::class);
}
    public function presentacione(){
        return $this->belongsTo(presentacione::class);
    }
}