<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Café Funcional</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="margin:0; font-family:'Lato',sans-serif; min-height:100vh; display:grid; grid-template-columns:1fr 1fr;">

    {{-- Lado izquierdo - Imagen --}}
    <div style="background:url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=800') center/cover; position:relative; display:flex; align-items:center; justify-content:center;">
        <div style="position:absolute; inset:0; background:linear-gradient(135deg, rgba(59,42,26,0.85), rgba(107,63,31,0.75));"></div>
        <div style="position:relative; text-align:center; color:#fff; padding:3rem;">
            <div style="font-size:4rem; margin-bottom:1rem;">☕</div>
            <h1 style="font-family:'Playfair Display',serif; font-size:3rem; color:#f5c842; margin-bottom:1rem;">Café Funcional</h1>
            <p style="color:#f5e6d3; font-weight:300; font-size:1.1rem; line-height:1.8;">Donde cada taza cuenta<br>una historia.</p>
        </div>
    </div>

    {{-- Lado derecho - Formulario --}}
    <div style="background:#fdf6ee; display:flex; align-items:center; justify-content:center; padding:3rem;">
        <div style="width:100%; max-width:420px;">
            <h2 style="font-family:'Playfair Display',serif; color:#3b2a1a; font-size:2rem; margin-bottom:0.5rem;">Bienvenido</h2>
            <p style="color:#7a5c3f; margin-bottom:2.5rem; font-weight:300;">Inicia sesión para continuar</p>

            @if ($errors->any())
                <div style="background:#fee; color:#c00; padding:1rem; border-radius:10px; margin-bottom:1.5rem; font-size:0.9rem;">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div style="margin-bottom:1.5rem;">
                    <label style="display:block; color:#3b2a1a; font-weight:700; margin-bottom:0.5rem;">Correo electrónico</label>
                    <input type="email" name="email" required autofocus value="{{ old('email') }}"
                        style="width:100%; border:2px solid #f0e6d3; border-radius:10px; padding:0.9rem 1rem; font-size:1rem; outline:none; background:#fff; box-sizing:border-box;"
                        onfocus="this.style.borderColor='#f5c842'" onblur="this.style.borderColor='#f0e6d3'">
                </div>
                <div style="margin-bottom:1.5rem;">
                    <label style="display:block; color:#3b2a1a; font-weight:700; margin-bottom:0.5rem;">Contraseña</label>
                    <input type="password" name="password" required
                        style="width:100%; border:2px solid #f0e6d3; border-radius:10px; padding:0.9rem 1rem; font-size:1rem; outline:none; background:#fff; box-sizing:border-box;"
                        onfocus="this.style.borderColor='#f5c842'" onblur="this.style.borderColor='#f0e6d3'">
                </div>
                <div style="margin-bottom:2rem; display:flex; align-items:center; gap:0.5rem;">
                    <input type="checkbox" name="remember" id="remember" style="accent-color:#f5c842; width:16px; height:16px;">
                    <label for="remember" style="color:#7a5c3f; font-size:0.9rem;">Recordarme</label>
                </div>
                <button type="submit"
                    style="width:100%; background:linear-gradient(135deg,#3b2a1a,#6b3f1f); color:#f5c842; border:none; padding:1rem; border-radius:10px; font-size:1rem; font-weight:700; cursor:pointer; letter-spacing:1px;">
                    ☕ Iniciar Sesión
                </button>
            </form>

            <p style="text-align:center; margin-top:2rem; color:#7a5c3f; font-size:0.9rem;">
                ¿No tienes cuenta?
                <a href="{{ route('register') }}" style="color:#c47a2b; font-weight:700; text-decoration:none;">Regístrate aquí</a>
            </p>
        </div>
    </div>
</body>
</html>
Luego abre resources/views/auth/register.blade.php y reemplaza todo con:
blade<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro — Café Funcional</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="margin:0; font-family:'Lato',sans-serif; min-height:100vh; display:grid; grid-template-columns:1fr 1fr;">

    {{-- Lado izquierdo - Imagen --}}
    <div style="background:url('https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=800') center/cover; position:relative; display:flex; align-items:center; justify-content:center;">
        <div style="position:absolute; inset:0; background:linear-gradient(135deg, rgba(59,42,26,0.85), rgba(107,63,31,0.75));"></div>
        <div style="position:relative; text-align:center; color:#fff; padding:3rem;">
            <div style="font-size:4rem; margin-bottom:1rem;">☕</div>
            <h1 style="font-family:'Playfair Display',serif; font-size:3rem; color:#f5c842; margin-bottom:1rem;">Únete a<br>Café Funcional</h1>
            <p style="color:#f5e6d3; font-weight:300; font-size:1.1rem; line-height:1.8;">Accede a contenido exclusivo<br>y gestiona tus mensajes.</p>
        </div>
    </div>

    {{-- Lado derecho - Formulario --}}
    <div style="background:#fdf6ee; display:flex; align-items:center; justify-content:center; padding:3rem;">
        <div style="width:100%; max-width:420px;">
            <h2 style="font-family:'Playfair Display',serif; color:#3b2a1a; font-size:2rem; margin-bottom:0.5rem;">Crear cuenta</h2>
            <p style="color:#7a5c3f; margin-bottom:2rem; font-weight:300;">Regístrate gratis</p>

            @if ($errors->any())
                <div style="background:#fee; color:#c00; padding:1rem; border-radius:10px; margin-bottom:1.5rem; font-size:0.9rem;">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div style="margin-bottom:1.2rem;">
                    <label style="display:block; color:#3b2a1a; font-weight:700; margin-bottom:0.5rem;">Nombre</label>
                    <input type="text" name="name" required value="{{ old('name') }}"
                        style="width:100%; border:2px solid #f0e6d3; border-radius:10px; padding:0.9rem 1rem; font-size:1rem; outline:none; background:#fff; box-sizing:border-box;"
                        onfocus="this.style.borderColor='#f5c842'" onblur="this.style.borderColor='#f0e6d3'">
                </div>
                <div style="margin-bottom:1.2rem;">
                    <label style="display:block; color:#3b2a1a; font-weight:700; margin-bottom:0.5rem;">Correo electrónico</label>
                    <input type="email" name="email" required value="{{ old('email') }}"
                        style="width:100%; border:2px solid #f0e6d3; border-radius:10px; padding:0.9rem 1rem; font-size:1rem; outline:none; background:#fff; box-sizing:border-box;"
                        onfocus="this.style.borderColor='#f5c842'" onblur="this.style.borderColor='#f0e6d3'">
                </div>
                <div style="margin-bottom:1.2rem;">
                    <label style="display:block; color:#3b2a1a; font-weight:700; margin-bottom:0.5rem;">Contraseña</label>
                    <input type="password" name="password" required
                        style="width:100%; border:2px solid #f0e6d3; border-radius:10px; padding:0.9rem 1rem; font-size:1rem; outline:none; background:#fff; box-sizing:border-box;"
                        onfocus="this.style.borderColor='#f5c842'" onblur="this.style.borderColor='#f0e6d3'">
                </div>
                <div style="margin-bottom:2rem;">
                    <label style="display:block; color:#3b2a1a; font-weight:700; margin-bottom:0.5rem;">Confirmar contraseña</label>
                    <input type="password" name="password_confirmation" required
                        style="width:100%; border:2px solid #f0e6d3; border-radius:10px; padding:0.9rem 1rem; font-size:1rem; outline:none; background:#fff; box-sizing:border-box;"
                        onfocus="this.style.borderColor='#f5c842'" onblur="this.style.borderColor='#f0e6d3'">
                </div>
                <button type="submit"
                    style="width:100%; background:linear-gradient(135deg,#3b2a1a,#6b3f1f); color:#f5c842; border:none; padding:1rem; border-radius:10px; font-size:1rem; font-weight:700; cursor:pointer; letter-spacing:1px;">
                    ☕ Crear mi cuenta
                </button>
            </form>

            <p style="text-align:center; margin-top:1.5rem; color:#7a5c3f; font-size:0.9rem;">
                ¿Ya tienes cuenta?
                <a href="{{ route('login') }}" style="color:#c47a2b; font-weight:700; text-decoration:none;">Inicia sesión</a>
            </p>
        </div>
    </div>
</body>
</html>