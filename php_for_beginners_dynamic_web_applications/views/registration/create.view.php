<?php require base_path('views/partials/head.php') ?>
<?php require base_path('views/partials/navigation.php') ?>

<main>
    <div class="mx-auto max-w-md px-4 py-12">
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-center text-2xl font-bold text-gray-900">Register for a new account</h2>

            <form action="/register" method="POST" class="mt-6 space-y-4">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email address</label>
                    <input id="email" name="email" type="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" class="mt-1 block w-full rounded border border-gray-300 px-3 py-2 text-sm">
                    <?php if (isset($errors['email'])) : ?>
                        <p class="text-red-500 text-xs mt-1"><?= $errors['email'] ?></p>
                    <?php endif; ?>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input id="password" name="password" type="password" required class="mt-1 block w-full rounded border border-gray-300 px-3 py-2 text-sm">
                    <?php if (isset($errors['password'])) : ?>
                        <p class="text-red-500 text-xs mt-1"><?= $errors['password'] ?></p>
                    <?php endif; ?>
                </div>

                <button type="submit" class="w-full rounded bg-indigo-600 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                    Register
                </button>
            </form>
        </div>
    </div>
</main>

<?php require base_path('views/partials/footer.php') ?>