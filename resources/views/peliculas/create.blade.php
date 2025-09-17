@extends('layouts.app')

@section('title', 'Registrar Película')

@section('content')
<div class="card shadow">
    <div class="card-body">
        <h4>Registrar Nueva Película</h4>
        <form action="{{ route('peliculas.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label>Nombre</label>
                <input type="text" name="nombre" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Género</label>
                <input type="text" name="genero" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Año de salida</label>
                <input type="number" name="anio" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Portada</label>
                <input type="file" name="portada" class="form-control">
            </div>
            <button type="submit" class="btn btn-success">Guardar</button>
            <a href="{{ route('peliculas.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection
