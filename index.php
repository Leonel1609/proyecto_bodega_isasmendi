<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Bodega Isasmendi</title>
    <!-- Bootstrap para diseño responsive -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome para iconos bonitos -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        /* Estilos personalizados para la página de login */
        
        /* Fondo general de la página */
        body {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.7)), 
                        url('img/fondo_login.jpg') center center/cover no-repeat fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Arial', sans-serif;
        }
        
        /* Contenedor principal del login */
        .contenedor-login {
            background: rgba(0, 0, 0, 0.5);
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            max-width: 700px;
            max-height: 450px;
            margin: 0 auto;
        }
        
        /* Lado izquierdo con imagen de vinos */
        .lado-imagen {
            background: linear-gradient(rgba(114, 47, 55, 0.7), rgba(74, 26, 32, 0.7)), 
                        url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 600"><rect fill="%23722f37" width="400" height="600"/><g fill="%23ffffff" opacity="0.1"><circle cx="100" cy="150" r="50"/><circle cx="300" cy="300" r="40"/><circle cx="150" cy="450" r="60"/></g></svg>');
            background-size: cover;
            background-position: center;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 40px;
        }
        
        /* Icono de copa de vino grande */
        .icono-vino {
            font-size: 4rem;
            margin-bottom: 20px;
            color: #f4d03f;
        }
        
        /* Título del lado izquierdo */
        .titulo-bienvenida {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 15px;
        }
        
        /* Subtítulo del lado izquierdo */
        .subtitulo-bienvenida {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        /* Lado derecho con el formulario */
        .lado-formulario {
            padding: 50px 40px;
        }
        
        /* Título del formulario */
        .titulo-login {
            color: #722f37;
            font-size: 2rem;
            font-weight: bold;
            text-align: center;
            margin-bottom: 30px;
        }
        
        /* Estilo de los campos de entrada */
        .campo-entrada {
            position: relative;
            margin-bottom: 25px;
        }
        
        /* Iconos dentro de los campos */
        .icono-campo {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #722f37;
            z-index: 10;
        }
        
        /* Inputs del formulario */
        .entrada-personalizada {
            padding-left: 50px;
            height: 50px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        /* Efecto al hacer foco en los inputs */
        .entrada-personalizada:focus {
            border-color: #722f37;
            box-shadow: 0 0 0 0.2rem rgba(114, 47, 55, 0.25);
        }
        
        /* Botón de iniciar sesión */
        .boton-login {
            background: linear-gradient(135deg, #722f37 0%, #4a1a20 100%);
            border: none;
            height: 50px;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        
        /* Efecto hover del botón */
        .boton-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(114, 47, 55, 0.4);
            background: linear-gradient(135deg, #4a1a20 0%, #722f37 100%);
        }
        
        /* Responsive para pantallas pequeñas */
        @media (max-width: 768px) {
            .lado-imagen {
                display: none;
            }
            
            .contenedor-login {
                margin: 20px;
            }
            
            .lado-formulario {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Contenedor principal -->
    <div class="container">
        <div class="contenedor-login row g-0">
            
            <!-- Lado izquierdo con imagen y bienvenida -->
            <div class="col-md-6 lado-imagen">
                <div>
                    <i class="fas fa-wine-glass-alt icono-vino"></i>
                    <h2 class="titulo-bienvenida">¡Bienvenido!</h2>
                    <p class="subtitulo-bienvenida">
                        Accede a nuestra exclusiva colección de vinos y disfruta de una experiencia única.
                    </p>
                </div>
            </div>
            
            <!-- Lado derecho con formulario de login -->
            <div class="col-md-6 lado-formulario">
                <h3 class="titulo-login">Iniciar Sesión</h3>
                
                <!-- Formulario de login -->
                <form id="formulario-login" action="procesar_login.php" method="POST">
                    
                    <!-- Campo de usuario o email -->
                    <div class="campo-entrada">
                        <i class="fas fa-user icono-campo"></i>
                        <input type="text" 
                               class="form-control entrada-personalizada" 
                               name="usuario" 
                               id="usuario"
                               placeholder="Usuario" 
                               required>
                    </div>
                    
                    <!-- Campo de contraseña -->
                    <div class="campo-entrada">
                        <i class="fas fa-lock icono-campo"></i>
                        <input type="password" 
                               class="form-control entrada-personalizada" 
                               name="contrasena" 
                               id="contrasena"
                               placeholder="Contraseña" 
                               required>
                    </div>
                    
                    <!-- Checkbox para recordar usuario -->
                    <div class="mb-3 form-check">
                        <input type="checkbox" 
                               class="form-check-input" 
                               name="recordar" 
                               id="recordar">
                        <label class="form-check-label" for="recordar">
                            Recordarme
                        </label>
                    </div>
                    
                    <!-- Botón de enviar -->
                    <button type="submit" class="btn boton-login text-white w-100 mb-3">
                        <i class="fas fa-sign-in-alt me-2"></i>
                        Iniciar Sesión
                    </button>
                    
                </form>
            </div>
            
        </div>
    </div>
    
    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>