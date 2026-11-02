<?php require base_path('views/partials/head.php') ?>
<?php require base_path('views/partials/navigation.php') ?>

<main>
    <div class="mx-auto max-w-sm px-4 py-12">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Log In</h2>

        <form action="/session" method="POST" class="space-y-4">
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input id="email" name="email" type="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" class="mt-1 block w-full rounded border border-gray-300 bg-white px-3 py-2 text-sm">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input id="password" name="password" type="password" required class="mt-1 block w-full rounded border border-gray-300 bg-white px-3 py-2 text-sm">
            </div>

            <?php if (isset($errors['email'])) : ?>
                <p class="text-red-500 text-xs"><?= $errors['email'] ?></p>
            <?php endif; ?>
            <?php if (isset($errors['password'])) : ?>
                <p class="text-red-500 text-xs"><?= $errors['password'] ?></p>
            <?php endif; ?>

            <button type="submit" class="w-full rounded bg-indigo-600 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                Sign In
            </button>
        </form>
    </div>
</main>

<?php require base_path('views/partials/footer.php') ?>