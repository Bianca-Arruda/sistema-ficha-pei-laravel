<?php namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FichaPei extends Model
{
    use HasFactory;

    protected $table = 'fichas_pei';
    protected $fillable = [
        'aluno_id', 'token', 'finalizado',

        'nome_crianca', 'data_nascimento', 'sexo', 'turma', 'turno', 'professora',

        'responsavel', 'grau_parentesco', 'telefone', 'email', 'endereco', 'outros_responsaveis',
        'gestacao_planejada', 'pre_natal', 'intercorrencias_gestacao', 'tipo_parto', 'prematuro', 'uti_neonatal',
        'laudo_medico', 'diagnosticos', 'cid', 'medicacao_continua', 'medicamentos', 'alergias', 'crises', 'intercorrencias_gestacao_obs',
        'sens_sons', 'sens_luz', 'sens_toque',
        'comport_agitacao', 'comport_isolamento', 'comport_choro', 'comport_agressividade', 'comport_estereotipias', 'dificuldades', 'expectativas', 'orientacoes',
        'comunicacao', 'obs_comunicacao',
        'aprendizado', 'medos_especificos', 'estrategias_acalmar', 'atencao', 'foco', 'facilidade_aprendizado',
        'interacao', 'reacao_rotina', 'frustracao',
        'alimentacao_sozinho', 'talheres', 'fralda', 'higiene', 'rotina',
        'outra_escola', 'adaptacao',
        'psicologo', 'fono', 'to', 'fisio', 'psicopedagogo', 'terapias',
        'pontos_fortes', 'potencialidades_desc',
    ];

    protected $casts = ['data_nascimento' => 'date', 'finalizado' => 'boolean',];
    
    public function aluno()
    {
        return $this->belongsTo(Aluno::class);
    }
}
