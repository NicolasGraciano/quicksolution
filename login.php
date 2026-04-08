<?php
session_start();
include 'conexion.php';

// Si ya está logueado, mandarlo al admin
if (isset($_SESSION['admin_id'])) {
    header("Location: admin.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT id, password FROM usuarios WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        if ($password === $user['password']) {
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_email'] = $email;
            header("Location: admin.php");
            exit();
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "User not found.";
    }
}
?>
<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Admin Login | Quick Solution Plumbing</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "primary": "#8d4f00",
                        "primary-brand": "#F18F1E",
                        "secondary": "#3a608d",
                        "surface": "#fbf8fe",
                        "on-surface": "#1b1b1f",
                        "outline": "#887363",
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "2xl": "1rem",
                        "full": "9999px"
                    },
                    "fontFamily": {
                        "headline": ["Oswald", "sans-serif"],
                        "body": ["Inter", "sans-serif"],
                        "label": ["Inter", "sans-serif"]
                    },
                    "animation": { "gradient-pulse": "gradient-pulse 8s ease infinite" },
                    "keyframes": {
                        "gradient-pulse": {
                            "0%, 100%": { opacity: "0.4" },
                            "50%": { opacity: "0.7" },
                        }
                    }
                },
            }
        }
    </script>
    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .cta-gradient { background: linear-gradient(135deg, #F18F1E 0%, #8d4f00 100%); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .cta-gradient:hover { box-shadow: 0 10px 25px -5px rgba(241, 143, 30, 0.4); transform: translateY(-2px) scale(1.02); }
        .cinematic-overlay { background: linear-gradient(to right, rgba(15, 23, 42, 0.9) 0%, rgba(15, 23, 42, 0.4) 100%); }
        .animated-glow { background: radial-gradient(circle at 20% 50%, rgba(241, 143, 30, 0.15) 0%, transparent 50%); }
        .input-focus-effect:focus-within { box-shadow: 0 0 0 2px rgba(241, 143, 30, 0.2); border-color: #F18F1E; }
    </style>
</head>
<body class="bg-white font-body min-h-screen flex overflow-hidden">
<main class="flex w-full min-h-screen">
    <section class="hidden lg:flex lg:w-7/12 relative overflow-hidden bg-slate-950">
        <img alt="Professional technician" class="absolute inset-0 w-full h-full object-cover grayscale-[0.2] brightness-50" src="https://images.unsplash.com/photo-1581094794329-c8112a89af12?q=80&w=2070&auto=format&fit=crop"/>
        <div class="absolute inset-0 cinematic-overlay"></div>
        <div class="absolute inset-0 animated-glow animate-gradient-pulse"></div>
        <div class="relative z-10 p-20 flex flex-col justify-between h-full w-full">
            <div>
                <div class="inline-flex items-center gap-3 px-4 py-2 bg-white/10 backdrop-blur-md border border-white/20 rounded-full">
                    <span class="w-2 h-2 rounded-full bg-primary-brand animate-pulse"></span>
                    <span class="text-xs font-label uppercase tracking-[0.3em] text-white font-bold">Since 1998</span>
                </div>
            </div>
            <div class="max-w-2xl">
                <h2 class="font-headline text-7xl lg:text-8xl italic font-bold text-white leading-[0.9] tracking-tighter uppercase mb-6">
                    Expertise <br/><span class="text-primary-brand">You Can Trust</span>
                </h2>
                <div class="h-1 w-24 bg-primary-brand mb-8"></div>
                <p class="text-white/60 text-lg max-w-md font-light leading-relaxed">
                    Setting the gold standard in plumbing solutions for over two decades. Precision, reliability, and professional excellence.
                </p>
            </div>
        </div>
    </section>

    <section class="w-full lg:w-5/12 bg-slate-50 flex flex-col justify-center items-center p-8 md:p-16 relative">
        <div class="w-full max-w-md space-y-12">
            <div class="flex flex-col items-center text-center">
                <div class="w-20 h-20 mb-8 bg-white flex items-center justify-center rounded-2xl shadow-xl border border-slate-100 group">
                    <div class="w-14 h-14 border-4 border-primary-brand rounded-xl flex items-center justify-center rotate-3 group-hover:rotate-0 transition-transform duration-500">
                        <span class="font-headline text-4xl text-primary-brand italic font-bold tracking-tighter">Q</span>
                    </div>
                </div>
                <div class="space-y-2">
                    <h1 class="font-headline text-4xl uppercase tracking-widest text-slate-900 font-bold">Administrative Portal</h1>
                    <p class="text-slate-500 font-medium">Secure access for the Quick Solution team</p>
                </div>
            </div>

            <?php if($error): ?>
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded text-red-700 text-sm font-bold shadow-sm">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <div class="bg-white p-2 rounded-3xl shadow-[0_20px_50px_rgba(0,0,0,0.05)] border border-slate-100">
                <form action="login.php" method="POST" class="p-8 md:p-10 space-y-8">
                    <div class="space-y-3">
                        <label class="font-label text-[0.7rem] uppercase tracking-[0.2em] font-bold text-slate-400 ml-1" for="email">Email Address</label>
                        <div class="relative group input-focus-effect rounded-xl transition-all border border-slate-200">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-primary-brand">
                                <span class="material-symbols-outlined text-[20px]">mail</span>
                            </div>
                            <input class="block w-full pl-12 pr-4 py-4 bg-transparent border-none rounded-xl focus:ring-0 text-slate-900 placeholder:text-slate-300 font-medium transition-all outline-none" id="email" name="email" placeholder="admin@quicksolution.com" required type="email"/>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <label class="font-label text-[0.7rem] uppercase tracking-[0.2em] font-bold text-slate-400 ml-1" for="password">Password</label>
                        <div class="relative group input-focus-effect rounded-xl transition-all border border-slate-200">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-primary-brand">
                                <span class="material-symbols-outlined text-[20px]">lock</span>
                            </div>
                            <input class="block w-full pl-12 pr-4 py-4 bg-transparent border-none rounded-xl focus:ring-0 text-slate-900 placeholder:text-slate-300 font-medium transition-all outline-none" id="password" name="password" placeholder="••••••••" required type="password"/>
                        </div>
                    </div>

                    <button class="cta-gradient w-full py-5 text-white font-headline text-xl uppercase tracking-[0.2em] font-bold rounded-xl shadow-lg flex items-center justify-center gap-3 active:scale-[0.98]" type="submit">
                        Login <span class="material-symbols-outlined font-bold">arrow_forward</span>
                    </button>
                </form>
            </div>
        </div>
    </section>
</main>
</body>
</html>