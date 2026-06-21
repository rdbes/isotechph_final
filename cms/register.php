<?php
require_once __DIR__ . '/database/db.php';

$registrationEnabled = strtolower(env_config('ENABLE_REGISTRATION', 'false')) === 'true';

if (!$registrationEnabled) {
    http_response_code(403);
    $PageTitle = "Registration Disabled — ISOTECHPH";
    require __DIR__ . '/../partials/document-head.php';
    ?>

    <body class="font-inter text-slate-800 bg-slate-50 dark:bg-slate-950 dark:text-slate-200 transition-colors duration-300 flex flex-col min-h-screen">
        <main class="flex-grow flex flex-col items-center justify-center p-5 w-full transition-colors duration-300">
            <div class="bg-white dark:bg-slate-900 p-10 rounded-2xl shadow-2xl w-full max-w-md border border-slate-200 dark:border-slate-800 transition-colors duration-300 text-center">
                <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white mb-3">Admin Registration Disabled</h1>
                <p class="text-slate-500 dark:text-slate-400 mb-8">Registration is currently turned off in the site configuration.</p>
                <a href="login.php" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-md transition-all">
                    <i class="fa-solid fa-arrow-right-to-bracket"></i>
                    Go to Login
                </a>
            </div>
        </main>
        <script src="../assets/app.js"></script>
    </body>

    </html>
    <?php
    exit;
}

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $message = 'Please fill in both fields.';
        $messageType = 'error';
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare($conn, "INSERT INTO admins (username, password) VALUES (?, ?)");

        mysqli_stmt_bind_param($stmt, "ss", $username, $hashed);

        if (mysqli_stmt_execute($stmt)) {
            $message = 'Admin account created! You can now log in.';
            $messageType = 'success';
        } else {
            $message = 'Error: That username may already exist.';
            $messageType = 'error';
        }

        mysqli_stmt_close($stmt);
    }
}

$PageTitle = "Register Admin — ISOTECHPH";
require __DIR__ . '/../partials/document-head.php';
?>

<body class="font-inter text-slate-800 bg-slate-50 dark:bg-slate-950 dark:text-slate-200 transition-colors duration-300 flex flex-col min-h-screen">

<main class="flex-grow flex flex-col items-center justify-center p-5 w-full transition-colors duration-300">
    <div class="bg-white dark:bg-slate-900 p-10 rounded-2xl shadow-2xl w-full max-w-md border border-slate-200 dark:border-slate-800 transition-colors duration-300 relative overflow-hidden">

        <div class="absolute top-0 left-0 w-full h-1.5 bg-green-500 dark:bg-green-600"></div>

        <div class="text-center mb-8 mt-2">
            <h1 class="text-3xl font-extrabold text-blue-700 dark:text-blue-500">ISOTECH<span class="text-red-500">PH</span></h1>
            <p class="text-slate-500 dark:text-slate-400 mt-1 text-sm font-semibold tracking-wide uppercase">Content Management</p>
        </div>

        <div class="flex bg-slate-100 dark:bg-slate-800/50 p-1 rounded-xl mb-8 border border-slate-200 dark:border-slate-700 transition-colors duration-300">
            <a href="login.php" class="flex-1 text-center py-2.5 text-sm font-semibold rounded-lg text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-200/50 dark:hover:bg-slate-700/50 transition-all">
                Log In
            </a>
            <div class="flex-1 text-center py-2.5 text-sm font-bold rounded-lg bg-white dark:bg-slate-700 text-green-700 dark:text-white shadow-sm border border-slate-200 dark:border-slate-600 transition-all">
                Register
            </div>
        </div>

        <?php if ($message): ?>
            <div class="mb-6 p-4 rounded-xl text-sm font-bold text-center flex items-center justify-center gap-2 
                <?php echo $messageType === 'success'
                    ? 'bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800/50 text-green-700 dark:text-green-400'
                    : 'bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800/50 text-red-700 dark:text-red-400'; ?>">
                <i class="fa-solid <?php echo $messageType === 'success' ? 'fa-circle-check' : 'fa-triangle-exclamation'; ?>"></i>
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-5">
            <div>
                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">New Username</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-user-plus"></i>
                    </div>
                    <input type="text" name="username" required autofocus
                        class="w-full pl-10 pr-4 py-3 border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-white rounded-xl focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:focus:ring-blue-500/20 transition-all duration-200">
                </div>
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Secure Password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-key"></i>
                    </div>
                    <input type="password" name="password" required
                        class="w-full pl-10 pr-4 py-3 border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-white rounded-xl focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:focus:ring-blue-500/20 transition-all duration-200">
                </div>
            </div>
            <button type="submit"
                class="w-full py-3.5 mt-2 bg-green-600 hover:bg-green-700 dark:bg-green-600 dark:hover:bg-green-500 text-white font-bold rounded-xl shadow-md transition-all active:scale-[0.98] flex items-center justify-center gap-2">
                <span>Create Account</span>
                <i class="fa-solid fa-check"></i>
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
