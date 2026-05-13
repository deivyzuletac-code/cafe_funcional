@extends('layouts.app')
@section('title', 'Inicio')
@section('content')

{{-- HERO --}}
<div style="background: linear-gradient(135deg, #3b2a1a 0%, #6b3f1f 50%, #c47a2b 100%); min-height:85vh; display:flex; align-items:center; justify-content:center; text-align:center; padding:4rem 2rem; position:relative; overflow:hidden;">
    <div style="position:absolute; top:0; left:0; right:0; bottom:0; background:url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=1400') center/cover; opacity:0.15;"></div>
    <div style="position:relative; z-index:1;">
        <p style="color:#f5c842; letter-spacing:4px; font-size:0.9rem; margin-bottom:1rem; text-transform:uppercase;">Bienvenido a</p>
        <h1 style="color:#fff; font-size:4rem; margin-bottom:1.5rem; line-height:1.1; text-shadow:2px 4px 20px rgba(0,0,0,0.5);">Café Funcional</h1>
        <p style="color:#f5e6d3; font-size:1.3rem; max-width:600px; margin:0 auto 2.5rem; font-weight:300; line-height:1.8;">
            Donde cada taza cuenta una historia. Café de origen, preparado con pasión y servido con amor.
        </p>
        <div style="display:flex; gap:1rem; justify-content:center; flex-wrap:wrap;">
            <a href="{{ route('menu') }}" style="background:#f5c842; color:#3b2a1a; padding:1rem 2.5rem; border-radius:50px; text-decoration:none; font-weight:700; font-size:1rem; transition:transform 0.2s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">Ver Menú ☕</a>
            <a href="{{ route('contacto') }}" style="background:transparent; color:#fff; padding:1rem 2.5rem; border-radius:50px; text-decoration:none; font-weight:700; font-size:1rem; border:2px solid #f5c842;">Contáctanos</a>
        </div>
    </div>
</div>

{{-- CARACTERÍSTICAS --}}
<div style="padding:5rem 2rem; max-width:1100px; margin:0 auto;">
    <h2 style="text-align:center; font-size:2.5rem; color:#3b2a1a; margin-bottom:3rem;">¿Por qué elegirnos?</h2>
    <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:2rem;">
        <div style="background:#fff; border-radius:20px; padding:2.5rem; text-align:center; box-shadow:0 10px 40px rgba(59,42,26,0.1); border-bottom:4px solid #f5c842;">
            <div style="font-size:3rem; margin-bottom:1rem;">🌱</div>
            <h3 style="color:#3b2a1a; margin-bottom:1rem;">Café Orgánico</h3>
            <p style="color:#7a5c3f; line-height:1.7; font-weight:300;">Granos seleccionados de las mejores fincas colombianas, cultivados sin químicos.</p>
        </div>
        <div style="background:#fff; border-radius:20px; padding:2.5rem; text-align:center; box-shadow:0 10px 40px rgba(59,42,26,0.1); border-bottom:4px solid #c47a2b;">
            <div style="font-size:3rem; margin-bottom:1rem;">👨‍🍳</div>
            <h3 style="color:#3b2a1a; margin-bottom:1rem;">Baristas Expertos</h3>
            <p style="color:#7a5c3f; line-height:1.7; font-weight:300;">Nuestro equipo tiene certificación internacional en el arte del café.</p>
        </div>
        <div style="background:#fff; border-radius:20px; padding:2.5rem; text-align:center; box-shadow:0 10px 40px rgba(59,42,26,0.1); border-bottom:4px solid #e8563a;">
            <div style="font-size:3rem; margin-bottom:1rem;">❤️</div>
            <h3 style="color:#3b2a1a; margin-bottom:1rem;">Hecho con Amor</h3>
            <p style="color:#7a5c3f; line-height:1.7; font-weight:300;">Cada bebida es preparada con dedicación y cariño para ti.</p>
        </div>
    </div>
</div>

{{-- IMAGEN DESTACADA --}}
<div style="background:#3b2a1a; padding:5rem 2rem; display:grid; grid-template-columns:1fr 1fr; gap:4rem; align-items:center; max-width:1100px; margin:0 auto 4rem; border-radius:30px;">
    <div>
        <p style="color:#f5c842; letter-spacing:3px; font-size:0.85rem; margin-bottom:1rem;">NUESTRA HISTORIA</p>
        <h2 style="color:#fff; font-size:2.5rem; margin-bottom:1.5rem; line-height:1.2;">Más que café,<br>una experiencia</h2>
        <p style="color:#f5e6d3; line-height:1.9; font-weight:300; margin-bottom:2rem;">Desde 2018 llevamos el mejor café colombiano a tu mesa. Trabajamos directamente con agricultores locales para garantizar calidad y sostenibilidad en cada grano.</p>
        <a href="{{ route('nosotros') }}" style="color:#f5c842; text-decoration:none; font-weight:700; border-bottom:2px solid #f5c842; padding-bottom:2px;">Conoce más →</a>
    </div>
    <div style="border-radius:20px; overflow:hidden; height:350px;">
        <img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=600" alt="Café" style="width:100%; height:100%; object-fit:cover;">
    </div>
</div>

@if(session('success'))
    <div style="background:#d4edda; color:#155724; padding:1rem 2rem; border-radius:10px; max-width:600px; margin:2rem auto; text-align:center;">
        {{ session('success') }}
    </div>
@endif

@endsection