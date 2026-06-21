<?php
$PageTitle = "ISO Updates & Compliance Tips | ISOTECHPH";
$MetaDescription = "Read practical ISO certification tips, audit readiness guidance, and compliance updates from ISOTECHPH.";
$OgImage = "classroom.webp";
$CurrentPage = "Blog";

require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/nav.php';

$posts = db_fetch_all("SELECT * FROM blog_posts WHERE is_published = 1 ORDER BY display_order ASC, published_at DESC, id DESC", [
    [
        'title' => 'How to Prepare for an ISO 9001 Internal Audit',
        'excerpt' => 'A practical checklist for organizing evidence before your internal audit.',
        'body' => 'Start with your process map, quality policy, objectives, document control list, risk register, and corrective action log. Assign process owners before the audit date and make sure each owner can explain the evidence behind their process controls.',
        'published_at' => '2026-05-11 09:00:00',
    ],
    [
        'title' => 'Why Corrective Actions Matter After Certification',
        'excerpt' => 'Certification is only the starting point. Corrective actions keep the system alive.',
        'body' => 'A strong corrective action process helps your organization identify root causes, assign owners, verify effectiveness, and prevent repeat findings. Auditors look for evidence that improvements are completed and reviewed, not just documented.',
        'published_at' => '2026-05-12 09:00:00',
    ],
]);
?>

<?php render_hero(
    $content,
    'blog_hero_image',
    'assets/img/classroom.webp',
    'blog_hero_headline',
    'ISO Insights & Updates',
    'blog_hero_subheadline',
    'Short, practical articles on certification readiness, internal audits, corrective actions, and compliance trends for Philippine organizations.',
    'min-h-[25vh] py-10'
); ?>

<main class="py-20 bg-white dark:bg-slate-900 transition-colors duration-300">
    <div class="max-w-5xl mx-auto px-5">
        <?php render_section_heading('Latest Articles', 'Useful updates for quality, safety, environment, and privacy compliance.'); ?>

        <?php if (!empty($posts)): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <?php foreach ($posts as $post): ?>
                    <article class="border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 rounded-lg p-7 shadow-sm hover:-translate-y-1 hover:shadow-lg transition-all duration-300">
                        <p class="text-xs font-bold uppercase tracking-widest text-blue-700 dark:text-blue-400 mb-3">
                            <?php echo e(date('M d, Y', strtotime($post['published_at']))); ?>
                        </p>
                        <h2 class="text-2xl font-extrabold text-slate-900 dark:text-white mb-3">
                            <?php echo e($post['title']); ?>
                        </h2>
                        <p class="text-slate-600 dark:text-slate-400 mb-5">
                            <?php echo e($post['excerpt'] ?: substr(strip_tags($post['body']), 0, 150) . '...'); ?>
                        </p>
                        <details class="group">
                            <summary class="cursor-pointer text-blue-700 dark:text-blue-400 font-bold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 rounded">
                                Read article
                            </summary>
                            <div class="mt-5 pt-5 border-t border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 leading-relaxed whitespace-pre-line">
                                <?php echo e($post['body']); ?>
                            </div>
                        </details>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center border border-dashed border-slate-300 dark:border-slate-700 rounded-lg p-12 bg-slate-50 dark:bg-slate-800">
                <i class="fa-regular fa-newspaper text-5xl text-slate-300 dark:text-slate-600 mb-4"></i>
                <p class="font-bold text-slate-700 dark:text-slate-300">No blog posts published yet.</p>
                <p class="text-slate-500 dark:text-slate-400 mt-1">New ISO tips and updates will appear here soon.</p>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
