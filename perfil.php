<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit(); }
include 'conexion.php';

$admin_id = $_SESSION['admin_id'];

// Lógica de actualización
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = mysqli_real_escape_string($conn, $_POST['nombre']);
    $update_img = "";

    if (!empty($_FILES['foto']['name'])) {
        $ruta = "uploads/perfil/" . time() . "_" . basename($_FILES['foto']['name']);
        if (!is_dir("uploads/perfil/")) mkdir("uploads/perfil/", 0777, true);
        
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $ruta)) {
            $update_img = ", foto_perfil = '$ruta'";
        }
    }

    mysqli_query($conn, "UPDATE usuarios SET nombre = '$nombre' $update_img WHERE id = '$admin_id'");
    header("Location: perfil.php?success=1");
    exit();
}

$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM usuarios WHERE id = '$admin_id'"));
$avatar = !empty($user['foto_perfil']) ? $user['foto_perfil'] : 'https://ui-avatars.com/api/?name='.$user['nombre'].'&background=random';
?>
<!DOCTYPE html>
<html lang="es" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <title>Mi Perfil | Quick Solution</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="h-full flex">
    <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col hidden md:flex shrink-0">
        <div class="p-6 flex items-center gap-3">
            <div class="w-8 h-8 bg-orange-500 rounded flex items-center justify-center text-white font-bold italic">Q</div>
            <span class="text-white font-bold uppercase tracking-tight">Quick Solution</span>
        </div>
        <nav class="flex-1 px-4 space-y-2 mt-4">
            <a href="admin.php" class="flex items-center gap-3 hover:bg-slate-800 hover:text-white px-4 py-3 rounded-xl transition group">
                <span class="material-icons-round text-slate-500 group-hover:text-orange-400">dashboard</span>
                <span class="text-sm font-medium">Dashboard</span>
            </a>
            <a href="galeria.php" class="flex items-center gap-3 hover:bg-slate-800 hover:text-white px-4 py-3 rounded-xl transition group">
                <span class="material-icons-round text-slate-500 group-hover:text-orange-400">photo_library</span>
                <span class="text-sm font-medium">Gestión de Galería</span>
            </a>
            <a href="perfil.php" class="flex items-center gap-3 bg-orange-500 text-white px-4 py-3 rounded-xl transition">
                <span class="material-icons-round">account_circle</span>
                <span class="text-sm font-medium">Mi Perfil</span>
            </a>
        </nav>
        <div class="p-4 border-t border-slate-800">
            <a href="logout.php" class="flex items-center justify-center gap-2 bg-red-500/10 text-red-500 hover:bg-red-500 hover:text-white py-2 rounded-lg text-xs font-bold transition">
                <span class="material-icons-round text-sm">logout</span> Cerrar Sesión
            </a>
        </div>
    </aside>

    <main class="flex-1 flex flex-col items-center justify-center p-8">
        <div class="max-w-md w-full bg-white rounded-[2rem] p-10 shadow-xl shadow-slate-200/50 border border-slate-100">
            <h2 class="text-2xl font-bold text-slate-800 mb-8 text-center italic uppercase tracking-tighter">Configuración de Perfil</h2>
            
            <?php if(isset($_GET['success'])): ?>
                <div class="mb-6 bg-emerald-50 text-emerald-600 p-3 rounded-xl text-xs font-bold text-center border border-emerald-100">
                    ✓ Información actualizada con éxito
                </div>
            <?php endif; ?>

            <form action="perfil.php" method="POST" enctype="multipart/form-data" class="space-y-8">
                <div class="flex flex-col items-center group">
                    <div class="relative">
                        <div class="w-32 h-32 rounded-full overflow-hidden border-4 border-white shadow-lg bg-slate-100">
                            <img id="preview" src="<?php echo $avatar; ?>" class="w-full h-full object-cover">
                        </div>
                        <label class="absolute bottom-0 right-0 bg-slate-900 text-white p-2 rounded-full shadow-lg cursor-pointer hover:bg-orange-500 transition">
                            <span class="material-icons-round text-sm">photo_camera</span>
                            <input type="file" name="foto" class="hidden" accept="image/*" onchange="document.getElementById('preview').src = window.URL.createObjectURL(this.files[0])">
                        </label>
                    </div>
                    <p class="mt-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest italic"><?php echo $user['email']; ?></p>
                </div>
                
                <div class="space-y-2">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase ml-2 tracking-widest">Nombre Completo</label>
                    <input type="text" name="nombre" value="<?php echo $user['nombre']; ?>" required 
                           class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-semibold focus:ring-2 focus:ring-orange-500 transition">
                </div>

                <button class="w-full bg-slate-900 text-white py-4 rounded-2xl font-bold hover:bg-orange-500 transition shadow-lg shadow-slate-200 flex items-center justify-center gap-2">
                    <span class="material-icons-round text-sm">save</span> Guardar Cambios
                </button>
            </form>
        </div>
    </main>
</body>
</html>