<!-- cms/partials/about.php -->
<div class="space-y-8">

    <div class="pb-6 border-b border-slate-200 dark:border-slate-800 transition-colors duration-300">
        <h1 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">About Page</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-2 font-medium">
            <?php
            $labels = ['hero' => 'Hero & Timeline', 'team' => 'Team Members', 'commitments' => 'Commitments', 'logos' => 'Compliance Logos'];
            echo $labels[$tab] ?? ucfirst($tab);
            ?>
        </p>
    </div>

    <?php if ($tab === 'hero'): ?>
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden transition-colors duration-300">
            <div class="bg-slate-50 dark:bg-slate-800/50 px-8 py-6 border-b border-slate-200 dark:border-slate-800">
                <h2 class="text-lg font-bold text-slate-800 dark:text-slate-200">Hero Text & Image</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Page headline, sub-headline, history labels, and background photo.</p>
            </div>
            <div class="p-8">
                <form method="POST" action="save.php" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="update_site_content">
                    <input type="hidden" name="redirect" value="about&tab=hero">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
                        <div class="lg:col-span-2 flex flex-col gap-6">
                            <div>
                                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Hero Headline</label>
                                <input type="text" name="content[about_hero_headline]"
                                    value="<?= htmlspecialchars($content['about_hero_headline'] ?? '') ?>" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-white dark:bg-slate-950 transition-all duration-200 focus:border-blue-500 dark:focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:focus:ring-blue-500/20">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Hero Sub-headline</label>
                                <textarea name="content[about_hero_subheadline]" rows="2" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-white dark:bg-slate-950 transition-all duration-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:focus:ring-blue-500/20 resize-y"><?= htmlspecialchars($content['about_hero_subheadline'] ?? '') ?></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">History Section Headline</label>
                                <input type="text" name="content[about_history_headline]"
                                    value="<?= htmlspecialchars($content['about_history_headline'] ?? '') ?>" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-white dark:bg-slate-950 transition-all duration-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:focus:ring-blue-500/20">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">History Sub-headline</label>
                                <input type="text" name="content[about_history_subheadline]"
                                    value="<?= htmlspecialchars($content['about_history_subheadline'] ?? '') ?>" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-white dark:bg-slate-950 transition-all duration-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:focus:ring-blue-500/20">
                            </div>
                        </div>
                        <div class="bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl p-6 text-center">
                            <span class="block text-sm font-bold text-slate-600 dark:text-slate-300 mb-3"><i class="fa-solid fa-image text-blue-500 mr-2"></i>About Hero Image</span>
                            <img src="../<?= htmlspecialchars($content['about_hero_image'] ?? 'assets/img/about_hero.webp') ?>" alt="" class="w-full h-40 object-cover rounded-xl border border-slate-200 dark:border-slate-700 mb-4 shadow-sm">
                            <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 mb-3 uppercase tracking-wider">Upload to replace</p>
                            <input type="file" name="about_hero_image" accept=".webp,image/webp" class="w-full text-sm text-slate-600 dark:text-slate-400 file:bg-blue-50 dark:file:bg-blue-900/30 file:border-0 file:text-blue-700 dark:file:text-blue-400 file:font-bold file:text-sm file:px-4 file:py-2 file:rounded-lg file:cursor-pointer file:mr-3 hover:file:bg-blue-100 dark:hover:file:bg-blue-900/50 file:transition-colors">
                        </div>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="inline-flex items-center gap-2 border-0 rounded-xl text-sm font-bold px-6 py-3 cursor-pointer transition-all duration-200 bg-blue-600 text-white hover:bg-blue-700 dark:bg-blue-600 dark:hover:bg-blue-500 shadow-sm">
                            <i class="fa-solid fa-floppy-disk text-base"></i> Save Hero
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden transition-colors duration-300">
            <div class="bg-slate-50 dark:bg-slate-800/50 px-8 py-6 border-b border-slate-200 dark:border-slate-800">
                <h2 class="text-lg font-bold text-slate-800 dark:text-slate-200">Company Timeline</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Milestone events displayed in a zigzag timeline on the About page.</p>
            </div>
            <div class="p-8">
                <div class="bg-blue-50/50 dark:bg-blue-900/10 border-2 border-dashed border-blue-200 dark:border-blue-800 rounded-2xl p-6 mb-10 transition-colors duration-300">
                    <p class="text-xs font-extrabold uppercase tracking-widest text-blue-600 dark:text-blue-400 mb-4"><i class="fa-solid fa-plus mr-2 text-sm"></i>New Event</p>
                    <form method="POST" action="save.php" class="flex flex-col gap-4">
                        <input type="hidden" name="action" value="add_timeline">
                        <div class="flex flex-wrap gap-4">
                            <input type="text" name="year" required placeholder="Year" class="w-24 px-4 py-3 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-white dark:bg-slate-950 transition-all duration-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:focus:ring-blue-500/20">
                            <input type="text" name="title" required placeholder="Event title" class="flex-1 min-w-48 px-4 py-3 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-white dark:bg-slate-950 transition-all duration-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:focus:ring-blue-500/20">
                            <div class="self-center inline-flex items-center gap-2 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-full px-4 py-2 text-xs font-bold text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                <i class="fa-solid fa-sort text-slate-400 dark:text-slate-500"></i> Order
                                <input type="number" name="display_order" value="0" class="w-10 bg-transparent border-0 outline-none text-sm font-bold text-blue-600 dark:text-blue-400 text-center p-0">
                            </div>
                        </div>
                        <textarea name="description" rows="2" placeholder="Short description…" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-white dark:bg-slate-950 transition-all duration-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:focus:ring-blue-500/20 resize-y"></textarea>
                        <div>
                            <button type="submit" class="inline-flex items-center gap-2 border-0 text-sm font-bold px-6 py-3 rounded-xl cursor-pointer transition-all duration-200 bg-blue-600 text-white hover:bg-blue-700 shadow-sm">
                                <i class="fa-solid fa-plus text-base"></i> Add Event
                            </button>
                        </div>
                    </form>
                </div>
                <div class="flex flex-col gap-4">
                    <?php
                    $res = mysqli_query($conn, "SELECT * FROM about_timeline ORDER BY display_order ASC,year ASC");
                    while ($row = mysqli_fetch_assoc($res)):
                    ?>
                        <div class="border border-slate-200 dark:border-slate-700 rounded-2xl py-5 px-6 bg-white dark:bg-slate-900 transition-all duration-200 hover:border-blue-300 dark:hover:border-blue-600 hover:shadow-md focus-within:border-blue-300 dark:focus-within:border-blue-600 focus-within:shadow-md group/re">
                            <form method="POST" action="save.php" class="flex flex-col gap-4">
                                <input type="hidden" name="action" value="edit_timeline">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <div class="flex flex-wrap items-start md:items-center gap-4">
                                    <input type="text" name="year"
                                        value="<?= htmlspecialchars($row['year']) ?>"
                                        class="w-24 font-black text-base text-blue-700 dark:text-blue-400 text-center px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl outline-none bg-slate-50 dark:bg-slate-950 transition-all duration-200 focus:bg-white dark:focus:bg-slate-800 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 hover:border-slate-300 dark:hover:border-slate-600">
                                    <input type="text" name="title"
                                        value="<?= htmlspecialchars($row['title']) ?>"
                                        class="flex-1 font-bold min-w-48 px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-slate-50 dark:bg-slate-950 transition-all duration-200 focus:bg-white dark:focus:bg-slate-800 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 hover:border-slate-300 dark:hover:border-slate-600">
                                    <div class="inline-flex items-center gap-1.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-full px-4 py-2 text-xs font-bold text-slate-500 dark:text-slate-400 whitespace-nowrap shadow-sm mt-1 md:mt-0">
                                        <i class="fa-solid fa-sort text-slate-300 dark:text-slate-500"></i>
                                        <input type="number" name="display_order" value="<?= $row['display_order'] ?? 0 ?>" class="w-10 bg-transparent border-0 outline-none text-sm font-bold text-blue-600 dark:text-blue-400 text-center p-0">
                                    </div>
                                    <div class="flex gap-2 opacity-0 transition-opacity duration-200 group-hover/re:opacity-100 group-focus-within/re:opacity-100 mt-1 md:mt-0">
                                        <button type="submit" class="inline-flex items-center gap-1.5 border-0 rounded-full text-xs font-bold uppercase tracking-wider px-4 py-2 cursor-pointer transition-all duration-150 no-underline bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-900/50">
                                            <i class="fa-solid fa-check"></i> Save
                                        </button>
                                        <a href="save.php?action=delete_timeline&id=<?= $row['id'] ?>"
                                            onclick="return confirm('Delete event?')"
                                            class="inline-flex items-center gap-1.5 border-0 rounded-full text-xs font-bold uppercase tracking-wider px-4 py-2 cursor-pointer transition-all duration-150 no-underline bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-900/50">
                                            <i class="fa-solid fa-trash"></i> Delete
                                        </a>
                                    </div>
                                </div>
                                <textarea name="description" rows="2" class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-700 dark:text-slate-300 outline-none bg-slate-50 dark:bg-slate-950 transition-all duration-200 focus:bg-white dark:focus:bg-slate-800 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 hover:border-slate-300 dark:hover:border-slate-600 resize-y"><?= htmlspecialchars($row['description']) ?></textarea>
                            </form>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>

    <?php elseif ($tab === 'team'): ?>
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden transition-colors duration-300">
            <div class="bg-slate-50 dark:bg-slate-800/50 px-8 py-6 border-b border-slate-200 dark:border-slate-800">
                <h2 class="text-lg font-bold text-slate-800 dark:text-slate-200">Leadership Team</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Member cards shown in a 4-column grid on the About page.</p>
            </div>
            <div class="p-8">
                <div class="bg-blue-50/50 dark:bg-blue-900/10 border-2 border-dashed border-blue-200 dark:border-blue-800 rounded-2xl p-6 mb-10">
                    <p class="text-xs font-extrabold uppercase tracking-widest text-blue-600 dark:text-blue-400 mb-4"><i class="fa-solid fa-user-plus mr-2 text-sm"></i>Add Member</p>
                    <form method="POST" action="save.php" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="add_team">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <input type="text" name="name" required placeholder="Full Name" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-white dark:bg-slate-950 transition-all duration-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                            <input type="text" name="role" required placeholder="Title / Role" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-white dark:bg-slate-950 transition-all duration-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                        </div>
                        <textarea name="description" rows="2" placeholder="Short bio or expertise…" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-white dark:bg-slate-950 transition-all duration-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 mb-4 resize-y"></textarea>
                        <div class="flex flex-wrap items-center gap-4">
                            <div class="inline-flex items-center gap-2 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-full px-4 py-2 text-xs font-bold text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                <i class="fa-solid fa-sort text-slate-400 dark:text-slate-500"></i> Order
                                <input type="number" name="display_order" value="0" class="w-10 bg-transparent border-0 outline-none text-sm font-bold text-blue-600 dark:text-blue-400 text-center p-0">
                            </div>
                            <input type="file" name="image" required accept=".webp,image/webp" class="flex-1 w-full text-sm text-slate-600 dark:text-slate-400 file:bg-blue-50 dark:file:bg-blue-900/30 file:border-0 file:text-blue-700 dark:file:text-blue-400 file:font-bold file:text-sm file:px-4 file:py-2.5 file:rounded-xl file:cursor-pointer file:mr-4 hover:file:bg-blue-100 dark:hover:file:bg-blue-900/50 file:transition-colors">
                            <button type="submit" class="inline-flex items-center gap-2 border-0 text-sm font-bold px-6 py-3 rounded-xl cursor-pointer transition-all duration-200 bg-green-600 text-white hover:bg-green-700 shadow-sm">
                                <i class="fa-solid fa-user-plus text-base"></i> Add
                            </button>
                        </div>
                    </form>
                </div>
                <div class="grid grid-cols-[repeat(auto-fill,minmax(14rem,1fr))] gap-6">
                    <?php
                    $res = mysqli_query($conn, "SELECT * FROM team_members ORDER BY display_order ASC,id ASC");
                    while ($m = mysqli_fetch_assoc($res)):
                    ?>
                        <div class="border border-slate-200 dark:border-slate-700 rounded-2xl p-6 bg-white dark:bg-slate-900 text-center transition-shadow duration-200 hover:shadow-lg relative group/team">
                            <a href="save.php?action=delete_team&id=<?= $m['id'] ?>"
                                class="absolute top-3 right-3 w-8 h-8 bg-red-600/90 backdrop-blur-sm rounded-full flex items-center justify-center text-white text-xs opacity-0 transition-opacity duration-200 group-hover/team:opacity-100 shadow-sm no-underline hover:bg-red-700" onclick="return confirm('Remove member?')">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                            <img src="../<?= htmlspecialchars($m['image_path']) ?>"
                                class="w-24 h-24 rounded-full object-cover border-4 border-blue-100 dark:border-blue-900/50 mx-auto mb-4 shadow-sm"
                                alt="<?= htmlspecialchars($m['name']) ?>">
                            <form method="POST" action="save.php" enctype="multipart/form-data" class="flex flex-col gap-2">
                                <input type="hidden" name="action" value="update_team_meta">
                                <input type="hidden" name="id" value="<?= $m['id'] ?>">
                                <input type="text" name="name" value="<?= htmlspecialchars($m['name']) ?>"
                                    class="font-bold text-sm text-center w-full bg-transparent border-0 border-b border-transparent px-2 py-1.5 text-slate-800 dark:text-slate-200 outline-none transition-colors duration-200 focus:bg-slate-50 dark:focus:bg-slate-800 focus:border-blue-500 rounded-t-lg">
                                <input type="text" name="role" value="<?= htmlspecialchars($m['role']) ?>"
                                    class="text-xs text-blue-600 dark:text-blue-400 font-bold uppercase tracking-wider text-center w-full bg-transparent border-0 border-b border-transparent px-2 py-1.5 outline-none transition-colors duration-200 focus:bg-slate-50 dark:focus:bg-slate-800 focus:border-blue-500 rounded-t-lg">
                                <textarea name="description" rows="3"
                                    class="text-xs text-slate-500 dark:text-slate-400 text-center resize-none w-full bg-transparent border-0 border-b border-transparent px-2 py-1.5 outline-none transition-colors duration-200 focus:bg-slate-50 dark:focus:bg-slate-800 focus:border-blue-500 rounded-t-lg"><?= htmlspecialchars($m['description'] ?? '') ?></textarea>
                                <div class="mt-2 text-left">
                                    <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">Replace Photo</label>
                                    <input type="file" name="image" accept=".webp,image/webp"
                                        class="w-full text-[10px] text-slate-500 dark:text-slate-400 file:mr-2 file:py-1 file:px-3 file:rounded file:border-0 file:font-bold file:bg-blue-50 dark:file:bg-blue-900/30 file:text-blue-700 dark:file:text-blue-400">
                                </div>
                                <div class="flex items-center justify-center gap-3 mt-4 border-t border-slate-100 dark:border-slate-800 pt-4">
                                    <div class="inline-flex items-center gap-1.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-full px-3 py-1.5 text-xs font-bold text-slate-500 dark:text-slate-400 whitespace-nowrap">
                                        <input type="number" name="display_order" value="<?= $m['display_order'] ?? 0 ?>"
                                            class="w-10 bg-transparent border-0 outline-none text-sm font-bold text-blue-600 dark:text-blue-400 text-center p-0">
                                    </div>
                                    <button type="submit" class="inline-flex items-center gap-1.5 border-0 rounded-full text-xs font-bold uppercase tracking-wider px-4 py-2 cursor-pointer transition-all duration-200 no-underline bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-900/50">
                                        <i class="fa-solid fa-check"></i> Save
                                    </button>
                                </div>
                            </form>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>

    <?php elseif ($tab === 'commitments'): ?>
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden transition-colors duration-300">
            <div class="bg-slate-50 dark:bg-slate-800/50 px-8 py-6 border-b border-slate-200 dark:border-slate-800">
                <h2 class="text-lg font-bold text-slate-800 dark:text-slate-200">Corporate Commitments</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Accordion items under "Our Commitment" on the About page.</p>
            </div>
            <div class="p-8">
                <div class="bg-blue-50/50 dark:bg-blue-900/10 border-2 border-dashed border-blue-200 dark:border-blue-800 rounded-2xl p-6 mb-10">
                    <p class="text-xs font-extrabold uppercase tracking-widest text-blue-600 dark:text-blue-400 mb-4"><i class="fa-solid fa-plus mr-2 text-sm"></i>New Commitment</p>
                    <form method="POST" action="save.php" class="flex flex-col gap-4">
                        <input type="hidden" name="action" value="add_commitment">
                        <input type="text" name="title" required placeholder="Commitment title…" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-white dark:bg-slate-950 transition-all duration-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                        <textarea name="description" required rows="3" placeholder="Detailed description…" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-white dark:bg-slate-950 transition-all duration-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 resize-y"></textarea>
                        <div class="flex items-center gap-4">
                            <div class="inline-flex items-center gap-2 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-full px-4 py-2 text-xs font-bold text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                <i class="fa-solid fa-sort text-slate-400 dark:text-slate-500"></i> Order
                                <input type="number" name="display_order" value="0" class="w-10 bg-transparent border-0 outline-none text-sm font-bold text-blue-600 dark:text-blue-400 text-center p-0">
                            </div>
                            <button type="submit" class="inline-flex items-center gap-2 border-0 text-sm font-bold px-6 py-2.5 rounded-xl cursor-pointer transition-all duration-200 bg-blue-600 text-white hover:bg-blue-700 shadow-sm">
                                <i class="fa-solid fa-plus text-base"></i> Add
                            </button>
                        </div>
                    </form>
                </div>
                <div class="flex flex-col gap-4">
                    <?php
                    $res = mysqli_query($conn, "SELECT * FROM about_commitments ORDER BY display_order ASC,id ASC");
                    while ($item = mysqli_fetch_assoc($res)):
                    ?>
                        <div class="border border-slate-200 dark:border-slate-700 rounded-2xl py-5 px-6 bg-white dark:bg-slate-900 transition-all duration-200 hover:border-blue-300 dark:hover:border-blue-600 hover:shadow-md focus-within:border-blue-300 dark:focus-within:border-blue-600 focus-within:shadow-md group/re">
                            <form method="POST" action="save.php" class="flex flex-col gap-4">
                                <input type="hidden" name="action" value="update_commitment">
                                <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                <div class="flex flex-wrap items-center gap-4">
                                    <input type="text" name="title"
                                        value="<?= htmlspecialchars($item['title']) ?>"
                                        class="flex-1 font-bold px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-slate-50 dark:bg-slate-950 transition-all duration-200 focus:bg-white dark:focus:bg-slate-800 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 hover:border-slate-300 dark:hover:border-slate-600">

                                    <div class="inline-flex items-center gap-1.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-full px-4 py-2 text-xs font-bold text-slate-500 dark:text-slate-400 whitespace-nowrap shadow-sm">
                                        <i class="fa-solid fa-sort text-slate-300 dark:text-slate-500"></i>
                                        <input type="number" name="display_order" value="<?= $item['display_order'] ?? 0 ?>" class="w-10 bg-transparent border-0 outline-none text-sm font-bold text-blue-600 dark:text-blue-400 text-center p-0">
                                    </div>

                                    <div class="flex gap-2 opacity-0 transition-opacity duration-200 group-hover/re:opacity-100 group-focus-within/re:opacity-100">
                                        <button type="submit" class="inline-flex items-center gap-1.5 border-0 rounded-full text-xs font-bold uppercase tracking-wider px-4 py-2 cursor-pointer transition-all duration-150 no-underline bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-900/50">
                                            <i class="fa-solid fa-check"></i> Save
                                        </button>
                                        <a href="save.php?action=delete_commitment&id=<?= $item['id'] ?>"
                                            onclick="return confirm('Delete commitment?')"
                                            class="inline-flex items-center gap-1.5 border-0 rounded-full text-xs font-bold uppercase tracking-wider px-4 py-2 cursor-pointer transition-all duration-150 no-underline bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-900/50">
                                            <i class="fa-solid fa-trash"></i> Delete
                                        </a>
                                    </div>
                                </div>
                                <textarea name="description" rows="2" class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-700 dark:text-slate-300 outline-none bg-slate-50 dark:bg-slate-950 transition-all duration-200 focus:bg-white dark:focus:bg-slate-800 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 hover:border-slate-300 dark:hover:border-slate-600 resize-y"><?= htmlspecialchars($item['description']) ?></textarea>
                            </form>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>

    <?php elseif ($tab === 'logos'): ?>
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden transition-colors duration-300">
            <div class="bg-slate-50 dark:bg-slate-800/50 px-8 py-6 border-b border-slate-200 dark:border-slate-800">
                <h2 class="text-lg font-bold text-slate-800 dark:text-slate-200">Compliance Logos</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Grayscale logo strip under "Officially Recognized & Compliant With" on the About page.</p>
            </div>
            <div class="p-8">
                <div class="bg-blue-50/50 dark:bg-blue-900/10 border-2 border-dashed border-blue-200 dark:border-blue-800 rounded-2xl p-6 mb-10">
                    <p class="text-xs font-extrabold uppercase tracking-widest text-blue-600 dark:text-blue-400 mb-4"><i class="fa-solid fa-cloud-arrow-up mr-2 text-sm"></i>Upload Logo</p>
                    <form method="POST" action="save.php" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="add_logo">
                        <div class="flex flex-wrap items-center gap-4">
                            <input type="text" name="alt_text" required placeholder="Organization name (alt text)"
                                class="flex-1 min-w-48 px-4 py-3 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-white dark:bg-slate-950 transition-all duration-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                            <div class="inline-flex items-center gap-2 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-full px-4 py-2 text-xs font-bold text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                <i class="fa-solid fa-sort text-slate-400 dark:text-slate-500"></i> Order
                                <input type="number" name="display_order" value="0" class="w-10 bg-transparent border-0 outline-none text-sm font-bold text-blue-600 dark:text-blue-400 text-center p-0">
                            </div>
                            <input type="file" name="image" required accept=".webp,image/webp" class="flex-1 w-full text-sm text-slate-600 dark:text-slate-400 file:bg-blue-50 dark:file:bg-blue-900/30 file:border-0 file:text-blue-700 dark:file:text-blue-400 file:font-bold file:text-sm file:px-4 file:py-2.5 file:rounded-xl file:cursor-pointer hover:file:bg-blue-100 dark:hover:file:bg-blue-900/50 file:transition-colors">
                            <button type="submit" class="inline-flex items-center gap-2 border-0 text-sm font-bold px-6 py-2.5 rounded-xl cursor-pointer transition-all duration-200 bg-green-600 text-white hover:bg-green-700 shadow-sm">
                                <i class="fa-solid fa-plus text-base"></i> Add
                            </button>
                        </div>
                    </form>
                </div>
                <div class="grid grid-cols-[repeat(auto-fill,minmax(10rem,1fr))] gap-6">
                    <?php
                    $res = mysqli_query($conn, "SELECT * FROM about_logos ORDER BY display_order ASC,id ASC");
                    while ($logo = mysqli_fetch_assoc($res)):
                    ?>
                        <div class="border border-slate-200 dark:border-slate-700 rounded-2xl p-5 bg-white dark:bg-slate-900 text-center relative transition-shadow duration-200 hover:shadow-lg group/logo flex flex-col justify-between">
                            <a href="save.php?action=delete_logo&id=<?= $logo['id'] ?>"
                                class="absolute top-2 right-2 w-7 h-7 bg-red-600/90 backdrop-blur-sm rounded-full flex items-center justify-center text-white text-[10px] opacity-0 transition-opacity duration-200 group-hover/logo:opacity-100 no-underline hover:bg-red-700 shadow-sm z-10" onclick="return confirm('Remove logo?')">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                            <div class="flex-1 flex items-center justify-center mb-4 bg-slate-50 dark:bg-slate-800 rounded-lg p-2">
                                <img src="../<?= htmlspecialchars($logo['image_path']) ?>"
                                    class="h-16 w-auto max-w-full grayscale opacity-70 group-hover/logo:opacity-100 transition-opacity duration-200 mx-auto block object-contain"
                                    alt="<?= htmlspecialchars($logo['alt_text']) ?>">
                            </div>
                            <form method="POST" action="save.php" enctype="multipart/form-data" class="border-t border-slate-100 dark:border-slate-800 pt-3">
                                <input type="hidden" name="action" value="update_logo">
                                <input type="hidden" name="id" value="<?= $logo['id'] ?>">
                                <input type="text" name="alt_text"
                                    value="<?= htmlspecialchars($logo['alt_text']) ?>"
                                    class="text-xs text-center text-slate-500 dark:text-slate-400 w-full bg-transparent border-0 border-b border-transparent px-2 py-1.5 outline-none transition-colors duration-200 focus:bg-slate-50 dark:focus:bg-slate-800 focus:border-blue-500 rounded-t-md">
                                <div class="flex items-center justify-center gap-2 mt-2">
                                    <span class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest">Order</span>
                                    <input type="number" name="display_order" value="<?= $logo['display_order'] ?? 0 ?>"
                                        class="w-14 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg px-2 py-1 text-xs font-bold text-blue-600 dark:text-blue-400 text-center outline-none">
                                </div>
                                <div class="mt-3 text-left">
                                    <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">Replace Logo</label>
                                    <input type="file" name="image" accept=".webp,image/webp"
                                        class="w-full text-[10px] text-slate-500 dark:text-slate-400 file:mr-2 file:py-1 file:px-3 file:rounded file:border-0 file:font-bold file:bg-blue-50 dark:file:bg-blue-900/30 file:text-blue-700 dark:file:text-blue-400">
                                </div>
                                <div class="text-center mt-3">
                                    <button type="submit" class="inline-flex items-center gap-1.5 border-0 rounded-full text-[10px] font-bold uppercase tracking-wider px-4 py-2 cursor-pointer transition-all duration-200 no-underline bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-900/50">
                                        <i class="fa-solid fa-check"></i> Save
                                    </button>
                                </div>
                            </form>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
