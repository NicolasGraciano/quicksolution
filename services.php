<?php
include 'conexion.php';

// 1. Obtener todas las fotos de la base de datos
$query = "SELECT * FROM fotos_servicios";
$resultado = mysqli_query($conn, $query);

// Inicializamos el contenedor (añadí 'boiler' para que coincida con tus tabs)
$fotos_por_categoria = [
    'plumbing' => [],
    'sewer' => [],
    'drain' => [],
    'boiler' => []
];

// Llenamos el arreglo con las rutas reales de las fotos
while ($fila = mysqli_fetch_assoc($resultado)) {
    $cat = $fila['categoria'];
    if (isset($fotos_por_categoria[$cat])) {
        $fotos_por_categoria[$cat][] = $fila['ruta_imagen'];
    }
}
?>
<!doctype html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Our Services | Quick Solution</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Oswald:wght@500;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />

    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#f18f1e",
                        secondary: "#0d3b66",
                        accent: "#00b4d8",
                        "background-light": "#f8f9fa",
                        "background-dark": "#121212",
                    },
                    fontFamily: {
                        display: ["Oswald", "sans-serif"],
                        sans: ["Inter", "sans-serif"],
                    },
                    borderRadius: { DEFAULT: "8px" },
                },
            },
        };
    </script>

    <style type="text/tailwindcss">
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .carousel-container { aspect-ratio: 16 / 9; }
        .service-tab-active {
            @apply border-primary text-primary bg-orange-50 dark:bg-orange-900/10 ring-2 ring-primary/20 !important;
        }
    </style>
</head>

<body class="bg-background-light dark:bg-background-dark text-slate-800 dark:text-slate-200 transition-colors duration-300 font-sans">

    <header class="sticky top-0 z-50 bg-white/95 dark:bg-slate-900/95 backdrop-blur shadow-sm border-b border-slate-200 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center space-x-2">
                    <div class="relative w-12 h-12 flex items-center justify-center rounded-full bg-white shadow-md border-2 border-accent overflow-hidden">
                        <span class="text-3xl font-bold text-accent italic">Q</span>
                        <div class="absolute inset-0 border-t-4 border-primary opacity-50"></div>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-display text-2xl leading-none font-bold text-secondary dark:text-white uppercase tracking-tight">Quick Solution</span>
                        <span class="text-[10px] text-primary font-bold uppercase tracking-widest">Since 2015</span>
                    </div>
                </div>

                <nav class="hidden md:flex space-x-8 items-center">
                    <a class="text-sm font-semibold hover:text-primary transition-colors" href="index.html">Home</a>
                    <a class="text-sm font-semibold text-primary" href="#">Services</a>
                    <a class="text-sm font-semibold hover:text-primary transition-colors" href="index.html#about">About</a>
                    <a class="text-sm font-semibold hover:text-primary transition-colors" href="#contact">Contact</a>
                    <a class="bg-secondary text-white px-5 py-2.5 rounded-full font-bold flex items-center gap-2 hover:bg-slate-800 transition-all" href="tel:8457988436">
                        <span class="material-icons text-sm">phone</span> 845.798.8436
                    </a>
                </nav>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="mb-12 flex flex-col justify-between gap-8 md:flex-row md:items-end">
            <div>
                <h1 class="font-display text-secondary text-5xl leading-tight font-bold uppercase italic md:text-6xl dark:text-white" id="main-title">Plumbing Services</h1>
                <div class="bg-primary mt-4 h-1.5 w-24 rounded-full"></div>
            </div>
            
            <div class="flex flex-wrap gap-1 rounded-2xl border border-slate-200 bg-white p-2 shadow-lg dark:border-slate-800 dark:bg-slate-900" id="tab-container">
                <button onclick="updateService('plumbing', event)" class="service-tab font-bold flex items-center gap-2 rounded-xl border-2 border-transparent px-6 py-3 text-sm transition-all service-tab-active">
                    <span class="material-symbols-outlined text-lg">water_damage</span> Plumbing
                </button>
                <button onclick="updateService('sewer', event)" class="service-tab font-bold flex items-center gap-2 rounded-xl border-2 border-transparent px-6 py-3 text-sm text-slate-500 transition-all hover:bg-slate-100 dark:hover:bg-slate-800">
                    <span class="material-symbols-outlined text-lg">plumbing</span> Sewer
                </button>
                <button onclick="updateService('drain', event)" class="service-tab font-bold flex items-center gap-2 rounded-xl border-2 border-transparent px-6 py-3 text-sm text-slate-500 transition-all hover:bg-slate-100 dark:hover:bg-slate-800">
                    <span class="material-symbols-outlined text-lg">waves</span> Drain
                </button>
                <button onclick="updateService('boiler', event)" class="service-tab font-bold flex items-center gap-2 rounded-xl border-2 border-transparent px-6 py-3 text-sm text-slate-500 transition-all hover:bg-slate-100 dark:hover:bg-slate-800">
                    <span class="material-symbols-outlined text-lg">hot_tub</span> Boiler
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 items-start gap-12 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <div class="group carousel-container relative overflow-hidden rounded-3xl bg-slate-200 shadow-2xl dark:bg-slate-800">
                    <img id="main-image" alt="Service Image" class="h-full w-full object-cover transition-opacity duration-300" src="" />
                    
                    <div id="image-tag" class="bg-primary absolute top-6 left-6 z-20 rounded-lg px-4 py-2 text-xs font-bold tracking-widest text-white uppercase shadow-lg">Current View: Plumbing</div>

                    <div class="absolute inset-0 flex items-center justify-between px-4 opacity-0 group-hover:opacity-100 transition-opacity z-10">
                        <button onclick="changeGalleryImage(-1)" class="bg-white/90 dark:bg-slate-900/90 text-secondary dark:text-white p-3 rounded-full shadow-xl hover:bg-primary hover:text-white transition-all transform hover:scale-110">
                            <span class="material-symbols-outlined">chevron_left</span>
                        </button>
                        <button onclick="changeGalleryImage(1)" class="bg-white/90 dark:bg-slate-900/90 text-secondary dark:text-white p-3 rounded-full shadow-xl hover:bg-primary hover:text-white transition-all transform hover:scale-110">
                            <span class="material-symbols-outlined">chevron_right</span>
                        </button>
                    </div>

                    <div class="absolute bottom-6 right-6 z-20 bg-black/50 backdrop-blur-md text-white px-4 py-1.5 rounded-full text-xs font-bold tracking-tighter" id="image-counter">
                        1 / 1
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-8 lg:col-span-4">
                <div class="rounded-[32px] border border-slate-100 bg-white p-8 shadow-xl dark:border-slate-800 dark:bg-slate-900">
                    <h2 class="font-display text-secondary mb-6 text-2xl font-bold uppercase dark:text-white" id="details-heading">Service Details: Plumbing</h2>
                    <p class="mb-8 leading-relaxed text-slate-600 dark:text-slate-400" id="service-description"></p>
                    
                    <div class="mb-8 space-y-4" id="features-list"></div>
                    
                    <button class="bg-primary flex w-full items-center justify-center gap-3 rounded-2xl py-6 text-xl font-black tracking-wider text-white uppercase shadow-lg transition-all hover:bg-orange-600">
                        <span class="material-symbols-outlined">calendar_month</span> Book Service
                    </button>
                </div>

                <div class="bg-secondary relative overflow-hidden rounded-[32px] p-8 text-white shadow-xl">
                    <div class="relative z-10">
                        <h4 class="font-display mb-2 text-xl font-bold uppercase italic">Need Help?</h4>
                        <p class="mb-6 text-sm text-slate-300">Available 24/7 for urgent calls.</p>
                        <a class="text-primary flex items-center gap-3 text-2xl font-black" href="tel:8457988436">
                            <span class="material-symbols-outlined">call</span> 845.798.8436
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-slate-900 text-white py-16" id="contact">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-xs text-slate-500 uppercase font-bold tracking-widest">
            <p>© 2026 Quick Solution Plumbing & Sewer. All Rights Reserved.</p>
        </div>
    </footer>

    <script>
        // RECUPERAMOS LOS DATOS DE PHP
        const uploadedPhotos = <?php echo json_encode($fotos_por_categoria); ?>;

        const serviceData = {
            plumbing: {
                title: "Plumbing Services",
                desc: "Expert repairs, installations, and maintenance for all your home plumbing needs. From leaky faucets to complex repiping.",
                images: uploadedPhotos.plumbing.length > 0 ? uploadedPhotos.plumbing : ["https://images.unsplash.com/photo-1504148455328-c376907d081c?auto=format&fit=crop&q=80"],
                features: [
                    { icon: "water_drop", text: "Leak Repairs" },
                    { icon: "plumbing", text: "Pipe Installation" },
                    { icon: "construction", text: "Fixture Updates" }
                ]
            },
            sewer: {
                title: "Sewer Services",
                desc: "Advanced sewer line inspections and repairs. We use camera technology to find the exact source of your sewer problems.",
                images: uploadedPhotos.sewer.length > 0 ? uploadedPhotos.sewer : ["https://images.unsplash.com/photo-1542013936693-884638332954?auto=format&fit=crop&q=80"],
                features: [
                    { icon: "videocam", text: "Camera Inspection" },
                    { icon: "settings_input_component", text: "Main Line Repair" },
                    { icon: "history", text: "Root Removal" }
                ]
            },
            drain: {
                title: "Drain Cleaning",
                desc: "Quick solution for clogged drains. Our hydro-jetting service blasts away years of buildup in sinks and main sewer lines.",
                images: uploadedPhotos.drain.length > 0 ? uploadedPhotos.drain : ["https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&q=80"],
                features: [
                    { icon: "cleaning_services", text: "Hydro-Jetting" },
                    { icon: "shutter_speed", text: "Fast Unclogging" },
                    { icon: "home_repair_service", text: "Preventive Care" }
                ]
            },
            boiler: {
                title: "Boiler & Heating",
                desc: "Keep your home warm with professional boiler services. We work with gas, propane, and oil systems.",
                images: uploadedPhotos.boiler.length > 0 ? uploadedPhotos.boiler : ["https://images.unsplash.com/photo-1585338927000-1c787b17eb5e?auto=format&fit=crop&q=80"],
                features: [
                    { icon: "mode_fan", text: "Boiler Maintenance" },
                    { icon: "local_fire_department", text: "Gas & Oil Systems" },
                    { icon: "thermostat", text: "Heat Optimization" }
                ]
            }
        };

        let currentImages = [];
        let currentImageIndex = 0;

        function updateService(type, event) {
            const data = serviceData[type];
            currentImages = data.images;
            currentImageIndex = 0;

            document.getElementById('main-title').innerText = data.title;
            document.getElementById('details-heading').innerText = "Service Details: " + (type.charAt(0).toUpperCase() + type.slice(1));
            document.getElementById('service-description').innerText = data.desc;
            document.getElementById('image-tag').innerText = "Current View: " + data.title;

            renderGallery();

            const list = document.getElementById('features-list');
            list.innerHTML = ''; 
            data.features.forEach(feat => {
                list.innerHTML += `
                    <div class="flex items-center gap-4 rounded-2xl border border-slate-100 bg-slate-50 p-4 dark:border-slate-700 dark:bg-slate-800">
                        <div class="bg-primary flex items-center justify-center rounded-lg p-2 text-white shadow-md">
                            <span class="material-symbols-outlined text-sm">${feat.icon}</span>
                        </div>
                        <span class="text-secondary font-bold dark:text-white text-sm">${feat.text}</span>
                    </div>
                `;
            });

            const buttons = document.querySelectorAll('.service-tab');
            buttons.forEach(btn => {
                btn.classList.remove('service-tab-active');
                btn.classList.add('text-slate-500');
            });

            if(event && event.currentTarget) {
                event.currentTarget.classList.add('service-tab-active');
                event.currentTarget.classList.remove('text-slate-500');
            }
        }

        function renderGallery() {
            const imgElement = document.getElementById('main-image');
            const counterElement = document.getElementById('image-counter');
            
            imgElement.style.opacity = '0';
            
            setTimeout(() => {
                imgElement.src = currentImages[currentImageIndex];
                counterElement.innerText = `${currentImageIndex + 1} / ${currentImages.length}`;
                imgElement.style.opacity = '1';
            }, 200);
        }

        function changeGalleryImage(direction) {
            if (currentImages.length <= 1) return;
            currentImageIndex += direction;
            if (currentImageIndex >= currentImages.length) currentImageIndex = 0;
            if (currentImageIndex < 0) currentImageIndex = currentImages.length - 1;
            renderGallery();
        }

        window.onload = () => {
            const firstBtn = document.querySelector('.service-tab');
            updateService('plumbing', { currentTarget: firstBtn });
        };
    </script>
</body>
</html>