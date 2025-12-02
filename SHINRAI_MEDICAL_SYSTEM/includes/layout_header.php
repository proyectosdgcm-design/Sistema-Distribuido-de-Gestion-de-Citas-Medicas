<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id'])) {
    header("Location: ../login.php");
    exit();
}

require_once 'db_connection.php';

// --- Lógica de Usuario ---
$user_id = $_SESSION['id'];
$rol_id = $_SESSION['rol_id'];
$nombre_usuario = "Usuario";
$linea2 = "";
$linea3 = "";

// Consulta de datos según rol
if ($rol_id == 1) { // ADMIN

    $sql = "SELECT p.nombres, p.apellidos, p.cargo, u.email 
            FROM perfil_admin p 
            JOIN usuarios u ON p.usuario_id = u.id 
            WHERE p.usuario_id = ?";
            
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $res = $stmt->get_result();
    
    if ($row = $res->fetch_assoc()) {
        $nombre_usuario = "Admin. " . $row['nombres'] . " " . $row['apellidos'];
        $linea2 = $row['email']; 
        $linea3 = $row['cargo'];
    }
} elseif ($rol_id == 2) { // MÉDICO
    $sql = "SELECT p.nombres, p.apellidos, p.especialidad, s.nombre as nombre_sede 
            FROM perfil_medico p 
            JOIN sedes s ON p.sede_id = s.id 
            WHERE p.usuario_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $nombres=$row['nombres'];
        $apellidos=$row['apellidos'];
        $nombre_usuario = "Dr. " . $row['nombres'] . " " . $row['apellidos'];
        $especialidad=$row['especialidad'];
        $linea2 = "Especialidad: " . $especialidad;
        $sede=$row['nombre_sede'];
        $linea3 = str_replace("Sede Shinrai - ", "Sede: ", $sede);
    }
} elseif ($rol_id == 3) { // PACIENTE
    $stmt = $conn->prepare("SELECT nombres, apellidos, dni, numero_historia FROM perfil_paciente WHERE usuario_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $nombre_usuario = $row['nombres'] . " " . $row['apellidos'];
        $linea2 = "DNI: " . $row['dni'];
        $linea3 = "N° Historia: " . $row['numero_historia'];
    }
}

$base_url = "/SHINRAI_MEDICAL_SYSTEM"; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Shinrai</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; }
        
        .bg-shinrai { background-color: #1f6e69; }
        .text-shinrai { color: #1f6e69; }
        
        /* Línea verde clara (cyan/mint) en lugar de oscura */
        .header-bottom-line {
            border-bottom: 2px solid #46BDAF; 
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .vertical-separator {
            width: 1px;
            height: 45px;
            background-color: #cbd5e1;
            margin: 0 25px;
        }

        #notification-dropdown {
            transition: all 0.2s ease-in-out;
            transform-origin: top right;
        }
        #notification-dropdown.hidden {
            opacity: 0;
            transform: scale(0.95);
            pointer-events: none;
            display: none; 
        }
        #notification-dropdown:not(.hidden) {
            opacity: 1;
            transform: scale(1);
            display: block;
        }
        
        /* Scrollbar personalizado para las notificaciones */
        .notification-scroll::-webkit-scrollbar {
            width: 6px;
        }
        .notification-scroll::-webkit-scrollbar-track {
            background: #f1f1f1; 
            border-radius: 4px;
        }
        .notification-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e1; 
            border-radius: 4px;
        }
        .notification-scroll::-webkit-scrollbar-thumb:hover {
            background: #94a3b8; 
        }
    </style>
</head>
<body class="bg-[#EDF2EE]">

    <!-- HEADER -->
    <header class="fixed top-0 left-0 w-full h-24 bg-white header-bottom-line flex justify-between items-center px-8 z-50">
        
        <!-- IZQUIERDA -->
        <div class="flex items-center">
            
            <!-- Logo Solicitado -->
            <div class="flex items-center">
                <img src="<?php echo $base_url; ?>/assets/img/logo1.png" alt="Logo" class="h-12 w-auto object-contain">
            </div>

            <div class="vertical-separator"></div>

            <div class="flex flex-col justify-center">
                <span class="text-gray-400 text-xs font-bold tracking-widest uppercase mb-1">Sistema de Gestión Médica</span>
                <h1 class="text-2xl font-bold text-shinrai leading-none">Hospital Shinrai</h1>
            </div>
        </div>

        <!-- DERECHA: Notificaciones + Usuario -->
        <div class="flex items-center gap-5 relative">
            
            <!-- --- CAMPANA DE NOTIFICACIONES --- -->
            <!-- Botón de campana -->
            <div class="relative">
                <button onclick="toggleNotifications()" class="p-2 text-gray-400 hover:text-[#1f6e69] transition-colors focus:outline-none">
                    <i class="fa-regular fa-bell text-2xl"></i>
                    <!-- Badge de contador -->
                    <span class="absolute top-1 right-1 h-5 w-5 bg-red-500 rounded-full text-[10px] font-bold text-white flex items-center justify-center border-2 border-white">2</span>
                </button>

                <!-- DROPDOWN DE NOTIFICACIONES -->
                <div id="notification-dropdown" class="hidden absolute top-14 right-[-80px] md:right-0 w-80 md:w-96 bg-white rounded-xl shadow-2xl border border-gray-100 z-[60] overflow-hidden">
                    
                    <!-- Contenido de las Alertas -->
                    <div class="p-4 space-y-3 bg-[#F8FAFC] notification-scroll max-h-[400px] overflow-y-auto">
                        
                        <!-- Alerta 1: Stock Crítico -->
                        <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm hover:shadow-md transition-shadow">
                            <h4 class="text-sm font-bold text-[#1f2937] mb-1">Recordatorio de Cita</h4>
                            <p class="text-xs text-gray-500 mb-3">Tienes una consulta de Cardiología mañana a las 10:00 AM en la Sede Arequipa.</p>
                            <div class="flex gap-2">
                                <button class="px-4 py-1.5 bg-[#1f6e69] text-white text-xs font-medium rounded-lg hover:bg-[#165252] transition-colors">
                                    Ver alerta
                                </button>
                                <button class="px-4 py-1.5 bg-gray-100 text-gray-600 text-xs font-medium rounded-lg hover:bg-gray-200 transition-colors">
                                    Resolver
                                </button>
                            </div>
                        </div>

                        <!-- Alerta 2: Documento por vencer -->
                        <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm hover:shadow-md transition-shadow">
                            <h4 class="text-sm font-bold text-[#1f2937] mb-1">Historial Actualizado</h4>
                            <p class="text-xs text-gray-500 mb-3">Se ha añadido un nuevo diagnóstico a tu historial clínico desde la Sede Tacna.</p>
                            <div class="flex gap-2">
                                <button class="px-4 py-1.5 bg-[#1f6e69] text-white text-xs font-medium rounded-lg hover:bg-[#165252] transition-colors">
                                    Ver alerta
                                </button>
                                <button class="px-4 py-1.5 bg-gray-100 text-gray-600 text-xs font-medium rounded-lg hover:bg-gray-200 transition-colors">
                                    Resolver
                                </button>
                            </div>
                        </div>

                    </div>

                    <!-- Footer: Ver todas -->
                    <div class="p-3 bg-white border-t border-gray-100">
                        <button class="w-full py-2.5 bg-gray-100 text-gray-600 text-xs font-bold rounded-lg hover:bg-gray-200 transition-colors">
                            Ver todas las alertas
                        </button>
                    </div>
                </div>
            </div>
            <!-- --- FIN DE NOTIFICACIONES --- -->


            <!-- INFO USUARIO  -->
            <div class="text-right leading-snug hidden md:block">
                <h3 class="font-bold text-gray-800 text-sm"><?php echo $nombre_usuario; ?></h3>
                <span class="text-xs text-gray-500 block"><?php echo $linea2; ?></span>
                
                <?php 
                    $color_extra = ($rol_id == 2) ? 'text-teal-600' : 'text-gray-400'; 
                    if($rol_id == 3) $color_extra = 'text-blue-500';
                ?>
                <span class="text-[11px] <?php echo $color_extra; ?> font-bold">
                    <?php echo $linea3; ?>
                </span>
            </div>

            <!-- Icono con borde verde claro -->
             <div class="h-14 w-14 rounded-2xl border-2 border-[#46BDAF] text-[#46BDAF] flex items-center justify-center bg-transparent transition-colors shadow-sm">
                <i class="fa-regular fa-user text-2xl"></i>
            </div>
        </div>
    </header>



    <!-- Script para abrir/cerrar notificaciones -->
    <script>
        function toggleNotifications() {
            const dropdown = document.getElementById('notification-dropdown');
            dropdown.classList.toggle('hidden');
        }

        // Cerrar al hacer clic fuera
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('notification-dropdown');
            const button = event.target.closest('button');
            
            // Si el clic NO fue en el botón de notificaciones ni dentro del dropdown
            if (!button && !event.target.closest('#notification-dropdown')) {
                if (!dropdown.classList.contains('hidden')) {
                    dropdown.classList.add('hidden');
                }
            } else if (button && !button.onclick) { 
              
            }
        });
    </script>