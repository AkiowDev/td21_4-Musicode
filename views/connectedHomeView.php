<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Catalogue · Musicode</title>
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
                    <a class="text-[13.6px] text-slate-800 underline underline-offset-4" href="<?= htmlspecialchars($appBaseUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" aria-current="page">Catalogue</a>
                    <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="ajouter-musique">Ajouter une musique</a>
                    <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="bibliotheque">Ma bibliothèque</a>
                    <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="compte">Mon compte</a>
                    <form method="post" action="catalogue">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                        <input type="hidden" name="action" value="logout">
                        <button type="submit" class="cursor-pointer rounded-sm border border-slate-200 bg-white/60 px-3 py-1 text-[13.6px] leading-5 text-slate-800 shadow-sm hover:bg-white/85">Déconnexion</button>
                    </form>
                </nav>
            </div>
        </header>
    </div>

    <main class="flex flex-col gap-4">
        <section class="rounded-lg border border-dashed border-slate-300 p-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex flex-col gap-1">
                    <h1 class="text-[28px] leading-9 font-semibold text-slate-900">Catalogue des musiques</h1>
                    <p class="text-[15px] leading-6 text-slate-500">Découvrez les morceaux disponibles dans le catalogue.</p>
                </div>
                <a href="ajouter-musique" class="inline-flex items-center gap-2 rounded-lg bg-sky-600 px-4 py-2 text-[13.8px] font-medium text-white shadow-sm hover:bg-sky-700">
                    <span class="text-lg leading-[18px]" aria-hidden="true">＋</span> Nouvelle musique
                </a>
            </div>
        </section>

        <?php if ($errorMessage !== null): ?>
            <p class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-[15px] leading-6 text-rose-800 drop-shadow-sm" role="alert">
                <?= htmlspecialchars($errorMessage, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <?php if ($musicList === []): ?>
            <section class="rounded-lg border border-dashed border-slate-300 p-6">
                <p class="text-[15px] leading-6 text-slate-500">Aucune musique n’est disponible pour le moment.</p>
            </section>
        <?php else: ?>
            <section class="rounded-lg border border-dashed border-slate-300 p-6">
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <?php foreach ($musicList as $music): ?>
                        <?php
                        $duration = max(0, (int) $music['Duree_Mus']);
                        $album = $music['Album_Mus'] ?? '';
                        ?>
                        <article class="flex flex-col gap-2 rounded-2xl border border-slate-200 bg-white p-5 shadow-md">
                            <h2 class="text-[19px] leading-7 font-semibold text-slate-900">
                                <?= htmlspecialchars($music['Nom_Mus'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                            </h2>
                            <p class="text-[13.6px] text-slate-500">
                                <?= htmlspecialchars($music['Auteur_Mus'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                                <?php if ($album !== ''): ?>
                                    · Album : <?= htmlspecialchars($album, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                                <?php endif; ?>
                            </p>
                            <p class="pt-2 text-xs text-slate-400">
                                Durée : <?= sprintf("%02d''%02d''", intdiv($duration, 60), $duration % 60) ?>
                            </p>
                            <div class="mt-auto flex items-center justify-between gap-2 pt-3">
                                <a href="musique?id=<?= (int) $music['Id_Mus'] ?>" class="text-[13.7px] text-sky-600 hover:underline">Voir la fiche</a>
                                <form method="post" action="catalogue">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                                    <input type="hidden" name="action" value="add_music">
                                    <input type="hidden" name="music_id" value="<?= (int) $music['Id_Mus'] ?>">
                                    <button type="submit" class="cursor-pointer rounded-lg border border-sky-200 bg-sky-100 px-3 py-1 text-[13.7px] leading-5 text-sky-700 hover:brightness-95">Ajouter</button>
                                </form>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    </main>

    <div class="overflow-hidden rounded-lg border border-dashed border-slate-300">
        <footer class="border-t border-slate-200 bg-white px-4 pt-[21px] pb-5 text-center text-[13.7px] text-slate-500">
            <p>© 2026 Musicode · IUT Laval - R3.01 Développement web 2026-2027.</p>
        </footer>
    </div>
</body>
</html>
