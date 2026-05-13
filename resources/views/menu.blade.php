@extends('layouts.app')
@section('title', 'Menú')
@section('content')

<div style="background:linear-gradient(135deg,#3b2a1a,#6b3f1f); padding:4rem 2rem; text-align:center;">
    <h1 style="color:#f5c842; font-size:3rem; margin-bottom:1rem;">Nuestro Menú</h1>
    <p style="color:#f5e6d3; font-size:1.1rem; font-weight:300;">Descubre nuestras especialidades de café</p>
</div>

<div style="max-width:1100px; margin:4rem auto; padding:0 2rem;">
    <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:2rem;">

        <div style="background:#fff; border-radius:20px; overflow:hidden; box-shadow:0 10px 40px rgba(59,42,26,0.12);">
            <img src="https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=400" style="width:100%; height:200px; object-fit:cover;">
            <div style="padding:1.5rem;">
                <h3 style="color:#3b2a1a; margin-bottom:0.5rem;">Café Americano</h3>
                <p style="color:#7a5c3f; font-size:0.9rem; margin-bottom:1rem;">Espresso puro con agua caliente</p>
                <span style="background:#f5c842; color:#3b2a1a; padding:0.3rem 1rem; border-radius:20px; font-weight:700;">$3.000</span>
            </div>
        </div>

        <div style="background:#fff; border-radius:20px; overflow:hidden; box-shadow:0 10px 40px rgba(59,42,26,0.12);">
            <img src="https://images.unsplash.com/photo-1534778101976-62847782c213?w=400" style="width:100%; height:200px; object-fit:cover;">
            <div style="padding:1.5rem;">
                <h3 style="color:#3b2a1a; margin-bottom:0.5rem;">Cappuccino</h3>
                <p style="color:#7a5c3f; font-size:0.9rem; margin-bottom:1rem;">Espresso con leche espumada</p>
                <span style="background:#f5c842; color:#3b2a1a; padding:0.3rem 1rem; border-radius:20px; font-weight:700;">$5.000</span>
            </div>
        </div>

        <div style="background:#fff; border-radius:20px; overflow:hidden; box-shadow:0 10px 40px rgba(59,42,26,0.12);">
            <img src="https://images.unsplash.com/photo-1561047029-3000c68339ca?w=400" style="width:100%; height:200px; object-fit:cover;">
            <div style="padding:1.5rem;">
                <h3 style="color:#3b2a1a; margin-bottom:0.5rem;">Latte</h3>
                <p style="color:#7a5c3f; font-size:0.9rem; margin-bottom:1rem;">Suave y cremoso con leche al vapor</p>
                <span style="background:#f5c842; color:#3b2a1a; padding:0.3rem 1rem; border-radius:20px; font-weight:700;">$5.500</span>
            </div>
        </div>

        <div style="background:#fff; border-radius:20px; overflow:hidden; box-shadow:0 10px 40px rgba(59,42,26,0.12);">
            <img src="https://images.unsplash.com/photo-1572442388796-11668a67e53d?w=400" style="width:100%; height:200px; object-fit:cover;">
            <div style="padding:1.5rem;">
                <h3 style="color:#3b2a1a; margin-bottom:0.5rem;">Mocha</h3>
                <p style="color:#7a5c3f; font-size:0.9rem; margin-bottom:1rem;">Café con chocolate y crema</p>
                <span style="background:#f5c842; color:#3b2a1a; padding:0.3rem 1rem; border-radius:20px; font-weight:700;">$6.000</span>
            </div>
        </div>

        <div style="background:#fff; border-radius:20px; overflow:hidden; box-shadow:0 10px 40px rgba(59,42,26,0.12);">
            <img src="https://images.unsplash.com/photo-1517701604599-bb29b565090c?w=400" style="width:100%; height:200px; object-fit:cover;">
            <div style="padding:1.5rem;">
                <h3 style="color:#3b2a1a; margin-bottom:0.5rem;">Café Frío</h3>
                <p style="color:#7a5c3f; font-size:0.9rem; margin-bottom:1rem;">Cold brew con hielo y leche</p>
                <span style="background:#f5c842; color:#3b2a1a; padding:0.3rem 1rem; border-radius:20px; font-weight:700;">$6.500</span>
            </div>
        </div>

        <div style="background:#fff; border-radius:20px; overflow:hidden; box-shadow:0 10px 40px rgba(59,42,26,0.12);">
            <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=400" style="width:100%; height:200px; object-fit:cover;">
            <div style="padding:1.5rem;">
                <h3 style="color:#3b2a1a; margin-bottom:0.5rem;">Espresso</h3>
                <p style="color:#7a5c3f; font-size:0.9rem; margin-bottom:1rem;">Puro, intenso y concentrado</p>
                <span style="background:#f5c842; color:#3b2a1a; padding:0.3rem 1rem; border-radius:20px; font-weight:700;">$2.500</span>
            </div>
        </div>

    </div>
</div>
@endsection