@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="card shadow mx-auto" style="max-width: 400px;">
    <div class="card-body">
        <h3 class="mb-3 text-center">Acceso</h3>

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('doLogin') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Selecciona tu rol</label>
                <select name="role" class="form-control" required>
                    <option value="">-- Selecciona --</option>
                    <option value="admin">Administrador</option>
                    <option value="user">Usuario común</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">PIN</label>
                <input type="password" name="pin" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-dark w-100">Ingresar</button>
        </form>
    </div>
</div>
@endsection
