@extends('layouts.estrutura')
@section('content')

<h1>Página Principal</h1>
<p>Lista de Produtos</p>
<a href="{{ route('produto.create') }}" class="btn btn-success mb-3">Novo</a>

@if(count($produtos))
<table class="table table-striped table-hover">
    <thead>
        <tr>
            <th scope="col">Código</th>
            <th scope="col">Nome</th>
            <th scope="col">Marca</th>
            <th scope="col">Ações</th>
        </tr>
    </thead>
    <tbody>
        @foreach($produtos as $produto)
        <tr>
            <td scope="row">{{ $produto['id'] }}</td>
            <td>{{ $produto['nome'] }}</td>
            <td>{{ $produto['marca'] }}</td>
            <td>
                <a href="{{ route('produto.edit', $produto['id']) }}" class="btn btn-warning btn-sm">Editar</a>
                <a href = "{{ route('produto.destroy'), $produto['id'] }}" class = "btn btn-danger btn-sm" onclick = "return confirm('Tem certeza?')">Excluir</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@else 
<p>Não há produtos cadastrados.</p>
@endif
@endsection
