<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon compte · Musicode</title>
    <base href="<?= htmlspecialchars($appBaseUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
    <link rel="icon" href="images/logo.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Tailwind CSS v4 via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4.1.11"></script>
    <style type="text/tailwindcss">
        @theme {
            --font-sans: "Inter", ui-sans-serif, system-ui, sans-serif;
        }
    </style>
</head>
<body>

    <!-- Haut de page -->
    <div class="overflow-hidden rounded-lg border border-dashed border-slate-300">
            <header class="bg-linear-to-r from-sky-300 to-indigo-400 py-4 drop-shadow-sm">
                <div class="mx-auto flex max-w-[1152px] flex-wrap items-center justify-between gap-x-6 gap-y-3 px-4">
                    <a class="inline-flex items-center gap-3 text-[22.7px] leading-8 font-semibold tracking-[0.6px] text-slate-800" href="./">
                        <img class="block size-10" src="images/logo.svg" width="40" height="40" alt="">
                        <span>Musicode</span>
                    </a>
                    <nav class="flex flex-wrap items-center gap-x-4 gap-y-2" aria-label="Navigation principale">
                        <a class="text-[13.6px] text-slate-800 underline underline-offset-4" href="./">Catalogue</a>
                        <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="ajouter-musique">Ajouter une musique</a>
                        <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="bibliotheque">Ma bibliothèque</a>
                        <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="compte" aria-current="page">Mon compte</a>
                        <form method="post" action="catalogue">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($logoutCsrfToken, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                            <input type="hidden" name="action" value="logout">
                            <button type="submit" class="cursor-pointer rounded-sm border border-slate-200 bg-white/60 px-3 py-1 text-[13.6px] leading-5 text-slate-800 shadow-sm hover:bg-white/85">Déconnexion</button>
                        </form>
                    </nav>
                </div>
            </header>
        </div>
    
    <!-- Mon compte -->
        <div class="rounded-lg border border-dashed border-slate-300 p-6">
            <section class="mx-auto flex w-full max-w-[512px] flex-col gap-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-lg sm:p-8">
                <h1 class="text-[28.2px] leading-9 font-semibold text-slate-900">Mon compte</h1>
                <form method="post" action="compte" class="flex flex-col gap-5">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                    <?php if ($successMessage !== null): ?>
                        <p class="rounded-lg border border-sky-200 bg-sky-50 px-4 py-3 text-[15px] leading-6 text-sky-900 drop-shadow-sm" role="status">
                            <?= htmlspecialchars($successMessage, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                        </p>
                    <?php endif; ?>
                    <?php if ($errorMessage !== null): ?>
                        <p class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-[15px] leading-6 text-rose-800 drop-shadow-sm" role="alert">
                            <?= htmlspecialchars($errorMessage, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                        </p>
                    <?php endif; ?>
                    <div class="flex flex-col gap-2">
                        <label for="demo-acc-name" class="text-[13.6px] text-slate-700">Nom d’affichage</label>
                        <input type="text" id="demo-acc-name" name="display_name" value="<?= htmlspecialchars($displayName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" maxlength="50" required
                               class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="flex flex-col gap-2">
                            <label for="demo-acc-pw" class="text-[13.6px] text-slate-700">Nouveau mot de passe</label>
                            <input type="password" id="demo-acc-pw" name="password" minlength="8" maxlength="72" autocomplete="new-password"
                                   class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                            <p class="-mt-1 text-xs text-slate-500">Laissez vide pour conserver l’actuel.</p>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label for="demo-acc-pw2" class="text-[13.6px] text-slate-700">Confirmation</label>
                            <input type="password" id="demo-acc-pw2" name="password_confirmation" minlength="8" maxlength="72" autocomplete="new-password"
                                   class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                        </div>
                    </div>
                    <button type="submit" class="w-full cursor-pointer rounded-lg bg-linear-to-r from-purple-400 to-pink-400 py-2 text-[15.5px] leading-6 font-medium text-white hover:brightness-105">Mettre à jour</button>
                </form>
            </section>
        </div>

    <!-- Liste musiques -->
        

        <!-- Pied de page -->
         <div class="overflow-hidden rounded-lg border border-dashed border-slate-300">
            <footer class="border-t border-slate-200 bg-white px-4 pt-[21px] pb-5 text-center text-[13.7px] text-slate-500">
                <p>© 2026 Musicode · IUT Laval - R3.01 Développement web 2026-2027.</p>
            </footer>
        </div>

</body>
</html>