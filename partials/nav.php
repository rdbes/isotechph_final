<?php
$navItems = [
    ['label' => 'Home', 'href' => 'index.php', 'page' => 'Home'],
    ['label' => 'Services', 'href' => 'services.php', 'page' => 'Services'],
    ['label' => 'About', 'href' => 'about.php', 'page' => 'About'],
    ['label' => 'Track Record', 'href' => 'portfolio.php', 'page' => 'Portfolio'],
    ['label' => 'Blog', 'href' => 'blog.php', 'page' => 'Blog'],
    ['label' => 'Contact', 'href' => 'contact.php', 'page' => 'Contact', 'cta' => true],
];

$baseLinkClass = 'block px-4 py-2 rounded-lg transition-all duration-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500';
$activeLinkClass = 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300 shadow-sm';
$inactiveLinkClass = 'text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-800 hover:text-blue-700 dark:hover:text-blue-400';
$ctaLinkClass = 'inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-md bg-blue-700 text-white shadow-md shadow-blue-900/10 hover:bg-blue-800 hover:-translate-y-0.5 dark:bg-blue-600 dark:hover:bg-blue-500 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-blue-400';
$ctaActiveLinkClass = 'inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-md bg-blue-800 text-white shadow-md shadow-blue-900/20 dark:bg-blue-500 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-blue-400';
?>

<nav class="bg-slate-50 dark:bg-slate-900 h-20 shadow-md sticky top-0 z-50 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-5 h-full flex justify-between items-center">
        <a href="index.php"
            class="text-2xl font-extrabold text-blue-700 dark:text-blue-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 rounded">
            ISOTECH<span class="text-red-500">PH</span>
        </a>

        <div class="lg:hidden cursor-pointer space-y-1.5 p-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 rounded"
            id="Hamburger" role="button" tabindex="0" aria-label="Toggle Menu" aria-expanded="false">
            <span class="block w-6 h-0.5 bg-slate-800 dark:bg-slate-200 transition-all duration-300"></span>
            <span class="block w-6 h-0.5 bg-slate-800 dark:bg-slate-200 transition-all duration-300"></span>
            <span class="block w-6 h-0.5 bg-slate-800 dark:bg-slate-200 transition-all duration-300"></span>
        </div>

        <ul class="hidden lg:flex flex-col lg:flex-row absolute lg:static top-20 left-0 w-full lg:w-auto bg-slate-50 dark:bg-slate-900 lg:bg-transparent lg:dark:bg-transparent shadow-xl lg:shadow-none gap-3 lg:gap-4 items-stretch lg:items-center py-6 px-6 lg:py-0 lg:px-0 font-semibold transition-all border-b border-slate-200 dark:border-slate-800 lg:border-none"
            id="NavLinks">
            <?php foreach ($navItems as $item): ?>
                <?php
                $isActive = ($CurrentPage ?? '') === $item['page'];
                $isCta = !empty($item['cta']);
                $linkClass = $isCta
                    ? ($isActive ? $ctaActiveLinkClass : $ctaLinkClass) . " w-full lg:w-auto mt-2 lg:mt-0"
                    : ($baseLinkClass . ' ' . ($isActive ? $activeLinkClass : $inactiveLinkClass));
                ?>
                <li>
                    <a href="<?php echo e($item['href']); ?>"
                        class="<?php echo e($linkClass); ?>">
                        <?php if ($isCta): ?>
                            <i class="fa-solid fa-paper-plane text-sm"></i>
                        <?php endif; ?>
                        <?php echo e($item['label']); ?>
                    </a>
                </li>
            <?php endforeach; ?>
            <li class="pl-0 lg:pl-2 pt-4 lg:pt-0 mt-2 lg:mt-0 border-t border-slate-200 dark:border-slate-800 lg:border-none flex items-center justify-center gap-4 lg:gap-0 lg:justify-start">
                <a href="cms/login.php" aria-label="Admin Login" title="Admin Login"
                    class="text-slate-600 dark:text-slate-300 hover:text-blue-700 dark:hover:text-blue-400 p-2 hover:bg-slate-200 dark:hover:bg-slate-800 hover:scale-105 transition-all flex items-center justify-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 rounded-full">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </a>
                <button id="ThemeToggle" aria-label="Toggle Dark Mode"
                    class="p-2 hover:bg-slate-200 dark:hover:bg-slate-800 hover:scale-105 transition-all flex items-center justify-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 rounded-full lg:ml-2">
                    <img src="assets/img/moon.webp" alt="" id="ThemeIcon" class="w-5 h-5" />
                </button>
            </li>
        </ul>
    </div>
</nav>
