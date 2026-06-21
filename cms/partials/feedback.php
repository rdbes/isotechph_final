<div class="space-y-8">

    <div class="pb-6 border-b border-slate-200 dark:border-slate-800 transition-colors duration-300">
        <h1 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">Feedback Page</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-2 font-medium">
            <?php
            $labels = ['surveys' => 'Survey Results'];
            echo $labels[$tab] ?? ucfirst($tab);
            ?>
        </p>
    </div>

    <?php if ($tab === 'surveys'): ?>
        <?php
        $stats_query = mysqli_query($conn, "SELECT AVG(rating) as avg_rate, COUNT(id) as total FROM satisfaction_survey");
        $stats = mysqli_fetch_assoc($stats_query);
        $average = number_format($stats['avg_rate'] ?? 0, 1);
        $total_reviews = $stats['total'] ?? 0;
        ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white dark:bg-slate-900 p-6 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm flex items-center gap-5 transition-colors duration-300">
                <div class="w-16 h-16 rounded-full bg-yellow-50 dark:bg-yellow-900/30 flex items-center justify-center text-yellow-500 text-3xl shadow-inner">
                    <i class="fa-solid fa-star"></i>
                </div>
                <div>
                    <p class="text-sm font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Average Score</p>
                    <p class="text-4xl font-black text-slate-900 dark:text-white"><?= $average ?> <span class="text-lg text-slate-400 font-normal">/ 5.0</span></p>
                </div>
            </div>
            <div class="bg-white dark:bg-slate-900 p-6 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm flex items-center gap-5 transition-colors duration-300">
                <div class="w-16 h-16 rounded-full bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center text-blue-600 dark:text-blue-400 text-2xl shadow-inner">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div>
                    <p class="text-sm font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Total Surveys</p>
                    <p class="text-4xl font-black text-slate-900 dark:text-white"><?= $total_reviews ?></p>
                </div>
            </div>
        </div>

        <section class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden transition-colors duration-300">
            <div class="bg-slate-50 dark:bg-slate-800/50 px-8 py-6 border-b border-slate-200 dark:border-slate-800">
                <h2 class="text-lg font-bold text-slate-800 dark:text-slate-200">Recent Feedback</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Latest satisfaction survey responses from clients.</p>
            </div>

            <div class="divide-y divide-slate-100 dark:divide-slate-800/50">
                <?php
                $surveys = mysqli_query($conn, "SELECT * FROM satisfaction_survey ORDER BY submitted_at DESC");
                if (mysqli_num_rows($surveys) > 0):
                    while ($row = mysqli_fetch_assoc($surveys)):
                ?>
                        <div class="p-8 hover:bg-slate-50 dark:hover:bg-slate-800/30 transition-colors">
                            <div class="flex flex-col md:flex-row md:justify-between md:items-start mb-3 gap-2">
                                <div>
                                    <h3 class="font-bold text-xl text-slate-900 dark:text-white"><?= htmlspecialchars($row['client_name']) ?></h3>
                                    <p class="text-xs text-blue-600 dark:text-blue-400 font-bold uppercase tracking-wide mt-1"><?= htmlspecialchars($row['service_type']) ?></p>
                                </div>
                                <div class="text-yellow-400 text-lg tracking-widest shrink-0" title="<?= $row['rating'] ?> Stars">
                                    <?= str_repeat('★', $row['rating']) ?><span class="text-slate-300 dark:text-slate-700"><?= str_repeat('★', 5 - $row['rating']) ?></span>
                                </div>
                            </div>

                            <div class="bg-slate-50 dark:bg-slate-950/50 p-5 rounded-lg border border-slate-100 dark:border-slate-800 relative mt-4">
                                <i class="fa-solid fa-quote-left absolute top-4 left-4 text-slate-200 dark:text-slate-800 text-2xl"></i>
                                <p class="text-slate-700 dark:text-slate-300 text-sm leading-relaxed relative z-10 pl-8 whitespace-pre-line"><?= htmlspecialchars($row['feedback']) ?></p>
                            </div>

                            <div class="flex flex-wrap justify-between items-center gap-3 mt-4">
                                <p class="text-xs text-slate-400 font-medium">
                                    <i class="fa-regular fa-calendar mr-1"></i> <?= date('M d, Y - h:i A', strtotime($row['submitted_at'])) ?>
                                </p>
                                <a href="save.php?action=delete_survey&id=<?= $row['id'] ?>"
                                    onclick="return confirm('Delete this survey response?')"
                                    class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold uppercase tracking-wider bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-900/50 transition-colors">
                                    <i class="fa-solid fa-trash"></i> Delete
                                </a>
                            </div>
                        </div>
                    <?php
                    endwhile;
                else:
                    ?>
                    <div class="py-16 text-center text-slate-400 dark:text-slate-500">
                        <i class="fa-regular fa-folder-open text-5xl mb-4 block opacity-30"></i>
                        <p class="font-bold text-slate-500 dark:text-slate-400">No survey responses yet.</p>
                        <p class="text-sm mt-1">Send the satisfaction.php link to your clients to gather feedback.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

</div>
