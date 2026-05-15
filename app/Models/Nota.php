<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nota extends Model
{
    protected $fillable = [
        'aluno_id',
        'nota1',
        'nota2',
        'nota3',
        'nota4',
        'recuperacao',
    ];

    public function aluno()
    {
        return $this->belongsTo(Aluno::class);
    }

    public function media()
    {
        return ($this->nota1 + $this->nota2 + $this->nota3 + $this->nota4) / 4;
    }

    public function conceito()
    {
        $media = $this->media();

        if ($media > 9) {
            return 'A';
        }

        if ($media > 7) {
            return 'B';
        }

        if ($media > 4) {
            return 'C';
        }

        return 'D';
    }

    public function mensagem()
    {
        $conceito = $this->conceito();

        if ($conceito == 'A') {
            return 'Aprovado com Louvor';
        }

        if ($conceito == 'B') {
            return 'Aluno Aprovado';
        }

        if ($conceito == 'C') {
            return 'Recuperação, sua chance de passar';
        }

        return 'Poxa vida, vamos tentar novamente ano que vem';
    }

    public function resultadoRecuperacao()
    {
        if ($this->conceito() !== 'C' || $this->recuperacao === null) {
            return null;
        }

        if (($this->media() + $this->recuperacao) >= 10) {
            return 'Aprovado na recuperação';
        }

        return 'Reprovado na recuperação';
    }
}