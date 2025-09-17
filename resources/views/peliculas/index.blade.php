@extends('layouts.app')

@section('title', 'Lista de Películas')

@section('content')
<h2 class="mb-4">Películas Registradas</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="row">
    @foreach($peliculas as $pelicula)
    <div class="col-md-4 mb-4">
        <div class="card shadow">
            @if($pelicula->portada)
                <img src="{{ asset('storage/'.$pelicula->portada) }}" class="card-img-top" style="height:200px; object-fit:cover;">
            @else
                <div class="text-center p-5">Sin portada</div>
            @endif
            <div class="card-body">
                <h5 class="card-title">{{ $pelicula->nombre }}</h5>
                <p class="card-text">
                    🎭 {{ $pelicula->genero }} <br>
                    📅 {{ $pelicula->anio }}
                </p>

                @if(session('role') === 'admin')
                    <a href="{{ route('peliculas.edit', $pelicula->id) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('peliculas.destroy', $pelicula->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar película?')">Eliminar</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
