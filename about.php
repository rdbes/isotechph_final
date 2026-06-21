<?php
$PageTitle = "About Our Team | Expert Lead Auditors";
$MetaDescription = "Meet the consultants who have maintained a perfect audit record for over two decades. See our timeline and leading auditors.";
$OgImage = "about_hero.webp";
$CurrentPage = "About";

require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/nav.php';

$timeline_items = db_fetch_all("SELECT * FROM about_timeline ORDER BY display_order ASC, id ASC", [
    ['year' => '2003', 'title' => 'Started ISO Consulting', 'description' => 'Built the first audit preparation programs for Philippine businesses.'],
    ['year' => '2012', 'title' => 'Expanded Into Safety & Environment', 'description' => 'Added ISO 14001 and ISO 45001 support for industrial clients.'],
    ['year' => '2024', 'title' => 'Integrated Privacy Compliance', 'description' => 'Aligned Data Privacy Act readiness with management system consulting.'],
]);
$team_items = db_fetch_all("SELECT * FROM team_members ORDER BY display_order ASC, id ASC", [
    ['name' => 'Rommel', 'role' => 'Lead Consultant', 'description' => 'ISO implementation and audit readiness specialist.', 'image_path' => 'assets/img/rommel.webp'],
    ['name' => 'Katelyn', 'role' => 'Compliance Coordinator', 'description' => 'Documentation, evidence tracking, and client support.', 'image_path' => 'assets/img/katelyn.webp'],
    ['name' => 'Erika', 'role' => 'Training Lead', 'description' => 'Internal audit training and awareness programs.', 'image_path' => 'assets/img/erika.webp'],
    ['name' => 'Allaine', 'role' => 'Project Specialist', 'description' => 'Project coordination and certification preparation.', 'image_path' => 'assets/img/allaine.webp'],
]);
$commitment_items = db_fetch_all("SELECT * FROM about_commitments ORDER BY display_order ASC, id ASC", [
    ['title' => 'Practical Documentation', 'description' => 'We create systems your team can actually maintain after certification.'],
    ['title' => 'Evidence-Based Readiness', 'description' => 'Every recommendation is tied to clear records, responsibilities, and audit evidence.'],
    ['title' => 'Long-Term Improvement', 'description' => 'Certification is treated as the start of better operations, not the finish line.'],
]);
$logo_items = db_fetch_all("SELECT * FROM about_logos ORDER BY display_order ASC, id ASC", [
    ['image_path' => 'assets/img/iso_logo.webp', 'alt_text' => 'ISO'],
    ['image_path' => 'assets/img/dti_logo.webp', 'alt_text' => 'DTI'],
    ['image_path' => 'assets/img/bir_logo.webp', 'alt_text' => 'BIR'],
    ['image_path' => 'assets/img/npc_logo.webp', 'alt_text' => 'National Privacy Commission'],
]);
?>

<?php render_hero(
    $content,
    'about_hero_image',
    'assets/img/about_hero.webp',
    'about_hero_headline',
    'Guardians of Quality.',
    'about_hero_subheadline',
    'Meet the consultants who have maintained a perfect audit record for over two decades.'
); ?>

<section class="py-20 bg-white dark:bg-slate-900 transition-colors duration-300">
    <div class="max-w-5xl mx-auto px-5">
        <?php render_section_heading(
            content_value($content, 'about_history_headline', 'Our History of Compliance'),
            content_value($content, 'about_history_subheadline', 'Two decades of setting the standard for audit preparation.'),
            'mb-16'
        ); ?>

        <div class="relative flex flex-col">
            <div class="absolute left-8 md:left-1/2 top-0 bottom-0 w-1.5 bg-blue-700 dark:bg-blue-600 -translate-x-1/2 rounded-full opacity-50"></div>

            <?php
            $i = 0;
            foreach ($timeline_items as $event):
                $is_left = ($i % 2 === 0);
                $align_class = $is_left ? 'md:pl-0 md:pr-12 md:self-start' : 'md:pl-12 md:self-end';
                $dot_class = $is_left ? 'md:left-auto md:right-0 -translate-x-1/2 md:translate-x-1/2' : 'md:left-0 -translate-x-1/2';
            ?>
                <div class="relative w-full md:w-1/2 pl-20 py-4 group <?php echo $align_class; ?>">
                    <div class="absolute left-8 top-1/2 -translate-y-1/2 w-6 h-6 bg-white dark:bg-slate-900 border-4 border-blue-700 dark:border-blue-500 rounded-full z-10 transition-transform group-hover:scale-125 <?php echo $dot_class; ?>"></div>
                    <div class="p-8 bg-slate-50 dark:bg-slate-800 rounded-lg shadow-md border border-slate-200 dark:border-slate-700 transition-transform hover:-translate-y-1 hover:shadow-lg">
                        <h3 class="text-2xl font-extrabold text-blue-700 dark:text-blue-400 mb-1"><?php echo htmlspecialchars($event['year']); ?></h3>
                        <h4 class="font-bold text-lg mb-2 text-slate-900 dark:text-white"><?php echo htmlspecialchars($event['title']); ?></h4>
                        <p class="text-slate-600 dark:text-slate-400"><?php echo htmlspecialchars($event['description']); ?></p>
                    </div>
                </div>
            <?php
                $i++;
            endforeach;
            ?>
        </div>
    </div>
</section>

<section class="py-20 bg-slate-100 dark:bg-slate-950 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-5">
        <?php render_section_heading('The Compliance Architects', 'Lead auditors and industry veterans dedicated to your certification.', 'mb-16'); ?>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 text-center">
            <?php foreach ($team_items as $member): ?>
                <div class="bg-white dark:bg-slate-800 p-8 rounded-lg shadow-md hover:-translate-y-2 transition-transform duration-300 border border-transparent dark:border-slate-700">
                    <div class="w-32 h-32 mx-auto mb-5 rounded-full overflow-hidden border-[3px] border-blue-700 dark:border-blue-500">
                        <img src="<?php echo htmlspecialchars($member['image_path']); ?>" alt="<?php echo htmlspecialchars($member['name']); ?> Profile Photo" loading="lazy" class="w-full h-full object-cover" />
                    </div>
                    <h3 class="font-bold text-xl mb-1 text-slate-900 dark:text-white"><?php echo htmlspecialchars($member['name']); ?></h3>
                    <p class="text-blue-700 dark:text-blue-400 font-bold uppercase text-sm mb-2 tracking-wide"><?php echo htmlspecialchars($member['role']); ?></p>
                    <p class="text-slate-500 dark:text-slate-400 text-sm"><?php echo htmlspecialchars($member['description']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<section class="py-20 bg-white dark:bg-slate-900 transition-colors duration-300">
    <div class="max-w-4xl mx-auto px-5">
        <?php render_section_heading('Our Commitment'); ?>

        <?php render_accordion($commitment_items, 'title', 'description'); ?>
    </div>
</section>

<section class="py-16 bg-slate-50 dark:bg-slate-950 border-t border-slate-200 dark:border-slate-800 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-5 text-center">
        <p class="text-sm font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest mb-10">Officially Recognized & Compliant With:</p>

        <div class="flex flex-wrap justify-center items-center gap-10 md:gap-16 opacity-60">
            <?php foreach ($logo_items as $logo): ?>
                <img src="<?php echo htmlspecialchars($logo['image_path']); ?>" alt="<?php echo htmlspecialchars($logo['alt_text']); ?>" loading="lazy" class="h-12 w-auto grayscale hover:grayscale-0 hover:scale-110 transition-all cursor-pointer" />
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
