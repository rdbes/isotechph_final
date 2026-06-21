<!-- cms/partials/home.php -->
<div class="space-y-8">

    <div class="pb-6 border-b border-slate-200 dark:border-slate-800 transition-colors duration-300">
        <h1 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">Home Page</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-2 font-medium">
            <?php
            $labels = ['hero' => 'Hero & Stats', 'checklist' => 'Audit Checklist', 'gallery' => 'Photo Gallery', 'faqs' => 'FAQs'];
            echo $labels[$tab] ?? ucfirst($tab);
            ?>
        </p>
    </div>

    <?php if ($tab === 'hero'): ?>
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden transition-colors duration-300">
            <div class="bg-slate-50 dark:bg-slate-800/50 px-8 py-6 border-b border-slate-200 dark:border-slate-800">
                <h2 class="text-lg font-bold text-slate-800 dark:text-slate-200">Hero Section</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Headline, sub-headline, background image, and animated counters.</p>
            </div>
            <div class="p-8">
                <form method="POST" action="save.php" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="update_site_content">
                    <input type="hidden" name="redirect" value="home&tab=hero">

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
                        <div class="lg:col-span-2 flex flex-col gap-6">
                            <div>
                                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Headline</label>
                                <input type="text" name="content[hero_headline]"
                                    value="<?= htmlspecialchars($content['hero_headline'] ?? '') ?>"
                                    class="w-full px-4 py-3 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-white dark:bg-slate-950 transition-all duration-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Sub-headline</label>
                                <textarea name="content[hero_subheadline]" rows="4" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-white dark:bg-slate-950 transition-all duration-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 resize-y"><?= htmlspecialchars($content['hero_subheadline'] ?? '') ?></textarea>
                            </div>
                        </div>
                        <div class="bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl p-6 text-center">
                            <span class="block text-sm font-bold text-slate-600 dark:text-slate-300 mb-3"><i class="fa-solid fa-image text-blue-500 mr-2"></i>Hero Image</span>
                            <img src="../<?= htmlspecialchars($content['hero_image'] ?? 'assets/img/hero.webp') ?>" alt="" class="w-full h-40 object-cover rounded-xl border border-slate-200 dark:border-slate-700 mb-4 shadow-sm">
                            <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 mb-3 uppercase tracking-wider">Upload to replace</p>
                            <input type="file" name="hero_image" accept=".webp,image/webp" class="w-full text-sm text-slate-600 dark:text-slate-400 file:bg-blue-50 dark:file:bg-blue-900/30 file:border-0 file:text-blue-700 dark:file:text-blue-400 file:font-bold file:text-sm file:px-4 file:py-2 file:rounded-lg file:cursor-pointer file:mr-3 hover:file:bg-blue-100 dark:hover:file:bg-blue-900/50 file:transition-colors">
                        </div>
                    </div>

                    <div class="border-t border-slate-200 dark:border-slate-800 pt-8 mt-2">
                        <p class="text-xs font-extrabold uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-6 pb-4 border-b border-slate-100 dark:border-slate-800"><i class="fa-solid fa-chart-line mr-2 text-blue-500 text-sm"></i>Counter Stats</p>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                            <?php
                            $stats = ['stat_years' => 'Years of Experience', 'stat_audits' => 'Audits Passed', 'stat_success' => 'Success Rate (%)'];
                            foreach ($stats as $k => $lbl): ?>
                                <div class="bg-blue-50/50 dark:bg-blue-900/10 border border-blue-200 dark:border-blue-800 rounded-2xl p-6 text-center">
                                    <label class="block text-xs font-extrabold uppercase tracking-widest text-blue-600 dark:text-blue-400 mb-3"><?= $lbl ?></label>
                                    <input type="number" name="content[<?= $k ?>]"
                                        value="<?= htmlspecialchars($content[$k] ?? '0') ?>" class="bg-transparent border-0 border-b-2 border-blue-300 dark:border-blue-700 w-24 text-center text-4xl font-black text-blue-700 dark:text-blue-400 outline-none focus:border-blue-500 transition-colors py-1">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="inline-flex items-center gap-2 border-0 rounded-xl text-sm font-bold px-6 py-3 cursor-pointer transition-all duration-200 bg-blue-600 text-white hover:bg-blue-700 shadow-sm">
                            <i class="fa-solid fa-floppy-disk text-base"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>

    <?php elseif ($tab === 'checklist'): ?>
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden transition-colors duration-300">
            <div class="bg-slate-50 dark:bg-slate-800/50 px-8 py-6 border-b border-slate-200 dark:border-slate-800">
                <div>
                    <h2 class="text-lg font-bold text-slate-800 dark:text-slate-200">Audit Readiness Checklist</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Items grouped by category on the Home page self-assessment widget.</p>
                </div>
            </div>
            <div class="p-8">
                <div class="bg-blue-50/50 dark:bg-blue-900/10 border-2 border-dashed border-blue-200 dark:border-blue-800 rounded-2xl p-6 mb-10">
                    <p class="text-xs font-extrabold uppercase tracking-widest text-blue-600 dark:text-blue-400 mb-4"><i class="fa-solid fa-plus mr-2 text-sm"></i>New Checklist Item</p>
                    <form method="POST" action="save.php">
                        <input type="hidden" name="action" value="add_checklist">
                        <div class="flex flex-wrap gap-4 mb-4">
                            <input type="text" name="item_text" required placeholder="Requirement text…"
                                class="flex-1 min-w-64 px-4 py-3 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-white dark:bg-slate-950 transition-all duration-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                            <select name="category" class="w-56 px-4 py-3 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-white dark:bg-slate-950 transition-all duration-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 appearance-none cursor-pointer">
                                <option value="leadership">Leadership & Policy</option>
                                <option value="operations">Operations & Documentation</option>
                                <option value="performance">Performance & Improvement</option>
                            </select>
                            <div class="self-center inline-flex items-center gap-2 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-full px-4 py-2 text-xs font-bold text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                <i class="fa-solid fa-sort text-slate-400 dark:text-slate-500"></i> Order
                                <input type="number" name="display_order" value="0" class="w-10 bg-transparent border-0 outline-none text-sm font-bold text-blue-600 dark:text-blue-400 text-center p-0">
                            </div>
                        </div>
                        <button type="submit" class="inline-flex items-center gap-2 border-0 text-sm font-bold px-5 py-2.5 rounded-xl cursor-pointer transition-all duration-200 bg-blue-600 text-white hover:bg-blue-700 shadow-sm">
                            <i class="fa-solid fa-plus text-base"></i> Add Item
                        </button>
                    </form>
                </div>

                <?php
                $cats = ['leadership' => 'Leadership & Policy', 'operations' => 'Operations & Documentation', 'performance' => 'Performance & Improvement'];
                foreach ($cats as $ck => $cl):
                    $res = mysqli_query($conn, "SELECT * FROM audit_checklist WHERE category='$ck' ORDER BY display_order ASC,id ASC");
                    $rows = mysqli_fetch_all($res, MYSQLI_ASSOC);
                ?>
                    <div class="mb-10 last:mb-0">
                        <div class="flex items-center gap-3 mb-5">
                            <span class="w-2.5 h-2.5 rounded-full bg-blue-500 inline-block shadow-sm"></span>
                            <span class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-widest"><?= $cl ?></span>
                            <span class="text-xs text-slate-400 dark:text-slate-500 font-semibold bg-slate-100 dark:bg-slate-800 px-2 py-0.5 rounded-md"><?= count($rows) ?> items</span>
                        </div>
                        <?php if (empty($rows)): ?>
                            <p class="text-sm text-slate-400 dark:text-slate-500 italic pl-6">No items yet.</p>
                        <?php endif; ?>
                        <div class="flex flex-col gap-3">
                            <?php foreach ($rows as $row): ?>
                                <div class="border border-slate-200 dark:border-slate-700 rounded-2xl py-4 px-6 bg-white dark:bg-slate-900 transition-all duration-200 hover:border-blue-300 dark:hover:border-blue-600 hover:shadow-md focus-within:border-blue-300 dark:focus-within:border-blue-600 focus-within:shadow-md group/re">
                                    <form method="POST" action="save.php" class="flex flex-wrap items-center gap-4">
                                        <input type="hidden" name="action" value="update_checklist">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">

                                        <input type="text" name="item_text"
                                            value="<?= htmlspecialchars($row['item_text']) ?>"
                                            class="flex-1 min-w-48 px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-slate-50 dark:bg-slate-950 transition-all duration-200 focus:bg-white dark:focus:bg-slate-800 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 hover:border-slate-300 dark:hover:border-slate-600">

                                        <select name="category" class="w-48 px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-slate-50 dark:bg-slate-950 transition-all duration-200 focus:bg-white dark:focus:bg-slate-800 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 appearance-none cursor-pointer hover:border-slate-300 dark:hover:border-slate-600">
                                            <option value="leadership" <?= $row['category'] === 'leadership'  ? 'selected' : '' ?>>Leadership</option>
                                            <option value="operations" <?= $row['category'] === 'operations'  ? 'selected' : '' ?>>Operations</option>
                                            <option value="performance" <?= $row['category'] === 'performance' ? 'selected' : '' ?>>Performance</option>
                                        </select>

                                        <div class="inline-flex items-center gap-1.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-full px-4 py-2 text-xs font-bold text-slate-500 dark:text-slate-400 whitespace-nowrap shadow-sm">
                                            <i class="fa-solid fa-sort text-slate-300 dark:text-slate-500"></i>
                                            <input type="number" name="display_order" value="<?= $row['display_order'] ?? 0 ?>" class="w-10 bg-transparent border-0 outline-none text-sm font-bold text-blue-600 dark:text-blue-400 text-center p-0">
                                        </div>

                                        <div class="flex gap-2 opacity-0 transition-opacity duration-200 group-hover/re:opacity-100 group-focus-within/re:opacity-100">
                                            <button type="submit" class="inline-flex items-center gap-1.5 border-0 rounded-full text-xs font-bold uppercase tracking-wider px-4 py-2 cursor-pointer transition-all duration-150 no-underline bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-900/50">
                                                <i class="fa-solid fa-check"></i> Save
                                            </button>
                                            <a href="save.php?action=delete_checklist&id=<?= $row['id'] ?>"
                                                onclick="return confirm('Delete this item?')"
                                                class="inline-flex items-center gap-1.5 border-0 rounded-full text-xs font-bold uppercase tracking-wider px-4 py-2 cursor-pointer transition-all duration-150 no-underline bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-900/50">
                                                <i class="fa-solid fa-trash"></i> Delete
                                            </a>
                                        </div>
                                    </form>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    <?php elseif ($tab === 'gallery'): ?>
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden transition-colors duration-300">
            <div class="bg-slate-50 dark:bg-slate-800/50 px-8 py-6 border-b border-slate-200 dark:border-slate-800">
                <h2 class="text-lg font-bold text-slate-800 dark:text-slate-200">Live Action Gallery</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Filterable photo grid on the Home page — Audit or Training categories.</p>
            </div>
            <div class="p-8">
                <div class="bg-blue-50/50 dark:bg-blue-900/10 border-2 border-dashed border-blue-200 dark:border-blue-800 rounded-2xl p-6 mb-10">
                    <p class="text-xs font-extrabold uppercase tracking-widest text-blue-600 dark:text-blue-400 mb-4"><i class="fa-solid fa-cloud-arrow-up mr-2 text-sm"></i>Upload Photo</p>
                    <form method="POST" action="save.php" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="add_gallery">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <input type="text" name="title" required placeholder="Event title" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-white dark:bg-slate-950 transition-all duration-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                            <input type="text" name="subtitle" placeholder="Location / company" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-white dark:bg-slate-950 transition-all duration-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                            <select name="category" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-white dark:bg-slate-950 transition-all duration-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 appearance-none cursor-pointer">
                                <option value="audit">Site Audit</option>
                                <option value="training">Training</option>
                            </select>
                            <div class="self-center inline-flex items-center gap-2 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-full px-4 py-2 text-xs font-bold text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                <i class="fa-solid fa-sort text-slate-400 dark:text-slate-500"></i> Order
                                <input type="number" name="display_order" value="0" class="w-10 bg-transparent border-0 outline-none text-sm font-bold text-blue-600 dark:text-blue-400 text-center p-0">
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-4">
                            <input type="file" name="image" required accept=".webp,image/webp" class="flex-1 w-full text-sm text-slate-600 dark:text-slate-400 file:bg-blue-50 dark:file:bg-blue-900/30 file:border-0 file:text-blue-700 dark:file:text-blue-400 file:font-bold file:text-sm file:px-4 file:py-2.5 file:rounded-xl file:cursor-pointer file:mr-4 hover:file:bg-blue-100 dark:hover:file:bg-blue-900/50 file:transition-colors">
                            <button type="submit" class="inline-flex items-center gap-2 border-0 text-sm font-bold px-6 py-3 rounded-xl cursor-pointer transition-all duration-200 bg-green-600 text-white hover:bg-green-700 shadow-sm">
                                <i class="fa-solid fa-cloud-arrow-up text-base"></i> Upload
                            </button>
                        </div>
                    </form>
                </div>

                <div class="grid grid-cols-[repeat(auto-fill,minmax(14rem,1fr))] gap-6">
                    <?php
                    $res = mysqli_query($conn, "SELECT * FROM gallery ORDER BY display_order ASC,id DESC");
                    while ($img = mysqli_fetch_assoc($res)):
                    ?>
                        <div class="border border-slate-200 dark:border-slate-700 rounded-2xl overflow-hidden bg-white dark:bg-slate-900 transition-all duration-200 hover:shadow-lg hover:border-blue-300 dark:hover:border-blue-600 group/gal">
                            <div class="relative h-44">
                                <img src="../<?= htmlspecialchars($img['image_path']) ?>"
                                    class="w-full h-full object-cover"
                                    alt="<?= htmlspecialchars($img['title']) ?>">
                                <span class="absolute top-3 left-3 inline-block px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-widest shadow-sm <?= $img['category'] === 'training' ? 'bg-green-50 dark:bg-green-900/50 text-green-700 dark:text-green-300 border border-green-200 dark:border-green-800' : 'bg-blue-50 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800' ?>">
                                    <?= $img['category'] ?>
                                </span>
                                <a href="save.php?action=delete_gallery&id=<?= $img['id'] ?>"
                                    class="absolute top-3 right-3 w-8 h-8 bg-red-600/90 backdrop-blur-sm rounded-full flex items-center justify-center text-white text-xs opacity-0 transition-opacity duration-200 group-hover/gal:opacity-100 hover:bg-red-700 shadow-sm no-underline" onclick="return confirm('Delete photo?')">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </div>
                            <form method="POST" action="save.php" enctype="multipart/form-data" class="px-5 pt-5 pb-4">
                                <input type="hidden" name="action" value="update_gallery_meta">
                                <input type="hidden" name="id" value="<?= $img['id'] ?>">

                                <input type="text" name="title"
                                    value="<?= htmlspecialchars($img['title']) ?>"
                                    class="font-bold text-sm mb-1.5 w-full bg-transparent border-0 border-b border-transparent px-1 py-1 text-slate-800 dark:text-slate-200 outline-none transition-colors duration-200 focus:border-blue-500 focus:bg-slate-50 dark:focus:bg-slate-800 rounded-t-md">

                                <input type="text" name="subtitle"
                                    value="<?= htmlspecialchars($img['subtitle'] ?? '') ?>"
                                    placeholder="Subtitle…"
                                    class="text-xs text-slate-500 dark:text-slate-400 w-full bg-transparent border-0 border-b border-transparent px-1 py-1 outline-none transition-colors duration-200 focus:border-blue-500 focus:bg-slate-50 dark:focus:bg-slate-800 rounded-t-md">

                                <div class="mt-3">
                                    <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">Replace Image</label>
                                    <input type="file" name="image" accept=".webp,image/webp"
                                        class="w-full text-[10px] text-slate-500 dark:text-slate-400 file:mr-2 file:py-1 file:px-3 file:rounded file:border-0 file:font-bold file:bg-blue-50 dark:file:bg-blue-900/30 file:text-blue-700 dark:file:text-blue-400">
                                </div>

                                <div class="flex items-center justify-between mt-4 gap-2 border-t border-slate-100 dark:border-slate-800 pt-3">
                                    <select name="category" class="text-xs px-2 py-1.5 w-full border border-slate-200 dark:border-slate-700 rounded-lg text-slate-700 dark:text-slate-300 outline-none bg-white dark:bg-slate-950 transition-all duration-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 appearance-none cursor-pointer">
                                        <option value="audit" <?= $img['category'] === 'audit'    ? 'selected' : '' ?>>Audit</option>
                                        <option value="training" <?= $img['category'] === 'training' ? 'selected' : '' ?>>Training</option>
                                    </select>
                                    <div class="inline-flex items-center gap-1 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-full px-3 py-1.5 text-xs font-bold text-slate-500 dark:text-slate-400 whitespace-nowrap">
                                        <input type="number" name="display_order"
                                            value="<?= $img['display_order'] ?? 0 ?>" class="w-8 bg-transparent border-0 outline-none text-xs font-bold text-blue-600 dark:text-blue-400 text-center p-0">
                                    </div>
                                    <button type="submit" class="whitespace-nowrap inline-flex items-center justify-center w-8 h-8 border-0 rounded-full text-xs font-bold cursor-pointer transition-all duration-200 no-underline bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-900/50">
                                        <i class="fa-solid fa-check"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>

    <?php elseif ($tab === 'faqs'): ?>
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden transition-colors duration-300">
            <div class="bg-slate-50 dark:bg-slate-800/50 px-8 py-6 border-b border-slate-200 dark:border-slate-800">
                <h2 class="text-lg font-bold text-slate-800 dark:text-slate-200">Frequently Asked Questions</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Accordion-style Q&A shown at the bottom of the Home page.</p>
            </div>
            <div class="p-8">
                <div class="bg-blue-50/50 dark:bg-blue-900/10 border-2 border-dashed border-blue-200 dark:border-blue-800 rounded-2xl p-6 mb-10">
                    <p class="text-xs font-extrabold uppercase tracking-widest text-blue-600 dark:text-blue-400 mb-4"><i class="fa-solid fa-plus mr-2 text-sm"></i>New FAQ</p>
                    <form method="POST" action="save.php" class="flex flex-col gap-4">
                        <input type="hidden" name="action" value="add_faq">
                        <input type="text" name="question" required placeholder="The question…" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-white dark:bg-slate-950 transition-all duration-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                        <textarea name="answer" required rows="3" placeholder="The answer…" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-white dark:bg-slate-950 transition-all duration-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 resize-y"></textarea>
                        <div class="flex items-center gap-4">
                            <div class="inline-flex items-center gap-2 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-full px-4 py-2 text-xs font-bold text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                <i class="fa-solid fa-sort text-slate-400 dark:text-slate-500"></i> Order
                                <input type="number" name="display_order" value="0" class="w-10 bg-transparent border-0 outline-none text-sm font-bold text-blue-600 dark:text-blue-400 text-center p-0">
                            </div>
                            <button type="submit" class="inline-flex items-center gap-2 border-0 text-sm font-bold px-6 py-2.5 rounded-xl cursor-pointer transition-all duration-200 bg-blue-600 text-white hover:bg-blue-700 shadow-sm">
                                <i class="fa-solid fa-plus text-base"></i> Add FAQ
                            </button>
                        </div>
                    </form>
                </div>
                <div class="flex flex-col gap-4">
                    <?php
                    $res = mysqli_query($conn, "SELECT * FROM faqs ORDER BY display_order ASC,id DESC");
                    while ($row = mysqli_fetch_assoc($res)):
                    ?>
                        <div class="border border-slate-200 dark:border-slate-700 rounded-2xl py-5 px-6 bg-white dark:bg-slate-900 transition-all duration-200 hover:border-blue-300 dark:hover:border-blue-600 hover:shadow-md focus-within:border-blue-300 dark:focus-within:border-blue-600 focus-within:shadow-md group/re">
                            <form method="POST" action="save.php" class="flex flex-col gap-4">
                                <input type="hidden" name="action" value="update_faq">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <div class="flex items-start gap-4">
                                    <input type="text" name="question"
                                        value="<?= htmlspecialchars($row['question']) ?>"
                                        class="flex-1 font-bold w-full px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-slate-50 dark:bg-slate-950 transition-all duration-200 focus:bg-white dark:focus:bg-slate-800 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 hover:border-slate-300 dark:hover:border-slate-600">

                                    <div class="mt-1 inline-flex items-center gap-1.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-full px-4 py-2 text-xs font-bold text-slate-500 dark:text-slate-400 whitespace-nowrap shadow-sm">
                                        <i class="fa-solid fa-sort text-slate-300 dark:text-slate-500"></i>
                                        <input type="number" name="display_order" value="<?= $row['display_order'] ?? 0 ?>" class="w-10 bg-transparent border-0 outline-none text-sm font-bold text-blue-600 dark:text-blue-400 text-center p-0">
                                    </div>

                                    <div class="mt-1 flex gap-2 opacity-0 transition-opacity duration-200 group-hover/re:opacity-100 group-focus-within/re:opacity-100">
                                        <button type="submit" class="inline-flex items-center gap-1.5 border-0 rounded-full text-xs font-bold uppercase tracking-wider px-4 py-2 cursor-pointer transition-all duration-150 no-underline bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-900/50">
                                            <i class="fa-solid fa-check"></i> Save
                                        </button>
                                        <a href="save.php?action=delete_faq&id=<?= $row['id'] ?>"
                                            onclick="return confirm('Delete this FAQ?')"
                                            class="inline-flex items-center gap-1.5 border-0 rounded-full text-xs font-bold uppercase tracking-wider px-4 py-2 cursor-pointer transition-all duration-150 no-underline bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-900/50">
                                            <i class="fa-solid fa-trash"></i> Delete
                                        </a>
                                    </div>
                                </div>
                                <textarea name="answer" rows="2" class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-700 dark:text-slate-300 outline-none bg-slate-50 dark:bg-slate-950 transition-all duration-200 focus:bg-white dark:focus:bg-slate-800 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 hover:border-slate-300 dark:hover:border-slate-600 resize-y"><?= htmlspecialchars($row['answer']) ?></textarea>
                            </form>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
