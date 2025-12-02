<?php
// medico/reportes.php
include '../includes/layout_header.php';
include '../includes/sidebar.php';
require_once '../includes/db_connection.php';

$medico_id = $_SESSION['id'];

// --- 1. KPIS DINÁMICOS ---
// Pacientes Únicos
$sql_pacientes = "SELECT COUNT(DISTINCT paciente_id) as total FROM citas WHERE medico_id = ? AND estado = 'Atendido'";
$stmt = $conn->prepare($sql_pacientes);
$stmt->bind_param("i", $medico_id);
$stmt->execute();
$kpi_pacientes = $stmt->get_result()->fetch_assoc()['total'];

// Total Consultas
$sql_consultas = "SELECT COUNT(*) as total FROM citas WHERE medico_id = ? AND estado = 'Atendido'";
$stmt = $conn->prepare($sql_consultas);
$stmt->bind_param("i", $medico_id);
$stmt->execute();
$kpi_consultas = $stmt->get_result()->fetch_assoc()['total'];

// Recetas
$sql_recetas = "SELECT COUNT(r.id) as total FROM recetas r JOIN citas c ON r.cita_id = c.id WHERE c.medico_id = ?";
$stmt = $conn->prepare($sql_recetas);
$stmt->bind_param("i", $medico_id);
$stmt->execute();
$kpi_recetas = $stmt->get_result()->fetch_assoc()['total'];

// Promedio
$sql_dias = "SELECT COUNT(DISTINCT fecha) as dias FROM citas WHERE medico_id = ?";
$stmt = $conn->prepare($sql_dias);
$stmt->bind_param("i", $medico_id);
$stmt->execute();
$dias = $stmt->get_result()->fetch_assoc()['dias'];
$kpi_promedio = ($dias > 0) ? round($kpi_consultas / $dias, 1) : 0;


// --- 2. DATOS GRÁFICOS DINÁMICOS ---

// G1: Consultas por Mes
$meses_labels = [];
$meses_data = [];
$nombres_meses = [1=>'Ene', 2=>'Feb', 3=>'Mar', 4=>'Abr', 5=>'May', 6=>'Jun', 7=>'Jul', 8=>'Ago', 9=>'Sep', 10=>'Oct', 11=>'Nov', 12=>'Dic'];

$sql_g1 = "SELECT MONTH(fecha) as num_mes, COUNT(*) as total FROM citas WHERE medico_id = ? GROUP BY MONTH(fecha) ORDER BY MONTH(fecha)";
$stmt = $conn->prepare($sql_g1);
$stmt->bind_param("i", $medico_id);
$stmt->execute();
$res_g1 = $stmt->get_result();
while($row = $res_g1->fetch_assoc()) {
    $meses_labels[] = $nombres_meses[$row['num_mes']];
    $meses_data[] = $row['total'];
}

// G2: Tipos de Consulta (Pie con Porcentajes)
$tipos_labels = [];
$tipos_data = [];

// Primero obtenemos el total para calcular %
$sql_total_tipos = "SELECT COUNT(*) as total FROM citas WHERE medico_id = ?";
$stmt = $conn->prepare($sql_total_tipos);
$stmt->bind_param("i", $medico_id);
$stmt->execute();
$total_citas_medico = $stmt->get_result()->fetch_assoc()['total'];

$sql_g2 = "SELECT tipo_consulta, COUNT(*) as total FROM citas WHERE medico_id = ? GROUP BY tipo_consulta";
$stmt = $conn->prepare($sql_g2);
$stmt->bind_param("i", $medico_id);
$stmt->execute();
$res_g2 = $stmt->get_result();

while($row = $res_g2->fetch_assoc()) {
    $nombre = $row['tipo_consulta'];
    $count = $row['total'];
    $percent = ($total_citas_medico > 0) ? round(($count / $total_citas_medico) * 100) : 0;
    
    $tipos_labels[] = "$nombre: $count ($percent%)";
    $tipos_data[] = $count;
}
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<main class="ml-64 p-8 w-[calc(100%-16rem)] min-h-screen bg-[#EDF2EE] mt-24">
    
     <!-- Título -->
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-[#1f6e69]">Mis Reportes</h2>
        <p class="text-gray-500 text-sm">Análisis y estadísticas de su actividad médica</p>
    </div>

    <!-- TARJETAS KPI (DISEÑO REPLICADO DEL ADMIN) -->
    <!-- Degradado vertical + Grid de 4 columnas + Bordes divisores -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8 bg-gradient-to-b from-[#1f6e69] to-[#2dd4bf] p-6 rounded-xl shadow-lg text-white">
        
        <!-- KPI 1: Pacientes -->
        <div class="flex items-center gap-4 border-r border-white/20 pr-4 last:border-0">
            <div class="p-3 bg-white/20 rounded-lg">
                <i class="fa-solid fa-hospital-user text-2xl"></i>
            </div>
            <div>
                <p class="text-xs text-teal-100 font-medium uppercase tracking-wide">Pacientes Atendidos</p>
                <h3 class="text-3xl font-bold"><?php echo number_format($kpi_pacientes); ?></h3>
            </div>
        </div>

        <!-- KPI 2: Consultas -->
        <div class="flex items-center gap-4 border-r border-white/20 px-4 last:border-0">
            <div class="p-3 bg-white/20 rounded-lg">
                <i class="fa-solid fa-clipboard-check text-2xl"></i>
            </div>
            <div>
                <p class="text-xs text-teal-100 font-medium uppercase tracking-wide">Consultas Realizadas</p>
                <h3 class="text-3xl font-bold"><?php echo number_format($kpi_consultas); ?></h3>
            </div>
        </div>

        <!-- KPI 3: Recetas -->
        <div class="flex items-center gap-4 border-r border-white/20 px-4 last:border-0">
            <div class="p-3 bg-white/20 rounded-lg">
                <i class="fa-solid fa-prescription-bottle-medical text-2xl"></i>
            </div>
            <div>
                <p class="text-xs text-teal-100 font-medium uppercase tracking-wide">Recetas Emitidas</p>
                <h3 class="text-3xl font-bold"><?php echo number_format($kpi_recetas); ?></h3>
            </div>
        </div>

        <!-- KPI 4: Promedio -->
        <div class="flex items-center gap-4 pl-4">
            <div class="p-3 bg-white/20 rounded-lg">
                <i class="fa-solid fa-wave-square text-2xl"></i>
            </div>
            <div>
                <p class="text-xs text-teal-100 font-medium uppercase tracking-wide">Promedio Diario</p>
                <h3 class="text-3xl font-bold"><?php echo $kpi_promedio; ?></h3>
            </div>
        </div>

    </div>

    <!-- GRÁFICOS -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Barras -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-5 border-b border-gray-100 flex items-center gap-3">
                <div class="p-2 bg-teal-50 rounded-lg text-[#1f6e69]"><i class="fa-solid fa-chart-line"></i></div>
                <h3 class="font-bold text-gray-700">Consultas por Mes</h3>
            </div>
            <div class="p-6 h-80">
                <canvas id="chartMeses"></canvas>
            </div>
        </div>

        <!-- Torta (Pie) -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-5 border-b border-gray-100 flex items-center gap-3">
                <div class="p-2 bg-teal-50 rounded-lg text-[#1f6e69]"><i class="fa-solid fa-chart-pie"></i></div>
                <h3 class="font-bold text-gray-700">Distribución de Consultas</h3>
            </div>
            <div class="p-6 h-80 flex justify-center">
                <canvas id="chartTipos"></canvas>
            </div>
        </div>

    </div>
</main>

<script>
    const colorPrimary = '#1f6e69';
    const colorLight = '#46BDAF';
    const colorAccent = '#ef4444';

    // Gráfico Barras
    new Chart(document.getElementById('chartMeses'), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($meses_labels); ?>,
            datasets: [{
                label: 'Consultas',
                data: <?php echo json_encode($meses_data); ?>,
                backgroundColor: colorPrimary,
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, grid: { borderDash: [2, 2] } }, x: { grid: { display: false } } }
        }
    });

    // Gráfico Torta (Pie)
    new Chart(document.getElementById('chartTipos'), {
        type: 'pie', // PIE CHART
        data: {
            labels: <?php echo json_encode($tipos_labels); ?>,
            datasets: [{
                data: <?php echo json_encode($tipos_data); ?>,
                backgroundColor: [colorPrimary, colorAccent, colorLight, '#fbbf24'],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'right', labels: { usePointStyle: true, padding: 20, font: { family: "'Inter', sans-serif" } } }
            }
        }
    });
</script>
</body>
</html>