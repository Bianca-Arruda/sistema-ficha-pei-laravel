<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ficha PEI - {{ $ficha->nome_crianca }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style> body {
            background: #f4f6f9;
        }

        .pei-container {
            max-width: 1000px;
            margin: 30px auto;
        }

        .pei-header {
            background: #ffffff;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .pei-header h1 {
            margin-bottom: 8px;
            font-weight: 600;
        }

        .section-card {
            background: #ffffff;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .section-header {
            background: #0d6efd;
            color: #ffffff;
            padding: 15px 20px;
        }

        .section-header h2 {
            font-size: 18px;
            margin: 0;
        }

        .section-body {
            padding: 25px;
        }

        .form-label {
            font-weight: 500;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .submit-area {
            background: #ffffff;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 40px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        } </style>
</head>
<body>
<div class="container pei-container">
    <div class="pei-header"><h1>Ficha PEI</h1>
        <p class="text-muted mb-0"> Plano Educacional Individualizado </p>
        <p class="mt-3 mb-1"><strong>Criança:</strong> {{ $ficha->nome_crianca }} </p>
        <p class="mb-1"><strong>Turma:</strong> {{ $ficha->turma ?: 'Não informado' }} </p>
        <p class="mb-0"><strong>Turno:</strong> {{ $ficha->turno ?: 'Não informado' }} </p></div> @if($errors->any())
        <div class="alert alert-danger"><strong>Verifique as informações preenchidas.</strong>
            <ul class="mb-0 mt-2"> @foreach($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach </ul>
        </div>
    @endif
    <form method="POST" action="{{ route('fichapei.publico.salvar', $ficha->token) }}"> @csrf
        <div class="section-card">
            <div class="section-header"><h2>1. Identificação da criança</h2></div>
            <div class="section-body">
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Nome da criança</label>
                        <input type="text" class="form-control" value="{{ $ficha->nome_crianca }}" readonly></div>
                    <div class="col-md-3"><label class="form-label">Data de nascimento</label>
                        <input type="date" name="data_nascimento" class="form-control"
                               value="{{ old('data_nascimento', optional($ficha->data_nascimento)->format('Y-m-d')) }}">
                    </div>
                    <div class="col-md-3"><label class="form-label">Sexo</label> <select name="sexo"
                                                                                         class="form-select">
                            <option value="">Selecione</option>
                            <option value="Feminino" @selected(old('sexo', $ficha->sexo) === 'Feminino')>Feminino
                            </option>
                            <option value="Masculino" @selected(old('sexo', $ficha->sexo) === 'Masculino')>Masculino
                            </option>
                        </select></div>
                    <div class="col-md-6"><label class="form-label">Turma</label>
                        <input type="text" class="form-control" value="{{ $ficha->turma }}" readonly></div>
                    <div class="col-md-6"><label class="form-label">Turno</label>
                        <input type="text" class="form-control" value="{{ $ficha->turno }}" readonly></div>
                </div>
            </div>
        </div>
        <div class="section-card">
            <div class="section-header"><h2>2. Responsáveis</h2></div>
            <div class="section-body">
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Responsável principal</label> <input type="text"
                                                                                                         class="form-control"
                                                                                                         value="{{ $ficha->responsavel }}"
                                                                                                         readonly></div>
                    <div class="col-md-6"><label class="form-label">Grau de parentesco</label> <input type="text"
                                                                                                      class="form-control"
                                                                                                      value="{{ $ficha->grau_parentesco }}"
                                                                                                      readonly></div>
                    <div class="col-md-6"><label class="form-label">Telefone</label> <input type="text"
                                                                                            class="form-control"
                                                                                            value="{{ $ficha->telefone }}"
                                                                                            readonly></div>
                    <div class="col-md-6"><label class="form-label">E-mail</label> <input type="email"
                                                                                          class="form-control"
                                                                                          value="{{ $ficha->email }}"
                                                                                          readonly></div>
                    <div class="col-12"><label class="form-label">Endereço</label> <input type="text"
                                                                                          class="form-control"
                                                                                          value="{{ $ficha->endereco }}"
                                                                                          readonly></div>
                    <div class="col-12"><label class="form-label">Outros responsáveis</label> <textarea
                            name="outros_responsaveis"
                            class="form-control">{{ old('outros_responsaveis', $ficha->outros_responsaveis) }}</textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="section-card">
            <div class="section-header"><h2>3. Gestação e nascimento</h2></div>
            <div class="section-body">
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">A gestação foi planejada?</label> <select
                            name="gestacao_planejada" class="form-select">
                            <option value="">Selecione</option>
                            <option
                                value="Sim" @selected(old('gestacao_planejada', $ficha->gestacao_planejada) === 'Sim')>
                                Sim
                            </option>
                            <option
                                value="Não" @selected(old('gestacao_planejada', $ficha->gestacao_planejada) === 'Não')>
                                Não
                            </option>
                        </select></div>
                    <div class="col-md-6"><label class="form-label">Houve acompanhamento pré-natal?</label> <select
                            name="pre_natal" class="form-select">
                            <option value="">Selecione</option>
                            <option value="Sim" @selected(old('pre_natal', $ficha->pre_natal) === 'Sim')>Sim</option>
                            <option value="Não" @selected(old('pre_natal', $ficha->pre_natal) === 'Não')>Não</option>
                        </select></div>
                    <div class="col-12"><label class="form-label">Houve intercorrências durante a gestação?</label>
                        <textarea name="intercorrencias_gestacao"
                                  class="form-control">{{ old('intercorrencias_gestacao', $ficha->intercorrencias_gestacao) }}</textarea>
                    </div>
                    <div class="col-md-4"><label class="form-label">Tipo de parto</label> <select name="tipo_parto"
                                                                                                  class="form-select">
                            <option value="">Selecione</option>
                            <option value="Normal" @selected(old('tipo_parto', $ficha->tipo_parto) === 'Normal')>
                                Normal
                            </option>
                            <option value="Cesárea" @selected(old('tipo_parto', $ficha->tipo_parto) === 'Cesárea')>
                                Cesárea
                            </option>
                            <option value="Outro" @selected(old('tipo_parto', $ficha->tipo_parto) === 'Outro')>Outro
                            </option>
                        </select></div>
                    <div class="col-md-4"><label class="form-label">Foi prematuro?</label> <select name="prematuro"
                                                                                                   class="form-select">
                            <option value="">Selecione</option>
                            <option value="Sim" @selected(old('prematuro', $ficha->prematuro) === 'Sim')>Sim</option>
                            <option value="Não" @selected(old('prematuro', $ficha->prematuro) === 'Não')>Não</option>
                        </select></div>
                    <div class="col-md-4"><label class="form-label">Precisou de UTI neonatal?</label> <select
                            name="uti_neonatal" class="form-select">
                            <option value="">Selecione</option>
                            <option value="Sim" @selected(old('uti_neonatal', $ficha->uti_neonatal) === 'Sim')>Sim
                            </option>
                            <option value="Não" @selected(old('uti_neonatal', $ficha->uti_neonatal) === 'Não')>Não
                            </option>
                        </select></div>
                </div>
            </div>
        </div>
        <div class="section-card">
            <div class="section-header"><h2>4. Informações médicas e de saúde</h2></div>
            <div class="section-body">
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Possui laudo médico?</label> <select
                            name="laudo_medico" class="form-select">
                            <option value="">Selecione</option>
                            <option value="Sim" @selected(old('laudo_medico', $ficha->laudo_medico) === 'Sim')>Sim
                            </option>
                            <option value="Não" @selected(old('laudo_medico', $ficha->laudo_medico) === 'Não')>Não
                            </option>
                        </select></div>
                    <div class="col-md-6"><label class="form-label">CID</label> <input type="text" name="cid"
                                                                                       class="form-control"
                                                                                       value="{{ old('cid', $ficha->cid) }}">
                    </div>
                    <div class="col-12"><label class="form-label">Diagnósticos ou informações médicas relevantes</label>
                        <textarea name="diagnosticos"
                                  class="form-control">{{ old('diagnosticos', $ficha->diagnosticos) }}</textarea></div>
                    <div class="col-md-6"><label class="form-label">Faz uso contínuo de medicação?</label> <select
                            name="medicacao_continua" class="form-select">
                            <option value="">Selecione</option>
                            <option
                                value="Sim" @selected(old('medicacao_continua', $ficha->medicacao_continua) === 'Sim')>
                                Sim
                            </option>
                            <option
                                value="Não" @selected(old('medicacao_continua', $ficha->medicacao_continua) === 'Não')>
                                Não
                            </option>
                        </select></div>
                    <div class="col-md-6"><label class="form-label">Quais medicamentos?</label> <input type="text"
                                                                                                       name="medicamentos"
                                                                                                       class="form-control"
                                                                                                       value="{{ old('medicamentos', $ficha->medicamentos) }}">
                    </div>
                    <div class="col-12"><label class="form-label">Possui alergias?</label> <textarea name="alergias"
                                                                                                     class="form-control">{{ old('alergias', $ficha->alergias) }}</textarea>
                    </div>
                    <div class="col-12"><label class="form-label">Há crises ou situações que exigem atenção?</label>
                        <textarea name="crises" class="form-control">{{ old('crises', $ficha->crises) }}</textarea>
                    </div>
                    <div class="col-12"><label class="form-label">Outras informações importantes sobre a saúde</label>
                        <textarea name="intercorrencias_gestacao_obs"
                                  class="form-control">{{ old('intercorrencias_gestacao_obs', $ficha->intercorrencias_gestacao_obs) }}</textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="section-card">
            <div class="section-header"><h2>5. Aspectos sensoriais</h2></div>
            <div class="section-body">
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label">Possui sensibilidade a sons?</label> <select
                            name="sens_sons" class="form-select">
                            <option value="">Selecione</option>
                            <option value="Sim" @selected(old('sens_sons', $ficha->sens_sons) === 'Sim')>Sim</option>
                            <option value="Não" @selected(old('sens_sons', $ficha->sens_sons) === 'Não')>Não</option>
                        </select></div>
                    <div class="col-md-4"><label class="form-label">Possui sensibilidade à luz?</label> <select
                            name="sens_luz" class="form-select">
                            <option value="">Selecione</option>
                            <option value="Sim" @selected(old('sens_luz', $ficha->sens_luz) === 'Sim')>Sim</option>
                            <option value="Não" @selected(old('sens_luz', $ficha->sens_luz) === 'Não')>Não</option>
                        </select></div>
                    <div class="col-md-4"><label class="form-label">Possui sensibilidade ao toque?</label> <select
                            name="sens_toque" class="form-select">
                            <option value="">Selecione</option>
                            <option value="Sim" @selected(old('sens_toque', $ficha->sens_toque) === 'Sim')>Sim</option>
                            <option value="Não" @selected(old('sens_toque', $ficha->sens_toque) === 'Não')>Não</option>
                        </select></div>
                </div>
            </div>
        </div>
        <div class="section-card">
            <div class="section-header"><h2>6. Comportamento</h2></div>
            <div class="section-body">
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label">Apresenta agitação?</label> <select
                            name="comport_agitacao" class="form-select">
                            <option value="">Selecione</option>
                            <option value="Sim" @selected(old('comport_agitacao', $ficha->comport_agitacao) === 'Sim')>
                                Sim
                            </option>
                            <option value="Não" @selected(old('comport_agitacao', $ficha->comport_agitacao) === 'Não')>
                                Não
                            </option>
                        </select></div>
                    <div class="col-md-4"><label class="form-label">Apresenta isolamento?</label> <select
                            name="comport_isolamento" class="form-select">
                            <option value="">Selecione</option>
                            <option
                                value="Sim" @selected(old('comport_isolamento', $ficha->comport_isolamento) === 'Sim')>
                                Sim
                            </option>
                            <option
                                value="Não" @selected(old('comport_isolamento', $ficha->comport_isolamento) === 'Não')>
                                Não
                            </option>
                        </select></div>
                    <div class="col-md-4"><label class="form-label">Apresenta choro frequente?</label> <select
                            name="comport_choro" class="form-select">
                            <option value="">Selecione</option>
                            <option value="Sim" @selected(old('comport_choro', $ficha->comport_choro) === 'Sim')>Sim
                            </option>
                            <option value="Não" @selected(old('comport_choro', $ficha->comport_choro) === 'Não')>Não
                            </option>
                        </select></div>
                    <div class="col-md-4"><label class="form-label">Apresenta agressividade?</label> <select
                            name="comport_agressividade" class="form-select">
                            <option value="">Selecione</option>
                            <option
                                value="Sim" @selected(old('comport_agressividade', $ficha->comport_agressividade) === 'Sim')>
                                Sim
                            </option>
                            <option
                                value="Não" @selected(old('comport_agressividade', $ficha->comport_agressividade) === 'Não')>
                                Não
                            </option>
                        </select></div>
                    <div class="col-md-4"><label class="form-label">Apresenta estereotipias?</label> <select
                            name="comport_estereotipias" class="form-select">
                            <option value="">Selecione</option>
                            <option
                                value="Sim" @selected(old('comport_estereotipias', $ficha->comport_estereotipias) === 'Sim')>
                                Sim
                            </option>
                            <option
                                value="Não" @selected(old('comport_estereotipias', $ficha->comport_estereotipias) === 'Não')>
                                Não
                            </option>
                        </select></div>
                    <div class="col-12"><label class="form-label">Principais dificuldades</label> <textarea
                            name="dificuldades"
                            class="form-control">{{ old('dificuldades', $ficha->dificuldades) }}</textarea></div>
                    <div class="col-12"><label class="form-label">Expectativas da família</label> <textarea
                            name="expectativas"
                            class="form-control">{{ old('expectativas', $ficha->expectativas) }}</textarea></div>
                    <div class="col-12"><label class="form-label">Orientações importantes</label> <textarea
                            name="orientacoes"
                            class="form-control">{{ old('orientacoes', $ficha->orientacoes) }}</textarea></div>
                </div>
            </div>
        </div>
        <div class="section-card">
            <div class="section-header"><h2>7. Comunicação</h2></div>
            <div class="section-body">
                <div class="mb-3"><label class="form-label">Como a criança se comunica?</label> <textarea
                        name="comunicacao" class="form-control">{{ old('comunicacao', $ficha->comunicacao) }}</textarea>
                </div>
                <div><label class="form-label">Observações sobre a comunicação</label> <textarea name="obs_comunicacao"
                                                                                                 class="form-control">{{ old('obs_comunicacao', $ficha->obs_comunicacao) }}</textarea>
                </div>
            </div>
        </div>
        <div class="section-card">
            <div class="section-header"><h2>8. Aprendizagem e desenvolvimento</h2></div>
            <div class="section-body">
                <div class="mb-3"><label class="form-label">Como acontece a aprendizagem?</label> <textarea
                        name="aprendizado" class="form-control">{{ old('aprendizado', $ficha->aprendizado) }}</textarea>
                </div>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Possui medos específicos?</label> <textarea
                            name="medos_especificos"
                            class="form-control">{{ old('medos_especificos', $ficha->medos_especificos) }}</textarea>
                    </div>
                    <div class="col-md-6"><label class="form-label">Quais estratégias ajudam a acalmar?</label>
                        <textarea name="estrategias_acalmar"
                                  class="form-control">{{ old('estrategias_acalmar', $ficha->estrategias_acalmar) }}</textarea>
                    </div>
                    <div class="col-md-4"><label class="form-label">Como é a atenção?</label> <textarea name="atencao"
                                                                                                        class="form-control">{{ old('atencao', $ficha->atencao) }}</textarea>
                    </div>
                    <div class="col-md-4"><label class="form-label">Como é o foco?</label> <textarea name="foco"
                                                                                                     class="form-control">{{ old('foco', $ficha->foco) }}</textarea>
                    </div>
                    <div class="col-md-4"><label class="form-label">Facilidades de aprendizagem</label> <textarea
                            name="facilidade_aprendizado"
                            class="form-control">{{ old('facilidade_aprendizado', $ficha->facilidade_aprendizado) }}</textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="section-card">
            <div class="section-header"><h2>9. Interação social e rotina</h2></div>
            <div class="section-body">
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label">Como é a interação social?</label> <textarea
                            name="interacao" class="form-control">{{ old('interacao', $ficha->interacao) }}</textarea>
                    </div>
                    <div class="col-md-4"><label class="form-label">Como reage às mudanças de rotina?</label> <textarea
                            name="reacao_rotina"
                            class="form-control">{{ old('reacao_rotina', $ficha->reacao_rotina) }}</textarea></div>
                    <div class="col-md-4"><label class="form-label">Como reage à frustração?</label> <textarea
                            name="frustracao"
                            class="form-control">{{ old('frustracao', $ficha->frustracao) }}</textarea></div>
                </div>
            </div>
        </div>
        <div class="section-card">
            <div class="section-header"><h2>10. Autonomia e cuidados pessoais</h2></div>
            <div class="section-body">
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label">Alimenta-se sozinho?</label> <select
                            name="alimentacao_sozinho" class="form-select">
                            <option value="">Selecione</option>
                            <option
                                value="Sim" @selected(old('alimentacao_sozinho', $ficha->alimentacao_sozinho) === 'Sim')>
                                Sim
                            </option>
                            <option
                                value="Não" @selected(old('alimentacao_sozinho', $ficha->alimentacao_sozinho) === 'Não')>
                                Não
                            </option>
                        </select></div>
                    <div class="col-md-4"><label class="form-label">Utiliza talheres?</label> <select name="talheres"
                                                                                                      class="form-select">
                            <option value="">Selecione</option>
                            <option value="Sim" @selected(old('talheres', $ficha->talheres) === 'Sim')>Sim</option>
                            <option value="Não" @selected(old('talheres', $ficha->talheres) === 'Não')>Não</option>
                        </select></div>
                    <div class="col-md-4"><label class="form-label">Usa fralda?</label> <select name="fralda"
                                                                                                class="form-select">
                            <option value="">Selecione</option>
                            <option value="Sim" @selected(old('fralda', $ficha->fralda) === 'Sim')>Sim</option>
                            <option value="Não" @selected(old('fralda', $ficha->fralda) === 'Não')>Não</option>
                        </select></div>
                    <div class="col-md-6"><label class="form-label">Como é a autonomia na higiene?</label> <textarea
                            name="higiene" class="form-control">{{ old('higiene', $ficha->higiene) }}</textarea></div>
                    <div class="col-md-6"><label class="form-label">Como é a rotina em casa?</label> <textarea
                            name="rotina" class="form-control">{{ old('rotina', $ficha->rotina) }}</textarea></div>
                </div>
            </div>
        </div>
        <div class="section-card">
            <div class="section-header"><h2>11. Experiência escolar</h2></div>
            <div class="section-body">
                <div class="mb-3"><label class="form-label">Já frequentou outra escola?</label> <select
                        name="outra_escola" class="form-select">
                        <option value="">Selecione</option>
                        <option value="Sim" @selected(old('outra_escola', $ficha->outra_escola) === 'Sim')>Sim</option>
                        <option value="Não" @selected(old('outra_escola', $ficha->outra_escola) === 'Não')>Não</option>
                    </select></div>
                <div><label class="form-label">Como foi a adaptação escolar?</label> <textarea name="adaptacao"
                                                                                               class="form-control">{{ old('adaptacao', $ficha->adaptacao) }}</textarea>
                </div>
            </div>
        </div>
        <div class="section-card">
            <div class="section-header"><h2>12. Acompanhamentos e terapias</h2></div>
            <div class="section-body">
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label">Faz acompanhamento com psicólogo?</label> <select
                            name="psicologo" class="form-select">
                            <option value="">Selecione</option>
                            <option value="Sim" @selected(old('psicologo', $ficha->psicologo) === 'Sim')>Sim</option>
                            <option value="Não" @selected(old('psicologo', $ficha->psicologo) === 'Não')>Não</option>
                        </select></div>
                    <div class="col-md-4"><label class="form-label">Faz acompanhamento com fonoaudiólogo?</label>
                        <select name="fono" class="form-select">
                            <option value="">Selecione</option>
                            <option value="Sim" @selected(old('fono', $ficha->fono) === 'Sim')>Sim</option>
                            <option value="Não" @selected(old('fono', $ficha->fono) === 'Não')>Não</option>
                        </select></div>
                    <div class="col-md-4"><label class="form-label">Faz terapia ocupacional?</label> <select name="to"
                                                                                                             class="form-select">
                            <option value="">Selecione</option>
                            <option value="Sim" @selected(old('to', $ficha->to) === 'Sim')>Sim</option>
                            <option value="Não" @selected(old('to', $ficha->to) === 'Não')>Não</option>
                        </select></div>
                    <div class="col-md-4"><label class="form-label">Faz fisioterapia?</label> <select name="fisio"
                                                                                                      class="form-select">
                            <option value="">Selecione</option>
                            <option value="Sim" @selected(old('fisio', $ficha->fisio) === 'Sim')>Sim</option>
                            <option value="Não" @selected(old('fisio', $ficha->fisio) === 'Não')>Não</option>
                        </select></div>
                    <div class="col-md-4"><label class="form-label">Faz acompanhamento psicopedagógico?</label> <select
                            name="psicopedagogo" class="form-select">
                            <option value="">Selecione</option>
                            <option value="Sim" @selected(old('psicopedagogo', $ficha->psicopedagogo) === 'Sim')>Sim
                            </option>
                            <option value="Não" @selected(old('psicopedagogo', $ficha->psicopedagogo) === 'Não')>Não
                            </option>
                        </select></div>
                    <div class="col-12"><label class="form-label">Outras terapias ou acompanhamentos</label> <textarea
                            name="terapias" class="form-control">{{ old('terapias', $ficha->terapias) }}</textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="section-card">
            <div class="section-header"><h2>13. Potencialidades e pontos fortes</h2></div>
            <div class="section-body">
                <div class="mb-3"><label class="form-label">Quais são os pontos fortes da criança?</label> <textarea
                        name="pontos_fortes"
                        class="form-control">{{ old('pontos_fortes', $ficha->pontos_fortes) }}</textarea></div>
                <div><label class="form-label">Potencialidades e outras informações relevantes</label> <textarea
                        name="potencialidades_desc"
                        class="form-control">{{ old('potencialidades_desc', $ficha->potencialidades_desc) }}</textarea>
                </div>
            </div>
        </div>
        <div class="submit-area">
            <div class="alert alert-warning"><strong>Atenção:</strong> após o envio, a ficha será registrada como
                finalizada.
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100"
                    onclick="return confirm('Deseja realmente enviar a ficha PEI? Após o envio, não será possível alterá-la por este link.')">
                Enviar ficha PEI
            </button>
        </div>
    </form>
</div>
</body>
</html>
