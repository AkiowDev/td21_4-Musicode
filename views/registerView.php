<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription · Musicode</title>
    <base href="<?= htmlspecialchars($appBaseUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
    <link rel="icon" href="images/logo.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4.1.11"></script>
    <style type="text/tailwindcss">
        @theme {
            --font-sans: "Inter", ui-sans-serif, system-ui, sans-serif;
        }
    </style>
</head>
<body class="bg-slate-50 font-sans text-sm text-slate-900 antialiased">
    <div class="overflow-hidden rounded-lg border border-dashed border-slate-300">
        <header class="bg-linear-to-r from-sky-300 to-indigo-400 py-4 drop-shadow-sm">
            <div class="mx-auto flex max-w-[1152px] flex-wrap items-center justify-between gap-x-6 gap-y-3 px-4">
                <a class="inline-flex items-center gap-3 text-[22.7px] leading-8 font-semibold tracking-[0.6px] text-slate-800" href="<?= htmlspecialchars($appBaseUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                    <img class="block size-10" src="images/logo.svg" width="40" height="40" alt="">
                    <span>Musicode</span>
                </a>
                <nav class="flex flex-wrap items-center gap-x-4 gap-y-2" aria-label="Navigation principale">
                    <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="<?= htmlspecialchars($appBaseUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">Catalogue</a>
                    <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="connexion">Connexion</a>
                    <a class="text-[13.6px] text-slate-800 underline underline-offset-4" href="inscription" aria-current="page">Inscription</a>
                </nav>
            </div>
        </header>
    </div>

    <main class="mx-auto flex max-w-[1120px] flex-col gap-12 px-4 pt-8 pb-16">
        <section class="flex flex-col gap-4" id="fields">
            <section class="mx-auto flex w-full max-w-[448px] flex-col gap-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-lg sm:p-8">
                <h1 class="text-[28.2px] leading-9 font-semibold text-slate-900">Inscription</h1>

                <?php if (isset($errorMessage) && $errorMessage !== null): ?>
                    <p class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-[15px] leading-6 text-rose-800 drop-shadow-sm" role="alert">
                        <?= htmlspecialchars($errorMessage, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                    </p>
                <?php endif; ?>

                <form method="post" action="inscription" class="flex flex-col gap-5">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['register_csrf_token'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">

                    <div class="flex flex-col gap-2">
                        <label for="register-name" class="text-[13.6px] text-slate-700">Nom d’affichage</label>
                        <input type="text" id="register-name" name="display_name" value="<?= htmlspecialchars($displayName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" maxlength="50" autocomplete="nickname" required
                               class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="register-email" class="text-[13.6px] text-slate-700">Adresse e-mail</label>
                        <input type="email" id="register-email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" maxlength="50" autocomplete="email" required
                               class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="register-password" class="text-[13.6px] text-slate-700">Mot de passe</label>
                        <input type="password" id="register-password" name="password" minlength="8" maxlength="72" autocomplete="new-password" required
                               class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="register-password-confirmation" class="text-[13.6px] text-slate-700">Confirmer le mot de passe</label>
                        <input type="password" id="register-password-confirmation" name="password_confirmation" minlength="8" maxlength="72" autocomplete="new-password" required
                               class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                    </div>

                    <button type="submit" class="w-full cursor-pointer rounded-lg bg-linear-to-r from-sky-400 to-indigo-400 py-2 text-[15.5px] leading-6 font-medium text-white hover:brightness-105">Créer mon compte</button>
                </form>

                <p class="text-[13.9px] text-slate-500">Déjà inscrit ? <a href="connexion" class="text-sky-600 hover:underline">Se connecter</a>.</p>
            </section>
        </section>
    </main>

    <section class="flex flex-col gap-4" id="footer">
        <div class="overflow-hidden rounded-lg border border-dashed border-slate-300">
            <footer class="border-t border-slate-200 bg-white px-4 pt-[21px] pb-5 text-center text-[13.7px] text-slate-500">
                <p>© 2026 Musicode · IUT Laval - R3.01 Développement web 2026-2027.</p>
            </footer>
        </div>
    </section>
</body>
</html>
