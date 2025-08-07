@extends('welcome')

@section('contenido')
<form action="{{ route('contact.send') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="nombreUsuario" class="form-label">Nombre</label>
        <input type="text" class="form-control" name="nombre" id="nombreUsuario" required>
    </div>
    <div class="mb-3">
        <label for="correoUsuario" class="form-label">Correo electrónico</label>
        <input type="email" class="form-control" name="email" id="correoUsuario" required>
    </div>
    <div class="mb-3">
        <label for="mensajeUsuario" class="form-label">Mensaje</label>
        <textarea class="form-control" name="mensaje" id="mensajeUsuario" rows="5" required></textarea>
    </div>
    <div class="d-grid">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-send-fill me-1"></i> Enviar mensaje
        </button>
    </div>
</form>

@endsection