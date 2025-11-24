<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de Sesión | SIGECIM-PC</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Roboto', sans-serif;
        }

        body {
            position: relative;
            background: url('{{ url('imagenes/login_imagen.png') }}') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            z-index: 0;
        }

        /* Overlay oscuro */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5); /* Cambia el 0.5 para hacerlo más/menos oscuro */
            z-index: -1; /* Asegura que el overlay quede detrás del contenido */
        }

        .login-container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border-radius: 10px;
            padding: 30px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .logo-section {
            margin-bottom: 25px;
        }

        .login-logo {
            width: 80px;
            height: 80px;
            margin-bottom: 10px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.5);
            padding: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .login-title {
            font-family: 'Montserrat', sans-serif;
            font-size: 2.2em;
            margin-bottom: 5px;
            font-weight: 700;
        }

        .login-subtitle {
            font-size: 1em;
            font-weight: 400;
            color: #333;
            margin-bottom: 25px;
        }

        .alert {
            padding: 10px 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-weight: 500;
            text-align: left;
            background-color: rgba(255, 0, 50, 0.3);
            color: #ffe0e0;
            border: 1px solid rgba(255, 0, 50, 0.5);
        }

        .login-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .input-group {
            position: relative;
            text-align: left;
        }

        .input-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            font-size: 0.9em;
        }

        .input-group .icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(20%);
            color: #ccc;
            font-size: 0.9em;
        }

        .form-control {
            width: 100%;
            padding: 10px 12px 10px 35px;
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 5px;
            background: rgba(255, 255, 255, 0.2);
            color: #000;
            font-size: 0.95em;
            transition: all 0.3s ease;
        }

        .form-control::placeholder {
            color: rgba(0, 0, 0, 0.4);
        }

        .form-control:focus {
            outline: none;
            border-color: rgba(0, 123, 255, 0.7);
            background: rgba(255, 255, 255, 0.3);
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }

        .btn-primary {
            width: 100%;
            padding: 12px 20px;
            background-color: #007bff;
            border: none;
            border-radius: 5px;
            color: #fff;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            margin-top: 20px;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
        }

        .login-links {
            margin-top: 25px;
            font-size: 0.85em;
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .login-links a {
            color: #007bff;
            text-decoration: none;
            font-weight: 400;
        }

        .login-links a:hover {
            color: #0056b3;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo-section">
            <img src="{{ url('imagenes/login_usuario.png') }}" alt="Logo SIGECIM-PC" class="login-logo">
            <h1 class="login-title">SIGECIM-PC</h1>
            <p class="login-subtitle">Sistema de Gestión de Citas Médicas Inteligente</p>
        </div>

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form class="login-form" method="POST" action="{{ route('auth.login') }}">
            @csrf
            <div class="input-group">
                <label for="email"><i class="fas fa-envelope icon"></i> Correo Electrónico</label>
                <input type="email" name="email" class="form-control" id="email" placeholder="ejemplo@correo.com" required>
            </div>

            <div class="input-group">
                <label for="password"><i class="fas fa-lock icon"></i> Contraseña</label>
                <input type="password" name="password" class="form-control" id="password" placeholder="••••••••" required>
            </div>

            <div class="input-group">
                <label for="rol"><i class="fas fa-user-tag icon"></i> Rol</label>
                <select name="rol" class="form-control" id="rol" required>
                    <option value="">Selecciona un rol</option>
                    <option value="paciente">Paciente</option>
                    <option value="medico">Médico</option>
                    <option value="admin">Administrador</option>
                </select>
            </div>

            <button type="submit" class="btn-primary">Iniciar Sesión</button>
        </form>

        <div class="login-links">
            <a href="{{ route('auth.forgot') }}">¿Olvidaste tu contraseña?</a>
            <a href="{{ route('auth.register') }}">Registrarse</a>
        </div>
    </div>
</body>
</html>

