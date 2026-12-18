<?php use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('fichas_pei', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aluno_id')->nullable()->index();
            $table->uuid('token')->unique();
            $table->boolean('finalizado')->default(false)->index();
            $table->string('nome_crianca');
            $table->date('data_nascimento')->nullable();
            $table->string('sexo')->nullable();
            $table->string('turma')->nullable();
            $table->string('turno')->nullable();
            $table->string('professora')->nullable();
            $table->string('responsavel')->nullable();
            $table->string('grau_parentesco')->nullable();
            $table->string('telefone')->nullable();
            $table->string('email')->nullable();
            $table->text('endereco')->nullable();
            $table->text('outros_responsaveis')->nullable();
            $table->string('gestacao_planejada')->nullable();
            $table->string('pre_natal')->nullable();
            $table->text('intercorrencias_gestacao')->nullable();
            $table->string('tipo_parto')->nullable();
            $table->string('prematuro')->nullable();
            $table->string('uti_neonatal')->nullable();
            $table->string('laudo_medico')->nullable();
            $table->text('diagnosticos')->nullable();
            $table->string('cid')->nullable();
            $table->string('medicacao_continua')->nullable();
            $table->text('medicamentos')->nullable();
            $table->text('alergias')->nullable();
            $table->text('crises')->nullable();
            $table->text('intercorrencias_gestacao_obs')->nullable();
            $table->string('sens_sons')->nullable();
            $table->string('sens_luz')->nullable();
            $table->string('sens_toque')->nullable();
            $table->string('comport_agitacao')->nullable();
            $table->string('comport_isolamento')->nullable();
            $table->string('comport_choro')->nullable();
            $table->string('comport_agressividade')->nullable();
            $table->string('comport_estereotipias')->nullable();
            $table->text('dificuldades')->nullable();
            $table->text('expectativas')->nullable();
            $table->text('orientacoes')->nullable();
            $table->string('comunicacao')->nullable();
            $table->text('obs_comunicacao')->nullable();
            $table->text('aprendizado')->nullable();
            $table->text('medos_especificos')->nullable();
            $table->text('estrategias_acalmar')->nullable();
            $table->string('atencao')->nullable();
            $table->string('foco')->nullable();
            $table->text('facilidade_aprendizado')->nullable();
            $table->string('interacao')->nullable();
            $table->text('reacao_rotina')->nullable();
            $table->text('frustracao')->nullable();
            $table->string('alimentacao_sozinho')->nullable();
            $table->string('talheres')->nullable();
            $table->string('fralda')->nullable();
            $table->string('higiene')->nullable();
            $table->text('rotina')->nullable();
            $table->string('outra_escola')->nullable();
            $table->text('adaptacao')->nullable();
            $table->string('psicologo')->nullable();
            $table->string('fono')->nullable();
            $table->string('to')->nullable();
            $table->string('fisio')->nullable();
            $table->string('psicopedagogo')->nullable();
            $table->text('terapias')->nullable();
            $table->text('pontos_fortes')->nullable();
            $table->text('potencialidades_desc')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fichas_pei');
    }
};
