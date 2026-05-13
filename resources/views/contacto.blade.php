@extends('layouts.app')
@section('title', 'Contacto')
@section('content')

<div style="background:linear-gradient(135deg,#3b2a1a,#6b3f1f); padding:4rem 2rem; text-align:center;">
    <h1 style="color:#f5c842; font-size:3rem; margin-bottom:1rem;">Contáctanos</h1>
    <p style="color:#f5e6d3; font-size:1.1rem; font-weight:300;">Estamos aquí para escucharte</p>
</div>

<div style="max-width:1100px; margin:4rem auto; padding:0 2rem; display:grid; grid-template-columns:1fr 1fr; gap:4rem; align-items:start;">

    {{-- Info --}}
    <div>
        <h2 style="color:#3b2a1a; font-size:2rem; margin-bottom:2rem;">Visítanos</h2>
        <div style="display:flex; flex-direction:column; gap:1.5rem;">
            <div style="display:flex; gap:1rem; align-items:center; background:#fff; padding:1.5rem; border-radius:15px; box-shadow:0 5px 20px rgba(59,42,26,0.08);">
                <span style="font-size:2rem;">📍</span>
                <div>
                    <h4 style="color:#3b2a1a; margin-bottom:0.3rem;">Dirección</h4>
                    <p style="color:#7a5c3f; font-weight:300;">Calle 15 #23-45, Pasto, Nariño</p>
                </div>
            </div>
            <div style="display:flex; gap:1rem; align-items:center; background:#fff; padding:1.5rem; border-radius:15px; box-shadow:0 5px 20px rgba(59,42,26,0.08);">
                <span style="font-size:2rem;">🕐</span>
                <div>
                    <h4 style="color:#3b2a1a; margin-bottom:0.3rem;">Horario</h4>
                    <p style="color:#7a5c3f; font-weight:300;">Lun - Vie: 7am - 8pm<br>Sáb - Dom: 8am - 6pm</p>
                </div>
            </div>
            <div style="display:flex; gap:1rem; align-items:center; background:#fff; padding:1.5rem; border-radius:15px; box-shadow:0 5px 20px rgba(59,42,26,0.08);">
                <span style="font-size:2rem;">📞</span>
                <div>
                    <h4 style="color:#3b2a1a; margin-bottom:0.3rem;">Teléfono</h4>
                    <p style="color:#7a5c3f; font-weight:300;">+57 310 123 4567</p>
                </div>
            </div>
            <div style="display:flex; gap:1rem; align-items:center; background:#fff; padding:1.5rem; border-radius:15px; box-shadow:0 5px 20px rgba(59,42,26,0.08);">
                <span style="font-size:2rem;">✉️</span>
                <div>
                    <h4 style="color:#3b2a1a; margin-bottom:0.3rem;">Email</h4>
                    <p style="color:#7a5c3f; font-weight:300;">info@cafefuncional.com</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Formulario --}}
    <div style="background:#fff; border-radius:25px; padding:3rem; box-shadow:0 20px 60px rgba(59,42,26,0.12);">
        <h2 style="color:#3b2a1a; font-size:1.8rem; margin-bottom:2rem;">Envíanos un mensaje</h2>
        <form method="POST" action="{{ route('pqrs.store') }}">
            @csrf
            <div style="margin-bottom:1.5rem;">
                <label style="display:block; color:#3b2a1a; font-weight:700; margin-bottom:0.5rem;">Nombre</label>
                <input type="text" name="nombre" required style="width:100%; border:2px solid #f0e6d3; border-radius:10px; padding:0.8rem 1rem; font-size:1rem; outline:none; transition:border 0.3s;" onfocus="this.style.borderColor='#f5c842'" onblur="this.style.borderColor='#f0e6d3'">
            </div>
            <div style="margin-bottom:1.5rem;">
                <label style="display:block; color:#3b2a1a; font-weight:700; margin-bottom:0.5rem;">Apellido</label>
                <input type="text" name="apellido" required style="width:100%; border:2px solid #f0e6d3; border-radius:10px; padding:0.8rem 1rem; font-size:1rem; outline:none;" onfocus="this.style.borderColor='#f5c842'" onblur="this.style.borderColor='#f0e6d3'">
            </div>
            <div style="margin-bottom:1.5rem;">
                <label style="display:block; color:#3b2a1a; font-weight:700; margin-bottom:0.5rem;">Correo</label>
                <input type="email" name="correo" required style="width:100%; border:2px solid #f0e6d3; border-radius:10px; padding:0.8rem 1rem; font-size:1rem; outline:none;" onfocus="this.style.borderColor='#f5c842'" onblur="this.style.borderColor='#f0e6d3'">
            </div>
            <div style="margin-bottom:1.5rem;">
                <label style="display:block; color:#3b2a1a; font-weight:700; margin-bottom:0.5rem;">Mensaje</label>
                <textarea name="mensaje" required rows="4" style="width:100%; border:2px solid #f0e6d3; border-radius:10px; padding:0.8rem 1rem; font-size:1rem; outline:none; resize:none;" onfocus="this.style.borderColor='#f5c842'" onblur="this.style.borderColor='#f0e6d3'"></textarea>
            </div>
            <div style="margin-bottom:2rem; display:flex; align-items:center; gap:0.5rem;">
                <input type="checkbox" name="acepto" value="1" required id="acepto" style="width:18px; height:18px; accent-color:#f5c842;">
                <label for="acepto" style="color:#7a5c3f; font-size:0.9rem;">Acepto los términos y condiciones</label>
            </div>
            <button type="submit" style="width:100%; background:linear-gradient(135deg,#3b2a1a,#6b3f1f); color:#f5c842; border:none; padding:1rem; border-radius:10px; font-size:1rem; font-weight:700; cursor:pointer; letter-spacing:1px;">
                ☕ Enviar Mensaje
            </button>
        </form>
    </div>
</div>
@endsection