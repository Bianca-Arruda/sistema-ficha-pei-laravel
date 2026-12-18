@extends('adminlte::page') @section('title', 'Visualizar Ficha PEI') @section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div><h1>Ficha PEI</h1>
            <p class="text-muted mb-0">Visualização das informações da ficha educacional individualizada</p></div>
        <div> @can('fichapei-imprimir')
                <a href="{{ route('fichapei.imprimir', $ficha->id) }}" target="_blank" class="btn btn-secondary"> <i
                        class="fas fa-print mr-1"></i> Imprimir </a>
            @endcan <a href="{{ route('fichapei.listar') }}" class="btn btn-light"> <i
                    class="fas fa-arrow-left mr-1"></i> Voltar </a></div>
    </div>
@stop @section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show"><i
                class="fas fa-check-circle mr-1"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    @endif
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-user-graduate mr-1"></i> Identificação </h3>
            <div class="card-tools"> @if($ficha->finalizado)
                    <span class="badge badge-success"> <i class="fas fa-check mr-1"></i> Finalizada </span>
                @else
                    <span class="badge badge-warning"> <i class="fas fa-clock mr-1"></i> Pendente </span>
                @endif </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6"><strong>Nome da criança</strong>
                    <p>{{ $ficha->nome_crianca ?: 'Não informado' }}</p></div>
                <div class="col-md-3"><strong>Data de nascimento</strong>
                    <p>{{ $ficha->data_nascimento?->format('d/m/Y') ?? 'Não informado' }}</p></div>
                <div class="col-md-3"><strong>Sexo</strong>
                    <p>{{ $ficha->sexo ?: 'Não informado' }}</p></div>
                <div class="col-md-6"><strong>Turma</strong>
                    <p>{{ $ficha->turma ?: 'Não informada' }}</p></div>
                <div class="col-md-3"><strong>Turno</strong>
                    <p>{{ $ficha->turno ?: 'Não informado' }}</p></div>
                <div class="col-md-3"><strong>Data de preenchimento</strong>
                    <p>{{ $ficha->updated_at?->format('d/m/Y H:i') ?? 'Não informado' }}</p></div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-users mr-1"></i> Responsáveis </h3></div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6"><strong>Responsável principal</strong>
                    <p>{{ $ficha->responsavel ?: 'Não informado' }}</p></div>
                <div class="col-md-3"><strong>Grau de parentesco</strong>
                    <p>{{ $ficha->grau_parentesco ?: 'Não informado' }}</p></div>
                <div class="col-md-3"><strong>Telefone</strong>
                    <p>{{ $ficha->telefone ?: 'Não informado' }}</p></div>
                <div class="col-md-6"><strong>E-mail</strong>
                    <p>{{ $ficha->email ?: 'Não informado' }}</p></div>
                <div class="col-md-6"><strong>Endereço</strong>
                    <p>{{ $ficha->endereco ?: 'Não informado' }}</p></div>
                <div class="col-12"><strong>Outros responsáveis</strong>
                    <p>{{ $ficha->outros_responsaveis ?: 'Não informado' }}</p></div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-baby mr-1"></i> Gestação e nascimento </h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4"><strong>Gestação planejada</strong>
                    <p>{{ $ficha->gestacao_planejada ?: 'Não informado' }}</p></div>
                <div class="col-md-4"><strong>Pré-natal</strong>
                    <p>{{ $ficha->pre_natal ?: 'Não informado' }}</p></div>
                <div class="col-md-4"><strong>Tipo de parto</strong>
                    <p>{{ $ficha->tipo_parto ?: 'Não informado' }}</p></div>
                <div class="col-md-4"><strong>Prematuro</strong>
                    <p>{{ $ficha->prematuro ?: 'Não informado' }}</p></div>
                <div class="col-md-4"><strong>UTI neonatal</strong>
                    <p>{{ $ficha->uti_neonatal ?: 'Não informado' }}</p></div>
                <div class="col-12"><strong>Intercorrências durante a gestação</strong>
                    <p class="white-space-pre">{{ $ficha->intercorrencias_gestacao ?: 'Não informado' }}</p></div>
                <div class="col-12"><strong>Observações sobre gestação e nascimento</strong>
                    <p class="white-space-pre">{{ $ficha->intercorrencias_gestacao_obs ?: 'Não informado' }}</p></div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-heartbeat mr-1"></i> Informações médicas e
                saúde </h3></div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4"><strong>Possui laudo médico</strong>
                    <p>{{ $ficha->laudo_medico ?: 'Não informado' }}</p></div>
                <div class="col-md-4"><strong>Medicação contínua</strong>
                    <p>{{ $ficha->medicacao_continua ?: 'Não informado' }}</p></div>
                <div class="col-md-4"><strong>CID</strong>
                    <p>{{ $ficha->cid ?: 'Não informado' }}</p></div>
                <div class="col-12"><strong>Diagnósticos</strong>
                    <p class="white-space-pre">{{ $ficha->diagnosticos ?: 'Não informado' }}</p></div>
                <div class="col-12"><strong>Medicamentos utilizados</strong>
                    <p class="white-space-pre">{{ $ficha->medicamentos ?: 'Não informado' }}</p></div>
                <div class="col-12"><strong>Alergias</strong>
                    <p class="white-space-pre">{{ $ficha->alergias ?: 'Não informado' }}</p></div>
                <div class="col-12"><strong>Crises ou situações de emergência</strong>
                    <p class="white-space-pre">{{ $ficha->crises ?: 'Não informado' }}</p></div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-eye mr-1"></i> Aspectos sensoriais </h3></div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4"><strong>Sensibilidade a sons</strong>
                    <p>{{ $ficha->sens_sons ?: 'Não informado' }}</p></div>
                <div class="col-md-4"><strong>Sensibilidade à luz</strong>
                    <p>{{ $ficha->sens_luz ?: 'Não informado' }}</p></div>
                <div class="col-md-4"><strong>Sensibilidade ao toque</strong>
                    <p>{{ $ficha->sens_toque ?: 'Não informado' }}</p></div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-child mr-1"></i> Comportamento </h3></div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4"><strong>Agitação</strong>
                    <p>{{ $ficha->comport_agitacao ?: 'Não informado' }}</p></div>
                <div class="col-md-4"><strong>Isolamento</strong>
                    <p>{{ $ficha->comport_isolamento ?: 'Não informado' }}</p></div>
                <div class="col-md-4"><strong>Choro</strong>
                    <p>{{ $ficha->comport_choro ?: 'Não informado' }}</p></div>
                <div class="col-md-4"><strong>Agressividade</strong>
                    <p>{{ $ficha->comport_agressividade ?: 'Não informado' }}</p></div>
                <div class="col-md-4"><strong>Estereotipias</strong>
                    <p>{{ $ficha->comport_estereotipias ?: 'Não informado' }}</p></div>
                <div class="col-12"><strong>Dificuldades apresentadas</strong>
                    <p class="white-space-pre">{{ $ficha->dificuldades ?: 'Não informado' }}</p></div>
                <div class="col-12"><strong>Expectativas da família</strong>
                    <p class="white-space-pre">{{ $ficha->expectativas ?: 'Não informado' }}</p></div>
                <div class="col-12"><strong>Orientações importantes</strong>
                    <p class="white-space-pre">{{ $ficha->orientacoes ?: 'Não informado' }}</p></div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-comments mr-1"></i> Comunicação </h3></div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4"><strong>Forma de comunicação</strong>
                    <p class="white-space-pre">{{ $ficha->comunicacao ?: 'Não informado' }}</p></div>
                <div class="col-md-8"><strong>Observações sobre comunicação</strong>
                    <p class="white-space-pre">{{ $ficha->obs_comunicacao ?: 'Não informado' }}</p></div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-book-open mr-1"></i> Aprendizagem e
                desenvolvimento </h3></div>
        <div class="card-body">
            <div class="row">
                <div class="col-12"><strong>Aprendizagem</strong>
                    <p class="white-space-pre">{{ $ficha->aprendizado ?: 'Não informado' }}</p></div>
                <div class="col-md-6"><strong>Medos específicos</strong>
                    <p class="white-space-pre">{{ $ficha->medos_especificos ?: 'Não informado' }}</p></div>
                <div class="col-md-6"><strong>Estratégias para acalmar</strong>
                    <p class="white-space-pre">{{ $ficha->estrategias_acalmar ?: 'Não informado' }}</p></div>
                <div class="col-md-4"><strong>Atenção</strong>
                    <p>{{ $ficha->atencao ?: 'Não informado' }}</p></div>
                <div class="col-md-4"><strong>Foco</strong>
                    <p>{{ $ficha->foco ?: 'Não informado' }}</p></div>
                <div class="col-md-4"><strong>Facilidade de aprendizagem</strong>
                    <p class="white-space-pre">{{ $ficha->facilidade_aprendizado ?: 'Não informado' }}</p></div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-users mr-1"></i> Interação social e rotina
            </h3></div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4"><strong>Interação</strong>
                    <p>{{ $ficha->interacao ?: 'Não informado' }}</p></div>
                <div class="col-md-4"><strong>Reação às mudanças de rotina</strong>
                    <p class="white-space-pre">{{ $ficha->reacao_rotina ?: 'Não informado' }}</p></div>
                <div class="col-md-4"><strong>Reação à frustração</strong>
                    <p class="white-space-pre">{{ $ficha->frustracao ?: 'Não informado' }}</p></div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-hands-helping mr-1"></i> Autonomia e cuidados
                pessoais </h3></div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3"><strong>Alimenta-se sozinho</strong>
                    <p>{{ $ficha->alimentacao_sozinho ?: 'Não informado' }}</p></div>
                <div class="col-md-3"><strong>Utiliza talheres</strong>
                    <p>{{ $ficha->talheres ?: 'Não informado' }}</p></div>
                <div class="col-md-3"><strong>Utiliza fralda</strong>
                    <p>{{ $ficha->fralda ?: 'Não informado' }}</p></div>
                <div class="col-md-3"><strong>Autonomia na higiene</strong>
                    <p>{{ $ficha->higiene ?: 'Não informado' }}</p></div>
                <div class="col-12"><strong>Rotina e cuidados</strong>
                    <p class="white-space-pre">{{ $ficha->rotina ?: 'Não informado' }}</p></div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-school mr-1"></i> Experiência escolar </h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4"><strong>Frequentou outra escola</strong>
                    <p>{{ $ficha->outra_escola ?: 'Não informado' }}</p></div>
                <div class="col-md-8"><strong>Adaptação escolar</strong>
                    <p class="white-space-pre">{{ $ficha->adaptacao ?: 'Não informado' }}</p></div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-user-md mr-1"></i> Acompanhamentos e terapias
            </h3></div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4"><strong>Psicólogo</strong>
                    <p>{{ $ficha->psicologo ?: 'Não informado' }}</p></div>
                <div class="col-md-4"><strong>Fonoaudiólogo</strong>
                    <p>{{ $ficha->fono ?: 'Não informado' }}</p></div>
                <div class="col-md-4"><strong>Terapeuta ocupacional</strong>
                    <p>{{ $ficha->to ?: 'Não informado' }}</p></div>
                <div class="col-md-4"><strong>Fisioterapeuta</strong>
                    <p>{{ $ficha->fisio ?: 'Não informado' }}</p></div>
                <div class="col-md-4"><strong>Psicopedagogo</strong>
                    <p>{{ $ficha->psicopedagogo ?: 'Não informado' }}</p></div>
                <div class="col-12"><strong>Outras terapias</strong>
                    <p class="white-space-pre">{{ $ficha->terapias ?: 'Não informado' }}</p></div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-star mr-1"></i> Potencialidades e pontos fortes
            </h3></div>
        <div class="card-body">
            <div class="row">
                <div class="col-12"><strong>Pontos fortes</strong>
                    <p class="white-space-pre">{{ $ficha->pontos_fortes ?: 'Não informado' }}</p></div>
                <div class="col-12"><strong>Potencialidades e descrição</strong>
                    <p class="white-space-pre">{{ $ficha->potencialidades_desc ?: 'Não informado' }}</p></div>
            </div>
        </div>
    </div>
@stop

@section('css')
    <style> .white-space-pre {
            white-space: pre-line;
        }

        .card-body strong {
            display: block;
            margin-bottom: 4px;
            color: #495057;
        }

        .card-body p {
            min-height: 24px;
            margin-bottom: 18px;
        }
    </style>
@stop
