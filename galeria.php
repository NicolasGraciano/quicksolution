<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
include 'conexion.php';

// OBTENER DATOS DEL USUARIO LOGUEADO
$admin_id = $_SESSION['admin_id'];
$user_query = mysqli_query($conn, "SELECT * FROM usuarios WHERE id = '$admin_id'");
$user = mysqli_fetch_assoc($user_query);

// Configurar el avatar (si no hay foto, usa un placeholder con iniciales)
$avatar = !empty($user['foto_perfil']) ? $user['foto_perfil'] : 'https://ui-avatars.com/api/?name='.urlencode($user['nombre']).'&background=random';
?>
<!DOCTYPE html>
<html lang="es" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <title>Galería | Quick Solution</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .active-tab { @apply bg-slate-900 text-white shadow-lg shadow-slate-200; }
    </style>
</head>
<body class="h-full flex overflow-hidden">

    <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col hidden md:flex shrink-0">
        <div class="p-6 flex items-center gap-3">
            <div class="w-8 h-8 bg-orange-500 rounded flex items-center justify-center text-white font-bold italic shadow-lg shadow-orange-500/20">Q</div>
            <span class="text-white font-bold uppercase tracking-tight">Quick Solution</span>
        </div>
        
        <nav class="flex-1 px-4 space-y-2">
            <a href="admin.php" class="flex items-center gap-3 hover:bg-slate-800 hover:text-white px-4 py-3 rounded-xl transition group">
                <span class="material-icons-round text-slate-500 group-hover:text-orange-400">dashboard</span>
                <span class="text-sm font-medium">Dashboard</span>
            </a>

            <a href="galeria.php" class="flex items-center gap-3 bg-orange-500 text-white px-4 py-3 rounded-xl transition shadow-lg shadow-orange-500/20">
                <span class="material-icons-round">photo_library</span>
                <span class="text-sm font-medium">Gestión de Galería</span>
            </a>

            <a href="perfil.php" class="flex items-center gap-3 hover:bg-slate-800 hover:text-white px-4 py-3 rounded-xl transition group">
                <span class="material-icons-round text-slate-500 group-hover:text-orange-400">account_circle</span>
                <span class="text-sm font-medium">Mi Perfil</span>
            </a>
        </nav>

        <div class="p-4 border-t border-slate-800">
            <a href="logout.php" class="flex items-center justify-center gap-2 bg-red-500/10 text-red-500 hover:bg-red-500 hover:text-white py-2 rounded-lg text-xs font-bold transition">
                <span class="material-icons-round text-sm">logout</span> Cerrar Sesión
            </a>
        </div>
    </aside>

    <main class="flex-1 flex flex-col overflow-hidden">
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-8">
            <h2 class="text-slate-800 font-semibold uppercase italic">Inventario de Medios</h2>
            <div class="flex items-center gap-3">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest"><?php echo $user['nombre']; ?></span>
                <img src="<?php echo $avatar; ?>" class="w-8 h-8 rounded-full object-cover shadow-sm">
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-8">
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm mb-8">
                <form action="subir_foto.php" method="POST" enctype="multipart/form-data" class="flex flex-col md:flex-row items-end gap-4">
                    <div class="flex-1">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2 ml-1">Seleccionar Imagen</label>
                        <input type="file" name="foto" required class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 transition cursor-pointer">
                    </div>
                    <div class="w-full md:w-48">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2 ml-1">Categoría</label>
                        <select name="categoria" class="w-full bg-slate-50 border-none text-sm rounded-xl p-2.5 focus:ring-2 focus:ring-orange-500">
                            <option value="plumbing">Plumbing</option>
                            <option value="sewer">Sewer</option>
                            <option value="drain">Drain</option>
                            <option value="boiler">Boiler</option>
                        </select>
                    </div>
                    <button class="bg-slate-900 text-white px-6 py-2.5 rounded-xl font-bold text-sm hover:bg-orange-500 transition-all flex items-center gap-2 shrink-0">
                        <span class="material-icons-round text-sm">upload</span> Subir
                    </button>
                </form>
            </div>

            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-50 flex flex-col md:flex-row justify-between items-center gap-4">
                    <h3 class="font-bold text-slate-800">Filtrar por tipo:</h3>
                    <div class="flex gap-2 bg-slate-50 p-1.5 rounded-2xl border border-slate-100">
                        <button onclick="filter('all', event)" class="tab-btn active-tab px-4 py-2 text-[10px] font-bold uppercase rounded-xl transition-all">Todos</button>
                        <button onclick="filter('plumbing', event)" class="tab-btn px-4 py-2 text-[10px] font-bold uppercase rounded-xl transition-all text-slate-500 hover:bg-white">Plumbing</button>
                        <button onclick="filter('sewer', event)" class="tab-btn px-4 py-2 text-[10px] font-bold uppercase rounded-xl transition-all text-slate-500 hover:bg-white">Sewer</button>
                        <button onclick="filter('drain', event)" class="tab-btn px-4 py-2 text-[10px] font-bold uppercase rounded-xl transition-all text-slate-500 hover:bg-white">Drain</button>
                        <button onclick="filter('boiler', event)" class="tab-btn px-4 py-2 text-[10px] font-bold uppercase rounded-xl transition-all text-slate-500 hover:bg-white">Boiler</button>
                    </div>
                </div>

                <div class="p-6">
                    <div id="grid" class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
                        <?php
                        $fotos = mysqli_query($conn, "SELECT * FROM fotos_servicios ORDER BY id DESC");
                        while($f = mysqli_fetch_assoc($fotos)) {
                        ?>
                        <div class="photo-item group relative aspect-square rounded-2xl overflow-hidden border border-slate-100" data-cat="<?php echo $f['categoria']; ?>">
                            <img src="<?php echo $f['ruta_imagen']; ?>" class="h-full w-full object-cover group-hover:scale-110 transition duration-500">
                            <div class="absolute inset-0 bg-slate-900/70 opacity-0 group-hover:opacity-100 transition p-4 flex flex-col justify-end items-center gap-2">
                                <span class="text-[9px] font-bold text-orange-400 uppercase tracking-widest"><?php echo $f['categoria']; ?></span>
                                <button onclick="confirmarEliminar(<?php echo $f['id']; ?>)" class="bg-red-500 text-white p-2 rounded-lg hover:bg-red-600 transition shadow-xl">
                                    <span class="material-icons-round text-sm">delete_outline</span>
                                </button>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php if (isset($_GET['status']) && $_GET['status'] == 'uploaded'): ?>
    <script>
        Swal.fire({
            title: '¡Imagen subida!',
            text: 'La fotografía se ha guardado correctamente en la galería.',
            icon: 'success',
            confirmButtonColor: '#0f172a', // Color slate-900 para combinar con tu diseño
            timer: 3000,
            timerProgressBar: true
        });
        
        // Limpia la URL para que no vuelva a salir la alerta al recargar
        window.history.replaceState({}, document.title, window.location.pathname);
    </script>
    <?php endif; ?>

    <script>
        function filter(category, event) {
            // Actualizar Botones
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active-tab');
                btn.classList.add('text-slate-500', 'hover:bg-white');
            });
            event.currentTarget.classList.add('active-tab');
            event.currentTarget.classList.remove('text-slate-500', 'hover:bg-white');

            // Filtrar Fotos
            document.querySelectorAll('.photo-item').forEach(item => {
                if(category === 'all' || item.dataset.cat === category) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        }

        function confirmarEliminar(id) {
            Swal.fire({
                title: '¿Eliminar imagen?',
                text: "Esta acción no se puede deshacer.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Sí, borrar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'eliminar_foto.php?id=' + id;
                }
            })
        }
    </script>
</body>
</html>