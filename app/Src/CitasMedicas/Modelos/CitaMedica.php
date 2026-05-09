<?php

namespace App\Src\CitasMedicas\Modelos;

use App\Src\Doctores\Modelos\Doctor;
use App\Src\Pacientes\Modelos\Paciente;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CitaMedica extends Model
{
    use HasFactory;

    protected $table = 'citas_medicas';

    protected $fillable = [
        'fecha',
        'doctor_id',
        'paciente_id',
    ];

    /**
     * @return BelongsTo
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    /**
     * @return BelongsTo
     */
    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class, 'paciente_id');
    }
}
