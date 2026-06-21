<?php
$PageTitle = "Client Satisfaction Survey | ISOTECHPH";
$CurrentPage = "Contact";

require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/nav.php';

$is_success = isset($_GET['success']);
?>

<section class="py-20 bg-slate-50 dark:bg-slate-950 min-h-[70vh] flex items-center transition-colors duration-300">
    <div class="max-w-2xl mx-auto px-5 w-full">

        <?php if ($is_success): ?>
            <div class="bg-white dark:bg-slate-900 p-12 rounded-3xl shadow-xl border border-slate-200 dark:border-slate-800 text-center transition-all">
                <div class="w-24 h-24 bg-green-500 dark:bg-green-600 rounded-full flex items-center justify-center text-white text-5xl shadow-lg mx-auto mb-8 animate-bounce-short">
                    <i class="fa-solid fa-check"></i>
                </div>
                <h1 class="text-3xl font-black text-slate-900 dark:text-white mb-4">Evaluation Received!</h1>
                <p class="text-slate-600 dark:text-slate-400 mb-8 text-lg">Thank you for helping us maintain our ISO 9001 quality standards. Your feedback has been securely logged.</p>

                <div class="inline-flex items-center gap-3 px-6 py-3 bg-slate-100 dark:bg-slate-800 rounded-full text-slate-500 dark:text-slate-400 text-sm font-bold">
                    <i class="fa-solid fa-spinner fa-spin text-blue-600 dark:text-blue-400"></i>
                    Redirecting to homepage in <span id="countdown" class="text-blue-700 dark:text-blue-400 w-4 text-center">5</span> seconds...
                </div>
            </div>

            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    let timeLeft = 5;
                    const countdownEl = document.getElementById('countdown');
                    const timer = setInterval(() => {
                        timeLeft--;
                        countdownEl.textContent = timeLeft;
                        if (timeLeft <= 0) {
                            clearInterval(timer);
                            window.location.href = 'index.php';
                        }
                    }, 1000);
                });
            </script>

        <?php else: ?>
            <div class="bg-white dark:bg-slate-900 p-8 md:p-12 rounded-3xl shadow-xl border border-slate-200 dark:border-slate-800 transition-colors duration-300">
                <h1 class="text-3xl font-black text-slate-900 dark:text-white mb-2">Customer Satisfaction Survey</h1>
                <p class="text-slate-500 dark:text-slate-400 mb-8">In accordance with ISO 9001:2015 requirements, we monitor our performance through your feedback.</p>

                <?php if (isset($_GET['error'])): ?>
                    <div class="mb-8 p-4 bg-red-50 text-red-700 border border-red-200 rounded-lg font-bold flex items-center gap-3">
                        <i class="fa-solid fa-triangle-exclamation"></i> Something went wrong. Please try again.
                    </div>
                <?php endif; ?>

                <form action="cms/save.php" method="POST" class="space-y-6">
                    <input type="hidden" name="action" value="submit_survey">

                    <div>
                        <label class="block font-bold mb-2 text-slate-700 dark:text-slate-300">Organization/Name</label>
                        <input type="text" name="client_name" required placeholder="e.g. MegaBuild Corp."
                            class="w-full p-4 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 outline-none transition-colors">
                    </div>
                    <div>
                        <label class="block font-bold mb-3 text-slate-700 dark:text-slate-300">Overall Rating (1-5)</label>
                        <div class="flex gap-4">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <label class="cursor-pointer group flex-1">
                                    <input type="radio" name="rating" value="<?= $i ?>" class="peer hidden" required>
                                    <div class="w-full py-3 flex flex-col items-center justify-center rounded-xl border-2 border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-400 peer-checked:border-blue-600 peer-checked:bg-blue-50 dark:peer-checked:bg-blue-900/30 peer-checked:text-blue-700 dark:peer-checked:text-blue-400 peer-checked:[&>i]:text-yellow-400 dark:peer-checked:[&>i]:text-yellow-400 peer-checked:[&>i]:animate-pulse hover:border-blue-300 dark:hover:border-blue-600 transition-all shadow-sm">
                                        <i class="fa-solid fa-star text-xl mb-1"></i>
                                        <span class="font-black text-lg"><?= $i ?></span>
                                    </div>
                                </label>
                            <?php endfor; ?>
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold mb-2 text-slate-700 dark:text-slate-300">Detailed Feedback</label>
                        <textarea name="feedback" rows="4" required placeholder="How did our lead auditors perform?"
                            class="w-full p-4 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 outline-none transition-colors resize-y"></textarea>
                    </div>

                    <button type="submit"
                        class="w-full py-4 bg-blue-700 text-white font-extrabold rounded-xl shadow-lg hover:bg-blue-800 hover:-translate-y-0.5 active:scale-[0.98] transition-all">
                        Submit Evaluation
                    </button>
                </form>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>