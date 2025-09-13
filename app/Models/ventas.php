<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ventas extends Model
{
    use hasfactory;
    
    public function cliente(){
        return $this->belongsTo(cliente::class);
}
    public function user(){
        return $this->belongsTo(user::class);
}
    public function comprobante(){
        return $this->belongsTo(comprobante::class);
}
    public function productos(){
        return $this->BelongsToMany(producto::class)->withtimestamps()
        ->withpivot('cantidad','precio_venta','descuento');
}

}