<?php
// Configuración básica del negocio
$nombre_negocio = "Soporte Técnico Tucapel";
$whatsapp_num = "56912345678"; // Reemplaza con tu número real sin el +
$email_contacto = "contacto@tusitioweb.cl";
$año_actual = date("Y");

// Mensaje de éxito del formulario (Simulado)
$mensaje_enviado = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Aquí puedes agregar lógica para enviar un correo real con mail() si tu hosting lo soporta
    $mensaje_enviado = true;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $nombre_negocio; ?> - Reparación y Mantención de Computadores</title>
    <!-- Tailwind CSS para un diseño moderno y rápido sin escribir CSS separado -->
    <script src="https://jsdelivr.net"></script>
    <!-- Iconos Lucide (alternativa moderna a FontAwesome) -->
    <script src="https://unpkg.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans selection:bg-blue-500 selection:text-white">

    <!-- Navegación -->
    <nav class="bg-white shadow-xs sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="#" class="text-xl font-bold text-blue-600 flex items-center gap-2">
                <i data-lucide="cpu" class="w-6 h-6"></i> <?php echo $nombre_negocio; ?>
            </a>
            <div class="hidden md:flex gap-6 font-medium text-gray-600">
                <a href="#servicios" class="hover:text-blue-600 transition">Servicios</a>
                <a href="#ventajas" class="hover:text-blue-600 transition">Por qué elegirme</a>
                <a href="#contacto" class="hover:text-blue-600 transition">Contacto</a>
            </div>
            <a href="https://wa.me<?php echo $whatsapp_num; ?>" target="_blank" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-semibold flex items-center gap-2 transition text-sm">
                <i data-lucide="message-square" class="w-4 h-4"></i> WhatsApp
            </a>
        </div>
    </nav>

    <!-- Héroe / Presentación Principal -->
    <header class="bg-gradient-to-br from-blue-900 to-indigo-950 text-white py-20 px-4 text-center">
        <div class="max-w-3xl mx-auto">
            <span class="bg-blue-500/20 text-blue-300 text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wider">Servicio Técnico Profesional</span>
            <h1 class="text-4xl md:text-5xl font-extrabold mt-4 tracking-tight leading-tight">
                ¿Tu computador está lento o no enciende?
            </h1>
            <p class="text-lg text-gray-300 mt-4 max-w-xl mx-auto">
                Solución definitiva a problemas de software y hardware. Servicio técnico confiable, rápido y directo a tu domicilio.
            </p>
            <div class="mt-8 flex flex-wrap justify-center gap-4">
                <a href="#contacto" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-3 rounded-lg shadow-md transition transform hover:-translate-y-0.5">
                    Cotizar Reparación
                </a>
                <a href="#servicios" class="bg-white/10 hover:bg-white/20 text-white font-semibold px-6 py-3 rounded-lg border border-white/20 transition">
                    Ver Servicios
                </a>
            </div>
        </div>
    </header>

    <!-- Sección Servicios -->
    <section id="servicios" class="max-w-6xl mx-auto px-4 py-20">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900">Servicios Especializados</h2>
            <p class="text-gray-600 mt-2">Diagnóstico certero y soluciones garantizadas para tu equipo.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Servicio 1 -->
            <div class="bg-white p-6 rounded-2xl shadow-xs border border-gray-100 hover:shadow-md transition">
                <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mb-4">
                    <i data-lucide="wrench"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Mantención Física Completa</h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Limpieza interna profunda de ventiladores, eliminación de polvo y cambio de pasta térmica de alta gama para evitar sobrecalentamiento.
                </p>
            </div>

            <!-- Servicio 2 -->
            <div class="bg-white p-6 rounded-2xl shadow-xs border border-gray-100 hover:shadow-md transition">
                <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mb-4">
                    <i data-lucide="monitor"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Optimización y Formateo</h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Instalación limpia de sistemas operativos (Windows/Linux), eliminación de virus, malware y configuración de programas esenciales para un rendimiento óptimo.
                </p>
            </div>

            <!-- Servicio 3 -->
            <div class="bg-white p-6 rounded-2xl shadow-xs border border-gray-100 hover:shadow-md transition">
                <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mb-4">
                    <i data-lucide="hard-drive"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Diagnóstico de Hardware</h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Detección de fallas en componentes (discos duros, fuentes de poder, memorias RAM y pantallas). Asesoría completa para repotenciar tu equipo antiguo.
                </p>
            </div>
        </div>
    </section>

    <!-- Sección Ventajas/Confianza -->
    <section id="ventajas" class="bg-gray-100 py-16 px-4">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-3xl font-bold text-gray-900 mb-10">¿Por qué confiar en mi servicio?</h2>
            <div class="grid sm:grid-cols-2 gap-8 text-left">
                <div class="flex gap-4">
                    <i data-lucide="shield-check" class="text-emerald-600 shrink-0 w-6 h-6"></i>
                    <div>
                        <h4 class="font-bold text-lg text-gray-900">Transparencia Absoluta</h4>
                        <p class="text-gray-600 text-sm mt-1">Recibes una orden técnica detallada y se te explica cada paso de la reparación antes de intervenir.</p>
                    </div>
                </div>
                <div class="flex gap-4">
                    <i data-lucide="truck" class="text-emerald-600 shrink-0 w-6 h-6"></i>
                    <div>
                        <h4 class="font-bold text-lg text-gray-900">Soporte Cómodo</h4>
                        <p class="text-gray-600 text-sm mt-1">Retiro y entrega de equipos a domicilio o atención directa bajo cita previa en zona urbana.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección Contacto -->
    <section id="contacto" class="max-w-4xl mx-auto px-4 py-20">
        <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden grid md:grid-cols-5">
            <!-- Información Izquierda -->
            <div class="bg-blue-600 text-white p-8 md:col-span-2 flex flex-col justify-between">
                <div>
                    <h3 class="text-2xl font-bold mb-4">¿Listo para solucionar tu problema?</h3>
                    <p class="text-blue-100 text-sm leading-relaxed"> Escríbeme detallando los síntomas de tu equipo y te responderé con un presupuesto estimado a la brevedad.</p>
                </div>
                <div class="mt-8 space-y-3 text-sm">
                    <p class="flex items-center gap-2"><i data-lucide="mail" class="w-4 h-4"></i> <?php echo $email_contacto; ?></p>
                    <p class="flex items-center gap-2"><i data-lucide="map-pin" class="w-4 h-4"></i> Cobertura en Tucapel y alrededores</p>
                </div>
            </div>

            <!-- Formulario Derecha -->
            <div class="p-8 md:col-span-3">
                <?php if ($mensaje_enviado): ?>
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-xl mb-6 flex items-center gap-3 text-sm">
                        <i data-lucide="check-circle" class="text-emerald-600"></i> Solicitud recibida. ¡Me pondré en contacto contigo pronto!
                    </div>
                <?php endif; ?>

                <form action="#contacto" method="POST" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Nombre Completo</label>
                        <input type="text" name="nombre" required class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:outline-none focus:border-blue-500 transition text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">WhatsApp / Teléfono</label>
                        <input type="tel" name="telefono" required placeholder="+56 9..." class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:outline-none focus:border-blue-500 transition text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">¿Qué le ocurre a tu equipo?</label>
