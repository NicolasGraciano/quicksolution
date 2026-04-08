<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit(); }
include 'conexion.php';

// Estadísticas
$total_mensajes = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM mensajes"))['total'];
$pendientes = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM mensajes WHERE leido = 0"))['total'];
$total_fotos = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM fotos_servicios"))['total'];

// Datos del usuario logueado
$admin_id = $_SESSION['admin_id'];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM usuarios WHERE id = '$admin_id'"));
$avatar = !empty($user['foto_perfil']) ? $user['foto_perfil'] : 'https://ui-avatars.com/api/?name='.urlencode($user['nombre']).'&background=random';
?>
<!DOCTYPE html>
<html lang="es" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Quick Solution</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="h-full flex">
    <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col hidden md:flex shrink-0">
        <div class="p-6 flex items-center gap-3">
            <div class="w-8 h-8 bg-orange-500 rounded flex items-center justify-center text-white font-bold italic shadow-lg shadow-orange-500/20">Q</div>
            <span class="text-white font-bold uppercase tracking-tight">Quick Solution</span>
        </div>
        <nav class="flex-1 px-4 space-y-2 mt-4">
            <a href="admin.php" class="flex items-center gap-3 bg-orange-500 text-white px-4 py-3 rounded-xl transition shadow-lg shadow-orange-500/20">
                <span class="material-icons-round">dashboard</span>
                <span class="text-sm font-medium">Dashboard</span>
            </a>
            <a href="galeria.php" class="flex items-center gap-3 hover:bg-slate-800 hover:text-white px-4 py-3 rounded-xl transition group">
                <span class="material-icons-round text-slate-500 group-hover:text-orange-400">photo_library</span>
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

    <main class="flex-1 overflow-y-auto p-8">
    <div class="flex justify-between items-center mb-8">
    <h2 class="text-2xl font-bold text-slate-800 italic uppercase tracking-tighter">Resumen del Sistema</h2>
    <div class="flex items-center gap-4">
        <a href="exportar_contactos.php" class="flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-xs font-bold transition shadow-lg shadow-emerald-500/20">
            <span class="material-icons-round text-sm">file_download</span> Exportar CSV
        </a>
        <div class="flex items-center gap-3 bg-white p-1.5 pr-4 rounded-full shadow-sm border border-slate-100">
            <img src="<?php echo $avatar; ?>" class="w-8 h-8 rounded-full object-cover">
            <span class="text-[10px] font-bold text-slate-500 uppercase"><?php echo $user['nombre']; ?></span>
        </div>
    </div>
</div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-50 text-blue-500 rounded-2xl flex items-center justify-center"><span class="material-icons-round">mail</span></div>
                <div><p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Total Mensajes</p><p class="text-2xl font-bold"><?php echo $total_mensajes; ?></p></div>
            </div>
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-500 rounded-2xl flex items-center justify-center"><span class="material-icons-round">mark_email_unread</span></div>
                <div><p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Pendientes</p><p class="text-2xl font-bold text-emerald-600"><?php echo $pendientes; ?></p></div>
            </div>
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 bg-orange-50 text-orange-500 rounded-2xl flex items-center justify-center"><span class="material-icons-round">image</span></div>
                <div><p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Fotos Activas</p><p class="text-2xl font-bold"><?php echo $total_fotos; ?></p></div>
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-50 font-bold text-slate-800 flex items-center gap-2">
                <span class="material-icons-round text-blue-500">forum</span> Bandeja de Entrada
            </div>
            <div class="divide-y divide-slate-50">
                <?php
                $res = mysqli_query($conn, "SELECT * FROM mensajes ORDER BY leido ASC, fecha DESC LIMIT 15");
                while($m = mysqli_fetch_assoc($res)) {
                    $es_nuevo = $m['leido'] == 0;
                ?>
                <div class="p-6 hover:bg-slate-50 transition flex items-center justify-between <?php echo $es_nuevo ? 'bg-blue-50/20' : ''; ?>">
    <div class="flex-1">
        <div class="flex items-center gap-2 mb-1">
            <?php if($es_nuevo): ?>
                <span class="w-2 h-2 bg-blue-500 rounded-full shadow-[0_0_8px_rgba(59,130,246,0.5)]"></span>
            <?php endif; ?>
            <span class="font-bold <?php echo $es_nuevo ? 'text-slate-900' : 'text-slate-600'; ?>">
                <?php echo $m['nombre']; ?>
            </span>
            <span class="text-[9px] bg-slate-100 text-slate-500 px-2 py-0.5 rounded font-bold uppercase tracking-tighter">
                <?php echo !empty($m['servicio']) ? $m['servicio'] : 'General'; ?>
            </span>
        </div>
        <p class="text-sm text-slate-500 italic truncate max-w-2xl">"<?php echo $m['mensaje']; ?>"</p>
        <div class="flex items-center gap-4 mt-2">
             <span class="text-[9px] text-slate-400 font-bold uppercase"><span class="material-icons-round text-[10px] align-middle">calendar_today</span> <?php echo $m['fecha']; ?></span>
             <span class="text-[9px] text-slate-400 font-bold uppercase"><span class="material-icons-round text-[10px] align-middle">phone</span> <?php echo $m['telefono']; ?></span>
        </div>
    </div>
    
    <div class="flex gap-2">
        <button onclick="verMensaje(<?php echo $m['id']; ?>, '<?php echo addslashes($m['nombre']); ?>', '<?php echo addslashes($m['mensaje']); ?>')" 
                class="p-2 bg-white border border-slate-200 rounded-xl text-slate-400 hover:text-blue-500 hover:border-blue-200 transition shadow-sm" title="Ver mensaje">
            <span class="material-icons-round text-sm">visibility</span>
        </button>

        <button onclick="confirmarBorrar(<?php echo $m['id']; ?>)" 
                class="p-2 bg-white border border-slate-200 rounded-xl text-slate-400 hover:text-red-500 hover:border-red-200 transition shadow-sm" title="Eliminar mensaje">
            <span class="material-icons-round text-sm">delete_outline</span>
        </button>
    </div>
</div>
                <?php } ?>
            </div>
        </div>
    </main>

    <script>
        function verMensaje(id, nombre, texto) {
            Swal.fire({
                title: '<span class="text-sm uppercase text-slate-400 font-bold">Mensaje de</span><br>' + nombre,
                html: '<div class="text-left p-4 bg-slate-50 rounded-2xl italic text-slate-600">"' + texto + '"</div>',
                confirmButtonColor: '#0f172a',
                confirmButtonText: 'Entendido',
                customClass: {
                    popup: 'rounded-[2rem]',
                    confirmButton: 'rounded-xl px-8 py-3'
                }
            }).then(() => {
                // Marcar como leído vía AJAX
                fetch('marcar_leido.php?id=' + id)
                    .then(response => {
                        if(response.ok) {
                            location.reload(); 
                        }
                    });
            });
        }
    </script>

        <script> 
        function confirmarBorrar(id) {
    Swal.fire({
        title: '¿Eliminar mensaje?',
        text: "Esta acción no se puede deshacer.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#94a3b8',
        confirmButtonText: 'Sí, borrar',
        cancelButtonText: 'Cancelar',
        customClass: {
            popup: 'rounded-[2rem]',
            confirmButton: 'rounded-xl px-6 py-2.5',
            cancelButton: 'rounded-xl px-6 py-2.5'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'eliminar_mensaje.php?id=' + id;
        }
    })
}
        </script>

</body>
</html>