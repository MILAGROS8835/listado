<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $apellidos        = isset($_POST['apellidos']) ? trim($_POST['apellidos']) : '';
    $nombres          = isset($_POST['nombres']) ? trim($_POST['nombres']) : '';
    $fecha_nacimiento = isset($_POST['fecha_nacimiento']) ? $_POST['fecha_nacimiento'] : '';
    $carrera          = isset($_POST['carrera']) ? $_POST['carrera'] : '';
    $ciclo            = isset($_POST['ciclo']) ? $_POST['ciclo'] : '';
    $direccion        = isset($_POST['direccion']) ? trim($_POST['direccion']) : '';
    $telefono         = isset($_POST['telefono']) ? trim($_POST['telefono']) : '';
    $sexo             = isset($_POST['sexo']) ? $_POST['sexo'] : '';
    $email            = isset($_POST['email']) ? trim($_POST['email']) : '';
    $dni              = isset($_POST['dni']) ? trim($_POST['dni']) : '';

    if (empty($apellidos) || empty($nombres) || empty($dni) || empty($email)) {
        echo "<script>
                alert('Por favor complete todos los campos obligatorios');
                window.location = 'registro.php';
              </script>";
        exit;
    }

    $query = "INSERT INTO alumno (dni, apellidos, nombres, fecha_nacimiento, direccion, telefono, sexo, email, carrera, ciclo, estado) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)";
    
    $stmt = mysqli_prepare($conexion, $query);
    mysqli_stmt_bind_param($stmt, 'ssssssssss', $dni, $apellidos, $nombres, $fecha_nacimiento, $direccion, $telefono, $sexo, $email, $carrera, $ciclo);
    
    if (mysqli_stmt_execute($stmt)) {
        echo "<script>
                alert('¡Estudiante registrado con éxito!');
                window.location = 'lista.php';
              </script>";
    } else {
        echo "<script>
                alert('Error al registrar. Intente nuevamente.');
                window.location = 'registro.php';
              </script>";
    }
    mysqli_stmt_close($stmt);
} else {
    header('Location: registro.php');
}
?>