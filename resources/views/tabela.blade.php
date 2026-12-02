@extends('layout.principal')

@section('title', 'Tabela')

@section('content') 
{{ ($dados); }}

<h2 class="text-center">Tabela de Alunos</h2>
<table class="table table-striped">
  <table class="table table-striped" data-bs-theme="dark">
  ...
</table>
@endsection
