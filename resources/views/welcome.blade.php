<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio | Balagizi Panzu Ketia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        /* Effet de transition douce pour le survol des images */
        .project-card img { transition: transform 0.5s ease, filter 0.5s ease; }
        .project-card:hover img { transform: scale(1.03); filter: grayscale(0%); }
    </style>
</head>
<body class="bg-white text-gray-900">

    <header class="max-w-7xl mx-auto px-6 py-10 flex justify-between items-center border-b border-gray-100 mb-16">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 bg-black rounded-full flex items-center justify-center text-white font-bold text-xs">BP</div>
            <h1 class="text-xl font-bold tracking-tighter uppercase">Ketia.</h1>
        </div>
        <nav class="space-x-8 text-sm font-medium uppercase tracking-widest text-gray-500">
            <a href="#projets" class="hover:text-black transition">Projets</a>
            <a href="#contact" class="hover:text-black transition">Contact</a>
        </nav>
    </header>

    <main class="max-w-7xl mx-auto px-6">
        
        <section class="grid grid-cols-1 md:grid-cols-12 gap-12 items-center mb-28">
            <div class="md:col-span-5 space-y-4">
                <h2 class="text-7xl font-extrabold leading-none tracking-tighter text-black">PORTFOLIO</h2>
                <p class="text-2xl font-light text-gray-600 tracking-tight">Balagizi Panzu Ketia</p>
                <div class="w-20 h-1 bg-black mt-6"></div>
                <p class="text-gray-500 pt-4 max-w-sm">
                    Étudiant en Génie Logiciel à l'UPL Lubumbashi. Passionné par le développement et la sécurité numérique.
                </p>
            </div>
            <div class="md:col-span-7 relative">
                <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=2070&auto=format&fit=crop" 
                     alt="Design Minimaliste" 
                     class="w-full h-[550px] object-cover rounded-sm shadow-2xl grayscale hover:grayscale-0 transition duration-700">
            </div>
        </section>

        <section id="projets" class="mb-32">
            <div class="flex items-center justify-between mb-16">
                <h3 class="text-xs font-bold tracking-[0.3em] uppercase text-gray-400">PROJETS SÉLECTIONNÉS</h3>
                <div class="h-px bg-gray-200 flex-grow ml-10"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                
                <div class="project-card group bg-gray-50 p-6 rounded-sm shadow-sm hover:shadow-xl transition-shadow duration-300">
                    <div class="overflow-hidden rounded-sm mb-6 aspect-[4/3]">
                        <img src="https://images.unsplash.com/photo-1580894908321-96739500f6b8?q=80&w=600&auto=format&fit=crop" 
                             alt="Jeux Vidéo" class="w-full h-full object-cover grayscale group-hover:grayscale-0">
                    </div>
                    <div class="space-y-2">
                        <span class="text-xs font-bold uppercase tracking-widest text-indigo-600">Catégorie</span>
                        <h4 class="text-2xl font-bold tracking-tight text-gray-950 uppercase">Jeux Vidéo</h4>
                        <p class="text-gray-600 text-sm font-light leading-relaxed">Développement d'expériences interactives et ludiques.</p>
                    </div>
                </div>

                <div class="project-card group bg-gray-50 p-6 rounded-sm shadow-sm hover:shadow-xl transition-shadow duration-300">
                    <div class="overflow-hidden rounded-sm mb-6 aspect-[4/3]">
                        <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?q=80&w=600&auto=format&fit=crop" 
                             alt="Site Web" class="w-full h-full object-cover grayscale group-hover:grayscale-0">
                    </div>
                    <div class="space-y-2">
                        <span class="text-xs font-bold uppercase tracking-widest text-indigo-600">Catégorie</span>
                        <h4 class="text-2xl font-bold tracking-tight text-gray-950 uppercase">Site Web</h4>
                        <p class="text-gray-600 text-sm font-light leading-relaxed">Conception d'interfaces web modernes et réactives.</p>
                    </div>
                </div>

                <div class="project-card group bg-gray-50 p-6 rounded-sm shadow-sm hover:shadow-xl transition-shadow duration-300">
                    <div class="overflow-hidden rounded-sm mb-6 aspect-[4/3]">
                        <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?q=80&w=600&auto=format&fit=crop" 
                             alt="Cybersécurité" class="w-full h-full object-cover grayscale group-hover:grayscale-0">
                    </div>
                    <div class="space-y-2">
                        <span class="text-xs font-bold uppercase tracking-widest text-indigo-600">Catégorie</span>
                        <h4 class="text-2xl font-bold tracking-tight text-gray-950 uppercase">Cybersécurité</h4>
                        <p class="text-gray-600 text-sm font-light leading-relaxed">Protection des systèmes et analyse de vulnérabilités.</p>
                    </div>
                </div>

                <div class="project-card group bg-gray-50 p-6 rounded-sm shadow-sm hover:shadow-xl transition-shadow duration-300">
                    <div class="overflow-hidden rounded-sm mb-6 aspect-[4/3]">
                        <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=600&auto=format&fit=crop" 
                             alt="Autre" class="w-full h-full object-cover grayscale group-hover:grayscale-0">
                    </div>
                    <div class="space-y-2">
                        <span class="text-xs font-bold uppercase tracking-widest text-indigo-600">Catégorie</span>
                        <h4 class="text-2xl font-bold tracking-tight text-gray-950 uppercase">Autre</h4>
                        <p class="text-gray-600 text-sm font-light leading-relaxed">Divers projets techniques et expérimentations.</p>
                    </div>
                </div>

            </div>
        </section>

        <section id="contact" class="bg-black text-white p-16 rounded-sm shadow-2xl grid md:grid-cols-2 gap-12 items-center mb-20">
            <div>
                <h3 class="text-5xl font-extrabold tracking-tighter mb-6 leading-none">Démarrons un projet.</h3>
                <p class="text-gray-400 font-light max-w-md">Une idée ? Une collaboration ? N'hésitez pas à me contacter via ce formulaire.</p>
            </div>
            <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                @csrf
                <input type="text" name="name" placeholder="VOTRE NOM COMPLET" class="w-full bg-transparent border-b border-gray-700 py-4 focus:outline-none focus:border-white transition placeholder:text-gray-600 text-sm">
                <input type="email" name="email" placeholder="VOTRE ADRESSE EMAIL" class="w-full bg-transparent border-b border-gray-700 py-4 focus:outline-none focus:border-white transition placeholder:text-gray-600 text-sm">
                <textarea name="content" placeholder="VOTRE MESSAGE" class="w-full bg-transparent border-b border-gray-700 py-4 focus:outline-none focus:border-white transition placeholder:text-gray-600 text-sm" rows="3"></textarea>
                <button type="submit" class="bg-white text-black px-10 py-4 text-xs font-bold uppercase tracking-widest hover:bg-gray-200 transition rounded-sm">Envoyer</button>
            </form>
        </section>

    </main>

    <footer class="text-center py-10 border-t border-gray-100 text-xs text-gray-400 uppercase tracking-[0.2em]">
        &copy; 2026 Balagizi Panzu Ketia — Génie Logiciel — UPL
    </footer>

</body>
</html>