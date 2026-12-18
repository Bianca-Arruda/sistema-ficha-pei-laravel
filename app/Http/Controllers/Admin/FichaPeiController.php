<?php namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aluno;
use App\Models\FichaPei;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FichaPeiController extends Controller
{
    public function listar()
    {
        $fichas = FichaPei::with(['aluno.responsavel',])->orderByDesc('id')->paginate(15);
        return view('admin.fichapei.listar', compact('fichas'));
    }

    public function gerarLink()
    {
        $alunos = Aluno::with('responsavel')->where('ativo', true)->orderBy('nome')->get();
        return view('admin.fichapei.gerarlink', compact('alunos'));
    }

    public function criarLink(Request $request)
    {
        $dados = $request->validate(['aluno_id' => ['required', 'integer', 'exists:alunos,id',],]);
        $aluno = Aluno::with(['responsavel', 'matriculas.turma',])->findOrFail($dados['aluno_id']);
        $fichaPendente = FichaPei::where('aluno_id', $aluno->id)->where('finalizado', false)->latest('id')->first();
        if ($fichaPendente) {
            return redirect()->route('fichapei.link', $fichaPendente->id)->with('warning', 'Este aluno já possui uma ficha PEI pendente.');
        }
        $matricula = $aluno->matriculas->where('ativa', true)->sortByDesc('id')->first();
        $ficha = FichaPei::create(['aluno_id' => $aluno->id,
            'token' => (string)Str::uuid(),
            'nome_crianca' => $aluno->nome,
            'data_nascimento' => $aluno->nascimento,
            'sexo' => $aluno->sexo,
            'turma' => $matricula?->turma?->nome,
            'turno' => $matricula?->turma?->periodo,
            'responsavel' => $aluno->responsavel?->nome,
            'grau_parentesco' => $aluno->responsavel?->grau_parentesco,
            'telefone' => $aluno->responsavel?->telefone,
            'email' => $aluno->responsavel?->email,
            'endereco' => $aluno->responsavel?->endereco,]);
        return redirect()->route('fichapei.link', $ficha->id)->with('success', 'Link da ficha PEI gerado com sucesso.');
    }

    public function link($id)
    {
        $ficha = FichaPei::with('aluno.responsavel')->findOrFail($id);
        return view('admin.fichapei.link', compact('ficha'));
    }

    public function visualizar($id)
    {
        $ficha = FichaPei::with(['aluno.responsavel',])->findOrFail($id);
        return view('admin.fichapei.visualizar', compact('ficha'));
    }

    public function imprimir($id)
    {
        $ficha = FichaPei::with(['aluno.responsavel',])->findOrFail($id);
        return view('admin.fichapei.imprimir', compact('ficha'));
    }

    public function formulario($token)
    {
        $ficha = FichaPei::where('token', $token)->firstOrFail();
        if ($ficha->finalizado) {
            return view('fichapei.sucesso', compact('ficha'));
        }
        return view('fichapei.formulario', compact('ficha'));
    }

    public function salvar(Request $request, $token)
    {
        $ficha = FichaPei::where('token', $token)->firstOrFail();
        if ($ficha->finalizado) {
            return view('fichapei.sucesso', compact('ficha'));
        }
        $dados = $request->validate(
            [
                'data_nascimento' => ['nullable', 'date'],
                'sexo' => ['nullable', 'string', 'max:100'],
                'professora' => ['nullable', 'string', 'max:255'],
                'outros_responsaveis' => ['nullable', 'string'],
                'gestacao_planejada' => ['nullable', 'string', 'max:255'],
                'pre_natal' => ['nullable', 'string', 'max:255'],
                'intercorrencias_gestacao' => ['nullable', 'string'],
                'tipo_parto' => ['nullable', 'string', 'max:255'],
                'prematuro' => ['nullable', 'string', 'max:255'],
                'uti_neonatal' => ['nullable', 'string', 'max:255'],
                'laudo_medico' => ['nullable', 'string', 'max:255'],
                'diagnosticos' => ['nullable', 'string'],
                'cid' => ['nullable', 'string', 'max:100'],
                'medicacao_continua' => ['nullable', 'string', 'max:255'],
                'medicamentos' => ['nullable', 'string'],
                'alergias' => ['nullable', 'string'],
                'crises' => ['nullable', 'string'],
                'intercorrencias_gestacao_obs' => ['nullable', 'string'],
                'sens_sons' => ['nullable', 'string', 'max:255'],
                'sens_luz' => ['nullable', 'string', 'max:255'],
                'sens_toque' => ['nullable', 'string', 'max:255'],
                'comport_agitacao' => ['nullable', 'string', 'max:255'],
                'comport_isolamento' => ['nullable', 'string', 'max:255'],
                'comport_choro' => ['nullable', 'string', 'max:255'],
                'comport_agressividade' => ['nullable', 'string', 'max:255'],
                'comport_estereotipias' => ['nullable', 'string', 'max:255'],
                'dificuldades' => ['nullable', 'string'],
                'expectativas' => ['nullable', 'string'],
                'orientacoes' => ['nullable', 'string'],
                'comunicacao' => ['nullable', 'string', 'max:255'],
                'obs_comunicacao' => ['nullable', 'string'],
                'aprendizado' => ['nullable', 'string'],
                'medos_especificos' => ['nullable', 'string'],
                'estrategias_acalmar' => ['nullable', 'string'],
                'atencao' => ['nullable', 'string', 'max:255'],
                'foco' => ['nullable', 'string', 'max:255'],
                'facilidade_aprendizado' => ['nullable', 'string'],
                'interacao' => ['nullable', 'string', 'max:255'],
                'reacao_rotina' => ['nullable', 'string'],
                'frustracao' => ['nullable', 'string'],
                'alimentacao_sozinho' => ['nullable', 'string', 'max:255'],
                'talheres' => ['nullable', 'string', 'max:255'],
                'fralda' => ['nullable', 'string', 'max:255'],
                'higiene' => ['nullable', 'string', 'max:255'],
                'rotina' => ['nullable', 'string'],
                'outra_escola' => ['nullable', 'string', 'max:255'],
                'adaptacao' => ['nullable', 'string'],
                'psicologo' => ['nullable', 'string', 'max:255'],
                'fono' => ['nullable', 'string', 'max:255'],
                'to' => ['nullable', 'string', 'max:255'],
                'fisio' => ['nullable', 'string', 'max:255'],
                'psicopedagogo' => ['nullable', 'string', 'max:255'],
                'terapias' => ['nullable', 'string'],
                'pontos_fortes' => ['nullable', 'string'],
                'potencialidades_desc' => ['nullable', 'string'],]);
        $dados['finalizado'] = true;
        $ficha->update($dados);
        return view('fichapei.sucesso', compact('ficha'));
    }

    public function verificarStatus($id)
    {
        $ficha = FichaPei::select(['id', 'finalizado', 'updated_at',])->findOrFail($id);
        return response()->json(['id' => $ficha->id, 'finalizado' => $ficha->finalizado, 'status' => $ficha->finalizado ? 'finalizado' : 'pendente', 'updated_at' => $ficha->updated_at?->toISOString(),]);
    }
}
