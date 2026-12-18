<?php namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Matricula extends Model
{
    use HasFactory;

    protected $table = 'matriculas';
    protected $fillable = ['aluno_id', 'turma_id', 'valor_matricula', 'valor_mensalidade', 'observacoes', 'ativa',];
    protected $casts = ['valor_matricula' => 'decimal:2', 'valor_mensalidade' => 'decimal:2', 'ativa' => 'boolean',];

    public function aluno()
    {
        return $this->belongsTo(Aluno::class);
    }

    public function turma()
    {
        return $this->belongsTo(Turma::class);
    }
}
