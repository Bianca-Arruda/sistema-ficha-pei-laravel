<?php namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aluno extends Model
{
    use HasFactory;

    protected $table = 'alunos';
    protected $fillable = ['nome', 'nascimento', 'sexo', 'responsavel_id', 'cpf', 'ativo',];
    protected $casts = ['nascimento' => 'date', 'ativo' => 'boolean',];

    public function responsavel()
    {
        return $this->belongsTo(Responsavel::class);
    }

    public function matriculas()
    {
        return $this->hasMany(Matricula::class);
    }

    public function fichasPei()
    {
        return $this->hasMany(FichaPei::class);
    }
}
