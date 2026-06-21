<?php


$PageTitle = "Contact Us | Get a Free Proposal";
$MetaDescription = "Ready to upgrade your business standards? Send us a message today. We reply to all inquiries within 24 hours.";
$OgImage = "contact_hero.webp";
$CurrentPage = "Contact";

require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/nav.php';
?>

<?php render_hero(
    $content,
    'contact_hero_image',
    'assets/img/contact_hero.webp',
    'contact_hero_headline',
    "Let's Get You Certified.",
    'contact_hero_subheadline',
    'Have questions about ISO 9001, 14001, or 45001? Our team is ready to assist.',
    'min-h-[25vh] py-10 transition-colors duration-300',
    'background-position: center right;'
); ?>

<section class="py-20 bg-slate-50 dark:bg-slate-950 transition-colors duration-300 flex-grow">
    <div class="max-w-6xl mx-auto px-5">

        <?php if (isset($_GET['success'])): ?>
            <div class="mb-12 p-6 bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 rounded-2xl flex items-center gap-5 shadow-sm animate-bounce-short">
                <div class="w-14 h-14 bg-green-500 rounded-full flex items-center justify-center text-white text-2xl shrink-0 shadow-md">
                    <i class="fa-solid fa-paper-plane"></i>
                </div>
                <div>
                    <h3 class="font-black text-xl text-green-900 dark:text-green-400">Message Sent Successfully!</h3>
                    <p class="text-green-700 dark:text-green-500/80">Thank you for reaching out. We have logged your inquiry and sent a confirmation to your inbox.<br>
                        One of our lead auditors will contact you within 24 hours.</p>
                </div>
            </div>
        <?php endif; ?>

        <div class="flex flex-col lg:flex-row gap-12 bg-white dark:bg-slate-900 p-8 md:p-12 rounded-lg shadow-2xl border border-slate-200 dark:border-slate-800 transition-colors duration-300">

            <div class="flex-1">
                <h2 class="text-3xl font-extrabold mb-2 text-slate-900 dark:text-white">Get in Touch</h2>
                <p class="text-slate-500 dark:text-slate-400 mb-10">Choose the most convenient way to reach our consulting team.</p>

                <div class="space-y-8">
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-blue-50 dark:bg-slate-800 rounded-full flex items-center justify-center shrink-0 mr-4 border border-blue-100 dark:border-slate-700">
                            <i class="fa-solid fa-location-dot text-blue-700 dark:text-blue-400 text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg mb-1 text-slate-900 dark:text-white">Office Location</h4>
                            <p class="text-slate-600 dark:text-slate-400">
                                <?php echo htmlspecialchars($content['contact_address'] ?? 'Unit 402, Business Tower, Makati City'); ?>
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-blue-50 dark:bg-slate-800 rounded-full flex items-center justify-center shrink-0 mr-4 border border-blue-100 dark:border-slate-700">
                            <i class="fa-solid fa-phone text-blue-700 dark:text-blue-400 text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg mb-1 text-slate-900 dark:text-white">Phone</h4>
                            <p class="text-slate-600 dark:text-slate-400">
                                <?php echo htmlspecialchars($content['contact_phone'] ?? '+63 917 123 4567'); ?>
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-blue-50 dark:bg-slate-800 rounded-full flex items-center justify-center shrink-0 mr-4 border border-blue-100 dark:border-slate-700">
                            <i class="fa-solid fa-envelope text-blue-700 dark:text-blue-400 text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg mb-1 text-slate-900 dark:text-white">Email</h4>
                            <p class="text-slate-600 dark:text-slate-400">
                                <?php echo htmlspecialchars($content['contact_email'] ?? 'consult@isotechph.com'); ?>
                            </p>
                        </div>
                    </div>
                    <div class="mt-8 p-6 bg-blue-50 dark:bg-slate-800/50 border border-blue-100 dark:border-slate-700 rounded-lg flex items-center gap-5 transition-colors duration-300">
                        <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center text-white text-xl shrink-0 shadow-md">
                            <i class="fa-solid fa-star-half-stroke"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-900 dark:text-white mb-1">Are you an existing client?</h4>
                            <p class="text-sm text-slate-600 dark:text-slate-400 mb-3">Help us maintain our ISO 9001 quality standards by evaluating our recent service.</p>
                            <a href="satisfaction.php" class="inline-block px-5 py-2 text-sm font-bold bg-white dark:bg-slate-900 text-blue-700 border border-blue-200 dark:border-slate-700 rounded-md hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-all shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500">
                                Take Satisfaction Survey &rarr;
                            </a>
                        </div>
                    </div>
                </div>

                <div class="relative w-full h-64 rounded-lg overflow-hidden shadow-md mt-10 border border-slate-200 dark:border-slate-700">
                    <iframe title="Office Location Map"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3861.123456789!2d121.0215!3d14.5547!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTTCsDMzJzE3LjAiTiAxMjHCsDAxJzE3LjQiRQ!5e0!3m2!1sen!2sph!4v1620000000000!5m2!1sen!2sph"
                        class="absolute top-0 left-0 w-full h-full border-0" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>

            <div class="flex-1 bg-slate-50 dark:bg-slate-800 p-8 rounded-lg border border-slate-200 dark:border-slate-700 transition-colors duration-300">
                <form class="space-y-6" method="POST" action="cms/process_contact.php">

                    <div class="form-group">
                        <label for="name" class="block font-semibold mb-2 text-slate-700 dark:text-slate-300">Full Name</label>
                        <input type="text" id="name" name="name" placeholder="Juan Dela Cruz" required
                            class="w-full p-3 border border-slate-300 dark:border-slate-600 rounded-md focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 transition-colors shadow-sm" />
                    </div>

                    <div class="form-group">
                        <label for="email" class="block font-semibold mb-2 text-slate-700 dark:text-slate-300">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="name@company.com" required
                            class="w-full p-3 border border-slate-300 dark:border-slate-600 rounded-md focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 transition-colors shadow-sm" />
                    </div>

                    <div class="form-group">
                        <label for="subject" class="block font-semibold mb-2 text-slate-700 dark:text-slate-300">Service Needed</label>
                        <select id="subject" name="subject" required
                            class="w-full p-3 border border-slate-300 dark:border-slate-600 rounded-md focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 transition-colors appearance-none cursor-pointer shadow-sm">
                            <option value="" disabled selected>Select a Service...</option>
                            <option value="ISO 9001 (Quality Management)">ISO 9001 (Quality Management)</option>
                            <option value="ISO 45001 (Occupational Health & Safety)">ISO 45001 (Occupational Health & Safety)</option>
                            <option value="ISO 14001 (Environmental Management)">ISO 14001 (Environmental Management)</option>
                            <option value="Data Privacy Compliance">Data Privacy Compliance</option>
                            <option value="Other Consultation">Other Consultation</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="message" class="block font-semibold mb-2 text-slate-700 dark:text-slate-300">Message</label>
                        <textarea id="message" name="message" rows="5" placeholder="Tell us about your organization's goals..." required
                            class="w-full p-3 border border-slate-300 dark:border-slate-600 rounded-md focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 transition-colors resize-y shadow-sm"></textarea>
                    </div>

                    <button type="submit"
                        class="w-full py-4 bg-blue-700 hover:bg-blue-800 dark:bg-blue-600 dark:hover:bg-blue-700 text-white rounded-md font-extrabold transition-all duration-300 shadow-lg active:scale-[0.98] focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-blue-500">
                        Send Inquiry & Get Proposal
                    </button>
                </form>
            </div>

        </div>
    </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
