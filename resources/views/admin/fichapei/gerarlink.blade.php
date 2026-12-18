@extends('adminlte::page')
@section('title', 'Gerar Link PEI') @section('content_header')
    <h1>Gerar Link da Ficha PEI</h1>
@stop @section('content')
    @if(session('success'))
        <div class="alert alert-success"> {{ session('success') }} </div>
    @endif @if(session('warning'))
        <div class="alert alert-warning"> {{ session('warning') }} </div>
    @endif
    <div class="card">
        <div class="card-header"><h3 class="card-title">Selecionar aluno</h3></div>
        <div class="card-body">
            <form method="POST" action="{{ route('fichapei.criar') }}"> @csrf
                <div class="form-group"><label for="aluno_id">Aluno</label> <select name="aluno_id" id="aluno_id"
                                                                                    class="form-control" required>
                        <option value="">Selecione um aluno</option> @foreach($alunos as $aluno)
                            <option value="{{ $aluno->id }}"> {{ $aluno->nome }} @if($aluno->responsavel)
                                    — Responsável: {{ $aluno->responsavel->nome }}
                                @endif </option>
                        @endforeach </select></div> @error('aluno_id')
                <div class="text-danger mb-3"> {{ $message }} </div> @enderror
                <button type="submit" class="btn btn-primary"><i class="fas fa-link"></i> Gerar Link</button>
            </form>
        </div>
    </div>
@stop @section('js')
    <script> $(function () {
            $('#aluno_id').select2({theme: 'bootstrap4', width: '100%', placeholder: 'Selecione um aluno'});
        }); </script>
@stop
