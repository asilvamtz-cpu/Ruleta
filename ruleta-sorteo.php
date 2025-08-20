<?php
include 'bd.php'; // Asegúrate que bd.php conecta y define $conn

$participantes = [];
$sql = "SELECT id, nombre FROM registros";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $participantes[] = [
            'id' => $row['id'],
            'nombre' => $row['nombre']
        ];
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ruleta</title>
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
            /* Quitar fondo, gradiente y background-image */
            height: 100vh;
            overflow: hidden;
            position: relative;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #f1f0ec;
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
    <style>
        /* Líneas animadas */
        .lines-container {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            top: 0;
            left: 0;
            z-index: 1;
        }
        .line {
            position: absolute;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            animation: lineMove linear infinite;
        }
        .line.horizontal {
            width: 100%;
            height: 2px;
            animation-name: lineHorizontal;
        }
        .line.vertical {
            width: 2px;
            height: 100%;
            animation-name: lineVertical;
        }
        @keyframes lineHorizontal {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100vw); }
        }
        @keyframes lineVertical {
            0% { transform: translateY(-100%); }
            100% { transform: translateY(100vh); }
        }
        /* Ruleta y controles */
        #ruleta-canvas {
            background: #fff;
            border-radius: 50%;
            box-shadow: 0 4px 30px rgba(0,0,0,0.2);
            margin-bottom: 30px;
            z-index: 100;
            width: 800px;
            height: 800px;
            max-width: 100vw;
            max-height: 80vh;
        }
        #spin-btn {
            background: linear-gradient(90deg, #d46e37ff 0%, #ef502e 100%);
            color: #ffffffff;
            border: none;
            padding: 14px 32px;
            font-size: 18px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: bold;
            box-shadow: 0 2px 8px rgba(212,175,55,0.18);
            letter-spacing: 2px;
            z-index: 100;
        }
        #spin-btn:hover {
            background: linear-gradient(90deg, #000000ff 0%, #000000ff 100%);
        }
        #winner {
            font-size: 2em;
            color:black;
            font-weight: bold;
            margin-top: 20px;
            text-align: center;
            z-index: 100;
        }
    </style>
</head>
<body>
    <!-- Logo en la esquina superior izquierda -->
    <img src="./img/logo.png" alt="Logo Kyndryl" style="position: absolute; top: 20px; left: 20px; width: 120px; height: auto; z-index: 200;">
    <div class="lines-container" id="lines"></div>
    <canvas id="ruleta-canvas" width="600" height="600"></canvas>
    <button id="spin-btn">¡Girar!</button>
    <div id="winner"></div>
    <script>
        // Participantes desde PHP (id y nombre)
        const participantes = <?php echo json_encode($participantes); ?>;
        const colores = ['#ff462d', '#032212'];
        const canvas = document.getElementById('ruleta-canvas');
        const ctx = canvas.getContext('2d');
        let anguloActual = 0;
        let girando = false;

        function dibujarRuleta() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            const total = participantes.length;
            const radio = canvas.width / 2;
            for (let i = 0; i < total; i++) {
                const angInicio = (2 * Math.PI / total) * i;
                const angFin = angInicio + (2 * Math.PI / total);
                ctx.beginPath();
                ctx.moveTo(radio, radio);
                ctx.arc(radio, radio, radio, angInicio, angFin);
                ctx.closePath();
                ctx.fillStyle = colores[i % 2];
                ctx.fill();
                ctx.save();
                ctx.translate(radio, radio);
                ctx.rotate(angInicio + (angFin - angInicio) / 2);
                ctx.textAlign = "right";
                ctx.fillStyle = "#fff";
                ctx.font = "bold 18px Arial";
                // Solo muestra el ID en la ruleta
                ctx.fillText(`ID ${participantes[i].id}`, radio - 20, 0);
                ctx.restore();
            }
        }

        dibujarRuleta();

        function girarRuleta() {
            if (girando || participantes.length === 0) return;
            girando = true;
            document.getElementById('winner').textContent = '';
            const total = participantes.length;
            const ganadorIdx = Math.floor(Math.random() * total);
            const gradosPorSector = 360 / total;
            const vueltas = 5;
            const anguloFinal = anguloActual + vueltas * 860 + (960 - gradosPorSector * ganadorIdx - gradosPorSector/2);
            let inicio = anguloActual;
            let fin = anguloFinal;
            let duracion = 4000;
            let start = null;

            function animar(ts) {
                if (!start) start = ts;
                let progreso = Math.min((ts - start) / duracion, 1);
                let angulo = inicio + (fin - inicio) * progreso;
                anguloActual = angulo % 360;
                canvas.style.transform = `rotate(${anguloActual}deg)`;
                if (progreso < 1) {
                    requestAnimationFrame(animar);
                } else {
                    girando = false;
                    // Muestra solo el ID del ganador
                    document.getElementById('winner').textContent =
                        `¡El ganador es: ID ${participantes[ganadorIdx].id} - ${participantes[ganadorIdx].nombre}!`;
                }
            }
            requestAnimationFrame(animar);
        }

        document.getElementById('spin-btn').onclick = girarRuleta;

        // Solo líneas animadas
        function createLines() {
            const container = document.getElementById('lines');
            // Línea horizontal
            const hLine = document.createElement('div');
            hLine.className = 'line horizontal';
            hLine.style.top = Math.random() * 100 + '%';
            hLine.style.animationDuration = (Math.random() * 3 + 2) + 's';
            container.appendChild(hLine);

            // Línea vertical
            const vLine = document.createElement('div');
            vLine.className = 'line vertical';
            vLine.style.left = Math.random() * 100 + '%';
            vLine.style.animationDuration = (Math.random() * 3 + 2) + 's';
            container.appendChild(vLine);

            setTimeout(() => {
                hLine.remove();
                vLine.remove();
            }, 5000);
        }

        setInterval(createLines, 3000);
        window.addEventListener('load', createLines);
    </script>
</body>
</html>



