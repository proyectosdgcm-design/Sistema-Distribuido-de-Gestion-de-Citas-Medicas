<?php
// includes/sidebar.php
$current_page = basename($_SERVER['PHP_SELF']);
$rol_id_menu = $_SESSION['rol_id'] ?? 0;
$base = "/SHINRAI_MEDICAL_SYSTEM"; 
?>

<!-- SIDEBAR -->
<aside class="fixed left-0 top-24 w-64 h-[calc(100vh-6rem)] bg-[#1f6e69] text-white flex flex-col z-40 shadow-none font-sans">
    
    <!-- MENÚ -->
    <nav class="flex-1 py-6 overflow-y-auto custom-scrollbar flex flex-col gap-1">

        <?php 
        $menu_items = [];
        // ... (Definición de menús según rol igual que antes) ...
        if ($rol_id_menu == 1) { 
            $menu_items = [
                ['link' => 'estado_sistema.php', 'icon' => 'fa-chart-line', 'label' => 'Estado Sistema'],
                ['link' => 'usuarios.php', 'icon' => 'fa-users', 'label' => 'Usuarios'],
                ['link' => 'hospital.php', 'icon' => 'fa-hospital', 'label' => 'Hospital'],
                ['link' => 'reportes.php', 'icon' => 'fa-file-lines', 'label' => 'Reportes'],
            ];
        } elseif ($rol_id_menu == 2) { 
            $menu_items = [
                ['link' => 'pacientes_hoy.php', 'icon' => 'fa-user-group', 'label' => 'Pacientes de Hoy'],
                ['link' => 'agenda.php', 'icon' => 'fa-calendar-check', 'label' => 'Mi Agenda'],
                ['link' => 'reportes.php', 'icon' => 'fa-file-lines', 'label' => 'Reportes'],
            ];
        } elseif ($rol_id_menu == 3) { 
            $menu_items = [
                ['link' => 'mis_citas.php', 'icon' => 'fa-house-medical', 'label' => 'Mis Citas'],
                ['link' => 'agendar_cita.php', 'icon' => 'fa-calendar-plus', 'label' => 'Agendar Cita'],
                ['link' => 'historial.php', 'icon' => 'fa-file-medical', 'label' => 'Historial Médico'],
            ];
        }

        foreach ($menu_items as $item) {
            $isActive = ($current_page == $item['link']);
            
            // Estilos consistentes
            $containerClass = $isActive 
                ? 'bg-white/10 border-l-4 border-white text-white' 
                : 'hover:bg-white/5 border-l-4 border-transparent text-teal-50 opacity-90 hover:opacity-100';
            
            $iconBg = 'bg-white/20 text-white'; 

            echo "
            <a href='{$base}/" . ($rol_id_menu == 1 ? 'admin' : ($rol_id_menu == 2 ? 'medico' : 'paciente')) . "/{$item['link']}' 
               class='flex items-center px-6 py-4 w-full transition-colors duration-200 {$containerClass}'>
                
                <div class='w-10 h-10 rounded-md flex items-center justify-center mr-4 {$iconBg} shadow-sm'>
                    <i class='fa-solid {$item['icon']} text-lg'></i>
                </div>

                <span class='font-medium text-[15px] tracking-wide'>{$item['label']}</span>
            </a>";
        }
        ?>

    </nav>

    <!-- SECCIÓN CERRAR SESIÓN CORREGIDA -->
    <!-- Ahora usa el mismo fondo que el sidebar, solo con borde superior -->
    <div class="w-full bg-[#1f6e69]">
        <div class="border-t border-white/20">
            <!-- CORRECCIÓN: Estilos idénticos a los ítems del menú -->
            <a href="<?php echo $base; ?>/logout.php" 
               class="flex items-center px-6 py-5 w-full text-teal-50 hover:text-white hover:bg-white/5 border-l-4 border-transparent transition-colors opacity-90 hover:opacity-100">
                
                <!-- CORRECCIÓN: Icono con el mismo 'fondito' blanco/20 que los demás -->
                <div class="w-10 h-10 rounded-md bg-white/20 text-white flex items-center justify-center mr-4 shadow-sm">
                    <i class="fa-solid fa-arrow-right-from-bracket text-lg"></i>
                </div>
                
                <span class="font-medium text-[15px] tracking-wide">Cerrar Sesión</span>
            </a>
        </div>
    </div>
</aside>