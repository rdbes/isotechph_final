<?php
$PageTitle = "ISO Consulting Services | ISOTECHPH";
$MetaDescription = "Explore ISOTECHPH consulting services for ISO 9001, ISO 14001, ISO 45001, and Data Privacy compliance.";
$OgImage = "corporate.webp";
$CurrentPage = "Services";

require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/nav.php';

$faq_items = db_fetch_all("SELECT * FROM faqs ORDER BY display_order ASC, id DESC", [
    ['question' => 'How long does ISO certification preparation take?', 'answer' => 'Most projects take several weeks to a few months depending on scope, existing documents, and team availability.'],
    ['question' => 'Can you help with internal audits?', 'answer' => 'Yes. We support internal audit planning, checklist preparation, auditor training, findings, and corrective action tracking.'],
    ['question' => 'Do you only handle ISO 9001?', 'answer' => 'No. We also support ISO 14001, ISO 45001, and Data Privacy compliance readiness.'],
]);
$fallback_services = [
    [
        'icon_class' => 'fa-award',
        'title' => 'ISO 9001 Quality Management',
        'description' => 'Build a practical quality management system with controlled documentation, measurable objectives, internal audits, and corrective action workflows.',
    ],
    [
        'icon_class' => 'fa-leaf',
        'title' => 'ISO 14001 Environmental Management',
        'description' => 'Identify environmental aspects, compliance obligations, operational controls, and improvement programs that auditors can verify.',
    ],
    [
        'icon_class' => 'fa-helmet-safety',
        'title' => 'ISO 45001 Occupational Health & Safety',
        'description' => 'Strengthen hazard identification, risk controls, incident reporting, emergency preparedness, and worker participation.',
    ],
    [
        'icon_class' => 'fa-shield-halved',
        'title' => 'Data Privacy Compliance',
        'description' => 'Prepare privacy notices, data maps, breach response processes, and accountability evidence aligned with RA 10173.',
    ],
];
$services = [];
$services = db_fetch_all("SELECT * FROM service_cards ORDER BY display_order ASC, id ASC", $fallback_services);
?>

<?php render_hero(
    $content,
    'services_hero_image',
    'assets/img/corporate.webp',
    'services_hero_headline',
    'ISO Consulting Services',
    'services_hero_subheadline',
    'Practical support for ISO 9001, ISO 14001, ISO 45001, and Data Privacy compliance, built around clear evidence and audit-ready systems.',
    'min-h-[25vh] py-10'
); ?>

<main class="py-20 bg-white dark:bg-slate-900 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-5">
        <?php render_section_heading('Consulting Services', 'Choose the compliance path your organization needs most.', 'mb-16'); ?>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($services as $service): ?>
                <article class="bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg p-7 shadow-sm hover:-translate-y-1 hover:shadow-lg transition-all duration-300">
                    <div class="w-12 h-12 rounded-full bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center text-blue-700 dark:text-blue-400 text-xl mb-5">
                        <i class="fa-solid <?php echo e($service['icon_class'] ?: 'fa-award'); ?>"></i>
                    </div>
                    <h2 class="text-xl font-extrabold text-slate-900 dark:text-white mb-3"><?php echo e($service['title']); ?></h2>
                    <p class="text-sm leading-relaxed text-slate-600 dark:text-slate-400"><?php echo e($service['description']); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</main>

<section class="py-20 bg-slate-50 dark:bg-slate-950 transition-colors duration-300">
    <div class="max-w-4xl mx-auto px-5">
        <?php render_section_heading('Service FAQs', 'Answers that apply across our certification and compliance programs.'); ?>
        <?php render_accordion($faq_items, 'question', 'answer'); ?>
        <div class="text-center mt-8">
            <a href="contact.php" class="inline-block px-8 py-4 bg-blue-700 hover:bg-blue-800 text-white rounded-md font-semibold transition-colors duration-300 shadow-lg focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-blue-400">
                Schedule a Free Consultation
            </a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
