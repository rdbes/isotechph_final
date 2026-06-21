<?php


$PageTitle = "ISO Consultants Philippines | 100% Audit Success Rate";
$MetaDescription = "Premier ISO consulting firm in the Philippines. We specialize in ISO 9001, 14001, 45001, and Data Privacy compliance with a verified 100% first-pass rate.";
$OgImage = "hero.webp";
$CurrentPage = "Home";

require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/nav.php';

$gallery_items = db_fetch_all("SELECT * FROM gallery ORDER BY display_order ASC, id DESC", [
    ['image_path' => 'assets/img/inspection.webp', 'title' => 'Factory Inspection', 'subtitle' => 'On-site process review', 'category' => 'audit'],
    ['image_path' => 'assets/img/classroom.webp', 'title' => 'Internal Auditor Training', 'subtitle' => 'Practical team workshop', 'category' => 'training'],
    ['image_path' => 'assets/img/safety.webp', 'title' => 'Safety Walkthrough', 'subtitle' => 'ISO 45001 hazard review', 'category' => 'audit'],
    ['image_path' => 'assets/img/corporate.webp', 'title' => 'Management Review', 'subtitle' => 'Leadership compliance session', 'category' => 'training'],
]);
$checklist_items = db_fetch_all("SELECT * FROM audit_checklist ORDER BY display_order ASC, id ASC", [
    ['category' => 'leadership', 'item_text' => 'We have a documented Quality/Safety/Privacy Policy.'],
    ['category' => 'leadership', 'item_text' => 'Top management has assigned specific roles and responsibilities.'],
    ['category' => 'operations', 'item_text' => 'Standard Operating Procedures are documented and updated.'],
    ['category' => 'operations', 'item_text' => 'Required records are complete, traceable, and easy to retrieve.'],
    ['category' => 'performance', 'item_text' => 'Internal audits are completed and findings are tracked.'],
    ['category' => 'performance', 'item_text' => 'Corrective actions include root cause and effectiveness checks.'],
]);

$checklist = [
    'leadership' => [],
    'operations' => [],
    'performance' => []
];
foreach ($checklist_items as $row) {
    $checklist[$row['category']][] = $row;
}
?>

<?php render_hero(
    $content,
    'hero_image',
    'assets/img/hero.webp',
    'hero_headline',
    "We Don't Just Consult. We Deliver Compliance.",
    'hero_subheadline',
    'The consulting partner for ISO 9001, Environment, Safety, and Data Privacy readiness in the Philippines.',
    'py-32 min-h-[70vh]',
    '',
    'text-4xl md:text-6xl font-extrabold mb-6 leading-tight',
    'text-lg md:text-xl mb-10 text-slate-200',
    '<a href="contact.php" class="inline-block px-8 py-4 bg-blue-700 hover:bg-blue-800 text-white rounded-md font-semibold transition-colors duration-300 shadow-lg focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-blue-400">Get Your Proposal</a>',
    'rgba(0, 0, 0, 0.6)'
); ?>

<section class="py-20 bg-white dark:bg-slate-900 transition-colors duration-300" id="stats">
    <div class="max-w-7xl mx-auto px-5">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 text-center">
            <div class="stat-item">
                <h3 class="counter text-6xl font-extrabold text-blue-700 dark:text-blue-400 mb-2" data-target="<?php echo htmlspecialchars(content_value($content, 'stat_years', '21')); ?>">0</h3>
                <p class="text-lg font-semibold text-slate-500 uppercase tracking-wide">Years of Experience</p>
            </div>
            <div class="stat-item">
                <h3 class="counter text-6xl font-extrabold text-blue-700 dark:text-blue-400 mb-2" data-target="<?php echo htmlspecialchars(content_value($content, 'stat_audits', '501')); ?>">0</h3>
                <p class="text-lg font-semibold text-slate-500 uppercase tracking-wide">Audits Passed</p>
            </div>
            <div class="stat-item">
                <h3 class="counter text-6xl font-extrabold text-blue-700 dark:text-blue-400 mb-2" data-target="<?php echo htmlspecialchars(content_value($content, 'stat_success', '99')); ?>" data-suffix="%">0</h3>
                <p class="text-lg font-semibold text-slate-500 uppercase tracking-wide">% Success Rate</p>
            </div>
        </div>
    </div>
</section>

<section class="py-20 bg-slate-100 dark:bg-slate-800 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-5">
        <?php render_section_heading('The Road to Certification', 'Our proven 4-step methodology to ensure your 100% success.', 'mb-16'); ?>

        <div class="flex flex-col lg:flex-row justify-between items-center gap-6">
            <div
                class="step-card flex-1 text-center p-8 bg-slate-200 dark:bg-slate-700 border border-slate-300 dark:border-slate-600 rounded-lg shadow-sm hover:-translate-y-2 hover:shadow-xl transition-all duration-300 w-full">
                <div class="step-icon flex justify-center mb-4"><img src="assets/img/step-1.webp" alt="Gap Analysis" loading="lazy"
                        class="w-16 h-16 object-contain" /></div>
                <h4 class="font-bold text-lg mb-2 text-slate-900 dark:text-blue-400">1. Gap Analysis</h4>
                <p class="text-slate-600 dark:text-slate-300">We find the holes in your current system.</p>
            </div>

            <div class="step-arrow hidden lg:block text-3xl text-slate-400 font-light">&rarr;</div>

            <div
                class="step-card flex-1 text-center p-8 bg-slate-200 dark:bg-slate-700 border border-slate-300 dark:border-slate-600 rounded-lg shadow-sm hover:-translate-y-2 hover:shadow-xl transition-all duration-300 w-full">
                <div class="step-icon flex justify-center mb-4"><img src="assets/img/step-2.webp" alt="Documentation"
                        loading="lazy" class="w-16 h-16 object-contain" /></div>
                <h4 class="font-bold text-lg mb-2 text-slate-900 dark:text-blue-400">2. Documentation</h4>
                <p class="text-slate-600 dark:text-slate-300">Building the shield & writing the manuals.</p>
            </div>

            <div class="step-arrow hidden lg:block text-3xl text-slate-400 font-light">&rarr;</div>

            <div
                class="step-card flex-1 text-center p-8 bg-slate-200 dark:bg-slate-700 border border-slate-300 dark:border-slate-600 rounded-lg shadow-sm hover:-translate-y-2 hover:shadow-xl transition-all duration-300 w-full">
                <div class="step-icon flex justify-center mb-4"><img src="assets/img/step-3.webp" alt="Internal Audit"
                        loading="lazy" class="w-16 h-16 object-contain" /></div>
                <h4 class="font-bold text-lg mb-2 text-slate-900 dark:text-blue-400">3. Internal Audit</h4>
                <p class="text-slate-600 dark:text-slate-300">The dress rehearsal before the real deal.</p>
            </div>

            <div class="step-arrow hidden lg:block text-3xl text-slate-400 font-light">&rarr;</div>

            <div
                class="step-card highlight flex-1 text-center p-8 bg-blue-700 text-white rounded-lg shadow-md hover:-translate-y-2 hover:shadow-xl transition-all duration-300 w-full">
                <div class="step-icon flex justify-center mb-4"><img src="assets/img/step-4.webp" alt="Success" loading="lazy"
                        class="w-16 h-16 object-contain" /></div>
                <h4 class="font-bold text-lg mb-2">4. Third-Party Audit</h4>
                <p class="text-blue-100">The 100% success moment.</p>
            </div>
        </div>
    </div>
</section>

<section
    class="py-20 bg-blue-50 dark:bg-slate-800 border-y border-blue-100 dark:border-slate-700 transition-colors duration-300">
    <div class="max-w-4xl mx-auto px-5">

        <?php render_section_heading('Audit Readiness Self-Assessment', 'Check off the items you currently have in place to see your certification readiness.', 'mb-10'); ?>

        <div
            class="bg-white dark:bg-slate-900 p-6 rounded-t-xl border border-slate-200 dark:border-slate-700 shadow-sm sticky top-20 z-40">
            <div class="flex justify-between items-end mb-2">
                <span class="font-bold text-slate-700 dark:text-slate-300">Readiness Score</span>
                <span id="ProgressText" class="text-2xl font-extrabold text-blue-700 dark:text-blue-400">0%</span>
            </div>
            <div class="w-full bg-slate-200 dark:bg-slate-700 rounded-full h-4 overflow-hidden">
                <div id="ProgressBar" class="bg-blue-700 h-4 rounded-full transition-all duration-500 ease-out"
                    style="width: 0%"></div>
            </div>
        </div>

        <div id="AuditChecklist"
            class="bg-white dark:bg-slate-900 border border-t-0 border-slate-200 dark:border-slate-700 rounded-b-xl shadow-md p-6 md:p-10 space-y-8">

            <?php if (!empty($checklist['leadership'])): ?>
                <div>
                    <h3 class="font-bold text-lg text-slate-800 dark:text-slate-200 mb-4 border-b border-slate-100 dark:border-slate-800 pb-2">
                        1. Leadership & Policy</h3>
                    <div class="space-y-3">
                        <?php foreach ($checklist['leadership'] as $item): ?>
                            <label class="flex items-start gap-3 cursor-pointer group">
                                <input type="checkbox"
                                    class="AuditCheckbox shrink-0 mt-1 w-5 h-5 text-blue-700 rounded border-slate-300 focus:ring-blue-500 dark:bg-slate-800 dark:border-slate-600 cursor-pointer" />
                                <span class="text-slate-700 dark:text-slate-300 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors"><?php echo htmlspecialchars($item['item_text']); ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($checklist['operations'])): ?>
                <div>
                    <h3 class="font-bold text-lg text-slate-800 dark:text-slate-200 mb-4 border-b border-slate-100 dark:border-slate-800 pb-2">
                        2. Operations & Documentation</h3>
                    <div class="space-y-3">
                        <?php foreach ($checklist['operations'] as $item): ?>
                            <label class="flex items-start gap-3 cursor-pointer group">
                                <input type="checkbox"
                                    class="AuditCheckbox shrink-0 mt-1 w-5 h-5 text-blue-700 rounded border-slate-300 focus:ring-blue-500 dark:bg-slate-800 dark:border-slate-600 cursor-pointer" />
                                <span class="text-slate-700 dark:text-slate-300 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors"><?php echo htmlspecialchars($item['item_text']); ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($checklist['performance'])): ?>
                <div>
                    <h3 class="font-bold text-lg text-slate-800 dark:text-slate-200 mb-4 border-b border-slate-100 dark:border-slate-800 pb-2">
                        3. Performance & Improvement</h3>
                    <div class="space-y-3">
                        <?php foreach ($checklist['performance'] as $item): ?>
                            <label class="flex items-start gap-3 cursor-pointer group">
                                <input type="checkbox"
                                    class="AuditCheckbox shrink-0 mt-1 w-5 h-5 text-blue-700 rounded border-slate-300 focus:ring-blue-500 dark:bg-slate-800 dark:border-slate-600 cursor-pointer" />
                                <span class="text-slate-700 dark:text-slate-300 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors"><?php echo htmlspecialchars($item['item_text']); ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="pt-6 text-center">
                <p id="ChecklistMessage" class="text-slate-600 dark:text-slate-400 mb-4 italic">Check a few boxes to see your
                    status...</p>
                <a href="contact.php" id="ChecklistCta"
                    class="inline-block px-8 py-4 bg-slate-300 text-slate-700 dark:bg-slate-700 dark:text-slate-300 rounded-md font-bold transition-all duration-300 pointer-events-none opacity-80">Close
                    Your Gaps Today</a>
            </div>

        </div>
    </div>
</section>

<section class="py-20 bg-white dark:bg-slate-900 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-5">
        <?php render_section_heading('Live Action Gallery', 'Visual evidence of our site audits and training sessions.'); ?>

        <div class="flex flex-wrap justify-center gap-4 mb-10">
            <button
                class="filter-btn active px-6 py-2 border-2 border-slate-300 dark:border-slate-700 rounded-lg text-slate-600 dark:text-slate-400 hover:bg-blue-700 hover:text-white hover:border-blue-700 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 [&.active]:bg-blue-700 [&.active]:text-white [&.active]:border-blue-700 dark:[&.active]:bg-blue-600 dark:[&.active]:border-blue-600"
                data-filter="all">All</button>
            <button
                class="filter-btn px-6 py-2 border-2 border-slate-300 dark:border-slate-700 rounded-lg text-slate-600 dark:text-slate-400 hover:bg-blue-700 hover:text-white hover:border-blue-700 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 [&.active]:bg-blue-700 [&.active]:text-white [&.active]:border-blue-700 dark:[&.active]:bg-blue-600 dark:[&.active]:border-blue-600"
                data-filter="audit">Site Audits</button>
            <button
                class="filter-btn px-6 py-2 border-2 border-slate-300 dark:border-slate-700 rounded-lg text-slate-600 dark:text-slate-400 hover:bg-blue-700 hover:text-white hover:border-blue-700 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 [&.active]:bg-blue-700 [&.active]:text-white [&.active]:border-blue-700 dark:[&.active]:bg-blue-600 dark:[&.active]:border-blue-600"
                data-filter="training">Training</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($gallery_items as $img): ?>
                <div class="gallery-item <?php echo htmlspecialchars($img['category']); ?> relative overflow-hidden h-72 rounded-lg cursor-pointer group">
                    <img src="<?php echo htmlspecialchars($img['image_path']); ?>" alt="<?php echo htmlspecialchars($img['title']); ?>" loading="lazy"
                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" />
                    <div
                        class="absolute bottom-0 left-0 w-full bg-gradient-to-t from-black/90 to-transparent text-white p-5 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        <h4 class="font-bold text-lg"><?php echo htmlspecialchars($img['title']); ?></h4>
                        <p class="text-sm opacity-90"><?php echo htmlspecialchars($img['subtitle']); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
