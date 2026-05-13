@extends('layouts.app')
@section('title', 'Nosotros')
@section('content')

<div style="background:linear-gradient(135deg,#3b2a1a,#6b3f1f); padding:4rem 2rem; text-align:center;">
    <h1 style="color:#f5c842; font-size:3rem; margin-bottom:1rem;">Sobre Nosotros</h1>
    <p style="color:#f5e6d3; font-size:1.1rem; font-weight:300;">Conoce nuestra historia y pasión por el café</p>
</div>

<div style="max-width:1100px; margin:4rem auto; padding:0 2rem;">

    {{-- Historia --}}
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:4rem; align-items:center; margin-bottom:5rem;">
        <img src="https://images.unsplash.com/photo-1442512595331-e89e73853f31?w=600" style="width:100%; height:400px; object-fit:cover; border-radius:20px; box-shadow:0 20px 60px rgba(59,42,26,0.2);">
        <div>
            <p style="color:#f5c842; letter-spacing:3px; font-size:0.85rem; margin-bottom:1rem;">NUESTRA HISTORIA</p>
            <h2 style="color:#3b2a1a; font-size:2.5rem; margin-bottom:1.5rem; line-height:1.2;">Desde el corazón<br>de Colombia</h2>
            <p style="color:#7a5c3f; line-height:1.9; font-weight:300; margin-bottom:1rem;">Café Funcional nació en 2018 con una misión clara: llevar el mejor café colombiano directamente desde las fincas hasta tu taza, sin intermediarios y con el máximo respeto por el agricultor.</p>
            <p style="color:#7a5c3f; line-height:1.9; font-weight:300;">Trabajamos con más de 20 familias cafeteras del Huila, Nariño y Antioquia, garantizando precios justos y prácticas sostenibles.</p>
        </div>
    </div>

    {{-- Valores --}}
    <h2 style="text-align:center; color:#3b2a1a; font-size:2.5rem; margin-bottom:3rem;">Nuestros Valores</h2>
    <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:1.5rem; margin-bottom:5rem;">
        <div style="background:#3b2a1a; border-radius:20px; padding:2rem; text-align:center; color:#fff;">
            <div style="font-size:2.5rem; margin-bottom:1rem;">🌿</div>
            <h3 style="color:#f5c842; margin-bottom:0.5rem; font-size:1.1rem;">Sostenibilidad</h3>
            <p style="color:#f5e6d3; font-size:0.85rem; font-weight:300; line-height:1.6;">Cuidamos el planeta en cada paso</p>
        </div>
        <div style="background:#c47a2b; border-radius:20px; padding:2rem; text-align:center; color:#fff;">
            <div style="font-size:2.5rem; margin-bottom:1rem;">🤝</div>
            <h3 style="color:#fff; margin-bottom:0.5rem; font-size:1.1rem;">Comercio Justo</h3>
            <p style="color:#fde8c8; font-size:0.85rem; font-weight:300; line-height:1.6;">Precios justos para agricultores</p>
        </div>
        <div style="background:#f5c842; border-radius:20px; padding:2rem; text-align:center;">
            <div style="font-size:2.5rem; margin-bottom:1rem;">⭐</div>
            <h3 style="color:#3b2a1a; margin-bottom:0.5rem; font-size:1.1rem;">Calidad</h3>
            <p style="color:#6b3f1f; font-size:0.85rem; font-weight:300; line-height:1.6;">Solo los mejores granos seleccionados</p>
        </div>
        <div style="background:#e8563a; border-radius:20px; padding:2rem; text-align:center; color:#fff;">
            <div style="font-size:2.5rem; margin-bottom:1rem;">❤️</div>
            <h3 style="color:#fff; margin-bottom:0.5rem; font-size:1.1rem;">Pasión</h3>
            <p style="color:#fde8c8; font-size:0.85rem; font-weight:300; line-height:1.6;">Amor en cada taza que preparamos</p>
        </div>
    </div>

    {{-- Equipo --}}
    <h2 style="text-align:center; color:#3b2a1a; font-size:2.5rem; margin-bottom:3rem;">Nuestro Equipo</h2>
    <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:2rem;">
        <div style="background:#fff; border-radius:20px; overflow:hidden; box-shadow:0 10px 40px rgba(59,42,26,0.12); text-align:center; padding-bottom:2rem;">
            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=300" style="width:100%; height:200px; object-fit:cover;">
            <div style="padding:1.5rem 1.5rem 0;">
                <h3 style="color:#3b2a1a; margin-bottom:0.3rem;">Carlos Martínez</h3>
                <p style="color:#f5c842; font-weight:700; font-size:0.9rem;">Head Barista</p>
            </div>
        </div>
        <div style="background:#fff; border-radius:20px; overflow:hidden; box-shadow:0 10px 40px rgba(59,42,26,0.12); text-align:center; padding-bottom:2rem;">
            <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=300" style="width:100%; height:200px; object-fit:cover;">
            <div style="padding:1.5rem 1.5rem 0;">
                <h3 style="color:#3b2a1a; margin-bottom:0.3rem;">Ana Rodríguez</h3>
                <p style="color:#f5c842; font-weight:700; font-size:0.9rem;">Directora de Calidad</p>
            </div>
        </div>
        <div style="background:#fff; border-radius:20px; overflow:hidden; box-shadow:0 10px 40px rgba(59,42,26,0.12); text-align:center; padding-bottom:2rem;">
            <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=300" style="width:100%; height:200px; object-fit:cover;">
            <div style="padding:1.5rem 1.5rem 0;">
                <h3 style="color:#3b2a1a; margin-bottom:0.3rem;">Luis Herrera</h3>
                <p style="color:#f5c842; font-weight:700; font-size:0.9rem;">Tostador Experto</p>
            </div>
        </div>
    </div>
</div>
@endsection