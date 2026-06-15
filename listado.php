<?php
// Incluimos la conexión con la base de datos instituto
include 'conexion.php';

// Consulta para traer los datos guardados en la tabla alumno
$query = "SELECT alumno_id, dni, apellidos, nombres, carrera, ciclo, direccion, telefono, email FROM alumno WHERE estado = 1 ORDER BY alumno_id DESC";
$resultado = mysqli_query($conexion, $query);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Estudiantes - Instituto</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="ancho-contenedor-tabla">
        <header class="navegacion-premium">
            <div class="brand-titulo">INSTITUTO</div>
            <ul class="menu-premium">
                <li><a href="registro.php">Inicio</a></li>
                <li><a href="listado.php" class="active">Listado</a></li>
            </ul>
        </header>

        <main class="panel-interfaz">
            <div class="encabezado-formulario">
                <div class="icono-graduacion">
                    <i class="fas fa-users"></i>
                </div>
                <h2>TODOS LOS ESTUDIANTES</h2>
                <p>Lista general de alumnos inscritos en el sistema del instituto</p>
            </div>

            <div class="tabla-contenedor-fijo">
                <table class="tabla-reporte-premium">
                    <thead>
                        <tr>
                            <th style="width: 6%;">ID</th>
                            <th style="width: 11%;">DNI</th>
                            <th style="width: 22%;">Apellidos y Nombres</th>
                            <th style="width: 18%;">Carrera</th>
                            <th style="width: 9%;">Ciclo</th>
                            <th style="width: 14%;">Dirección</th>
                            <th style="width: 10%;">Teléfono</th>
                            <th style="width: 10%;">Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($resultado && mysqli_num_rows($resultado) > 0) {
                            while ($fila = mysqli_fetch_assoc($resultado)) {
                                echo "<tr>";
                                echo "<td class='col-id'>" . $fila['alumno_id'] . "</td>";
                                echo "<td class='col-dni'>" . $fila['dni'] . "</td>";
                                echo "<td class='texto-resaltado'>" . $fila['apellidos'] . ", " . $fila['nombres'] . "</td>";
                                echo "<td>" . $fila['carrera'] . "</td>";
                                echo "<td><span class='badge-ciclo'>Ciclo " . $fila['ciclo'] . "</span></td>";
                                echo "<td class='texto-ajustado'>" . $fila['direccion'] . "</td>";
                                echo "<td>" . $fila['telefono'] . "</td>";
                                echo "<td class='col-email'>" . $fila['email'] . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='8' class='tabla-vacia'><i class='fas fa-info-circle'></i> No hay alumnos registrados en el sistema.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

</body>
</html>