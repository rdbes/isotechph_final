<?php
require_once __DIR__ . '/partials/session.php';
cms_session_start();

require_once __DIR__ . '/database/db.php';

if (cms_restore_auth_from_cookie()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (!$conn instanceof mysqli) {
        $error = 'CMS database is not connected. Check DigitalOcean DB environment variables and schema import.';
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, username, password FROM admins WHERE username = ? LIMIT 1");

        mysqli_stmt_bind_param($stmt, "s", $username);

        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $admin  = mysqli_fetch_assoc($result);

        if ($admin && password_verify($password, $admin['password'])) {
            session_regenerate_id(true);

            $_SESSION['admin_id']   = $admin['id'];
            $_SESSION['admin_name'] = $admin['username'];
            cms_set_auth_cookie((int)$admin['id'], $admin['username']);

            mysqli_stmt_close($stmt);
            mysqli_close($conn);

            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Invalid username or password.';
        }

        if (isset($stmt)) {
            mysqli_stmt_close($stmt);
        }
    }
}

$PageTitle = "Admin Login — ISOTECHPH";
require __DIR__ . '/../partials/document-head.php';
?>

<body class="font-inter text-slate-800 bg-slate-50 dark:bg-slate-950 dark:text-slate-200 transition-colors duration-300 flex flex-col min-h-screen">

<main class="flex-grow flex flex-col items-center justify-center p-5 w-full transition-colors duration-300">
    <div class="bg-white dark:bg-slate-900 p-10 rounded-2xl shadow-2xl w-full max-w-md border border-slate-200 dark:border-slate-800 transition-colors duration-300 relative overflow-hidden">

        <div class="absolute top-0 left-0 w-full h-1.5 bg-blue-600 dark:bg-blue-500"></div>

        <div class="text-center mb-8 mt-2">
            <h1 class="text-3xl font-extrabold text-blue-700 dark:text-blue-500">ISOTECH<span class="text-red-500">PH</span></h1>
            <p class="text-slate-500 dark:text-slate-400 mt-1 text-sm font-semibold tracking-wide uppercase">Content Management</p>
        </div>

        <div class="flex bg-slate-100 dark:bg-slate-800/50 p-1 rounded-xl mb-8 border border-slate-200 dark:border-slate-700 transition-colors duration-300">
            <div class="flex-1 text-center py-2.5 text-sm font-bold rounded-lg bg-white dark:bg-slate-700 text-blue-700 dark:text-white shadow-sm border border-slate-200 dark:border-slate-600 transition-all">
                Log In
            </div>
            <a href="register.php" class="flex-1 text-center py-2.5 text-sm font-semibold rounded-lg text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-200/50 dark:hover:bg-slate-700/50 transition-all">
                Register
            </a>
        </div>

        <?php if ($error): ?>
            <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800/50 text-red-700 dark:text-red-400 rounded-xl text-sm font-bold text-center flex items-center justify-center gap-2">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-5">
            <div>
                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Username</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <input type="text" name="username" required autofocus
                        class="w-full pl-10 pr-4 py-3 border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-white rounded-xl focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:focus:ring-blue-500/20 transition-all duration-200">
                </div>
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-lock"></i>
                    </div>
                    <input type="password" name="password" required
                        class="w-full pl-10 pr-4 py-3 border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-white rounded-xl focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:focus:ring-blue-500/20 transition-all duration-200">
                </div>
            </div>
            <button type="submit"
                class="w-full py-3.5 mt-2 bg-blue-600 hover:bg-blue-700 dark:bg-blue-600 dark:hover:bg-blue-500 text-white font-bold rounded-xl shadow-md transition-all active:scale-[0.98] flex items-center justify-center gap-2">
                <span>Access Dashboard</span>
                <i class="fa-solid fa-arrow-right-to-bracket"></i>
            </button>
        </form>

        <div class="mt-8 text-center border-t border-slate-100 dark:border-slate-800 pt-6">
            <a href="../index.php" class="text-sm font-semibold text-slate-500 hover:text-blue-600 dark:text-slate-400 dark:hover:text-blue-400 transition-colors">
                &larr; Back to Main Site
            </a>
        </div>
    </div>
</main>

<script src="../assets/app.js"></script>
</body>

</html>
