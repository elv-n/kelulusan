<main class="flex-grow flex items-center justify-center">
    <section class="w-full py-8 px-4">
        <div class="max-w-md mx-auto">
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
                <div class="p-6 sm:p-8">
                    <div class="mb-6 text-center">
                        <h1 class="text-2xl font-semibold text-gray-900">Login Admin</h1>
                    </div>

                    <?php if (!empty($error)): ?>
                        <div role="alert" class="mb-4 px-4 py-3 bg-red-50 border border-red-200 rounded-lg text-sm text-red-900 flex items-start gap-3">
                            <svg class="w-5 h-5 text-red-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                            <span><?= htmlspecialchars($error) ?></span>
                        </div>
                    <?php endif; ?>

                    <form action="" method="POST" id="formLogin">
                        <div class="space-y-4">
                            <div>
                                <label for="username" class="block text-sm font-medium text-gray-700 mb-1">
                                    Username <span class="text-red-700">*</span>
                                </label>
                                <input type="text" name="username" id="username" placeholder="Masukkan Username"
                                       class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700"
                                       required>
                            </div>

                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                                    Password <span class="text-red-700">*</span>
                                </label>
                                <input type="password" name="password" id="password" placeholder="Masukkan Password"
                                       class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700"
                                       required>
                            </div>

                            <div>
                                <button type="submit"
                                        class="w-full min-h-[44px] inline-flex items-center justify-center px-4 py-2 bg-primary-700 hover:bg-primary-800 active:bg-primary-900 text-white text-sm font-medium rounded-lg transition-colors">
                                    Login
                                </button>
                            </div>
                        </div>
                    </form>

                    <p class="mt-6 text-center text-xs text-gray-600">
                        Hubungi administrator sekolah apabila lupa password akun admin.
                    </p>
                </div>
            </div>
        </div>
    </section>
</main>
