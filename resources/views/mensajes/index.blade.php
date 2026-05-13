@extends('layouts.app')
@section('title', 'Mensajes PQRS')
@section('content')

<div style="background:linear-gradient(135deg,#3b2a1a,#6b3f1f); padding:4rem 2rem; text-align:center;">
    <h1 style="color:#f5c842; font-size:3rem; margin-bottom:1rem;">📬 Mensajes PQRS</h1>
    <p style="color:#f5e6d3; font-size:1.1rem; font-weight:300;">Gestiona todos los mensajes recibidos</p>
</div>

<div style="max-width:1100px; margin:4rem auto; padding:0 2rem;">

    @if(session('success'))
        <div style="background:#d4edda; color:#155724; padding:1rem 2rem; border-radius:10px; margin-bottom:2rem; text-align:center; font-weight:700;">
            ✅ {{ session('success') }}
        </div>
    @endif

    {{-- Estadísticas --}}
    <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:1.5rem; margin-bottom:3rem;">
        <div style="background:linear-gradient(135deg,#3b2a1a,#6b3f1f); border-radius:20px; padding:2rem; text-align:center; color:#fff;">
            <div style="font-size:2.5rem; font-weight:700; color:#f5c842;">{{ $mensajes->count() }}</div>
            <p style="color:#f5e6d3; margin-top:0.5rem; font-weight:300;">Total Mensajes</p>
        </div>
        <div style="background:linear-gradient(135deg,#c47a2b,#f5c842); border-radius:20px; padding:2rem; text-align:center;">
            <div style="font-size:2.5rem; font-weight:700; color:#3b2a1a;">{{ $mensajes->count() }}</div>
            <p style="color:#3b2a1a; margin-top:0.5rem; font-weight:300;">Pendientes</p>
        </div>
        <div style="background:linear-gradient(135deg,#e8563a,#c47a2b); border-radius:20px; padding:2rem; text-align:center; color:#fff;">
            <div style="font-size:2.5rem; font-weight:700;">📋</div>
            <p style="color:#fff; margin-top:0.5rem; font-weight:300;">PQRS Activos</p>
        </div>
    </div>

    {{-- Tabla --}}
    <div style="background:#fff; border-radius:25px; overflow:hidden; box-shadow:0 20px 60px rgba(59,42,26,0.12);">
        <div style="background:linear-gradient(135deg,#3b2a1a,#6b3f1f); padding:1.5rem 2rem; display:flex; align-items:center; gap:1rem;">
            <span style="font-size:1.5rem;">📨</span>
            <h2 style="color:#f5c842; font-size:1.3rem; margin:0;">Lista de mensajes</h2>
        </div>

        @if($mensajes->isEmpty())
            <div style="padding:4rem; text-align:center;">
                <div style="font-size:4rem; margin-bottom:1rem;">📭</div>
                <p style="color:#7a5c3f; font-size:1.1rem;">No hay mensajes todavía</p>
            </div>
        @else
            <table style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr style="background:#fdf6ee;">
                        <th style="padding:1rem 1.5rem; text-align:left; color:#3b2a1a; font-weight:700; border-bottom:2px solid #f0e6d3;">#</th>
                        <th style="padding:1rem 1.5rem; text-align:left; color:#3b2a1a; font-weight:700; border-bottom:2px solid #f0e6d3;">Nombre</th>
                        <th style="padding:1rem 1.5rem; text-align:left; color:#3b2a1a; font-weight:700; border-bottom:2px solid #f0e6d3;">Correo</th>
                        <th style="padding:1rem 1.5rem; text-align:left; color:#3b2a1a; font-weight:700; border-bottom:2px solid #f0e6d3;">Mensaje</th>
                        <th style="padding:1rem 1.5rem; text-align:center; color:#3b2a1a; font-weight:700; border-bottom:2px solid #f0e6d3;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mensajes as $mensaje)
                    <tr style="border-bottom:1px solid #f0e6d3; transition:background 0.2s;" onmouseover="this.style.background='#fdf6ee'" onmouseout="this.style.background='#fff'">
                        <td style="padding:1.2rem 1.5rem; color:#7a5c3f; font-weight:700;">{{ $mensaje->id }}</td>
                        <td style="padding:1.2rem 1.5rem;">
                            <div style="display:flex; align-items:center; gap:0.8rem;">
                                <div style="width:40px; height:40px; background:linear-gradient(135deg,#f5c842,#c47a2b); border-radius:50%; display:flex; align-items:center; justify-content:center; color:#3b2a1a; font-weight:700; font-size:1rem;">
                                    {{ strtoupper(substr($mensaje->nombre, 0, 1)) }}
                                </div>
                                <div>
                                    <p style="color:#3b2a1a; font-weight:700; margin:0;">{{ $mensaje->nombre }} {{ $mensaje->apellido }}</p>
                                </div>
                            </div>
                        </td>
                        <td style="padding:1.2rem 1.5rem; color:#7a5c3f;">{{ $mensaje->correo }}</td>
                        <td style="padding:1.2rem 1.5rem; color:#7a5c3f; max-width:250px;">
                            <p style="margin:0; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ $mensaje->mensaje }}</p>
                        </td>
                        <td style="padding:1.2rem 1.5rem; text-align:center;">
                            <div style="display:flex; gap:0.5rem; justify-content:center;">
                                <a href="{{ route('mensajes.edit', $mensaje->id) }}"
                                   style="background:#f5c842; color:#3b2a1a; padding:0.5rem 1rem; border-radius:20px; text-decoration:none; font-weight:700; font-size:0.85rem;">
                                    ✏️ Editar
                                </a>
                                <form method="POST" action="{{ route('mensajes.destroy', $mensaje->id) }}" style="display:inline;" onsubmit="return confirm('¿Eliminar este mensaje?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        style="background:#e8563a; color:#fff; border:none; padding:0.5rem 1rem; border-radius:20px; cursor:pointer; font-weight:700; font-size:0.85rem;">
                                        🗑️ Eliminar
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection