<?php

namespace App\Src\Doctores\Modelos;

use App\Src\CitasMedicas\Modelos\CitaMedica;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Doctor extends Model
{
    use HasFactory;

    protected $table = 'doctores';

    protected $fillable = [
        'nombre',
        'telefono',
    ];

    /**
     * @return HasMany
     */
    public function citasMedicas(): HasMany
    {
        return $this->hasMany(CitaMedica::class, 'doctor_id');
    }
}
