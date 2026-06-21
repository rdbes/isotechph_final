<!-- cms/partials/contact.php -->
<div class="space-y-8">

    <div class="pb-6 border-b border-slate-200 dark:border-slate-800 transition-colors duration-300">
        <h1 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">Contact Page</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-2 font-medium">
            <?php
            $labels = ['hero' => 'Hero Section', 'details' => 'Contact Details', 'inbox' => 'Lead Inbox'];
            echo $labels[$tab] ?? ucfirst($tab);
            ?>
        </p>
    </div>

    <?php if ($tab === 'hero'): ?>
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden transition-colors duration-300">
            <div class="bg-slate-50 dark:bg-slate-800/50 px-8 py-6 border-b border-slate-200 dark:border-slate-800">
                <h2 class="text-lg font-bold text-slate-800 dark:text-slate-200">Hero Text & Image</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Headline, sub-headline, and background photo for the Contact page.</p>
            </div>
            <div class="p-8">
                <form method="POST" action="save.php" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="update_site_content">
                    <input type="hidden" name="redirect" value="contact&tab=hero">

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
                        <div class="lg:col-span-2 flex flex-col gap-6">
                            <div>
                                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Headline</label>
                                <input type="text" name="content[contact_hero_headline]"
                                    value="<?= htmlspecialchars($content['contact_hero_headline'] ?? 'Start Your Certification Journey') ?>"
                                    class="w-full px-4 py-3 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-white dark:bg-slate-950 transition-all duration-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Sub-headline</label>
                                <textarea name="content[contact_hero_subheadline]" rows="3" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-white dark:bg-slate-950 transition-all duration-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 resize-y"><?= htmlspecialchars($content['contact_hero_subheadline'] ?? '') ?></textarea>
                            </div>
                        </div>
                        <div class="bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl p-6 text-center">
                            <span class="block text-sm font-bold text-slate-600 dark:text-slate-300 mb-3"><i class="fa-solid fa-image text-blue-500 mr-2"></i>Hero Image</span>
                            <img src="../<?= htmlspecialchars($content['contact_hero_image'] ?? 'assets/img/contact_hero.webp') ?>" alt="" class="w-full h-40 object-cover rounded-xl border border-slate-200 dark:border-slate-700 mb-4 shadow-sm">
                            <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 mb-3 uppercase tracking-wider">Upload to replace</p>
                            <input type="file" name="contact_hero_image" accept=".webp,image/webp" class="w-full text-sm text-slate-600 dark:text-slate-400 file:bg-blue-50 dark:file:bg-blue-900/30 file:border-0 file:text-blue-700 dark:file:text-blue-400 file:font-bold file:text-sm file:px-4 file:py-2 file:rounded-lg file:cursor-pointer file:mr-3 hover:file:bg-blue-100 dark:hover:file:bg-blue-900/50 file:transition-colors">
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="inline-flex items-center gap-2 border-0 rounded-xl text-sm font-bold px-6 py-3 cursor-pointer transition-all duration-200 bg-blue-600 text-white hover:bg-blue-700 shadow-sm">
                            <i class="fa-solid fa-floppy-disk text-base"></i> Save Hero
                        </button>
                    </div>
                </form>
            </div>
        </div>

    <?php elseif ($tab === 'details'): ?>
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden transition-colors duration-300">
            <div class="bg-slate-50 dark:bg-slate-800/50 px-8 py-6 border-b border-slate-200 dark:border-slate-800">
                <h2 class="text-lg font-bold text-slate-800 dark:text-slate-200">Company Contact Details</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Address, phone, and email shown in the left column of the Contact page and in SEO schema.</p>
            </div>
            <div class="p-8">
                <form method="POST" action="save.php">
                    <input type="hidden" name="action" value="update_site_content">
                    <input type="hidden" name="redirect" value="contact&tab=details">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                                <i class="fa-solid fa-location-dot text-blue-500 mr-2"></i>Office Address
                            </label>
                            <input type="text" name="content[contact_address]"
                                value="<?= htmlspecialchars($content['contact_address'] ?? 'Unit 402, Business Tower, Makati City') ?>"
                                class="w-full px-4 py-3 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-white dark:bg-slate-950 transition-all duration-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                            <p class="text-xs text-slate-400 dark:text-slate-500 mt-2">Also used in footer SEO schema.</p>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                                <i class="fa-solid fa-phone text-blue-500 mr-2"></i>Phone Number
                            </label>
                            <input type="text" name="content[contact_phone]"
                                value="<?= htmlspecialchars($content['contact_phone'] ?? '+63 917 123 4567') ?>"
                                class="w-full px-4 py-3 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-white dark:bg-slate-950 transition-all duration-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                                <i class="fa-solid fa-envelope text-blue-500 mr-2"></i>Email Address
                            </label>
                            <input type="email" name="content[contact_email]"
                                value="<?= htmlspecialchars($content['contact_email'] ?? 'consult@iso-services.ph') ?>"
                                class="w-full px-4 py-3 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-white dark:bg-slate-950 transition-all duration-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="inline-flex items-center gap-2 border-0 rounded-xl text-sm font-bold px-6 py-3 cursor-pointer transition-all duration-200 bg-blue-600 text-white hover:bg-blue-700 shadow-sm">
                            <i class="fa-solid fa-floppy-disk text-base"></i> Save Details
                        </button>
                    </div>
                </form>
            </div>
        </div>

    <?php elseif ($tab === 'inbox'): ?>
        <?php
        $total  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM contact_submissions"))['c'] ?? 0;
        $unread = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM contact_submissions WHERE is_read=0"))['c'] ?? 0;
        ?>
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden transition-colors duration-300">
            <div class="bg-slate-900 dark:bg-slate-950 px-8 py-6 border-b border-slate-800">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-white">Lead Inbox</h2>
                        <p class="text-sm text-slate-400 mt-1">Form submissions from the Contact page.</p>
                    </div>
                    <div class="flex gap-2">
                        <span class="px-3 py-1 bg-slate-800 text-slate-300 rounded-full text-xs font-bold">
                            <?= $total ?> total
                        </span>
                        <?php if ($unread > 0): ?>
                            <span class="px-3 py-1 bg-blue-600 text-white rounded-full text-xs font-bold shadow-sm">
                                <?= $unread ?> unread
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <?php
            $res = mysqli_query($conn, "SELECT * FROM contact_submissions ORDER BY submitted DESC LIMIT 100");
            $has = mysqli_num_rows($res) > 0;
            ?>

            <?php if (!$has): ?>
                <div class="p-14 text-center text-slate-400 dark:text-slate-500">
                    <i class="fa-solid fa-inbox text-5xl opacity-25 block mb-4"></i>
                    <p class="font-bold text-slate-500 dark:text-slate-400">No messages yet.</p>
                    <p class="text-sm mt-1">Contact form submissions will appear here.</p>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800">
                        <thead>
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider bg-slate-50 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-800">Name</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider bg-slate-50 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-800">Email</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider bg-slate-50 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-800">Service</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider bg-slate-50 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-800">Message</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider bg-slate-50 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-800 whitespace-nowrap">Date</th>
                                <th class="px-6 py-4 text-right text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider bg-slate-50 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-800 whitespace-nowrap">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800 bg-white dark:bg-slate-900">
                            <?php while ($row = mysqli_fetch_assoc($res)):
                                $isRowUnread = isset($row['is_read']) && $row['is_read'] == 0;
                            ?>
                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors duration-150 <?= $isRowUnread ? 'bg-blue-50/30 dark:bg-blue-900/10' : '' ?>">
                                    <td class="px-6 py-4 text-sm font-bold text-slate-800 dark:text-slate-200 whitespace-nowrap align-top">
                                        <?= htmlspecialchars($row['name']) ?>
                                        <?php if ($isRowUnread): ?>
                                            <span class="inline-block w-2 h-2 ml-2 bg-blue-600 rounded-full"></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm align-top">
                                        <a href="mailto:<?= htmlspecialchars($row['email']) ?>"
                                            class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 transition-colors font-medium no-underline">
                                            <?= htmlspecialchars($row['email']) ?>
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 text-sm align-top">
                                        <span class="inline-block px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-widest bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 border border-blue-200 dark:border-blue-800 shadow-sm">
                                            <?= htmlspecialchars($row['subject'] ?? 'N/A') ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm align-top max-w-64">
                                        <p class="line-clamp-2 italic text-slate-500 dark:text-slate-400 text-sm overflow-hidden">
                                            <?= htmlspecialchars($row['message']) ?>
                                        </p>
                                    </td>
                                    <td class="px-6 py-4 text-xs text-slate-500 dark:text-slate-400 whitespace-nowrap align-top">
                                        <div class="flex flex-col gap-2">
                                            <span><?= date('M d, Y g:i A', strtotime($row['submitted'])) ?></span>
                                            <?php if ($isRowUnread): ?>
                                                <a href="save.php?action=mark_read&id=<?= $row['id'] ?>" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 font-bold transition-colors">Mark as Read</a>
                                            <?php else: ?>
                                                <a href="save.php?action=mark_unread&id=<?= $row['id'] ?>" class="text-slate-500 dark:text-slate-400 hover:text-blue-700 dark:hover:text-blue-400 font-bold transition-colors">Mark as Unread</a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-xs whitespace-nowrap align-top text-right">
                                        <a href="save.php?action=delete_contact_submission&id=<?= $row['id'] ?>"
                                            onclick="return confirm('Delete this message?')"
                                            class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 font-bold uppercase tracking-wider bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-900/50 transition-colors">
                                            <i class="fa-solid fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
