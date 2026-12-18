@extends('adminlte::page') @section('title', 'Link da Ficha PEI') @section('content_header')
    <h1>Link da Ficha PEI</h1>
@stop @section('content')
    @if(session('success'))
        <div class="alert alert-success"> {{ session('success') }} </div>
    @endif @if(session('warning'))
        <div class="alert alert-warning"> {{ session('warning') }} </div>
    @endif
    <div class="card">
        <div class="card-header"><h3 class="card-title"> {{ $ficha->nome_crianca }} </h3></div>
        <div class="card-body">
            <div class="alert alert-info"> Envie este link ao responsável para preenchimento da Ficha PEI.</div>
            <div class="form-group"><label>Link público</label>
                <div class="input-group"><input type="text" id="linkFicha" class="form-control"
                                                value="{{ route('fichapei.publico', $ficha->token) }}" readonly>
                    <div class="input-group-append">
                        <button type="button" class="btn btn-primary" id="copiarLink"><i class="fas fa-copy"></i> Copiar
                        </button>
                    </div>
                </div>
            </div>
            <div class="mt-4"><strong>Aluno:</strong> {{ $ficha->nome_crianca }} </div> @if($ficha->responsavel)
                <div class="mt-2"><strong>Responsável:</strong> {{ $ficha->responsavel }} </div>
            @endif
            <div class="mt-4"> @if($ficha->telefone)
                    @php $telefone = preg_replace('/\D/', '', $ficha->telefone); @endphp <a
                        href="https://wa.me/55{{ $telefone }}?text={{ urlencode('Olá! Segue o link para preenchimento da Ficha PEI de ' . $ficha->nome_crianca . ': ' . route('fichapei.publico', $ficha->token)) }}"
                        target="_blank" class="btn btn-success"> <i class="fab fa-whatsapp"></i> Enviar pelo WhatsApp
                    </a>
                @endif @if($ficha->email)
                    <a href="mailto:{{ $ficha->email }}?subject={{ urlencode('Ficha PEI - ' . $ficha->nome_crianca) }}&body={{ urlencode('Olá! Segue o link para preenchimento da Ficha PEI: ' . route('fichapei.publico', $ficha->token)) }}"
                       class="btn btn-secondary"> <i class="fas fa-envelope"></i> Enviar por e-mail </a>
                @endif </div>
            <div class="mt-4"><a href="{{ route('fichapei.listar') }}" class="btn btn-default"> Voltar </a></div>
        </div>
    </div>
@stop @section('js')
    <script> document.getElementById('copiarLink').addEventListener('click', async function () {
            const input = document.getElementById('linkFicha');
            try {
                await navigator.clipboard.writeText(input.value);
                this.innerHTML = '<i class="fas fa-check"></i> Copiado';
                setTimeout(() => {
                    this.innerHTML = '<i class="fas fa-copy"></i> Copiar';
                }, 2000);
            } catch (error) {
                input.select();
                document.execCommand('copy');
                this.innerHTML = '<i class="fas fa-check"></i> Copiado';
            }
        }); </script>
@stop
