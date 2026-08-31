
Não é possível enviar mensagens a este botPrivadoCompartilhadoTem um menu de contextoCanal mencionadoEquipe mencionadaFuncionários mencionadosNão lidoNão lidoReunião em andamentoNão lidoCanalEquipeTem mensagens fixadasVer maisComunidadeMostrar temporariamenteTem um menu de contextoChat com emblemaChats com emblema
Tem um menu de contexto
Geral

Postagens





Postagens

Trabalhos
28/07 03:26
Novo
Atividade - Projetos

Conclusão 28 de jul


Exibir tarefa


Trabalhos
28/07 10:57
Novo
Atividade IOT - 28/07/2026

Conclusão 28 de jul


Exibir tarefa

Guilherme Henrique Girolli
06:16
Novo
create.blade.php
@extends('layouts.app')

 

@section('content')

<h2>Novo Bairro</h2>

 

<form action="{{ route('bairros.store') }}" method="POST">

    @csrf

 

    <label>Nome</label>

    <input type="text" name="nome" class="form-control" required>

 

    <button class="btn btn-success mt-3">Salvar</button>

</form>

@endsection


Guilherme Henrique Girolli
06:16
Novo
edit.blade.php
@extends('layouts.app')

 

@section('content')

<h2>Editar Bairro</h2>

 

<form action="{{ route('bairros.update', $bairro) }}" method="POST">

    @csrf

    @method('PUT')

 

    <label>Nome</label>

    <input type="text" name="nome" class="form-control" value="{{ $bairro->nome }}" required>

 

    <button class="btn btn-success mt-3">Atualizar</button>

</form>

@endsection


Guilherme Henrique Girolli
06:17
Novo
index.blade.php
@extends('layouts.app')

 

@section('content')

<h2>Bairros</h2>

 

<a href="{{ route('bairros.create') }}" class="btn btn-primary mb-3">Novo Bairro</a>

 

@if(session('success'))

    <div class="alert alert-success">{{ session('success') }}</div>

@endif

 

<table class="table table-bordered">

    <tr>

        <th>ID</th>

        <th>Nome</th>

        <th>Ações</th>

    </tr>

 

    @foreach($bairros as $b)

    <tr>

        <td>{{ $b->id }}</td>

        <td>{{ $b->nome }}</td>

        <td>

            <a href="{{ route('bairros.edit', $b) }}" class="btn btn-warning btn-sm">Editar</a>

 

            <form action="{{ route('bairros.destroy', $b) }}" method="POST" style="display:inline;">

                @csrf @method('DELETE')

                <button class="btn btn-danger btn-sm">Excluir</button>

            </form>

        </td>

    </tr>

    @endforeach

</table>

@endsection



👍

❤️

😆

😮


Guilherme Henrique Girolli
06:26
Novo
layouts > app.blade.php
<!DOCTYPE html>

<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <title>Sistema Prefeitura</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

 

<body class="d-flex">

 

    <aside class="bg-dark text-white p-3" style="width: 250px; height: 100vh;">

        <h4>Prefeitura</h4>

        <ul class="nav flex-column">

            <li><a href="/funcionarios" class="nav-link text-white">Funcionários</a></li>

            <li><a href="/cnhs" class="nav-link text-white">CNHs</a></li>

            <li>------</li>

            <li><a href="/secretarias" class="nav-link text-white">Secretarias</a></li>

            <li><a href="/projetos" class="nav-link text-white">Projetos</a></li>

            <li>------</li>

            <li><a href="/bairros" class="nav-link text-white">Bairros</a></li>

        </ul>

    </aside>

 

    <main class="p-4" style="width: 100%;">

        @yield('content')

    </main>

 

</body>

</html>