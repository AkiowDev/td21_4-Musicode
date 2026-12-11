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
<body>

    <!-- Haut de page -->
    <div class="overflow-hidden rounded-lg border border-dashed border-slate-300">
            <header class="bg-linear-to-r from-sky-300 to-indigo-400 py-4 drop-shadow-sm">
                <div class="mx-auto flex max-w-[1152px] flex-wrap items-center justify-between gap-x-6 gap-y-3 px-4">
                    <a class="inline-flex items-center gap-3 text-[22.7px] leading-8 font-semibold tracking-[0.6px] text-slate-800" href="catalogue">
                        <img class="block size-10" src="images/logo.svg" width="40" height="40" alt="">
                        <span>Musicode</span>
                    </a>
                    <nav class="flex flex-wrap items-center gap-x-4 gap-y-2" aria-label="Navigation principale">
                        <a class="text-[13.6px] text-slate-800 underline underline-offset-4" href="catalogue">Catalogue</a>
                        <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="ajouter-musique" aria-current="page">Ajouter une musique</a>
                        <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="bibliotheque">Ma bibliothèque</a>
                        <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="compte">Mon compte</a>
                        <form method="post" action="connexion">
                            <button type="button" class="cursor-pointer rounded-sm border border-slate-200 bg-white/60 px-3 py-1 text-[13.6px] leading-5 text-slate-800 shadow-sm hover:bg-white/85">Déconnexion</button>
                        </form>
                    </nav>
                </div>
            </header>
        </div>
    
    <!-- Titre page + option-->
        <a href="catalogue" class="text-[13.6px] text-slate-500 hover:text-slate-800">← Retour au catalogue</a>

    <!-- Liste musiques -->
    <section class="flex flex-col gap-4" id="music-form">
        <h2 class="border-b border-slate-200 pb-2 text-xl font-semibold">Ajouter une musique</h2>
        <div class="rounded-lg border border-dashed border-slate-300 p-6">
            <form method="post" action="#" class="flex max-w-[768px] flex-col gap-6 pt-2">
                <div class="flex flex-col gap-2">
                    <label for="demo-title" class="text-[13.6px] font-medium text-slate-700">Titre *</label>
                    <input type="text" id="demo-title"
                           class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                </div>
                <div class="flex flex-col gap-2">
                    <label for="demo-artist" class="text-[13.6px] font-medium text-slate-700">Artiste *</label>
                    <input type="text" id="demo-artist"
                           class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                </div>
                <fieldset>
                    <legend class="mb-3 text-[13.6px] font-medium text-slate-700">Durée *</legend>
                    <div class="flex items-start gap-3">
                        <div class="flex w-24 flex-col gap-1">
                            <input type="number" name="minutes" value="3" min="0" max="999" aria-label="Minutes"
                                   class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-base text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                            <span class="text-xs text-slate-400">Minutes</span>
                        </div>
                        <span class="pt-[7px] text-lg leading-7 text-slate-400" aria-hidden="true">:</span>
                        <div class="flex w-24 flex-col gap-1">
                            <input type="number" name="seconds" value="0" min="0" max="59" aria-label="Secondes"
                                   class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-base text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                            <span class="text-xs text-slate-400">Secondes</span>
                        </div>
                    </div>
                </fieldset>
                <div class="pt-4">
                    <button type="button" class="cursor-pointer rounded-lg bg-sky-600 px-5 py-2 text-[15.3px] leading-6 text-white shadow-sm hover:bg-sky-700">Enregistrer la musique</button>
                </div>
            </form>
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