<?php

session_start();

require_once "../includes/config.php";

if(isset($_SESSION['admin_login'])){
    header("Location: " . BASE_URL . "admin/dashboard.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| LOGO
|--------------------------------------------------------------------------
*/

$logoFiles = glob(
    __DIR__ . '/../uploads/settings/logo/*.{jpg,jpeg,png,webp,gif,svg}',
    GLOB_BRACE
);

$logoUrl = '';

if (!empty($logoFiles)) {

    $logoFile = $logoFiles[0];

    $logoUrl =
        BASE_URL .
        'uploads/settings/logo/' .
        rawurlencode(
            basename($logoFile)
        );
}

/*
|--------------------------------------------------------------------------
| FAVICON
|--------------------------------------------------------------------------
*/

$faviconFiles = glob(
    __DIR__ . '/../uploads/settings/favicon/*.{png,ico,jpg,jpeg,webp,svg}',
    GLOB_BRACE
);

$faviconUrl = '';

if ($faviconFiles !== false && !empty($faviconFiles)) {

    $faviconFilename = basename($faviconFiles[0]);

    $faviconUrl =
        BASE_URL .
        'uploads/settings/favicon/' .
        rawurlencode($faviconFilename);
}

?>
<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Admin Login</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<!-- FAVICON -->
    <?php if (!empty($faviconUrl)): ?>

    <link
        rel="icon"
        href="<?= htmlspecialchars($faviconUrl) ?>?v=<?= time() ?>"
    >

    <?php endif; ?>

<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin-login.css">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            DEFAULT: '#2563EB',
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563EB',
                            700: '#1d4ed8',
                        },
                        secondary: {
                            DEFAULT: '#06B6D4',
                            500: '#06B6D4',
                            600: '#0891b2',
                        },
                        accent: {
                            DEFAULT: '#14B8A6',
                            500: '#14B8A6',
                            600: '#0d9488',
                        },
                        darkbg: '#0F172A',
                        darkcard: '#1E293B',
                    },
                    animation: {
                        'float-slow': 'float 8s ease-in-out infinite',
                        'float-reverse': 'floatReverse 10s ease-in-out infinite',
                        'pulse-glow': 'pulseGlow 3s ease-in-out infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px) rotate(0deg)' },
                            '50%': { transform: 'translateY(-25px) rotate(5deg)' },
                        },
                        floatReverse: {
                            '0%, 100%': { transform: 'translateY(0px) rotate(0deg)' },
                            '50%': { transform: 'translateY(25px) rotate(-5deg)' },
                        },
                        pulseGlow: {
                            '0%, 100%': { opacity: '0.4', transform: 'scale(1)' },
                            '50%': { opacity: '0.8', transform: 'scale(1.05)' },
                        }
                    }
                }
            }
        }
    </script>

</head>

<body id="body" class="font-sans overflow-hidden bg-slate-100">

<div class="room">

    <div class="wire"></div>

    <div class="lamp" id="lamp">

        <i class="fa-solid fa-lightbulb"></i>

    </div>

    <h2 class="title">
        Turn On The Light
    </h2>

    <p class="subtitle">
        Click the lamp to continue
    </p>

</div>

<div id="loginCard" class="login-card opacity-0 pointer-events-none translate-y-10 transition-all duration-700 fixed left-1/2 top-1/2 -z-10 w-[420px] max-w-[92%] -translate-x-1/2 -translate-y-1/2 rounded-3xl border border-white/30 bg-white/40 backdrop-blur-2xl shadow-2xl p-8">

<h1 class="text-4xl font-extrabold text-center mb-8">

Administrator

</h1>

<?php if(isset($_SESSION['login_error'])): ?>

<div class="mb-5 rounded-xl bg-red-100 text-red-600 p-4 text-center">

    <?= $_SESSION['login_error']; ?>

</div>

<?php unset($_SESSION['login_error']); ?>

<?php endif; ?>

<form action="login.php" method="POST" class="space-y-5">

<div class="relative">

<i class="fa-solid fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>

<input

type="email"

name="email"

placeholder="Email"

required

class="w-full rounded-2xl bg-white/70 py-4 pl-12 pr-4 outline-none ring-1 ring-slate-200 focus:ring-2 focus:ring-primary">

</div>

<div class="relative">

<i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>

<input type="password" id="password" name="password" placeholder="Password" required class="w-full rounded-2xl bg-white/70 py-4 pl-12 pr-12 outline-none ring-1 ring-slate-200 focus:ring-2 focus:ring-primary">

<button type="button" id="togglePassword" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-500 hover:text-primary">

<i class="fa-solid fa-eye"></i>

</button>

</div>

<button type="submit" class="w-full rounded-2xl bg-primary py-4 font-semibold text-white transition hover:bg-primary-700 hover:scale-[1.02]">

Login

</button>

</form>

</div>

<script src="<?= BASE_URL ?>assets/js/admin.js"></script>

</body>
</html>