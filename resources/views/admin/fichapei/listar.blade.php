@extends('adminlte::page')
@section('title', 'Fichas PEI')
@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div><h1>Fichas PEI</h1>
            <p class="text-muted mb-0">Gerenciamento das fichas educacionais individualizadas</p>
        </div>
        @can('fichapei-gerar')
            <a href="{{ route('fichapei.gerar') }}" class="btn btn-primary"> <i class="fas fa-link mr-1"></i> Gerar Link
            </a>
        @endcan </div>
@stop
@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show"><i
                class="fas fa-check-circle mr-1"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    @endif @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show"><i
                class="fas fa-exclamation-triangle mr-1"></i> {{ session('warning') }}
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    @endif
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-notes-medical mr-1"></i> Fichas cadastradas
            </h3></div>
        <div class="card-body p-0"> @if($fichas->count())
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Criança</th>
                            <th>Responsável</th>
                            <th>Turma</th>
                            <th>Turno</th>
                            <th>Data</th>
                            <th>Status</th>
                            <th class="text-center">Ações</th>
                        </tr>
                        </thead>
                        <tbody> @foreach($fichas as $ficha)
                            <tr>
                                <td>{{ $ficha->id }}</td>
                                <td><strong>{{ $ficha->nome_crianca }}</strong></td>
                                <td> {{ $ficha->responsavel ?? 'Não informado' }} </td>
                                <td> {{ $ficha->turma ?? 'Não informada' }} </td>
                                <td> {{ $ficha->turno ?? 'Não informado' }} </td>
                                <td> {{ $ficha->created_at?->format('d/m/Y H:i') }} </td>
                                <td> @if($ficha->finalizado)
                                        <span class="badge badge-success"> <i class="fas fa-check mr-1"></i> Finalizada </span>
                                    @else
                                        <span class="badge badge-warning"> <i
                                                class="fas fa-clock mr-1"></i> Pendente </span>
                                    @endif </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        @can('fichapei-visualizar')
                                            <a href="{{ route('fichapei.visualizar', $ficha->id) }}"
                                               class="btn btn-sm btn-info" title="Visualizar"> <i
                                                    class="fas fa-eye"></i> </a>
                                        @endcan
                                        @can('fichapei-imprimir')
                                            <a href="{{ route('fichapei.imprimir', $ficha->id) }}"
                                               class="btn btn-sm btn-secondary" title="Imprimir" target="_blank"> <i
                                                    class="fas fa-print"></i> </a>
                                        @endcan @if(!$ficha->finalizado)
                                            @can('fichapei-gerar')
                                                <a href="{{ route('fichapei.link', $ficha->id) }}"
                                                   class="btn btn-sm btn-primary" title="Ver Link"> <i
                                                        class="fas fa-link"></i> </a>
                                            @endcan
                                        @endif </div>
                                </td>
                            </tr>
                        @endforeach </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5"><i class="fas fa-notes-medical fa-3x text-muted mb-3"></i> <h4>Nenhuma
                        ficha PEI encontrada</h4>
                    <p class="text-muted"> Ainda não existem fichas PEI cadastradas. </p>
                    @can('fichapei-gerar')
                        <a href="{{ route('fichapei.gerar') }}" class="btn btn-primary"> <i
                                class="fas fa-link mr-1"></i> Gerar primeira ficha </a>
                    @endcan </div>
            @endif </div> @if($fichas->hasPages())
            <div class="card-footer">
                <div class="d-flex justify-content-center"> {{ $fichas->links() }} </div>
            </div>
        @endif </div>
@stop
