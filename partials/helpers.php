<?php

if (!function_exists('e')) {
    function e($value): string
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('content_value')) {
    function content_value(array $content, string $key, string $default = ''): string
    {
        $value = $content[$key] ?? '';
        return $value !== '' ? $value : $default;
    }
}

if (!function_exists('db_is_connected')) {
    function db_is_connected(): bool
    {
        global $conn;
        return isset($conn) && $conn instanceof mysqli;
    }
}

if (!function_exists('db_query')) {
    function db_query(string $sql)
    {
        if (!db_is_connected()) {
            return false;
        }

        global $conn;
        return mysqli_query($conn, $sql);
    }
}

if (!function_exists('db_fetch_all')) {
    function db_fetch_all(string $sql, array $fallback = []): array
    {
        $result = db_query($sql);
        if (!$result) {
            return $fallback;
        }

        $rows = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }

        return $rows;
    }
}

if (!function_exists('db_close')) {
    function db_close(): void
    {
        global $conn;
        if ($conn instanceof mysqli) {
            mysqli_close($conn);
        }
    }
}

if (!function_exists('render_hero')) {
    function render_hero(
        array $content,
        string $imageKey,
        string $fallbackImage,
        string $headlineKey,
        string $headlineDefault,
        string $subheadlineKey,
        string $subheadlineDefault,
        string $class = 'min-h-[25vh] py-10',
        string $extraStyle = '',
        string $headingClass = 'text-4xl md:text-5xl font-extrabold mb-4 leading-tight',
        string $paragraphClass = 'text-lg md:text-xl text-slate-200',
        string $ctaHtml = '',
        string $overlay = 'rgba(0, 0, 0, 0.7)'
    ): void {
        $backgroundImage = content_value($content, $imageKey, $fallbackImage);
        $style = "background-image: linear-gradient($overlay, $overlay), url('" . e($backgroundImage) . "');";
        if ($extraStyle !== '') {
            $style .= ' ' . $extraStyle;
        }
        ?>
        <header class="relative bg-cover bg-center text-center text-white flex items-center <?php echo e($class); ?>"
            style="<?php echo $style; ?>">
            <div class="max-w-3xl mx-auto px-5">
                <h1 class="<?php echo e($headingClass); ?>">
                    <?php echo e(content_value($content, $headlineKey, $headlineDefault)); ?>
                </h1>
                <p class="<?php echo e($paragraphClass); ?>">
                    <?php echo e(content_value($content, $subheadlineKey, $subheadlineDefault)); ?>
                </p>
                <?php echo $ctaHtml; ?>
            </div>
        </header>
        <?php
    }
}

if (!function_exists('render_section_heading')) {
    function render_section_heading(string $title, string $subtitle = '', string $class = 'mb-12'): void
    {
        ?>
        <div class="text-center <?php echo e($class); ?>">
            <h2 class="text-3xl font-extrabold mb-4 text-slate-900 dark:text-white"><?php echo e($title); ?></h2>
            <?php if ($subtitle !== ''): ?>
                <p class="text-slate-600 dark:text-slate-400"><?php echo e($subtitle); ?></p>
            <?php endif; ?>
        </div>
        <?php
    }
}

if (!function_exists('render_accordion')) {
    function render_accordion($items, string $titleColumn, string $bodyColumn): void
    {
        if ($items instanceof mysqli_result) {
            $rows = [];
            while ($item = mysqli_fetch_assoc($items)) {
                $rows[] = $item;
            }
        } else {
            $rows = is_array($items) ? $items : [];
        }
        ?>
        <div class="border border-slate-300 dark:border-slate-700 rounded-lg overflow-hidden shadow-sm">
            <?php foreach ($rows as $item): ?>
                <div class="border-b border-slate-300 dark:border-slate-700 last:border-none">
                    <button aria-expanded="false"
                        class="accordion-header w-full text-left px-6 py-5 bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors flex justify-between items-center gap-5 font-bold text-lg text-slate-800 dark:text-slate-200 focus-visible:outline-none focus-visible:ring-inset focus-visible:ring-2 focus-visible:ring-blue-500 [&.active]:text-blue-700 dark:[&.active]:text-blue-400 [&.active]:bg-blue-50 dark:[&.active]:bg-slate-700 [&.active_.icon]:rotate-45">
                        <span><?php echo e($item[$titleColumn] ?? ''); ?></span>
                        <span aria-hidden="true" class="icon transition-transform duration-300 text-2xl font-light shrink-0">+</span>
                    </button>
                    <div class="accordion-content max-h-0 overflow-hidden transition-all duration-300 bg-white dark:bg-slate-900">
                        <p class="p-6 text-slate-600 dark:text-slate-400 border-t border-slate-100 dark:border-slate-700">
                            <?php echo e($item[$bodyColumn] ?? ''); ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php
    }
}
