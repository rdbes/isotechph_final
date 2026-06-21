<?php
require_once __DIR__ . '/partials/session.php';
cms_session_start();

require __DIR__ . '/database/db.php';

if (!cms_is_authenticated()) {
    header('Location: login.php');
    exit;
}

if (!$conn instanceof mysqli) {
    die('CMS database is not connected. Check the DigitalOcean DB environment variables, SSL mode, and schema import.');
}

$view = $_GET['view'] ?? 'home';
$tab  = $_GET['tab']  ?? 'hero';

$content = [];
$res = mysqli_query($conn, "SELECT content_key, content_value FROM site_content");
while ($row = mysqli_fetch_assoc($res)) {
    $content[$row['content_key']] = $row['content_value'];
}

$saved   = isset($_GET['saved']);
$deleted = isset($_GET['deleted']);



$authToken = cms_auth_token();
$authQuery = $authToken !== '' ? '&auth=' . urlencode($authToken) : '';

$nav = [
    'home' => [
        'label' => 'Home',
        'icon' => 'fa-house',
        'tabs'  => [
            'hero'      => ['label' => 'Hero & Stats', 'icon' => 'fa-star'],
            'checklist' => ['label' => 'Checklist',    'icon' => 'fa-list-check'],
            'gallery'   => ['label' => 'Gallery',      'icon' => 'fa-images'],
            'faqs'      => ['label' => 'FAQs',         'icon' => 'fa-circle-question'],
        ],
    ],
    'services' => [
        'label' => 'Services',
        'icon' => 'fa-clipboard-check',
        'tabs'  => [
            'hero'  => ['label' => 'Hero',          'icon' => 'fa-flag'],
            'cards' => ['label' => 'Service Cards', 'icon' => 'fa-list-check'],
        ],
    ],
    'about' => [
        'label' => 'About',
        'icon' => 'fa-users',
        'tabs'  => [
            'hero'        => ['label' => 'Hero & Timeline',  'icon' => 'fa-flag'],
            'team'        => ['label' => 'Team',             'icon' => 'fa-user-group'],
            'commitments' => ['label' => 'Commitments',      'icon' => 'fa-handshake'],
            'logos'       => ['label' => 'Compliance Logos', 'icon' => 'fa-certificate'],
        ],
    ],
    'portfolio' => [
        'label' => 'Portfolio',
        'icon' => 'fa-briefcase',
        'tabs'  => [
            'hero'         => ['label' => 'Hero',         'icon' => 'fa-rocket'],
            'projects'     => ['label' => 'Projects',     'icon' => 'fa-folder-open'],
            'testimonials' => ['label' => 'Testimonials', 'icon' => 'fa-comments'],
            'clients'      => ['label' => 'Client Logos', 'icon' => 'fa-building'],
        ],
    ],
    'blog' => [
        'label' => 'Blog',
        'icon' => 'fa-newspaper',
        'tabs'  => [
            'hero'  => ['label' => 'Hero',  'icon' => 'fa-flag'],
            'posts' => ['label' => 'Posts', 'icon' => 'fa-pen-to-square'],
        ],
    ],
    'contact' => [
        'label' => 'Contact',
        'icon' => 'fa-envelope',
        'tabs'  => [
            'hero'    => ['label' => 'Hero',            'icon' => 'fa-address-card'],
            'details' => ['label' => 'Contact Details', 'icon' => 'fa-phone'],
            'inbox'   => ['label' => 'Lead Inbox',      'icon' => 'fa-inbox'],
        ],
    ],
    'feedback' => [
        'label' => 'Feedback',
        'icon' => 'fa-star-half-stroke',
        'tabs'  => [
            'surveys' => ['label' => 'Survey Results', 'icon' => 'fa-chart-pie'],
        ],
    ],
];

if (!isset($nav[$view])) {
    $view = 'home';
}

if (!isset($nav[$view]['tabs'][$tab])) {
    $tab = array_key_first($nav[$view]['tabs']);
}

$PageTitle = 'CMS Dashboard — ISOTECHPH';
require __DIR__ . '/../partials/document-head.php';
?>

<body class="font-inter text-slate-800 bg-slate-50 dark:bg-slate-950 dark:text-slate-200 transition-colors duration-300">

<div class="min-h-screen bg-slate-50 dark:bg-slate-950 transition-colors duration-300">

    <aside class="fixed inset-y-0 left-0 w-72 bg-slate-900 dark:bg-slate-950 border-r border-transparent dark:border-slate-800 flex flex-col overflow-hidden shadow-lg z-20 transition-colors duration-300">
        <div class="px-6 pt-8 pb-5 border-b border-slate-800">
            <span class="text-2xl font-black text-blue-400">
                ISOTECH<span class="text-red-400">PH</span>
            </span>
            <p class="text-xs text-slate-500 mt-2 uppercase tracking-widest font-bold">
                Content Manager
            </p>
        </div>

        <nav id="CmsSidebarNav" class="flex-1 px-4 py-6 overflow-y-auto space-y-4">
            <?php foreach ($nav as $page => $page_data): ?>
                <?php $isPageActive = $view === $page; ?>
                <div>
                    <a href="dashboard.php?view=<?= $page ?>&tab=<?= array_key_first($page_data['tabs']) ?><?= $authQuery ?>"
                        class="flex items-center gap-4 px-4 py-3 rounded-xl text-sm font-bold no-underline transition-all duration-150 border <?= $isPageActive ? 'text-white bg-slate-800 border-slate-700 shadow-inner' : 'text-slate-400 border-transparent hover:text-slate-200 hover:bg-slate-800/80 hover:border-slate-700/60' ?>"
                        <?= $isPageActive ? 'aria-current="page"' : '' ?>>
                        <i class="fa-solid <?= $page_data['icon'] ?> w-5 text-center text-lg <?= $isPageActive ? 'text-blue-300' : 'text-slate-500' ?>"></i>
                        <span class="truncate"><?= $page_data['label'] ?></span>
                    </a>
                    <div class="mt-2 space-y-1 border-l border-slate-800 ml-5 pl-3">
                        <?php foreach ($page_data['tabs'] as $tab_key => $tab_data): ?>
                            <?php $isTabActive = $isPageActive && $tab === $tab_key; ?>
                            <a href="dashboard.php?view=<?= $page ?>&tab=<?= $tab_key ?><?= $authQuery ?>"
                                class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm no-underline transition-all duration-150 <?= $isTabActive ? 'text-blue-200 bg-blue-500/20 font-bold shadow-sm' : 'text-slate-500 font-medium hover:text-slate-300 hover:bg-white/5' ?>"
                                <?= $isTabActive ? 'aria-current="page"' : '' ?>>
                                <i class="fa-solid <?= $tab_data['icon'] ?> w-4 text-center text-sm <?= $isTabActive ? 'text-blue-300' : 'text-slate-600' ?>"></i>
                                <span class="truncate"><?= $tab_data['label'] ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </nav>

        <div class="p-5 border-t border-slate-800 flex flex-col gap-2">
            <a href="../index.php" target="_blank" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-slate-400 hover:text-slate-200 hover:bg-slate-800 transition-all duration-150 no-underline">
                <i class="fa-solid fa-arrow-up-right-from-square w-5 text-center text-base text-slate-500"></i>
                View Live Site
            </a>
            <div class="flex items-center gap-2">
                <button id="ThemeToggle" type="button" data-icon-base="../assets/img/" aria-label="Toggle dark mode"
                    class="w-12 h-12 shrink-0 rounded-xl flex items-center justify-center text-slate-400 hover:text-slate-200 hover:bg-slate-800 transition-all duration-150 border-0 bg-transparent cursor-pointer">
                    <img src="../assets/img/moon.webp" alt="" id="ThemeIcon" class="w-5 h-5" />
                </button>
                <a href="logout.php" class="flex-1 flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-red-400 hover:bg-red-500/10 transition-all duration-150 no-underline">
                    <i class="fa-solid fa-right-from-bracket w-5 text-center text-base"></i>
                    Log Out
                </a>
            </div>
        </div>
    </aside>

    <main class="cms-main ml-72 py-10 px-12 overflow-x-hidden min-w-0 transition-colors duration-300">

        <?php if ($saved): ?>
            <div class="flex items-center gap-3 px-5 py-4 rounded-xl text-sm font-bold mb-8 bg-green-50 dark:bg-green-900/30 border border-green-300 dark:border-green-800 text-green-700 dark:text-green-400 shadow-sm transition-colors duration-300">
                <i class="fa-solid fa-circle-check text-lg"></i> Changes saved.
            </div>
        <?php elseif ($deleted): ?>
            <div class="flex items-center gap-3 px-5 py-4 rounded-xl text-sm font-bold mb-8 bg-amber-50 dark:bg-amber-900/30 border border-amber-300 dark:border-amber-800 text-amber-900 dark:text-amber-400 shadow-sm transition-colors duration-300">
                <i class="fa-solid fa-trash-can text-lg"></i> Item removed.
            </div>
        <?php endif; ?>

        <?php
        
        if (array_key_exists($view, $nav)) {
            $partial = __DIR__ . '/partials/' . $view . '.php';
            if (file_exists($partial)) require $partial;
        } else {
            echo '<div class="text-red-500 font-bold">Error: Invalid view specified.</div>';
        }
        ?>
    </main>

</div>

<style>
    .cms-main > .space-y-8 > div:first-child {
        position: sticky;
        top: 0;
        z-index: 15;
        margin-top: -1rem;
        padding-top: 1rem;
        background: rgb(248 250 252 / 0.94);
        backdrop-filter: blur(14px);
    }

    .dark .cms-main > .space-y-8 > div:first-child {
        background: rgb(2 6 23 / 0.94);
    }

    #CmsSidebarNav {
        scrollbar-width: thin;
        scrollbar-color: #334155 #0f172a;
    }

    #CmsSidebarNav::-webkit-scrollbar {
        width: 10px;
    }

    #CmsSidebarNav::-webkit-scrollbar-track {
        background: #0f172a;
    }

    #CmsSidebarNav::-webkit-scrollbar-thumb {
        background: #334155;
        border: 2px solid #0f172a;
        border-radius: 999px;
    }

    #CmsSidebarNav::-webkit-scrollbar-thumb:hover {
        background: #475569;
    }
</style>

<script>
    (function() {
        const sidebarNav = document.getElementById('CmsSidebarNav');
        if (!sidebarNav) return;

        const storageKey = 'isotechph.cms.sidebar.scrollTop';
        const savedScrollTop = sessionStorage.getItem(storageKey);

        if (savedScrollTop !== null) {
            sidebarNav.scrollTop = Number(savedScrollTop);
        }

        sidebarNav.addEventListener('scroll', function() {
            sessionStorage.setItem(storageKey, String(sidebarNav.scrollTop));
        }, { passive: true });

        sidebarNav.querySelectorAll('a[href]').forEach(function(link) {
            link.addEventListener('click', function() {
                sessionStorage.setItem(storageKey, String(sidebarNav.scrollTop));
            });
        });
    })();
</script>
<script src="../assets/app.js"></script>
</body>

</html>
