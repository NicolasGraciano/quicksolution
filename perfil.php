<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit(); }
include 'conexion.php';

$admin_id = $_SESSION['admin_id'];
$status = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = mysqli_real_escape_string($conn, $_POST['nombre']);
    $password = $_POST['password'];
    $update_fields = "nombre = '$nombre'";

    // Seguridad: Encriptar contraseña si se escribió una nueva
    if (!empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $update_fields .= ", password = '$hashed_password'";
    }

    // Subida de imagen de perfil
    if (!empty($_FILES['foto']['name'])) {
        $ruta = "uploads/perfil/" . time() . "_" . basename($_FILES['foto']['name']);
        if (!is_dir("uploads/perfil/")) mkdir("uploads/perfil/", 0777, true);
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $ruta)) {
            $update_fields .= ", foto_perfil = '$ruta'";
        }
    }

    if (mysqli_query($conn, "UPDATE usuarios SET $update_fields WHERE id = '$admin_id'")) {
        $status = "success";
    } else {
        $status = "error";
    }
}

$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM usuarios WHERE id = '$admin_id'"));
$avatar = !empty($user['foto_perfil']) ? $user['foto_perfil'] : 'https://ui-avatars.com/api/?name='.urlencode($user['nombre']).'&background=random';
?>
<!DOCTYPE html>
<html lang="es" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <title>Mi Perfil | Quick Solution</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
</head>
<body class="h-full flex">
    <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col hidden md:flex shrink-0">
        <div class="p-6 flex items-center gap-3">
            <div class="w-8 h-8 bg-orange-500 rounded flex items-center justify-center text-white font-bold italic shadow-lg shadow-orange-500/20">Q</div>
            <span class="text-white font-bold uppercase tracking-tight">Quick Solution</span>
        </div>
        <nav class="flex-1 px-4 space-y-2 mt-4">
            <a href="admin.php" class="flex items-center gap-3 hover:bg-slate-800 hover:text-white px-4 py-3 rounded-xl transition group">
                <span class="material-icons-round text-slate-500 group-hover:text-orange-400">dashboard</span><span class="text-sm font-medium">Dashboard</span>
            </a>
            <a href="galeria.php" class="flex items-center gap-3 hover:bg-slate-800 hover:text-white px-4 py-3 rounded-xl transition group">
                <span class="material-icons-round text-slate-500 group-hover:text-orange-400">photo_library</span><span class="text-sm font-medium">Galería</span>
            </a>
            <a href="perfil.php" class="flex items-center gap-3 bg-orange-500 text-white px-4 py-3 rounded-xl transition shadow-lg shadow-orange-500/20">
                <span class="material-icons-round">account_circle</span><span class="text-sm font-medium">Mi Perfil</span>
            </a>
        </nav>
        <div class="p-4 border-t border-slate-800">
            <a href="logout.php" class="flex items-center justify-center gap-2 bg-red-500/10 text-red-500 hover:bg-red-500 hover:text-white py-2 rounded-lg text-xs font-bold transition">
                <span class="material-icons-round text-sm">logout</span> Cerrar Sesión
            </a>
        </div>
    </aside>

    <main class="flex-1 flex flex-col items-center justify-center p-8 overflow-y-auto">
        <div class="max-w-md w-full bg-white rounded-[2.5rem] p-10 shadow-2xl shadow-slate-200/50 border border-slate-100 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-2 bg-orange-500"></div>
            <h2 class="text-2xl font-bold text-slate-800 mb-8 text-center italic uppercase tracking-tighter">Ajustes de Cuenta</h2>
            
            <form action="perfil.php" method="POST" enctype="multipart/form-data" class="space-y-6">
                <div class="flex flex-col items-center group">
                    <div class="relative">
                        <img id="preview" src="<?php echo $avatar; ?>" class="w-32 h-32 rounded-full object-cover border-4 border-white shadow-xl bg-slate-50">
                        <label class="absolute bottom-1 right-1 bg-slate-900 text-white p-2.5 rounded-full shadow-lg cursor-pointer hover:bg-orange-500 transition-all hover:scale-110">
                            <span class="material-icons-round text-sm">photo_camera</span>
                            <input type="file" name="foto" class="hidden" accept="image/*" onchange="document.getElementById('preview').src = window.URL.createObjectURL(this.files[0])">
                        </label>
                    </div>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase ml-2 mb-1 tracking-widest italic">Nombre Completo</label>
                        <input type="text" name="nombre" value="<?php echo $user['nombre']; ?>" required class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-semibold focus:ring-2 focus:ring-orange-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase ml-2 mb-1 tracking-widest italic">Nueva Contraseña</label>
                        <input type="password" name="password" placeholder="••••••••" class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm focus:ring-2 focus:ring-orange-500 transition-all">
                        <p class="text-[9px] text-slate-400 mt-2 ml-2 italic">Deja el campo vacío para no cambiar la contraseña actual.</p>
                    </div>
                </div>

                <button class="w-full bg-slate-900 text-white py-4 rounded-2xl font-bold hover:bg-orange-500 transition-all shadow-xl shadow-slate-200 flex items-center justify-center gap-2">
                    <span class="material-icons-round text-sm">save</span> Guardar Cambios
                </button>
            </form>
        </div>
    </main>

    <?php if($status == "success"): ?>
    <script>
        Swal.fire({ title: '¡Hecho!', text: 'Perfil actualizado correctamente.', icon: 'success', confirmButtonColor: '#0f172a' });
    </script>
    <?php endif; ?>
</body>
</html>