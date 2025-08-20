<?php
// Conexión a la base de datos
$servername = "localhost:3306";
$username = "base-ruleta";
$password = "Lsdn8%806";
$dbname = "Ruleta-kyndryl";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$filtro = isset($_GET['filtro']) ? $conn->real_escape_string($_GET['filtro']) : '';
if ($filtro) {
    $sql = "SELECT * FROM registros WHERE nombre LIKE '%$filtro%' OR correo LIKE '%$filtro%' OR area_trabajo LIKE '%$filtro%' OR puesto LIKE '%$filtro%' ORDER BY fecha_registro DESC";
} else {
    $sql = "SELECT * FROM registros ORDER BY fecha_registro DESC";
}
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<style>
    .titulo{
        text-align: center;
        p{
                font-family: 'Everett-Regular', Arial, sans-serif;
                color: #3d3c3c;
            }
    }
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
            font-family: 'Everett-Regular', Arial, sans-serif;
            background: #f2f1ee;
            margin: 0;
            padding: 0;
        }
        h1 {
            font-family: 'Everett-Medium';
            color:#ff462d;
            font-size: 2rem;
        }
         title {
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
</style>
<head>
    <meta charset="UTF-8">
    <title >Panel de Registros - Expo Kyndryl</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; }
        .container {
            max-width: 100%;
            width: 100%;
            margin: 0;
            background: #f2f1ee;
            padding: 30px 10px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            box-sizing: border-box;
                        font-family: 'Everett-Regular', Arial, sans-serif;

        }
        .table-responsive { width: 100%; overflow-x: auto; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
            min-width: 800px;
            box-sizing: border-box;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
            word-break: break-word;
            max-width: 180px;
        }
        th { background: #aaaaaa; color: #fff; }
        tr:nth-child(even) { background: #f9f9f9; }
        .btn-regresar {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 5px;
            background: #aaaaaa;
            color: #fff;
            border: none;
            cursor: pointer;
            text-decoration: none;
            margin-left: 10px;
            font-size: 16px;
            transition: background 0.2s;
        }
        .btn-regresar:hover {
            background: #ea402aff;
        }
        @media (max-width: 900px) {
            .container { padding: 10px; }
            table { font-size: 14px; min-width: 600px; }
            th, td { max-width: 120px; padding: 8px; }
        }
        @media (max-width: 600px) {
            .container { padding: 2px; border-radius: 0; }
            table { font-size: 12px; min-width: 400px; }
            th, td { padding: 4px; max-width: 80px; }
            .table-responsive { overflow-x: auto; }
        }
        @media (max-width: 480px) {
            th, td { font-size: 10px; max-width: 60px; }
            table { min-width: 320px; }
        }
    </style>
</head>
<body>
    <!-- Logo en la esquina superior izquierda -->
    <img src="./img/logo.png" alt="Logo Kyndryl" class="logo-kyndryl">
    <style>
        .logo-kyndryl {
            position: absolute;
            top: 40px;
            left: 20px;
            width: 120px;
            height: auto;
            z-index: 200;
        }
        @media (max-width: 600px) {
            .logo-kyndryl {
                width: 70px;
                top: 10px;
                left: 10px;
            }
        }
        @media (max-width: 400px) {
            .logo-kyndryl {
                width: 50px;
                top: 5px;
                left: 5px;
            }
        }
    </style>
    <div class="container">
        <h1 class="titulo">Panel de Registros - Kyndryl</h1>
        <form method="get" style="text-align:center; margin-bottom:20px;">
            <input type="text" name="filtro" placeholder="Buscar por nombre, correo, área o puesto" value="<?php echo htmlspecialchars($filtro); ?>" style="width:60%; padding:8px; border-radius:5px; border:1px solid #ccc;">
            <button type="submit" style="padding:8px 16px; border-radius:5px; background:#ea402aff; color:#fff; border:none; cursor:pointer;">Buscar</button>
            <button class="btn-regresar" type="button" onclick="window.location.href='panel.php'" style="padding:8px 16px; border-radius:5px; background:#aaa; color:#fff; border:none; cursor:pointer; margin-left:10px;">Limpiar filtro</button>
            <a href="formulario.php" class="btn-regresar">Regresar al formulario</a>
        </form>
    <div class="table-responsive">
    <table>
            <tr>
                <th>ID</th>
                <th>Nombre y Apellido</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>Área de Trabajo</th>
                <th>Puesto</th>
                <th>N° 1</th>
                <th>N° 2</th>
                <th>N° 3</th>
                <th>¿Llamada?</th>
               
            </tr>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($row['correo']); ?></td>
                        <td><?php echo htmlspecialchars($row['telefono']); ?></td>
                        <td><?php echo htmlspecialchars($row['area_trabajo']); ?></td>
                        <td><?php echo htmlspecialchars($row['puesto']); ?></td>
                        <td><?php echo htmlspecialchars($row['tipo_empresa']); ?></td>
                        <td><?php echo htmlspecialchars($row['portafolio']); ?></td>
                        <td><?php echo htmlspecialchars($row['partnership']); ?></td>
                        <td><?php echo htmlspecialchars($row['llamada']); ?></td>
                      
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="11">No hay registros.</td></tr>
            <?php endif; ?>
    </table>
    </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
