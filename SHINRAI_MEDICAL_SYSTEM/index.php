<?php
// =========================================================================
// DATOS DEL SISTEMA
// =========================================================================

// 1. SEDES
$sedes = [
    [
        'city' => 'Arequipa',
        'address' => 'Av. Ejército 1020, Yanahuara',
        'phone' => '+51 54 234 567',
        'image' => 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&q=80&w=600',
        'smallImage' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&q=80&w=200',
        'desc' => 'Centro de especialidades del sur.'
    ],
    [
        'city' => 'Puno',
        'address' => 'Av. Floral 309, Bellavista',
        'phone' => '+51 51 364 890',
        'image' => 'https://images.unsplash.com/photo-1586773860418-d37222d8fce3?auto=format&fit=crop&q=80&w=600',
        'smallImage' => 'https://images.unsplash.com/photo-1579684385136-137af75461bb?auto=format&fit=crop&q=80&w=200',
        'desc' => 'Atención de altura con calidez.'
    ],
    [
        'city' => 'Moquegua',
        'address' => 'Av. Balta 123, San Francisco',
        'phone' => '+51 53 462 111',
        'image' => 'https://images.unsplash.com/photo-1516549655169-df83a0774514?auto=format&fit=crop&q=80&w=600',
        'smallImage' => 'https://images.unsplash.com/photo-1584036561566-b937616bbfbc?auto=format&fit=crop&q=80&w=200',
        'desc' => 'Tecnología moderna en el valle.'
    ],
    [
        'city' => 'Tacna',
        'address' => 'Av. Bolognesi 456, Centro',
        'phone' => '+51 52 411 222',
        'image' => 'https://images.unsplash.com/photo-1538108149393-fbbd81895907?auto=format&fit=crop&q=80&w=600',
        'smallImage' => 'https://images.unsplash.com/photo-1551076805-e1869033e561?auto=format&fit=crop&q=80&w=200',
        'desc' => 'Servicio integral en la ciudad heroica.'
    ]
];

// 2. SERVICIOS
$services = [
    ['name' => 'Cardiología', 'icon' => 'heart', 'desc' => 'Cuidado integral del corazón con tecnología de diagnóstico no invasivo.'],
    ['name' => 'Medicina General', 'icon' => 'stethoscope', 'desc' => 'Atención primaria y preventiva para toda la familia.'],
    ['name' => 'Neurología', 'icon' => 'brain', 'desc' => 'Especialistas en trastornos del sistema nervioso central y periférico.'],
    ['name' => 'Pediatría', 'icon' => 'baby', 'desc' => 'Cuidado especializado para el desarrollo saludable de sus hijos.'],
    ['name' => 'Laboratorio', 'icon' => 'microscope', 'desc' => 'Resultados precisos y rápidos con nuestro sistema interconectado.'],
    ['name' => 'Emergencias', 'icon' => 'activity', 'desc' => 'Atención 24/7 en todas nuestras sedes regionales.']
];

// 3. SLIDER PRINCIPAL (Con Imágenes y Degradado)
$slides = [
    [
        'id' => 1,
        'title' => "Tu salud, conectada en tiempo real",
        'subtitle' => "Sistema distribuido que une Arequipa, Puno, Moquegua y Tacna.",
        // Imagen de fondo (Tecnología / Hospital Moderno)
        'image' => "https://images.unsplash.com/photo-1516549655169-df83a0774514?auto=format&fit=crop&q=80&w=1920",
        // Degradado Teal 
        'overlay' => "bg-gradient-to-r from-teal-900/90 via-teal-900/70 to-teal-900/30",
        'accent' => "text-teal-300"
    ],
    [
        'id' => 2,
        'title' => "Tecnología al servicio de la vida",
        'subtitle' => "Historial clínico unificado. Atiéndete en cualquier sede sin perder tus datos.",
        // Imagen de fondo (Doctor / Tablet)
        'image' => "https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&q=80&w=1920",
        // Degradado Azulado
        'overlay' => "bg-gradient-to-r from-blue-900/90 via-blue-900/70 to-blue-900/30",
        'accent' => "text-blue-300"
    ],
    [
        'id' => 3,
        'title' => "Atención de calidad, estés donde estés",
        'subtitle' => "Reserva tus citas online y evita colas innecesarias.",
        // Imagen de fondo (Recepción / Pacientes)
        'image' => "https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&q=80&w=1920",
        // Degradado Esmeralda
        'overlay' => "bg-gradient-to-r from-emerald-900/90 via-emerald-900/70 to-emerald-900/30",
        'accent' => "text-emerald-300"
    ]
];

// 4. TESTIMONIOS
$testimonials = [
    [
        'text' => '"Me atendí en Arequipa y luego tuve una consulta en Tacna. Fue increíble que el doctor ya tuviera todos mis análisis en su pantalla. El sistema Shinrai realmente funciona."',
        'author' => 'Jorge Ramirez',
        'role' => 'Paciente Sede Tacna'
    ],
    [
        'text' => '"La facilidad para sacar citas desde la web me ahorró horas de espera. La atención en Moquegua fue de primera calidad."',
        'author' => 'Ana Maria Choque',
        'role' => 'Paciente Sede Moquegua'
    ]
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Shinrai - Portal Principal</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; }
        
        /* Animaciones del Slider */
        .fade-in-up { animation: fadeInUp 0.8s ease-out forwards; }
        .fade-in-down { animation: fadeInDown 0.5s ease-out forwards; }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Efecto de Zoom lento para las imágenes del slider */
        .zoom-effect { animation: zoomIn 20s infinite alternate; }
        @keyframes zoomIn {
            from { transform: scale(1); }
            to { transform: scale(1.1); }
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <!-- =========================================
         NAVBAR
         ========================================= -->
    <nav class="bg-white/95 backdrop-blur-md shadow-sm fixed w-full z-50 border-b border-gray-100 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <!-- LOGO PRINCIPAL -->
                <div class="flex items-center cursor-pointer group">
                    <a href="index.php" class="flex-shrink-0 flex items-center">
                        <img src="assets/img/logo1.png" alt="Hospital Shinrai Logo" class="h-12 w-auto object-contain transition-transform duration-300 group-hover:scale-105">
                    </a>
                </div>
                
                <!-- Menú Escritorio -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#" class="text-gray-600 hover:text-teal-700 font-medium text-sm uppercase tracking-wide transition relative group">
                        Inicio
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-teal-500 transition-all duration-300 group-hover:w-full"></span>
                    </a>
                    <a href="#especialidades" class="text-gray-600 hover:text-teal-700 font-medium text-sm uppercase tracking-wide transition relative group">
                        Especialidades
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-teal-500 transition-all duration-300 group-hover:w-full"></span>
                    </a>
                    <a href="#sedes" class="text-gray-600 hover:text-teal-700 font-medium text-sm uppercase tracking-wide transition relative group">
                        Sedes
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-teal-500 transition-all duration-300 group-hover:w-full"></span>
                    </a>
                    <a href="#horarios" class="text-gray-600 hover:text-teal-700 font-medium text-sm uppercase tracking-wide transition relative group">
                        Horarios
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-teal-500 transition-all duration-300 group-hover:w-full"></span>
                    </a>
                    
                    <!-- Botón Login -->
                    <a href="login.php" class="bg-teal-700 hover:bg-teal-800 text-white px-6 py-2.5 rounded-full font-medium transition shadow-lg shadow-teal-700/30 hover:shadow-teal-700/40 transform hover:-translate-y-0.5 flex items-center gap-2">
                        <i data-lucide="users" class="w-4 h-4"></i>
                        Portal Paciente
                    </a>
                </div>

                <!-- Botón Menú Móvil -->
                <div class="md:hidden flex items-center">
                    <button onclick="toggleMobileMenu()" class="text-gray-600 hover:text-teal-700 transition">
                        <i id="menu-icon" data-lucide="menu" class="w-7 h-7"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Menú Móvil -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100 absolute w-full shadow-xl animate-fade-in-down">
            <div class="px-4 pt-2 pb-6 space-y-2">
                <a href="#" class="block px-3 py-3 rounded-md text-base font-medium text-gray-700 hover:text-teal-700 hover:bg-teal-50 transition">Inicio</a>
                <a href="#especialidades" class="block px-3 py-3 rounded-md text-base font-medium text-gray-700 hover:text-teal-700 hover:bg-teal-50 transition">Especialidades</a>
                <a href="#sedes" class="block px-3 py-3 rounded-md text-base font-medium text-gray-700 hover:text-teal-700 hover:bg-teal-50 transition">Sedes</a>
                <a href="login.php" class="block w-full mt-4 bg-teal-700 text-white text-center py-3 rounded-lg font-bold shadow-md">
                    Acceder al Portal
                </a>
            </div>
        </div>
    </nav>

    <!-- =========================================
         CONTENIDO PRINCIPAL
         ========================================= -->
    <div class="pt-20">
        
        <!-- 1. SLIDER (CARRUSEL) CON IMÁGENES Y DEGRADADO -->
        <div class="relative h-[600px] w-full overflow-hidden bg-gray-900 text-white">
            <?php foreach ($slides as $index => $slide): ?>
                <div id="slide-<?php echo $index; ?>" class="absolute inset-0 transition-opacity duration-1000 ease-in-out <?php echo $index === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0'; ?> carousel-slide">
                    
                    <!-- IMAGEN DE FONDO -->
                    <div class="absolute inset-0 overflow-hidden">
                        <img src="<?php echo $slide['image']; ?>" alt="Background" class="w-full h-full object-cover zoom-effect">
                    </div>

                    <!-- CAPA DE DEGRADADO (OVERLAY) -->
                    <div class="absolute inset-0 <?php echo $slide['overlay']; ?>"></div>
                    
                    <!-- CONTENIDO DEL SLIDE -->
                    <div class="relative h-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center">
                        <div class="max-w-2xl space-y-6 fade-in-up z-20">
                            <span class="inline-block px-4 py-1 rounded-full border border-white/30 text-sm font-semibold tracking-wider backdrop-blur-sm <?php echo $slide['accent']; ?>">
                                HOSPITAL SHINRAI
                            </span>
                            <h2 class="text-5xl md:text-6xl font-bold leading-tight drop-shadow-md">
                                <?php echo $slide['title']; ?>
                            </h2>
                            <p class="text-xl text-gray-100 max-w-lg drop-shadow-sm">
                                <?php echo $slide['subtitle']; ?>
                            </p>
                            <div class="flex gap-4 pt-4">
                                <a href="login.php" class="bg-white text-gray-900 px-8 py-4 rounded-xl font-bold hover:bg-gray-100 transition shadow-xl flex items-center gap-2">
                                    Reservar Cita <i data-lucide="chevron-right" class="w-5 h-5"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <!-- Botones del Slider -->
            <div class="absolute bottom-10 right-10 z-20 flex gap-2">
                <button onclick="prevSlide()" class="p-3 bg-white/10 hover:bg-white/20 backdrop-blur-md rounded-full transition border border-white/20">
                    <i data-lucide="chevron-left" class="w-6 h-6"></i>
                </button>
                <button onclick="nextSlide()" class="p-3 bg-white/10 hover:bg-white/20 backdrop-blur-md rounded-full transition border border-white/20">
                    <i data-lucide="chevron-right" class="w-6 h-6"></i>
                </button>
            </div>
        </div>

        <!-- 2. ESPECIALIDADES -->
        <section id="especialidades" class="py-24 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <span class="text-teal-600 font-bold tracking-wider uppercase text-sm">Nuestras Áreas Médicas</span>
                    <h2 class="text-4xl font-bold text-gray-900 mt-2 mb-4">Excelencia en cada especialidad</h2>
                    <div class="w-20 h-1.5 bg-teal-500 mx-auto rounded-full"></div>
                    <p class="mt-6 text-gray-600 max-w-2xl mx-auto text-lg">
                        Contamos con un equipo multidisciplinario listo para atenderte en todas nuestras sedes interconectadas.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <?php foreach ($services as $service): ?>
                    <div class="group p-8 rounded-2xl bg-gray-50 border border-gray-100 hover:bg-white hover:shadow-2xl hover:border-teal-100 transition-all duration-300 cursor-default relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-24 h-24 bg-teal-50 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-150 group-hover:bg-teal-100/50"></div>
                        <i data-lucide="<?php echo $service['icon']; ?>" class="text-teal-600 mb-6 relative z-10 w-12 h-12"></i>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 relative z-10"><?php echo $service['name']; ?></h3>
                        <p class="text-gray-500 relative z-10"><?php echo $service['desc']; ?></p>
                        <div class="mt-6 flex items-center text-teal-600 font-medium opacity-0 group-hover:opacity-100 transition-opacity transform translate-y-2 group-hover:translate-y-0">
                            <span class="mr-2">Saber más</span> <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- 3. SEDES -->
        <section id="sedes" class="py-24 bg-gray-50 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-full opacity-5 pointer-events-none">
                <svg class="h-full w-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                    <path d="M0 100 C 20 0 50 0 100 100 Z" fill="#115e59" />
                </svg>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="flex flex-col lg:flex-row gap-16">
                    <!-- Info Izquierda -->
                    <div class="lg:w-1/3 space-y-8">
                        <div>
                            <span class="text-teal-600 font-bold tracking-wider uppercase text-sm">Red Nacional</span>
                            <h2 class="text-4xl font-bold text-gray-900 mt-2">Nuestras Sedes</h2>
                            <p class="mt-4 text-gray-600 text-lg">
                                Gracias al sistema Shinrai, tu historia clínica viaja contigo. Visita cualquiera de nuestros centros con total confianza.
                            </p>
                        </div>

                        <div id="horarios" class="bg-white p-6 rounded-2xl shadow-md border border-gray-100">
                            <div class="flex items-center gap-3 mb-4">
                                <i data-lucide="clock" class="text-teal-600"></i>
                                <h3 class="font-bold text-gray-900 text-lg">Horarios de Atención</h3>
                            </div>
                            <div class="space-y-3">
                                <div class="flex justify-between text-gray-600 border-b border-gray-100 pb-2">
                                    <span>Lunes - Viernes</span>
                                    <span class="font-medium text-gray-900">8:00 AM - 8:00 PM</span>
                                </div>
                                <div class="flex justify-between text-gray-600 border-b border-gray-100 pb-2">
                                    <span>Sábados</span>
                                    <span class="font-medium text-gray-900">8:00 AM - 1:00 PM</span>
                                </div>
                                <div class="flex justify-between text-red-500 font-medium pt-2">
                                    <span>Emergencias</span>
                                    <span>24 Horas / 7 Días</span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-teal-900 text-white p-6 rounded-2xl shadow-lg relative overflow-hidden">
                            <div class="absolute top-0 right-0 w-32 h-32 bg-teal-800 rounded-full mix-blend-multiply filter blur-2xl opacity-50"></div>
                            <h3 class="text-xl font-bold mb-2">¿Necesitas ayuda?</h3>
                            <p class="text-teal-100 mb-4">Nuestra central telefónica está disponible para ti.</p>
                            <div class="flex items-center gap-3 text-2xl font-bold">
                                <i data-lucide="phone"></i> 0800-SHINRAI
                            </div>
                        </div>
                    </div>

                    <!-- Grid Sedes -->
                    <div class="lg:w-2/3">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <?php foreach ($sedes as $sede): ?>
                            <div class="group relative bg-white rounded-3xl shadow-lg overflow-hidden border border-gray-100 hover:shadow-2xl transition-all duration-300">
                                <div class="h-56 overflow-hidden relative">
                                    <img src="<?php echo $sede['image']; ?>" alt="Sede <?php echo $sede['city']; ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                    <div class="absolute inset-0 bg-gradient-to-t from-teal-900/80 via-transparent to-transparent"></div>
                                    
                                    <div class="absolute bottom-4 left-6 z-10 text-white">
                                        <h4 class="text-2xl font-bold tracking-tight">Sede <?php echo $sede['city']; ?></h4>
                                        <p class="text-teal-200 text-xs font-bold uppercase tracking-widest">Hospital Nivel III</p>
                                    </div>
                                </div>
                                <div class="pt-8 pb-6 px-6">
                                    <p class="text-gray-500 text-sm mb-4 line-clamp-2 italic">"<?php echo $sede['desc']; ?>"</p>
                                    <div class="space-y-3">
                                        <div class="flex items-start gap-3 text-sm text-gray-600">
                                            <div class="w-8 h-8 rounded-full bg-teal-50 flex items-center justify-center shrink-0 text-teal-600">
                                                <i data-lucide="map-pin" class="w-4 h-4"></i>
                                            </div>
                                            <span class="mt-1.5"><?php echo $sede['address']; ?></span>
                                        </div>
                                        <div class="flex items-center gap-3 text-sm text-gray-600">
                                            <div class="w-8 h-8 rounded-full bg-teal-50 flex items-center justify-center shrink-0 text-teal-600">
                                                <i data-lucide="phone" class="w-4 h-4"></i>
                                            </div>
                                            <span><?php echo $sede['phone']; ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. TESTIMONIOS -->
        <section class="py-20 bg-white">
            <div class="max-w-6xl mx-auto px-4 text-center">
                <h2 class="text-3xl font-bold text-gray-900 mb-12">Lo que dicen nuestros pacientes</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <?php foreach ($testimonials as $testimonial): ?>
                    <div class="bg-gray-50 p-10 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center">
                        <div class="flex text-yellow-400 mb-6 gap-1">
                            <i data-lucide="star" class="w-5 h-5 fill-current"></i>
                            <i data-lucide="star" class="w-5 h-5 fill-current"></i>
                            <i data-lucide="star" class="w-5 h-5 fill-current"></i>
                            <i data-lucide="star" class="w-5 h-5 fill-current"></i>
                            <i data-lucide="star" class="w-5 h-5 fill-current"></i>
                        </div>
                        <p class="text-gray-600 italic text-lg mb-8 leading-relaxed">
                            <?php echo $testimonial['text']; ?>
                        </p>
                        <div class="text-center">
                            <div class="font-bold text-gray-900 text-lg">- <?php echo $testimonial['author']; ?></div>
                            <div class="text-sm text-gray-500 mt-1"><?php echo $testimonial['role']; ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- FOOTER -->
        <footer class="bg-gray-900 text-gray-300 pt-16 pb-8 border-t border-gray-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                    <div class="space-y-4">
                        <div class="flex items-center gap-3 text-white">
                            <div class="w-10 h-10 bg-teal-600 rounded-lg flex items-center justify-center shadow-lg shadow-teal-500/20">
                                <i data-lucide="shield" class="text-white"></i>
                            </div>
                            <span class="text-2xl font-bold tracking-tight">Shinrai</span>
                        </div>
                        <p class="text-sm text-gray-400 leading-relaxed">
                            Sistema Distribuido de Gestión Médica. Conectando la salud del sur del Perú con tecnología e innovación.
                        </p>
                    </div>
                    <div>
                        <h4 class="text-white font-bold mb-6 text-lg">Enlaces Rápidos</h4>
                        <ul class="space-y-3 text-sm">
                            <li><a href="#" class="hover:text-teal-400 transition flex items-center gap-2"><i data-lucide="chevron-right" class="w-3 h-3"></i> Inicio</a></li>
                            <li><a href="#sedes" class="hover:text-teal-400 transition flex items-center gap-2"><i data-lucide="chevron-right" class="w-3 h-3"></i> Sedes</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-white font-bold mb-6 text-lg">Legal</h4>
                        <ul class="space-y-3 text-sm">
                            <li><a href="#" class="hover:text-teal-400 transition">Términos y Condiciones</a></li>
                            <li><a href="#" class="hover:text-teal-400 transition">Política de Privacidad</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-white font-bold mb-6 text-lg">Contactanos</h4>
                        <div class="flex">
                            <input type="email" placeholder="Tu correo" class="bg-gray-800 text-white px-4 py-2 rounded-l-lg focus:outline-none focus:ring-1 focus:ring-teal-500 w-full" />
                            <button class="bg-teal-600 text-white px-4 py-2 rounded-r-lg hover:bg-teal-700 transition font-bold">OK</button>
                        </div>
                    </div>
                </div>
                <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-gray-500">
                    <div>© 2025 Hospital Shinrai</div>
                </div>
            </div>
        </footer>
    </div>

    <!-- SCRIPTS (JAVASCRIPT) -->
    <script>
        // Inicializar Iconos
        lucide.createIcons();

        // 1. Lógica del Slider Automático
        let currentSlide = 0;
        const totalSlides = <?php echo count($slides); ?>;
        
        function showSlide(index) {
            document.querySelectorAll('.carousel-slide').forEach(el => {
                el.classList.remove('opacity-100', 'z-10');
                el.classList.add('opacity-0', 'z-0');
            });
            const slide = document.getElementById('slide-' + index);
            if(slide) {
                slide.classList.remove('opacity-0', 'z-0');
                slide.classList.add('opacity-100', 'z-10');
            }
            currentSlide = index;
        }

        function nextSlide() {
            let next = (currentSlide + 1) % totalSlides;
            showSlide(next);
        }

        function prevSlide() {
            let prev = (currentSlide - 1 + totalSlides) % totalSlides;
            showSlide(prev);
        }

        setInterval(nextSlide, 5000);

        // 2. Menú Móvil
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            if (menu.classList.contains('hidden')) {
                menu.classList.remove('hidden');
            } else {
                menu.classList.add('hidden');
            }
        }
    </script>
</body>
</html>