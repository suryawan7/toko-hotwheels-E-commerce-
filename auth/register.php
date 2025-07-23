<?php require_once '../layouts/header.php'; ?>

<div class="flex items-center justify-center min-h-screen bg-gray-100 dark:bg-gray-900 px-4">
    <div class="w-full max-w-md p-8 space-y-6 bg-white dark:bg-gray-800 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold text-center text-gray-900 dark:text-white">Daftar Akun Baru</h2>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="p-4 text-sm text-red-800 bg-red-100 dark:bg-red-200 dark:text-red-800 rounded-lg" role="alert"><?= htmlspecialchars($_GET['error']); ?></div>
        <?php endif; ?>

        <form method="POST" action="proses_register.php" class="space-y-6">
            <div>
                <label for="username" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Username</label>
                <input id="username" name="username" type="text" required class="w-full px-3 py-2 mt-1 border rounded-md shadow-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-200 border-gray-300 dark:border-gray-600 focus:ring-red-500 focus:border-red-500">
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Alamat Email</label>
                <input id="email" name="email" type="email" required class="w-full px-3 py-2 mt-1 border rounded-md shadow-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-200 border-gray-300 dark:border-gray-600 focus:ring-red-500 focus:border-red-500">
            </div>
            <div class="relative">
                <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Password</label>
                <input id="password" name="password" type="password" required class="w-full px-3 py-2 mt-1 border rounded-md shadow-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-200 border-gray-300 dark:border-gray-600 focus:ring-red-500 focus:border-red-500">
                <button type="button" class="toggle-password absolute inset-y-0 right-0 top-6 pr-3 flex items-center text-sm leading-5">
                    <svg class="h-6 w-6 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                    <svg class="h-6 w-6 text-gray-500 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7 1.274-4.057 5.064 7 9.542 7 .847 0 1.67.127 2.454.363m-3.954 1.55A3 3 0 0012 8c-1.657 0-3 1.343-3 3a3.001 3.001 0 00.175 1.054m1.92 1.92A3 3 0 0112 14c1.657 0 3-1.343 3-3a3.001 3.001 0 00-1.054-2.175m-2.454 4.35A10.007 10.007 0 0112 19c-1.657 0-3.21-.49-4.59-1.352" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2 2l20 20" /></svg>
                </button>
            </div>
            <div>
                <button type="submit" class="w-full px-4 py-2 font-bold text-white bg-red-700 rounded-md hover:bg-red-800 transition">Daftar</button>
            </div>
        </form>
        <p class="text-sm text-center text-gray-600 dark:text-gray-400">
            Sudah punya akun? <a href="login.php" class="font-semibold text-red-600 hover:text-red-500">Login di sini</a>
        </p>
    </div>
</div>

<?php require_once '../layouts/footer.php'; ?>