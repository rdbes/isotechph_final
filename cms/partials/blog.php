<!-- cms/partials/blog.php -->
<div class="space-y-8">

    <div class="pb-6 border-b border-slate-200 dark:border-slate-800 transition-colors duration-300">
        <h1 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">Blog Page</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-2 font-medium">
            <?php
            $labels = ['hero' => 'Hero Section', 'posts' => 'Posts'];
            echo $labels[$tab] ?? ucfirst($tab);
            ?>
        </p>
    </div>

    <?php if ($tab === 'hero'): ?>
        <section class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden transition-colors duration-300">
            <div class="bg-slate-50 dark:bg-slate-800/50 px-8 py-6 border-b border-slate-200 dark:border-slate-800">
                <h2 class="text-lg font-bold text-slate-800 dark:text-slate-200">Blog Hero Text & Image</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Headline, sub-headline, and background photo for the public Blog page.</p>
            </div>
            <form method="POST" action="save.php" enctype="multipart/form-data" class="p-8 space-y-6">
                <input type="hidden" name="action" value="update_site_content">
                <input type="hidden" name="redirect" value="blog&tab=hero">

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                    <div class="lg:col-span-2 space-y-5">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Hero Headline</label>
                            <input type="text" name="content[blog_hero_headline]"
                                value="<?= htmlspecialchars($content['blog_hero_headline'] ?? 'ISO Insights & Updates') ?>"
                                class="w-full p-3 border border-slate-300 dark:border-slate-700 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-200 transition-colors">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Hero Sub-headline</label>
                            <textarea name="content[blog_hero_subheadline]" rows="3"
                                class="w-full p-3 border border-slate-300 dark:border-slate-700 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none resize-y bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-200 transition-colors"><?= htmlspecialchars($content['blog_hero_subheadline'] ?? 'Short, practical articles on certification readiness, internal audits, corrective actions, and compliance trends for Philippine organizations.') ?></textarea>
                        </div>
                    </div>
                    <div class="bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl p-6 text-center flex flex-col gap-3">
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300">Blog Hero Image</label>
                        <img src="../<?= htmlspecialchars($content['blog_hero_image'] ?? 'assets/img/classroom.webp') ?>"
                            class="w-full h-40 object-cover rounded-xl border dark:border-slate-700 shadow-sm" alt="Blog Hero Preview">
                        <p class="text-[10px] text-slate-400">Upload a WebP image to replace the current hero background.</p>
                        <input type="file" name="blog_hero_image" accept=".webp,image/webp"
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

    <?php elseif ($tab === 'posts'): ?>
        <section class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden transition-colors duration-300">
            <div class="bg-slate-50 dark:bg-slate-800/50 px-8 py-6 border-b border-slate-200 dark:border-slate-800">
                <h2 class="text-lg font-bold text-slate-800 dark:text-slate-200">ISO Updates & Articles</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Publish short ISO tips, compliance updates, and industry news on the public Blog page.</p>
            </div>
            <div class="p-8">
                <div class="bg-blue-50/50 dark:bg-blue-900/10 border-2 border-dashed border-blue-200 dark:border-blue-800 rounded-2xl p-6 mb-10">
                    <p class="text-xs font-extrabold uppercase tracking-widest text-blue-600 dark:text-blue-400 mb-4"><i class="fa-solid fa-plus mr-2 text-sm"></i>New Blog Post</p>
                    <form method="POST" action="save.php" class="space-y-4">
                        <input type="hidden" name="action" value="add_blog_post">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <input type="text" name="title" required placeholder="Post title"
                                class="w-full px-4 py-3 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-white dark:bg-slate-950 transition-all duration-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                            <input type="text" name="slug" placeholder="optional-url-slug"
                                class="w-full px-4 py-3 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-white dark:bg-slate-950 transition-all duration-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                        </div>
                        <textarea name="excerpt" rows="2" placeholder="Short summary shown on the blog list"
                            class="w-full px-4 py-3 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-white dark:bg-slate-950 transition-all duration-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 resize-y"></textarea>
                        <textarea name="body" rows="6" required placeholder="Article content"
                            class="w-full px-4 py-3 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-white dark:bg-slate-950 transition-all duration-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 resize-y"></textarea>
                        <div class="flex flex-wrap items-center gap-4">
                            <label class="inline-flex items-center gap-2 text-sm font-bold text-slate-600 dark:text-slate-300">
                                <input type="checkbox" name="is_published" value="1" checked class="w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500">
                                Published
                            </label>
                            <div class="inline-flex items-center gap-2 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-full px-4 py-2 text-xs font-bold text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                <i class="fa-solid fa-sort text-slate-400 dark:text-slate-500"></i> Order
                                <input type="number" name="display_order" value="0" class="w-10 bg-transparent border-0 outline-none text-sm font-bold text-blue-600 dark:text-blue-400 text-center p-0">
                            </div>
                            <button type="submit" class="inline-flex items-center gap-2 border-0 text-sm font-bold px-6 py-3 rounded-xl cursor-pointer transition-all duration-200 bg-blue-600 text-white hover:bg-blue-700 shadow-sm">
                                <i class="fa-solid fa-plus text-base"></i> Add Post
                            </button>
                        </div>
                    </form>
                </div>

                <div class="space-y-5">
                    <?php
                    $res = mysqli_query($conn, "SELECT * FROM blog_posts ORDER BY display_order ASC, published_at DESC, id DESC");
                    if ($res && mysqli_num_rows($res) > 0):
                        while ($post = mysqli_fetch_assoc($res)):
                    ?>
                            <div class="border border-slate-200 dark:border-slate-700 rounded-2xl py-5 px-6 bg-white dark:bg-slate-900 transition-all duration-200 hover:border-blue-300 dark:hover:border-blue-600 hover:shadow-md focus-within:border-blue-300 dark:focus-within:border-blue-600 focus-within:shadow-md group/re">
                                <form method="POST" action="save.php" class="space-y-4">
                                    <input type="hidden" name="action" value="update_blog_post">
                                    <input type="hidden" name="id" value="<?= $post['id'] ?>">
                                    <div class="grid grid-cols-1 md:grid-cols-[1fr_16rem_5rem] gap-4">
                                        <input type="text" name="title" value="<?= htmlspecialchars($post['title']) ?>"
                                            class="font-bold px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-200 outline-none bg-slate-50 dark:bg-slate-950 transition-all duration-200 focus:bg-white dark:focus:bg-slate-800 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                                        <input type="text" name="slug" value="<?= htmlspecialchars($post['slug']) ?>"
                                            class="px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-600 dark:text-slate-300 outline-none bg-slate-50 dark:bg-slate-950 transition-all duration-200 focus:bg-white dark:focus:bg-slate-800 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                                        <input type="number" name="display_order" value="<?= $post['display_order'] ?? 0 ?>"
                                            class="px-3 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-blue-600 dark:text-blue-400 font-bold text-center outline-none bg-slate-50 dark:bg-slate-950">
                                    </div>
                                    <textarea name="excerpt" rows="2"
                                        class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-700 dark:text-slate-300 outline-none bg-slate-50 dark:bg-slate-950 transition-all duration-200 focus:bg-white dark:focus:bg-slate-800 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 resize-y"><?= htmlspecialchars($post['excerpt'] ?? '') ?></textarea>
                                    <textarea name="body" rows="5"
                                        class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-700 dark:text-slate-300 outline-none bg-slate-50 dark:bg-slate-950 transition-all duration-200 focus:bg-white dark:focus:bg-slate-800 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 resize-y"><?= htmlspecialchars($post['body'] ?? '') ?></textarea>
                                    <div class="flex flex-wrap items-center justify-between gap-4">
                                        <label class="inline-flex items-center gap-2 text-sm font-bold text-slate-600 dark:text-slate-300">
                                            <input type="checkbox" name="is_published" value="1" <?= !empty($post['is_published']) ? 'checked' : '' ?> class="w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500">
                                            Published
                                        </label>
                                        <div class="flex gap-2 opacity-0 transition-opacity duration-200 group-hover/re:opacity-100 group-focus-within/re:opacity-100">
                                            <button type="submit" class="inline-flex items-center gap-1.5 border-0 rounded-full text-xs font-bold uppercase tracking-wider px-4 py-2 cursor-pointer transition-all duration-150 bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-900/50">
                                                <i class="fa-solid fa-check"></i> Save
                                            </button>
                                            <a href="save.php?action=delete_blog_post&id=<?= $post['id'] ?>"
                                                onclick="return confirm('Delete this blog post?')"
                                                class="inline-flex items-center gap-1.5 rounded-full text-xs font-bold uppercase tracking-wider px-4 py-2 bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-900/50 transition-colors">
                                                <i class="fa-solid fa-trash"></i> Delete
                                            </a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="py-16 text-center text-slate-400 dark:text-slate-500">
                            <i class="fa-regular fa-newspaper text-5xl mb-4 block opacity-30"></i>
                            <p class="font-bold text-slate-500 dark:text-slate-400">No blog posts yet.</p>
                            <p class="text-sm mt-1">Add your first ISO update above.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
</div>
