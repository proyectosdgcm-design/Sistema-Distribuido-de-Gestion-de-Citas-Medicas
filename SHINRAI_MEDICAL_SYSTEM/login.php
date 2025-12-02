<?php
session_start();
require_once 'includes/db_connection.php';

$error = '';
$usuario = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST['usuario']);
    $password = trim($_POST['password']);

    if (empty($usuario) || empty($password)) {
        $error = "Por favor ingrese usuario y contraseña.";
    } else {
        // 1. PRIMERA CONSULTA: Validar credenciales básicas en tabla 'usuarios'
        $sql = "SELECT id, usuario, password, rol_id, estado FROM usuarios WHERE usuario = ?";
        
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("s", $usuario);
            
            if ($stmt->execute()) {
                $stmt->store_result();
                
                if ($stmt->num_rows == 1) {
                    $stmt->bind_result($id, $username, $db_password, $rol_id, $estado);
                    if ($stmt->fetch()) {
                        
                        // Verificar Password 
                        if ($password === $db_password) {
                            
                            if($estado == 1) {
                                // Login Básico Exitoso
                                $_SESSION['id'] = $id;
                                $_SESSION['usuario'] = $username;
                                $_SESSION['rol_id'] = $rol_id; 

                                
                                $nombre_real = "Usuario"; // Valor por defecto
                                
                                if ($rol_id == 1) { // Admin
                                    $q = $conn->query("SELECT nombres, apellidos FROM perfil_admin WHERE usuario_id = $id");
                                    if($row = $q->fetch_assoc()) $nombre_real = $row['nombres'] . " " . $row['apellidos'];
                                    $redirect = "admin/estado_sistema.php";
                                    
                                } elseif ($rol_id == 2) { // Médico
                                    $q = $conn->query("SELECT nombres, apellidos FROM perfil_medico WHERE usuario_id = $id");
                                    if($row = $q->fetch_assoc()) $nombre_real = "Dr. " . $row['nombres'] . " " . $row['apellidos'];
                                    $redirect = "medico/pacientes_hoy.php";
                                    
                                } elseif ($rol_id == 3) { // Paciente
                                    $q = $conn->query("SELECT nombres, apellidos FROM perfil_paciente WHERE usuario_id = $id");
                                    if($row = $q->fetch_assoc()) $nombre_real = $row['nombres'] . " " . $row['apellidos'];
                                    $redirect = "paciente/mis_citas.php";
                                }

                                $_SESSION['nombre_completo'] = $nombre_real;
                                
                                // Redirigir
                                header("location: " . $redirect);
                                exit;

                            } else {
                                $error = "Su cuenta está inactiva. Contacte al administrador.";
                            }
                        } else {
                            $error = "La contraseña es incorrecta.";
                        }
                    }
                } else {
                    $error = "No existe una cuenta con ese usuario.";
                }
            } else {
                $error = "Error de conexión. Intente más tarde.";
            }
            $stmt->close();
        }
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Shinrai Medical System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --primary-color: #1f6e69; 
            --bg-color: #eef5f5;
        }
        body {
            background-color: var(--bg-color);
            background-image: radial-gradient(#dbeceb 1px, transparent 1px);
            background-size: 20px 20px;
            font-family: 'Segoe UI', sans-serif;
        }
    </style>
</head>
<body class="flex items-center justify-center h-screen">

    <div class="bg-white p-8 rounded-xl shadow-xl w-full max-w-sm text-center">
        <!-- Logo -->
          <div class="mb-6 flex justify-center">
            <!-- Ajusta h-24 según el tamaño que desees (h-20, h-24, h-32, etc.) -->
            <img src="assets/img/logo2.png" alt="Logo Shinrai" class="h-32 w-auto object-contain">
        </div>

        <div class="mb-6">
            <h3 class="text-lg font-medium text-[#1f6e69]">Sistema de Gestión Médica</h3>
            <p class="text-sm text-gray-500">Bienvenido a Shinrai</p>
        </div>

        <!-- Mensaje de Error -->
        <?php if(!empty($error)): ?>
            <div class="bg-red-100 border border-red-200 text-red-700 px-4 py-3 rounded relative mb-4 text-sm" role="alert">
                <span class="block sm:inline"><?php echo $error; ?></span>
            </div>
        <?php endif; ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="space-y-4 text-left">
            
            <!-- Usuario -->
            <div>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#1f6e69]">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2M12 7a4 4 0 100-8 4 4 0 000 8z"/>
                        </svg>
                    </div>
                    <input type="text" name="usuario" class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#46BDAF] focus:border-transparent bg-gray-50 text-gray-700 placeholder-gray-400 text-sm" placeholder="Usuario" required value="<?php echo htmlspecialchars($usuario); ?>">
                </div>
            </div>

            <!-- Contraseña -->
            <div>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#1f6e69]">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <input type="password" name="password" id="password" class="w-full pl-10 pr-10 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#46BDAF] focus:border-transparent bg-gray-50 text-gray-700 placeholder-gray-400 text-sm" placeholder="Contraseña" required>
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center cursor-pointer text-[#1f6e69]" onclick="togglePassword()">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full bg-[#1f6e69] hover:bg-[#16524d] text-white font-semibold py-2 px-4 rounded-lg transition duration-300 shadow-md">
                Iniciar Sesión
            </button>
        </form>

        <div class="mt-6">
            <a href="#" class="text-sm text-[#1f6e69] hover:underline">¿Olvidó su contraseña?</a>
        </div>


        <div class="mt-4 pt-4 border-t border-gray-100">
            <a href="index.php" class="inline-flex items-center text-xs text-gray-500 hover:text-[#1f6e69] transition-colors gap-2">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Volver al Portal
            </a>
        </div>
        
    </div>

    

    <script>
        function togglePassword() {
            var passwordInput = document.getElementById("password");
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
            } else {
                passwordInput.type = "password";
            }
        }
    </script>
</body>
</html>