<?php
include 'conexion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Estudiante - Instituto</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="ancho-contenedor">
        <header class="navegacion-premium">
            <div class="brand-titulo">INSTITUTO</div>
            <ul class="menu-premium">
                <li><a href="registro.php" class="active">Inicio</a></li>
                <li><a href="lista.php">Listado</a></li>
            </ul>
        </header>
        <main class="panel-interfaz">
            <div class="encabezado-formulario">
                <h2>REGISTRO DE ESTUDIANTE</h2>
                <p>Complete todos los campos para realizar su registro</p>
            </div>
            
            <form action="guardar.php" method="POST">
                <div class="grid-formulario">
                    
                    <div class="campo-grupo">
                        <label>Apellidos *</label>
                        <input type="text" name="apellidos" placeholder="Ingrese sus apellidos" required>
                    </div>
                    
                    <div class="campo-grupo">
                        <label>Nombres *</label>
                        <input type="text" name="nombres" placeholder="Ingrese sus nombres" required>
                    </div>

                    <div class="campo-grupo">
                        <label>Fecha de Nacimiento *</label>
                        <input type="date" name="fecha_nacimiento" required>
                    </div>

                    <div class="campo-grupo">
                        <label>Carrera *</label>
                        <select name="carrera" required>
                            <option value="" disabled selected>Seleccione su carrera</option>
                            <option value="Desarrollo de Sistemas">Desarrollo de Sistemas</option>
                            <option value="Administración">Administración de Empresas</option>
                            <option value="Contabilidad">Contabilidad</option>
                        </select>
                    </div>

                    <div class="campo-grupo">
                        <label>Ciclo *</label>
                        <select name="ciclo" required>
                            <option value="" disabled selected>Seleccione el ciclo</option>
                            <option value="1">Ciclo I</option>
                            <option value="2">Ciclo II</option>
                            <option value="3">Ciclo III</option>
                            <option value="4">Ciclo IV</option>
                            <option value="5">Ciclo V</option>
                            <option value="6">Ciclo VI</option>
                        </select>
                    </div>

                    <div class="campo-grupo">
                        <label>Dirección *</label>
                        <input type="text" name="direccion" placeholder="Ingrese su dirección actual" required>
                    </div>

                    <div class="campo-grupo">
                        <label>Teléfono *</label>
                        <input type="text" name="telefono" placeholder="Ingrese su número de teléfono" required>
                    </div>

                    <div class="campo-grupo">
                        <label>Sexo *</label>
                        <select name="sexo" required>
                            <option value="" disabled selected>Seleccione su sexo</option>
                            <option value="M">Masculino</option>
                            <option value="F">Femenino</option>
                        </select>
                    </div>

                    <div class="campo-grupo columna-completa">
                        <label>Correo Electrónico *</label>
                        <input type="email" name="email" placeholder="Ingrese su correo electrónico" required>
                    </div>

                    <div class="campo-grupo columna-completa">
                        <label>DNI (Documento de Identidad) *</label>
                        <input type="text" name="dni" placeholder="Número de 8 dígitos" maxlength="8" required>
                    </div>
                    
                </div>

                <div class="contenedor-botones">
                    <button type="submit" class="btn-custom btn-primario">
                        <i class="fas fa-save"></i> Registrar Estudiante
                    </button>
                    <button type="reset" class="btn-custom btn-secundario">
                        <i class="fas fa-times"></i> Cancelar
                    </button>
                </div>
                
                <p class="aviso-campos">* Campos obligatorios</p>
            </form>
        </main>
        
        <footer class="pie-pagina">
            <p>&copy; 2024 Sistema de Registro de Estudiantes. Todos los derechos reservados.</p>
        </footer>
    </div>

</body>
</html>