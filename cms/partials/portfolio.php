<div class="space-y-8">

    <div class="pb-6 border-b border-slate-200 dark:border-slate-800 transition-colors duration-300">
        <h1 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">Portfolio Page</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-2 font-medium">
            <?php
            $labels = ['hero' => 'Hero Section', 'projects' => 'Project Case Studies', 'testimonials' => 'Testimonials', 'clients' => 'Client Logos'];
            echo $labels[$tab] ?? ucfirst($tab);
            ?>
        </p>
    </div>

    <?php if ($tab === 'hero'): ?>
        <section class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden transition-colors duration-300">
            <div class="bg-slate-50 dark:bg-slate-800/50 px-8 py-6 border-b border-slate-200 dark:border-slate-800">
                <h2 class="text-lg font-bold text-slate-800 dark:text-slate-200">Portfolio Hero Text & Image</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Headline, sub-headline, and background photo for the Portfolio page.</p>
            </div>
            <form method="POST" action="save.php" enctype="multipart/form-data" class="p-8 space-y-6">
                <input type="hidden" name="action" value="update_site_content">
                <input type="hidden" name="redirect" value="portfolio&tab=hero">

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                    <div class="lg:col-span-2 space-y-5">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Hero Headline</label>
                            <input type="text" name="content[portfolio_hero_headline]"
                                value="<?= htmlspecialchars($content['portfolio_hero_headline'] ?? 'Proven Results.') ?>"
                                class="w-full p-3 border border-slate-300 dark:border-slate-700 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-200 transition-colors">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Hero Sub-headline</label>
                            <textarea name="content[portfolio_hero_subheadline]" rows="3"
                                class="w-full p-3 border border-slate-300 dark:border-slate-700 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none resize-y bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-200 transition-colors"><?= htmlspecialchars($content['portfolio_hero_subheadline'] ?? 'From local SMEs to multinational corporations, we deliver certification success.') ?></textarea>
                        </div>
                    </div>
                    <div class="bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl p-6 text-center flex flex-col gap-3">
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300">Portfolio Hero Image</label>
                        <img src="../<?= htmlspecialchars($content['portfolio_hero_image'] ?? 'assets/img/partner_hero.webp') ?>"
                            class="w-full h-40 object-cover rounded-xl border dark:border-slate-700 shadow-sm" alt="Portfolio Hero Preview">
                        <p class="text-[10px] text-slate-400">Upload to replace the current hero background.</p>
                        <input type="file" name="portfolio_hero_image" accept=".webp,image/webp"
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

    <?php elseif ($tab === 'projects'): ?>
        <section class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden transition-colors duration-300">
            <div class="bg-slate-50 dark:bg-slate-800/50 px-8 py-6 border-b border-slate-200 dark:border-slate-800">
                <h2 class="text-lg font-bold text-slate-800 dark:text-slate-200">Project Case Studies</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                    Each project card shows on the Portfolio page with an image, tag, summary, and results list.
                    Results are newline-separated bullet points.
                </p>
            </div>
            <div class="p-8">
                <form method="POST" action="save.php" enctype="multipart/form-data"
                    class="mb-12 p-6 bg-blue-50/50 dark:bg-blue-900/10 rounded-2xl border-2 border-dashed border-blue-200 dark:border-blue-800 space-y-4 transition-colors">
                    <input type="hidden" name="action" value="add_project">
                    <p class="text-xs font-bold text-blue-600 dark:text-blue-400 uppercase tracking-widest mb-1">Add New Project</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <input type="text" name="company" required placeholder="Company Name (e.g. MegaBuild Construction Corp.)"
                            class="p-3 border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-200 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-400 transition-colors">
                        <input type="text" name="tag" required placeholder="Certification Tag (e.g. ISO 45001)"
                            class="p-3 border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-200 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-400 transition-colors">
                    </div>
                    <textarea name="summary" required rows="2" placeholder="Short summary paragraph..."
                        class="w-full p-3 border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-200 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-400 resize-y transition-colors"></textarea>
                    <textarea name="results" rows="3"
                        placeholder="Results — one per line (e.g.:&#10;✓ Reduced site accidents by 40%&#10;✓ Certified in 6 Months)"
                        class="w-full p-3 border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-200 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-400 resize-y transition-colors"></textarea>
                    <div class="flex flex-col md:flex-row gap-4 items-center">
                        <input type="number" name="display_order" value="0" placeholder="Display Order"
                            class="w-28 p-3 border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-200 rounded-lg text-sm outline-none text-center transition-colors">
                        <input type="file" name="image" accept=".webp,image/webp"
                            class="text-xs text-slate-500 dark:text-slate-400 file:mr-2 file:py-1.5 file:px-4 file:rounded file:border-0 file:font-bold file:bg-blue-50 dark:file:bg-blue-900/30 file:text-blue-700 dark:file:text-blue-400">
                        <button type="submit"
                            class="ml-auto px-8 py-2.5 bg-green-600 hover:bg-green-700 text-white font-bold rounded-lg text-sm transition-colors shadow-sm">
                            Add Project
                        </button>
                    </div>
                </form>

                <?php
                $res = mysqli_query($conn, "SELECT * FROM portfolio_projects ORDER BY display_order ASC, id DESC");
                $count = mysqli_num_rows($res);
                ?>
                <?php if ($count === 0): ?>
                    <div class="text-center py-16 text-slate-400 dark:text-slate-500">
                        <i class="fa-solid fa-folder-open text-5xl mb-4 block opacity-30"></i>
                        <p class="font-bold text-slate-500 dark:text-slate-400">No projects yet.</p>
                        <p class="text-sm mt-1">Add your first case study above.</p>
                    </div>
                <?php endif; ?>

                <div class="space-y-6">
                    <?php while ($proj = mysqli_fetch_assoc($res)): ?>
                        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl overflow-hidden group hover:border-blue-300 dark:hover:border-blue-600 hover:shadow-md transition-all">
                            <form method="POST" action="save.php" enctype="multipart/form-data">
                                <input type="hidden" name="action" value="update_project">
                                <input type="hidden" name="id" value="<?= $proj['id'] ?>">
                                <div class="flex flex-col md:flex-row">
                                    <div class="relative md:w-48 h-40 md:h-auto shrink-0">
                                        <img src="../<?= htmlspecialchars($proj['image_path'] ?? '') ?>"
                                            class="w-full h-full object-cover"
                                            alt="<?= htmlspecialchars($proj['company']) ?>">
                                        <span class="absolute top-2 left-2 text-[10px] font-bold uppercase px-2 py-0.5 bg-blue-600 text-white rounded-full">
                                            <?= htmlspecialchars($proj['tag']) ?>
                                        </span>
                                    </div>
                                    <div class="flex-grow p-5 space-y-3">
                                        <div class="flex flex-col md:flex-row gap-3">
                                            <input type="text" name="company"
                                                value="<?= htmlspecialchars($proj['company']) ?>"
                                                class="flex-grow p-2 font-bold text-slate-800 dark:text-slate-200 border-b border-slate-200 dark:border-slate-700 focus:border-blue-400 outline-none bg-transparent transition-colors">
                                            <input type="text" name="tag"
                                                value="<?= htmlspecialchars($proj['tag']) ?>"
                                                placeholder="Tag"
                                                class="w-40 p-2 text-sm text-blue-700 dark:text-blue-400 font-bold border-b border-slate-200 dark:border-slate-700 focus:border-blue-400 outline-none bg-transparent transition-colors">
                                            <input type="number" name="display_order"
                                                value="<?= $proj['display_order'] ?? 0 ?>"
                                                class="w-16 p-2 text-xs border border-slate-200 dark:border-slate-700 bg-transparent text-slate-800 dark:text-slate-200 rounded outline-none text-center transition-colors"
                                                title="Display Order">
                                        </div>
                                        <textarea name="summary" rows="2"
                                            class="w-full p-2 text-sm text-slate-500 dark:text-slate-400 bg-slate-50 dark:bg-slate-950 border border-transparent rounded focus:border-blue-300 dark:focus:border-blue-600 focus:ring-1 focus:ring-blue-100 dark:focus:ring-blue-900 outline-none resize-y transition-colors"><?= htmlspecialchars($proj['summary']) ?></textarea>
                                        <textarea name="results" rows="3"
                                            class="w-full p-2 text-sm text-slate-400 dark:text-slate-500 bg-slate-50 dark:bg-slate-950 border border-transparent rounded focus:border-blue-300 dark:focus:border-blue-600 focus:ring-1 focus:ring-blue-100 dark:focus:ring-blue-900 outline-none resize-y transition-colors"
                                            placeholder="Results — one per line"><?= htmlspecialchars($proj['results'] ?? '') ?></textarea>
                                        <div class="flex items-center gap-3">
                                            <label class="text-xs text-slate-400">Replace image:</label>
                                            <input type="file" name="image" accept=".webp,image/webp"
                                                class="text-[10px] text-slate-500 dark:text-slate-400 file:mr-2 file:py-1 file:px-3 file:rounded file:border-0 file:font-bold file:bg-blue-50 dark:file:bg-blue-900/30 file:text-blue-700 dark:file:text-blue-400">
                                        </div>
                                    </div>
                                    <div class="flex md:flex-col gap-2 p-4 shrink-0 justify-center border-t md:border-t-0 md:border-l border-slate-100 dark:border-slate-800">
                                        <button type="submit"
                                            class="text-[10px] font-bold text-blue-700 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/30 hover:bg-blue-100 dark:hover:bg-blue-900/50 px-4 py-2 rounded-lg uppercase transition-colors">
                                            Save
                                        </button>
                                        <a href="save.php?action=delete_project&id=<?= $proj['id'] ?>"
                                            onclick="return confirm('Delete this project permanently?')"
                                            class="text-[10px] font-bold text-red-500 dark:text-red-400 bg-red-50 dark:bg-red-900/30 hover:bg-red-100 dark:hover:bg-red-900/50 px-4 py-2 rounded-lg uppercase transition-colors text-center">
                                            Delete
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </section>

    <?php elseif ($tab === 'testimonials'): ?>
        <section class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden transition-colors duration-300">
            <div class="bg-slate-50 dark:bg-slate-800/50 px-8 py-6 border-b border-slate-200 dark:border-slate-800">
                <h2 class="text-lg font-bold text-slate-800 dark:text-slate-200">Client Testimonials</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Testimonials cycle in the carousel on the Portfolio page.</p>
            </div>
            <div class="p-8">
                <form method="POST" action="save.php"
                    class="mb-10 p-6 bg-blue-50/50 dark:bg-blue-900/10 rounded-2xl border-2 border-dashed border-blue-200 dark:border-blue-800 space-y-4 transition-colors">
                    <input type="hidden" name="action" value="add_testimonial">
                    <p class="text-xs font-bold text-blue-600 dark:text-blue-400 uppercase tracking-widest mb-1">Add New Testimonial</p>
                    <textarea name="quote" required rows="3"
                        placeholder="Their testimonial quote (no quotation marks needed)..."
                        class="w-full p-3 border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-200 rounded-lg outline-none focus:ring-2 focus:ring-blue-400 resize-y italic transition-colors"></textarea>

                    <div class="mb-4">
                        <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-1">YouTube Video URL (Optional)</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-red-500">
                                <i class="fa-brands fa-youtube"></i>
                            </div>
                            <input type="url" name="video_url" placeholder="https://www.youtube.com/watch?v=..."
                                class="w-full pl-10 p-3 border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-200 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-400 transition-colors">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <input type="text" name="author_name" required placeholder="Full Name (e.g. Engr. Santos)"
                            class="p-3 border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-200 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-400 transition-colors">
                        <input type="text" name="author_role" placeholder="Title & Company (e.g. PM, MegaBuild)"
                            class="p-3 border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-200 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-400 transition-colors">
                        <input type="number" name="display_order" value="0" placeholder="Display Order"
                            class="p-3 border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-200 rounded-lg text-sm outline-none text-center transition-colors">
                    </div>
                    <button type="submit"
                        class="bg-blue-700 hover:bg-blue-800 text-white font-bold px-8 py-2.5 rounded-lg transition-colors shadow-md">
                        Add Testimonial
                    </button>
                </form>
                <div class="space-y-4">
                    <?php
                    $res = mysqli_query($conn, "SELECT * FROM testimonials ORDER BY display_order ASC, id DESC");
                    while ($t = mysqli_fetch_assoc($res)):
                    ?>
                        <div class="p-5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl group hover:border-blue-300 dark:hover:border-blue-600 hover:shadow-sm transition-all">
                            <form method="POST" action="save.php" class="space-y-3">
                                <input type="hidden" name="action" value="update_testimonial">
                                <input type="hidden" name="id" value="<?= $t['id'] ?>">
                                <textarea name="quote" rows="2"
                                    class="w-full p-2 text-sm italic text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-950 border border-transparent rounded focus:border-blue-300 dark:focus:border-blue-600 focus:ring-1 focus:ring-blue-100 dark:focus:ring-blue-900 outline-none resize-y transition-colors"><?= htmlspecialchars($t['quote']) ?></textarea>

                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-red-500/50">
                                        <i class="fa-brands fa-youtube"></i>
                                    </div>
                                    <input type="url" name="video_url" value="<?= htmlspecialchars($t['video_url'] ?? '') ?>" placeholder="YouTube URL"
                                        class="w-full pl-9 p-2 text-xs text-slate-500 dark:text-slate-400 bg-slate-50 dark:bg-slate-950 border border-transparent rounded focus:border-blue-300 dark:focus:border-blue-600 outline-none transition-colors">
                                </div>

                                <div class="flex flex-col md:flex-row gap-3 items-start md:items-center">
                                    <input type="text" name="author_name"
                                        value="<?= htmlspecialchars($t['author_name']) ?>"
                                        class="flex-grow p-2 text-sm font-bold text-slate-800 dark:text-slate-200 border-b border-transparent focus:border-blue-300 dark:focus:border-blue-600 outline-none bg-transparent transition-colors">
                                    <input type="text" name="author_role"
                                        value="<?= htmlspecialchars($t['author_role'] ?? '') ?>"
                                        class="flex-grow p-2 text-sm text-blue-600 dark:text-blue-400 border-b border-transparent focus:border-blue-300 dark:focus:border-blue-600 outline-none bg-transparent transition-colors">
                                    <input type="number" name="display_order"
                                        value="<?= $t['display_order'] ?? 0 ?>"
                                        class="w-16 p-2 text-xs border border-slate-200 dark:border-slate-700 bg-transparent text-slate-800 dark:text-slate-200 rounded outline-none text-center transition-colors"
                                        title="Display Order">
                                    <div class="flex gap-2 shrink-0">
                                        <button type="submit"
                                            class="text-[10px] font-bold text-blue-700 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/30 hover:bg-blue-100 dark:hover:bg-blue-900/50 px-3 py-1.5 rounded-full uppercase transition-colors">
                                            Save
                                        </button>
                                        <a href="save.php?action=delete_testimonial&id=<?= $t['id'] ?>"
                                            onclick="return confirm('Delete this testimonial?')"
                                            class="text-[10px] font-bold text-red-500 dark:text-red-400 bg-red-50 dark:bg-red-900/30 hover:bg-red-100 dark:hover:bg-red-900/50 px-3 py-1.5 rounded-full uppercase transition-colors">
                                            Delete
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </section>

    <?php elseif ($tab === 'clients'): ?>
        <section class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden transition-colors duration-300">
            <div class="bg-slate-50 dark:bg-slate-800/50 px-8 py-6 border-b border-slate-200 dark:border-slate-800">
                <h2 class="text-lg font-bold text-slate-800 dark:text-slate-200">Trusted By — Client Logo Strip</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Grayscale logos shown at the bottom of the Portfolio page.</p>
            </div>
            <div class="p-8">
                <form method="POST" action="save.php" enctype="multipart/form-data"
                    class="mb-10 p-6 bg-blue-50/50 dark:bg-blue-900/10 border-2 border-dashed border-blue-200 dark:border-blue-800 rounded-2xl space-y-4 transition-colors">
                    <input type="hidden" name="action" value="add_client_logo">
                    <p class="text-xs font-bold text-slate-600 dark:text-slate-300 uppercase tracking-widest mb-1">Upload New Client Logo</p>
                    <div class="flex flex-col md:flex-row gap-4 items-center">
                        <input type="text" name="alt_text" required placeholder="Company Name (used as alt text)"
                            class="flex-grow p-3 border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-200 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-400 transition-colors">
                        <input type="number" name="display_order" value="0" placeholder="Order"
                            class="w-28 p-3 border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-200 rounded-lg text-sm outline-none text-center transition-colors">
                        <input type="file" name="image" required accept=".webp,image/webp"
                            class="text-xs text-slate-500 dark:text-slate-400 file:mr-2 file:py-1.5 file:px-4 file:rounded file:border-0 file:font-bold file:bg-blue-50 dark:file:bg-blue-900/30 file:text-blue-700 dark:file:text-blue-400">
                        <button type="submit"
                            class="px-8 py-2.5 bg-green-600 hover:bg-green-700 text-white font-bold rounded-lg text-sm transition-colors shadow-sm whitespace-nowrap">
                            Add Logo
                        </button>
                    </div>
                </form>
                <div class="grid grid-cols-3 md:grid-cols-5 lg:grid-cols-6 gap-5">
                    <?php
                    $res = mysqli_query($conn, "SELECT * FROM portfolio_client_logos ORDER BY display_order ASC, id ASC");
                    while ($logo = mysqli_fetch_assoc($res)):
                    ?>
                        <div class="bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl p-4 text-center group hover:shadow-md transition-all relative flex flex-col items-center gap-2">
                            <img src="../<?= htmlspecialchars($logo['image_path']) ?>"
                                class="h-12 w-auto grayscale hover:grayscale-0 transition-all mx-auto opacity-80 hover:opacity-100"
                                alt="<?= htmlspecialchars($logo['alt_text']) ?>">
                            <a href="save.php?action=delete_client_logo&id=<?= $logo['id'] ?>"
                                onclick="return confirm('Remove this client logo?')"
                                class="absolute top-1 right-1 bg-red-500 hover:bg-red-600 text-white p-1 rounded-full opacity-0 group-hover:opacity-100 transition-all shadow">
                                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </a>
                            <form method="POST" action="save.php" enctype="multipart/form-data" class="w-full mt-auto pt-3 border-t border-slate-100 dark:border-slate-800 space-y-2">
                                <input type="hidden" name="action" value="update_client_logo">
                                <input type="hidden" name="id" value="<?= $logo['id'] ?>">
                                <input type="text" name="alt_text" value="<?= htmlspecialchars($logo['alt_text']) ?>"
                                    class="w-full text-[10px] text-center text-slate-500 dark:text-slate-400 bg-transparent border-0 border-b border-transparent px-1 py-1 outline-none focus:bg-slate-50 dark:focus:bg-slate-800 focus:border-blue-500 rounded-t-md">
                                <div class="flex items-center justify-center gap-2">
                                    <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Order</span>
                                    <input type="number" name="display_order" value="<?= $logo['display_order'] ?? 0 ?>"
                                        class="w-12 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded px-1 py-0.5 text-[10px] font-bold text-blue-600 dark:text-blue-400 text-center outline-none">
                                </div>
                                <input type="file" name="image" accept=".webp,image/webp"
                                    class="w-full text-[9px] text-slate-500 dark:text-slate-400 file:mr-1 file:py-1 file:px-2 file:rounded file:border-0 file:font-bold file:bg-blue-50 dark:file:bg-blue-900/30 file:text-blue-700 dark:file:text-blue-400">
                                <button type="submit" class="inline-flex items-center gap-1.5 border-0 rounded-full text-[10px] font-bold uppercase tracking-wider px-4 py-2 cursor-pointer transition-all duration-200 bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-900/50">
                                    <i class="fa-solid fa-check"></i> Save
                                </button>
                            </form>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

</div>
