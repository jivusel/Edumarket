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
public function comprobante(){
        return $this->belongsto(comprobante::class);
}
    public function productos(){
        return $this->belongsToMany(producto::class)->withtimestamps()->withpivot('cantidad','precio_compra','precio_venta');
}
}
