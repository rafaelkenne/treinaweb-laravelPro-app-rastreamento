<?php

namespace App\Models;

use App\Enums\FreteStatus;
use GuzzleHttp\Client;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Frete extends Model
{
    use HasFactory;

    protected $fillable = [
        'origem',
        'destino',
        'codigo_rastreio',
        'status',
        'remetente_id',
        'destinatario_id'
    ];

    protected $casts = [
        'status' => FreteStatus::class
    ];

    public function etapas(): HasMany{
        return $this->hasMany(Etapa::class);
    }

    public function remetente(){
        return $this->belongsTo(Cliente::class);
    }

    public function destinatario(){
        return $this->belongsTo(Cliente::class);
    }
}
