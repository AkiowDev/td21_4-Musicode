
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Musicode - TD21 - 4</title>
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
<body class="bg-slate-50 font-sans text-sm text-slate-900 antialiased">

    <!-- Haut de page -->
    <div class="overflow-hidden rounded-lg border border-dashed border-slate-300">
            <header class="bg-linear-to-r from-sky-300 to-indigo-400 py-4 drop-shadow-sm">
                <div class="mx-auto flex max-w-[1152px] flex-wrap items-center justify-between gap-x-6 gap-y-3 px-4">
                    <a class="inline-flex items-center gap-3 text-[22.7px] leading-8 font-semibold tracking-[0.6px] text-slate-800" href="catalogue">
                        <img class="block size-10" src="images/logo.svg" width="40" height="40" alt="">
                        <span>Musicode</span>
                    </a>
                    <nav class="flex flex-wrap items-center gap-x-4 gap-y-2" aria-label="Navigation principale">
                        <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="catalogue">Catalogue</a>
                        <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="ajouter-musique">Ajouter une musique</a>
                        <a class="text-[13.6px] text-slate-800 underline underline-offset-4" href="bibliotheque" aria-current="page">Ma bibliothèque</a>
                        <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="compte">Mon compte</a>
                        <form method="post" action="catalogue">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($logoutCsrfToken, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                            <input type="hidden" name="action" value="logout">
                            <button type="submit" class="cursor-pointer rounded-sm border border-slate-200 bg-white/60 px-3 py-1 text-[13.6px] leading-5 text-slate-800 shadow-sm hover:bg-white/85">Déconnexion</button>
                        </form>
                    </nav>
                </div>
            </header>
        </div>
    
    <!-- Titre page + option-->
    <div class="rounded-lg border border-dashed border-slate-300 p-6">
            <div class="flex flex-col gap-1">
                <h1 class="text-[28px] leading-9 font-semibold text-slate-900">Ma bibliothèque</h1>
                <p class="text-[15px] leading-6 text-slate-500">Gérez vos morceaux préférés et ajustez vos notes.</p>
            </div>
        </div>

    <?php if ($successMessage !== null): ?>
        <p class="rounded-lg border border-sky-200 bg-sky-50 px-4 py-3 text-[15px] leading-6 text-sky-900" role="status">
            <?= htmlspecialchars($successMessage, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
        </p>
    <?php endif; ?>
    <?php if ($errorMessage !== null): ?>
        <p class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-[15px] leading-6 text-rose-800" role="alert">
            <?= htmlspecialchars($errorMessage, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <!-- Liste musiques -->
    <section class="flex flex-col gap-4" id="card-library">
        <div class="rounded-lg border border-dashed border-slate-300 p-6">

            <?php if (empty($musiquesSauves)): ?>
                <p class="text-[15px] leading-6 text-slate-500">Votre bibliothèque est vide pour le moment. Rendez-vous dans le catalogue pour ajouter des musiques !</p>
            <?php else: ?>

            <div class="grid gap-6 sm:grid-cols-2">
                <?php foreach ($musiquesSauves as $musique): ?>
                    <?php
                    $duration = max(0, (int) $musique['Duree_Mus']);
                    $album = $musique['Album_Mus'] ?? '';
                    ?>
                    <article class="flex flex-col gap-1 rounded-2xl border border-slate-200 bg-white p-6 shadow-md">
                        <h2 class="text-[19px] leading-7 font-semibold"><a class="text-slate-900 hover:text-sky-700" href="musique?id=<?= (int) $musique['Id_Mus'] ?>"><?= htmlspecialchars($musique['Nom_Mus'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></a></h2>
                        <p class="text-[13.6px] text-slate-500"><?= htmlspecialchars($musique['Auteur_Mus'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?><?php if ($album !== ''): ?> · Album : <?= htmlspecialchars($album, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?><?php endif; ?></p>
                        <p class="pt-2 text-xs text-slate-400">Durée : <?= sprintf("%02d''%02d''", intdiv($duration, 60), $duration % 60) ?></p>

                        <form method="post" action="bibliotheque" class="flex flex-wrap items-center gap-3 pt-3">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                            <input type="hidden" name="action" value="update_rating">
                            <input type="hidden" name="id_music" value="<?= (int) $musique['Id_Mus'] ?>">
                            <label for="rating-<?= (int) $musique['Id_Mus'] ?>" class="text-[13.6px] text-slate-600">Note</label>
                            <input type="number" id="rating-<?= (int) $musique['Id_Mus'] ?>" name="rating" min="0" max="5" step="1" value="<?= isset($musique['Valeur_Note']) ? (int) $musique['Valeur_Note'] : 0 ?>" required
                                   class="w-16 rounded-lg border border-slate-300 bg-white px-2 py-1 text-center text-base leading-6 text-slate-900">
                            <button type="submit" class="cursor-pointer rounded-lg border border-purple-200 bg-purple-100 px-3 py-1 text-[13.7px] leading-5 text-purple-700 hover:brightness-95">Mettre à jour</button>
                        </form>

                        <form method="post" action="bibliotheque" class="pt-3">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                            <input type="hidden" name="action" value="remove_music">
                            <input type="hidden" name="id_music" value="<?= (int) $musique['Id_Mus'] ?>">
                            <button type="submit" class="cursor-pointer rounded-lg border border-rose-200 bg-rose-100 px-3 py-1 text-[13.7px] leading-5 text-rose-700 hover:brightness-95">Retirer de ma bibliothèque</button>
                        </form>
                    </article>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>

        <!-- Pied de page -->
         <div class="overflow-hidden rounded-lg border border-dashed border-slate-300">
            <footer class="border-t border-slate-200 bg-white px-4 pt-[21px] pb-5 text-center text-[13.7px] text-slate-500">
                <p>© 2026 Musicode · IUT Laval - R3.01 Développement web 2026-2027.</p>
            </footer>
        </div>

</body>
</html>