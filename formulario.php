<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Registro  Kyndryl</title>
   

    <style>
        @font-face {
            font-family: 'Everett-Medium';
            src: url('./fuente/Everett-Medium.otf') format('truetype');
            font-weight: normal;
            font-style: normal;
        }
        @font-face {
            font-family: 'Everett-Light';
            src: url('./fuente/Everett-Light.otf') format('woff2');
            font-weight: normal;
            font-style: normal;
        }
        @font-face {
            font-family: 'Everett-Jana';
            src: url('./fuente/Everett-Jana.otf') format('woff');
            font-weight: normal;
            font-style: normal;
        }
        @font-face {
            font-family: 'MiFuente4';
            src: url('./fuente/Everett-Regular.otf') format('opentype');
            font-weight: normal;
            font-style: normal;
        }

        body {
            font-family: 'MiFuente1', Arial, sans-serif;
            background: #f2f1ee;
            margin: 0;
            padding: 0;
        }
        h1 {
            font-family: 'MiFuente1';
            color:#ff462d;
        }
        h2 {
            font-family: 'MiFuente1', Arial, sans-serif;
            text-align: center;
            padding: 18px 0;
            font-size: 1.5rem;
        }
        p {
            font-family: 'MiFuente4', Arial, sans-serif;
        }
        .container {
            max-width: 500px;
            width: 100%;
            margin: 40px auto;
            background: #f2f1ee;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            box-sizing: border-box;
        }
        .logo-formulario {
            display: block;
            margin: 0 auto 20px auto;
            max-width: 180px;
            width: 60%;
            height: auto;
        }
        label {
            display: block;
            margin-top: 18px;
            font-weight: bold;
        }
        input[type="text"], input[type="email"] {
            width: 100%;
            padding: 8px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .opciones {
            margin-top: 10px;
        }
        .opciones label {
            font-weight: normal;
            margin-right: 20px;
        }
        .seccion {
            margin-top: 30px;
        }
        button {
            margin-top: 30px;
            width: 100%;
            padding: 12px;
            background: #ff462d;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background: #ea402aff;
        }
        @media (max-width: 600px) {
            .container {
                max-width: 100%;
                padding: 10px;
                border-radius: 0;
            }
            .logo-formulario {
                max-width: 120px;
                width: 80%;
            }
            button {
                font-size: 14px;
                padding: 10px;
            }
            h2 {
                font-size: 2rem;
                padding: 12px 0;
                font-weight: bold;
            }
            .text-f {
                font-family: 'Everett-Light', Arial, sans-serif;
                color: #3d3c3c;
            }
            p{
                font-family: 'Everett-Regular', Arial, sans-serif;
                color: #3d3c3c;
            }
        }
    </style>
</head>
<body>
   
    <div class="container">
        <img src="./img/logo.png" alt="Logo Kyndryl" class="logo-formulario">
        <!-- Modal de éxito -->
        <div id="modalExito" style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(0,0,0,0.4); z-index:9999;">
            <div style="background:#fff; padding:30px 40px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.2); max-width:350px; margin:120px auto; text-align:center;">
                <h3 style="color:#ff462d;">¡Registro exitoso!</h3>
                <p style="color:#333;">Tu registro ha sido enviado correctamente.</p>
                <button onclick="document.getElementById('modalExito').style.display='none'" style="padding:10px 24px; background:#ff462d; color:#fff; border:none; border-radius:5px; font-size:16px; cursor:pointer;">Cerrar</button>
            </div>
        </div>
        <form id="registroForm" action="registrar.php" method="POST">
            <div class="seccion">
                <label class="text-f" for="nombre">Nombre y Apellido:</label>
                <input type="text" id="nombre" name="nombre" required>

                <label class="text-f" for="correo">Correo Electrónico:</label>
                <input type="email" id="correo" name="correo" required>

                <label class="text-f" for="telefono">Teléfono (opcional):</label>
                <input type="text" id="telefono" name="telefono">

                <label  class="text-f" for="area">Área de Trabajo:</label>
                <input type="text" id="area" name="area" required>

                <label class="text-f"for="puesto">Puesto:</label>
                <input type="text" id="puesto" name="puesto" required>
            </div>

            <div class="seccion">
                <h3>Conociendo a Kyndryl</h3>
                <label>1. ¿Kyndryl es una empresa de...?</label>
                <div class="opciones">
                    <label><input type="radio" name="tipo_empresa" value="Servicios" required> Servicios</label>
                    <label><input type="radio" name="tipo_empresa" value="Productos"> Productos</label>
                </div>

                <label>2. ¿Cuál opción describe mejor el portafolio de servicios de Kyndryl?</label>
                <div class="opciones">
                    <label><input type="radio" name="portafolio" value="Data & AI, Infraestructura de TI, Industria 4.0, Seguridad TI, Store as a Service, Observabilidad E2E, Help Desk, IT Field Services" required> Data & AI, Infraestructura de TI, Industria 4.0, Seguridad TI, Store as a Service, Observabilidad E2E, Help Desk, IT Field Services</label>
                    <label><input type="radio" name="portafolio" value="Venta de flotillas de autos"> Venta de flotillas de autos</label>
                    <label><input type="radio" name="portafolio" value="Servicios financieros"> Servicios financieros</label>
                </div>

                <label>3. Kyndryl tiene el nivel de partnership global y local más alto con las principales marcas de productos de SW y HW, capacidad de integración y certificaciones de servicios locales:</label>
                <div class="opciones">
                    <label><input type="radio" name="partnership" value="Cierto" required> Cierto</label>
                    <label><input type="radio" name="partnership" value="Falso"> Falso</label>
                </div>
            </div>

            <div class="seccion">
                <h3>¿Quieres saber más?</h3>
                <label>¿Te gustaría agendar una llamada con nuestros expertos para explorar soluciones para tu área de negocio?</label>
                <div class="opciones">
                    <label><input type="radio" name="llamada" value="Sí" required> Sí</label>
                    <label><input type="radio" name="llamada" value="En otro momento"> En otro momento</label>
                </div>
            </div>

            <button type="submit">Enviar Registro</button>
        </form>
        
    </div>
    <script>
        document.getElementById('registroForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const form = e.target;
            const datos = new FormData(form);

            fetch(form.action, {
                method: 'POST',
                body: datos
            })
            .then(response => response.text())
            .then(respuesta => {
                if (respuesta.trim() === 'OK') {
                    document.getElementById('modalExito').style.display = 'block';
                    form.reset();
                } else {
                    alert('Error al registrar: ' + respuesta);
                }
            })
            .catch(error => {
                alert('Error de conexión: ' + error);
            });
        });
        document.getElementById('enviarRuleta').addEventListener('click', function() {
            window.location.href = 'ruleta-sorteo.php';
        });
    </script>
</body>
</html>
<!-- El archivo está correcto para el envío y manejo de errores.
Si el registro falla, revisa que registrar.php y la base de datos estén configurados correctamente. -->
