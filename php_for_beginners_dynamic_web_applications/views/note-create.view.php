<?php require('partials/head.php') ?>
<?php require('partials/navigation.php') ?>
<?php require('partials/banner.php') ?>

<main>
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <form method="POST" action="/notes/create" class="max-w-xl bg-white p-6 rounded-lg shadow">
            <div>
                <label for="body" class="block text-sm font-medium text-gray-700">Body</label>
                <div class="mt-2">
                    <textarea
                        id="body"
                        name="body"
                        rows="4"
                        class="block w-full rounded-md border border-gray-300 p-2 text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        placeholder="Here's an idea for a note..."
                    ><?= htmlspecialchars($_POST['body'] ?? '') ?></textarea>

                    <?php if (isset($errors['body'])) : ?>
                        <p class="text-red-500 text-xs mt-2"><?= $errors['body'] ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mt-4 flex justify-end gap-x-4">
                <a href="/notes" class="rounded-md bg-gray-200 px-3 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-300">Cancel</a>
                <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Save</button>
            </div>
        </form>
    </div>
</main>

<?php require('partials/footer.php') ?>