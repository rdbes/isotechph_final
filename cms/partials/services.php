<!-- cms/partials/services.php -->
<div class="space-y-8">

    <div class="pb-6 border-b border-slate-200 dark:border-slate-800 transition-colors duration-300">
        <h1 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">Services Page</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-2 font-medium">
            <?php
            $labels = ['hero' => 'Hero Section', 'cards' => 'Service Cards'];
            echo $labels[$tab] ?? ucfirst($tab);
            ?>
        </p>
    </div>

    <?php if ($tab === 'hero'): ?>
        <section class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden transition-colors duration-300">
            <div class="bg-slate-50 dark:bg-slate-800/50 px-8 py-6 border-b border-slate-200 dark:border-slate-800">
                <h2 class="text-lg font-bold text-slate-800 dark:text-slate-200">Services Hero Text & Image</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Headline, sub-headline, and background photo for the Services page.</p>
            </div>
            <form method="POST" action="save.php" enctype="multipart/form-data" class="p-8 space-y-6">
                <input type="hidden" name="action" value="update_site_content">
                <input type="hidden" name="redirect" value="services&tab=hero">

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                    <div class="lg:col-span-2 space-y-5">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Hero Headline</label>
                            <input type="text" name="content[services_hero_headline]"
                                value="<?= htmlspecialchars($content['services_hero_headline'] ?? 'ISO Consulting Services') ?>"
                                class="w-full p-3 border border-slate-300 dark:border-slate-700 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-200 transition-colors">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Hero Sub-headline</label>
                            <textarea name="content[services_hero_subheadline]" rows="3"
                                class="w-full p-3 border border-slate-300 dark:border-slate-700 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none resize-y bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-200 transition-colors"><?= htmlspecialchars($content['services_hero_subheadline'] ?? 'Practical support for ISO 9001, ISO 14001, ISO 45001, and Data Privacy compliance, built around clear evidence and audit-ready systems.') ?></textarea>
                        </div>
                    </div>
                    <div class="bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl p-6 text-center flex flex-col gap-3">
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300">Services Hero Image</label>
                        <img src="../<?= htmlspecialchars($content['services_hero_image'] ?? 'assets/img/corporate.webp') ?>"
                            class="w-full h-40 object-cover rounded-xl border dark:border-slate-700 shadow-sm" alt="Services Hero Preview">
                        <p class="text-[10px] text-slate-400">Upload a WebP image to replace the current hero background.</p>
                        <input type="file" name="services_hero_image" accept=".webp,image/webp"
                            class="block w-full text-xs text-slate-500 dark:text-slate-400 file:mr-2 file:py-1 file:px-3 file:rounded file:border-0 file:text-xs file:font-bold file:bg-blue-50 dark:file:bg-blue-900/30 file:text-blue-700 dark:file:text-blue-400">
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit"
                        class="inline-flex items-center gap-2 border-0 rounded-xl text-sm font-bold px-6 py-3 cursor-pointer transition-all duration-200 bg-blue-600 text-white hover:bg-blue-700 shadow-sm">
                        <i class="fa-solid fa-floppy-disk text-base"></i>
                        Save Hero Text & Image
                    </button>
                </div>
            </form>
        </section>

    <?php elseif ($tab === 'cards'): ?>
        <section class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden transition-colors duration-300">
            <div class="bg-slate-50 dark:bg-slate-800/50 px-8 py-6 border-b border-slate-200 dark:border-slate-800">
                <h2 class="text-lg font-bold text-slate-800 dark:text-slate-200">Service Cards</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Create, edit, reorder, or remove the cards shown on the public Services page.</p>
            </div>
            <div class="p-8">
                <form method="POST" action="save.php"
                    class="mb-12 p-6 bg-blue-50/50 dark:bg-blue-900/10 rounded-2xl border-2 border-dashed border-blue-200 dark:border-blue-800 space-y-4 transition-colors">
                    <input type="hidden" name="action" value="add_service_card">
                    <p class="text-xs font-bold text-blue-600 dark:text-blue-400 uppercase tracking-widest mb-1">Add New Service</p>
                    <div class="grid grid-cols-1 md:grid-cols-[12rem_1fr_7rem] gap-4">
                        <input type="text" name="icon_class" value="fa-award" placeholder="Font Awesome icon"
                            class="p-3 border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-200 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-400 transition-colors">
                        <input type="text" name="title" required placeholder="Service title"
                            class="p-3 border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-200 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-400 transition-colors">
                        <input type="number" name="display_order" value="0" placeholder="Order"
                            class="p-3 border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-200 rounded-lg text-sm outline-none text-center transition-colors">
                    </div>
                    <textarea name="description" required rows="3" placeholder="Short service description"
                        class="w-full p-3 border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-200 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-400 resize-y transition-colors"></textarea>
                    <div class="flex justify-end">
                        <button type="submit"
                            class="px-8 py-2.5 bg-green-600 hover:bg-green-700 text-white font-bold rounded-lg text-sm transition-colors shadow-sm">
                            Add Service
                        </button>
                    </div>
                </form>

                <?php
                $res = mysqli_query($conn, "SELECT * FROM service_cards ORDER BY display_order ASC, id ASC");
                $count = $res ? mysqli_num_rows($res) : 0;
                ?>
                <?php if ($count === 0): ?>
                    <div class="text-center py-16 text-slate-400 dark:text-slate-500">
                        <i class="fa-solid fa-clipboard-check text-5xl mb-4 block opacity-30"></i>
                        <p class="font-bold text-slate-500 dark:text-slate-400">No service cards yet.</p>
                        <p class="text-sm mt-1">Add the first service card above.</p>
                    </div>
                <?php endif; ?>

                <div class="space-y-5">
                    <?php while ($res && $service = mysqli_fetch_assoc($res)): ?>
                        <div class="border border-slate-200 dark:border-slate-700 rounded-2xl py-5 px-6 bg-white dark:bg-slate-900 transition-all duration-200 hover:border-blue-300 dark:hover:border-blue-600 hover:shadow-md focus-within:border-blue-300 dark:focus-within:border-blue-600 focus-within:shadow-md group/re">
                            <form method="POST" action="save.php" class="space-y-4">
                                <input type="hidden" name="action" value="update_service_card">
                                <input type="hidden" name="id" value="<?= $service['id'] ?>">
                                <div class="grid grid-cols-1 md:grid-cols-[4rem_12rem_1fr_5rem] gap-4 items-center">
                                    <div class="w-12 h-12 rounded-full bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center text-blue-700 dark:text-blue-400 text-xl">
                                        <i class="fa-solid <?= htmlspecialchars($service['icon_class'] ?: 'fa-award') ?>"></i>
                                    </div>
                                    <input type="text" name="icon_class" value="<?= htmlspecialchars($service['icon_class']) ?>"
                                        class="px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-600 dark:text-slate-300 outline-none bg-slate-50 dark:bg-slate-950 transition-all duration-200 focus:bg-white dark:focus:bg-slate-800 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                                    <input type="text" name="title" value="<?= htmlspecialchars($service['title']) ?>"
                                        class="font-bold px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-slate-50 dark:bg-slate-950 transition-all duration-200 focus:bg-white dark:focus:bg-slate-800 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                                    <input type="number" name="display_order" value="<?= $service['display_order'] ?? 0 ?>"
                                        class="px-3 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-blue-600 dark:text-blue-400 font-bold text-center outline-none bg-slate-50 dark:bg-slate-950">
                                </div>
                                <textarea name="description" rows="3"
                                    class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-700 dark:text-slate-300 outline-none bg-slate-50 dark:bg-slate-950 transition-all duration-200 focus:bg-white dark:focus:bg-slate-800 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 resize-y"><?= htmlspecialchars($service['description'] ?? '') ?></textarea>
                                <div class="flex justify-end gap-2 opacity-0 transition-opacity duration-200 group-hover/re:opacity-100 group-focus-within/re:opacity-100">
                                    <button type="submit" class="inline-flex items-center gap-1.5 border-0 rounded-full text-xs font-bold uppercase tracking-wider px-4 py-2 cursor-pointer transition-all duration-150 bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-900/50">
                                        <i class="fa-solid fa-check"></i> Save
                                    </button>
                                    <a href="save.php?action=delete_service_card&id=<?= $service['id'] ?>"
                                        onclick="return confirm('Delete this service card?')"
                                        class="inline-flex items-center gap-1.5 rounded-full text-xs font-bold uppercase tracking-wider px-4 py-2 bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-900/50 transition-colors">
                                        <i class="fa-solid fa-trash"></i> Delete
                                    </a>
                                </div>
                            </form>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
</div>
