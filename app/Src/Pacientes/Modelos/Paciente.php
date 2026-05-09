<?php

namespace App\Src\Pacientes\Modelos;

use App\Src\CitasMedicas\Modelos\CitaMedica;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Paciente extends Model
{
    use HasFactory;

    protected $table = 'pacientes';

    protected $fillable = [
        'nombre',
        'telefono',
    ];

    /**
     * @return HasMany
     */
    public function citasMedicas(): HasMany
    {
        return $this->hasMany(CitaMedica::class, 'paciente_id');
    }
}
