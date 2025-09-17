@extends('layouts.app')

@section('title', 'Editar Película')

@section('content')
<div class="card shadow">
    <div class="card-body">
        <h4>Editar Película</h4>
        <form action="{{ route('peliculas.update', $pelicula->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label>Nombre</label>
                <input type="text" name="nombre" class="form-control" value="{{ $pelicula->nombre }}" required>
            </div>
            <div class="mb-3">
                <label>Género</label>
                <input type="text" name="genero" class="form-control" value="{{ $pelicula->genero }}" required>
            </div>
            <div class="mb-3">
                <label>Año de salida</label>
                <input type="number" name="anio" class="form-control" value="{{ $pelicula->anio }}" required>
            </div>
            <div class="mb-3">
                <label>Portada</label><br>
                @if($pelicula->portada)
                    <img src="{{ asset('storage/'.$pelicula->portada) }}" width="120" class="mb-2 rounded">
                @endif
                <input type="file" name="portada" class="form-control">
            </div>
            <button type="submit" class="btn btn-warning">Actualizar</button>
            <a href="{{ route('peliculas.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection
