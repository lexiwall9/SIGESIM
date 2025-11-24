<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SmartMed - Tu salud, nuestra prioridad</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', sans-serif;
    }
    body {
      background-color: #f4f9ff;
      color: #333;
    }
    header {
      background-color: #007acc;
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 40px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    header .logo {
      display: flex;
      align-items: center;
      font-size: 1.5em;
      font-weight: bold;
    }
    header .logo img {
      height: 40px;
      margin-right: 10px;
    }
    header nav a {
      color: white;
      margin: 0 15px;
      text-decoration: none;
      font-weight: 500;
    }
    header nav a:hover {
      text-decoration: underline;
    }
    .hero {
      background-size: cover;
      background-position: center;
      color: white;
      text-align: center;
      padding: 120px 20px;
      position: relative;
      min-height: 80vh;
    }
    .hero::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: rgba(0, 0, 0, 0.3);
      z-index: 0;
    }
    .hero h1,
    .hero p,
    .hero .botones {
      position: relative;
      z-index: 1;
    }
    .hero h1 {
      font-size: 3.2em;
      margin-bottom: 15px;
    }
    .hero p {
      font-size: 1.4em;
      margin-bottom: 30px;
    }
    .hero .botones button {
      background-color: #ffffff;
      color: #007acc;
      border: none;
      padding: 14px 30px;
      margin: 10px;
      font-size: 1em;
      font-weight: bold;
      border-radius: 30px;
      cursor: pointer;
      transition: background-color 0.3s, transform 0.2s;
    }
    .hero .botones button:hover {
      background-color: #e6f2ff;
      transform: scale(1.05);
    }
    .features {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-around;
      padding: 60px 20px;
      background-color: #ffffff;
    }
    .feature-box {
      background: #f9fbfc;
      border: 1px solid #d9e9f7;
      border-radius: 12px;
      width: 280px;
      margin: 20px;
      padding: 30px;
      text-align: center;
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.05);
    }
    .feature-box img {
      width: 60px;
      margin-bottom: 15px;
    }
    .feature-box h3 {
      margin-bottom: 10px;
      font-size: 1.2em;
    }
    .feature-box p {
      font-size: 0.95em;
    }
    .about {
      background-color: #eef7fd;
      padding: 60px 20px;
      text-align: center;
    }
    .about h2 {
      font-size: 2em;
      margin-bottom: 20px;
    }
    .about p {
      font-size: 1.1em;
      max-width: 800px;
      margin: auto;
    }
    footer {
      background-color: #007acc;
      color: white;
      text-align: center;
      padding: 20px 10px;
      margin-top: 40px;
    }
  </style>
</head>
<body>

  <header>
    <div class="logo">
      <img src="{{ url('imagenes/doctor.jpg') }}" alt="SmartMed Logo">
      SmartMed
    </div>
    <nav>
      <a href="#">Inicio</a>
      <a href="#">¿Cómo Funciona?</a>
      <a href="#">Servicios</a>
      <a href="#">Contacto</a>
      <a href="{{ url('login') }}">Iniciar Sesión</a>
      <a href="#">Registrarse</a>
    </nav>
  </header>

  <section class="hero" style="background-image: url('{{ url('imagenes/princi_image.png') }}');">
    <h1>Tu salud, nuestra prioridad</h1>
    <p>Gestiona tus citas de forma inteligente con el respaldo de profesionales médicos</p>
    <div class="botones">
      <button>Reservar una Cita</button>
      <button>Explorar Servicios</button>
    </div>
  </section>

  <section class="features">
    <div class="feature-box">
      <img src="{{ url('imagenes/inteligente.png') }}" alt="Priorización">
      <h3>Priorización Clínica Inteligente</h3>
      <p>Organizamos tus citas según la urgencia médica y prioridad del caso.</p>
    </div>
    <div class="feature-box">
      <img src="{{ url('imagenes/staf_medico.png') }}" alt="Staff Médico">
      <h3>Staff Médico Especializado</h3>
      <p>Conecta con especialistas en tiempo real según tu necesidad.</p>
    </div>
    <div class="feature-box">
      <img src="{{ url('imagenes/icono_notificaciones.png') }}" alt="Notificaciones">
      <h3>Recordatorios Automatizados</h3>
      <p>Recibe notificaciones para no perder ninguna cita ni consulta importante.</p>
    </div>
    <div class="feature-box">
      <img src="{{ url('imagenes/icono_historial.png') }}" alt="Historial">
      <h3>Acceso a tu Historial Médico</h3>
      <p>Consulta tus citas anteriores, diagnósticos y tratamientos registrados.</p>
    </div>
  </section>

  <section class="about">
    <h2>¿Qué es SmartMed?</h2>
    <p>SmartMed es un sistema web inteligente diseñado para optimizar la gestión de citas médicas. Nuestra tecnología permite dar prioridad a los casos clínicos según su urgencia, asegurando una atención rápida y eficaz sin complicaciones.</p>
  </section>

  <footer>
    <p>&copy; 2025 SmartMed. Todos los derechos reservados.</p>
  </footer>

</body>
</html>
