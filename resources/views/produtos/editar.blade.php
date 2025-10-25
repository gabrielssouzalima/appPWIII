
@extends('layouts.estrutura')
@section('content')
<h1>Editar Produto</h1>
<form method="POST" action="{{ route('produto.update', $produtos->id) }}">
    @csrf

    <div class="mb-3">
        <label for="nome" class="form-label">Nome do Produto</label>
        <input type="text" class="form-control" name="nome" value="{{ $produtos['nome'] }}">
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" name="email" value="{{ $produtos['marca'] }}">
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Senha</label>
        <input type="password" class="form-control" name="password" value = "{{ $produtos['preco '] }}">
    </div>

    <div class="mb-3 form-check">
        <input type="checkbox" class="form-check-input" id="ativo" name="ativo">
        <label class="form-check-label" for="ativo">Ativo</label>
    </div>

    <button type="submit" class="btn btn-primary">Salvar</button>
    <a href="{{ route('produto.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection


@endsection