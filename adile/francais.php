<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LACHHEB ADIL - Digital Marketing Excellence</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
      
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght=400;600;700&display=swap');

        /* Custom Styles for the Page */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0A0A0A; /* Deep Dark Background */
            color: #E5E5E5; /* Light text */
            overflow-x: hidden;
            min-height: 100vh; /* Ensure full viewport height */
        }

        /* Particle System CSS */
        #particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -10; /* Ensures content is above particles */
            overflow: hidden;
        }
        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            border-radius: 50%;
            opacity: 0;
            animation: float-up linear infinite;
        }
        @keyframes float-up {
            0% { transform: translateY(100vh) scale(0.5); opacity: 0; }
            20% { opacity: 0.6; }
            80% { opacity: 0.6; }
            100% { transform: translateY(-50vh) scale(1.5); opacity: 0; }
        }

        /* Gradient Text Style */
        .gradient-text {
            background-image: linear-gradient(45deg, #833AB4, #E1306C, #FD1D1D);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-fill-color: transparent;
        }
        .luxury-text {
            color: #E1306C; /* Highlight color for subtitles/titles */
        }
        .instagram-gradient {
             background-image: linear-gradient(45deg, #833AB4, #E1306C);
        }

        /* Luxury Card Style */
        .luxury-card {
            background: rgba(17, 17, 17, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        /* Counter Specific Styling */
        .counter-box {
            position: relative;
            overflow: hidden;
            background: rgba(17, 17, 17, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        .counter-box:hover {
            border-color: #E1306C;
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(225, 48, 108, 0.2);
        }
        .counter-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #833AB4, #E1306C);
        }

        /* Fade In Up Animation */
        .fade-in-up {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.8s ease-out, transform 0.8s ease-out;
        }
        .fade-in-up.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
    <style>
        body {
            box-sizing: border-box;
            color: #FFFFFF;
            background: #000;
            overflow-x: hidden;
        }

        section {
            background: #000;
        }

        /* Hero section background image full width */
        #home.hero-bg-adile4 {
            background-image: url('adile4.jpg');
            background-repeat: no-repeat;
            background-position: center top;
            background-size: cover;
            width: 100vw;
            min-height: 140dvh;
        }
        
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@400;500;600;700&display=swap');
        
        :root {
            --instagram-purple: #833AB4;
            --instagram-magenta: #E1306C;
            --instagram-blue: #405DE6;
            --instagram-orange: #F56040;
            --instagram-yellow: #FCCC63;
            --luxury-gold: #FFD700;
            --luxury-silver: #C0C0C0;
            --dark-bg: #0A0A0A;
            --dark-card: #1A1A1A;
            --dark-border: #2A2A2A;
        }
        
        .font-inter { font-family: 'Inter', sans-serif; }
        .font-playfair { font-family: 'Playfair Display', serif; }
        
    /* body background already set above */
        
        /* Instagram Gradient Backgrounds */
        .instagram-gradient {
            background: linear-gradient(135deg, var(--instagram-purple) 0%, var(--instagram-magenta) 50%, var(--instagram-orange) 100%);
        }
        
        .instagram-gradient-alt {
            background: linear-gradient(135deg, var(--instagram-blue) 0%, var(--instagram-purple) 50%, var(--instagram-magenta) 100%);
        }
        
        .luxury-gradient {
            background: linear-gradient(135deg, var(--luxury-gold) 0%, var(--luxury-silver) 100%);
        }
        
        /* 3D Profile Animation */
        .profile-3d {
            width: 300px;
            height: 300px;
            position: relative;
            transform-style: preserve-3d;
            animation: float3D 6s ease-in-out infinite;
            transition: all 0.3s ease;
        }
        
        .profile-3d:hover {
            transform: rotateY(15deg) rotateX(10deg) scale(1.1);
        }
        
        .profile-inner {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--instagram-purple), var(--instagram-magenta), var(--instagram-orange));
            padding: 8px;
            box-shadow: 0 0 60px rgba(131, 58, 180, 0.6);
            animation: glow 3s ease-in-out infinite alternate;
        }
        
        .profile-image {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: linear-gradient(135deg, #1A1A1A, #2A2A2A);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        @keyframes float3D {
            0%, 100% { transform: translateY(0px) rotateY(0deg); }
            25% { transform: translateY(-20px) rotateY(5deg); }
            50% { transform: translateY(-10px) rotateY(0deg); }
            75% { transform: translateY(-30px) rotateY(-5deg); }
        }
        
        @keyframes glow {
            0% { box-shadow: 0 0 60px rgba(131, 58, 180, 0.6); }
            100% { box-shadow: 0 0 100px rgba(225, 48, 108, 0.8); }
        }
        
        /* Animated Background */
        .animated-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            opacity: 0.1;
        }
        
        .floating-shape {
            position: absolute;
            border-radius: 50%;
            animation: floatShape 20s infinite linear;
        }
        
        @keyframes floatShape {
            0% { transform: translateY(100vh) rotate(0deg); }
            100% { transform: translateY(-100px) rotate(360deg); }
        }
        
        /* Card Animations */
        .luxury-card {
            background: linear-gradient(135deg, var(--dark-card) 0%, rgba(26, 26, 26, 0.8) 100%);
            border: 1px solid var(--dark-border);
            backdrop-filter: blur(20px);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .luxury-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(131, 58, 180, 0.1), transparent);
            transition: left 0.5s ease;
        }
        
        .luxury-card:hover::before {
            left: 100%;
        }
        
        .luxury-card:hover {
            transform: translateY(-10px);
            border-color: var(--instagram-purple);
            box-shadow: 0 20px 40px rgba(131, 58, 180, 0.3);
        }
        
        /* Navigation */
        .nav-glass {
            background: rgba(10, 10, 10, 0.9);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--dark-border);
        }
        
        /* Counter Animation */
        .counter {
            font-variant-numeric: tabular-nums;
            background: linear-gradient(135deg, var(--instagram-purple), var(--instagram-magenta));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Client Logo Hover */
        .client-logo {
            filter: grayscale(100%) opacity(0.6);
            transition: all 0.3s ease;
        }
        
        .client-logo:hover {
            filter: grayscale(0%) opacity(1);
            transform: scale(1.1);
        }
        
        /* Performance Charts */
        .chart-container {
            position: relative;
            height: 300px;
            background: var(--dark-card);
            border-radius: 20px;
            padding: 20px;
            border: 1px solid var(--dark-border);
        }
        
        /* Scroll Animations */
        .fade-in-up {
            opacity: 0;
            transform: translateY(50px);
            transition: all 0.6s ease;
        }
        
        .fade-in-up.visible {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Button Styles */
        .btn-instagram {
            background: linear-gradient(135deg, var(--instagram-purple), var(--instagram-magenta));
            border: none;
            color: white;
            padding: 15px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .btn-instagram::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--instagram-magenta), var(--instagram-orange));
            transition: left 0.3s ease;
        }
        
        .btn-instagram:hover::before {
            left: 0;
        }
        
        .btn-instagram span {
            position: relative;
            z-index: 1;
        }
        
        .btn-instagram:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(131, 58, 180, 0.4);
        }
        
        /* Typography */
        .gradient-text {
            background: linear-gradient(135deg, var(--instagram-purple), var(--instagram-magenta), var(--instagram-orange));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .luxury-text {
            background: linear-gradient(135deg, var(--luxury-gold), var(--luxury-silver));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .profile-3d {
                width: 200px;
                height: 200px;
            }
        }
        
        /* Particle Effect */
        .particles {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            pointer-events: none;
        }
        
        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: var(--instagram-purple);
            border-radius: 50%;
            animation: particleFloat 15s infinite linear;
        }
        
        @keyframes particleFloat {
            0% {
                transform: translateY(100vh) translateX(0);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100px) translateX(100px);
                opacity: 0;
            }
        }
        /* Language Switcher Styling */
.switcher {
    position: relative;
    z-index: 60; /* Higher than nav-glass z-50 */
    margin-right: 1.5rem; /* Space from right edge */
}

.switcher-title {
    cursor: pointer;
    font-size: 1rem; /* Adjust as needed */
    color: #FFFFFF;
    transition: color 0.3s ease;
    display: flex;
    align-items: center;
}

.switcher-title:hover {
    color: var(--instagram-purple); /* Purple on hover */
}

.switcher-menu {
    position: absolute;
    top: 100%;
    right: 0;
    min-width: 120px;
    background: rgba(10, 10, 10, 0.95); /* Dark background */
    backdrop-filter: blur(10px);
    border: 1px solid var(--dark-border);
    border-top: none;
    border-radius: 0 0 8px 8px;
    padding: 0.5rem 0;
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.5);
    display: none; /* Hidden by default */
    transform-origin: top;
    animation: fadeInDown 0.3s ease-out;
}

.switcher-title.active + .switcher-menu {
    display: block; /* Show when active */
}

.switcher-menu ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.switcher-menu a {
    display: block;
    padding: 8px 16px;
    text-decoration: none;
    color: #E0E0E0;
    transition: background-color 0.2s ease, color 0.2s ease;
    font-size: 0.95rem;
}

.switcher-menu a:hover {
    background-color: rgba(131, 58, 180, 0.2); /* Light purple background on hover */
    color: var(--instagram-purple);
}

/* Specific styling for the list items to match the screenshot */


/* Hide the inner dropdown and its parent list item */
.switcher-dropdown {
    display: none !important; /* Hide nested ul */
}

/* Keyframe for dropdown animation */
@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
    </style>
</head>
<body class="font-inter">
    <!-- Language Switcher -->
    
    <!-- Animated Background -->
    <div class="animated-bg">
        <div class="floating-shape w-20 h-20 instagram-gradient opacity-20" style="left: 10%; animation-delay: 0s;"></div>
        <div class="floating-shape w-16 h-16 instagram-gradient-alt opacity-15" style="left: 80%; animation-delay: 5s;"></div>
        <div class="floating-shape w-12 h-12 luxury-gradient opacity-25" style="left: 50%; animation-delay: 10s;"></div>
    </div>

    <!-- Particles -->
    <div class="particles" id="particles"></div>

    <!-- Navigation -->
<?php include 'include/nav2.php'; ?>

    <!-- Hero Section -->
    <section id="home" class="min-h-screen flex items-center justify-center relative overflow-hidden hero-bg-adile4">
    <div class="max-w-7xl mx-auto px-6 py-20">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <!-- Contenu -->
                <div class="fade-in-up">
                    <h1 class="font-playfair text-6xl lg:text-8xl font-bold mb-8 leading-tight">
                        <span id="hero-title-fr">Excellence en <span class="gradient-text">Marketing Digital</span></span>
                    </h1>
                    <h2 class="text-2xl lg:text-3xl mb-6 luxury-text font-semibold">
                        <span id="hero-role-fr">Fondateur & CEO • Moroccan Media</span>
                    </h2>
                    <p class="text-xl text-gray-300 mb-8 leading-relaxed max-w-2xl">
                        <span id="hero-desc-fr">Transformer les marques grâce à des stratégies digitales innovantes. Avec plus de 7 ans d’expertise et une communauté de plus de 1,3M, j’offre des résultats exceptionnels pour des clients premium à l’international.</span>
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <button class="btn-instagram">
                            <span>Découvrir mon travail</span>
                        </button>
                        <button class="border-2 border-purple-500 text-purple-400 px-8 py-4 rounded-full font-semibold hover:bg-purple-500 hover:text-white transition-all">
                            Voir la performance
                        </button>
                    </div>
                </div>

                <!-- 3D Profile -->
                <div class="flex justify-center fade-in-up">
                    
                </div>
            </div>
        </div>
    </section>

   <!-- Particle Background Container -->
   
        <!-- ABOUT SECTION START -->
        <section id="about" class="py-20 min-h-screen">
            <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16 fade-in-up">
                <h2 class="font-playfair text-5xl lg:text-6xl font-bold mb-6 gradient-text">À propos de moi</h2>
            </div>

            <!-- NOUVEAU BLOC INTRO GÉNÉRAL -->
            <div class="text-center mb-12 max-w-4xl mx-auto text-lg text-gray-300 fade-in-up luxury-card p-6 rounded-3xl">
                <p class="mb-6">Je suis Adil Lachheb, expert en marketing digital et réseaux sociaux, avec une vaste expérience au Maroc, au Koweït et en Turquie. J’aide les marques à transformer leur présence digitale en expériences intégrées et percutantes. Tout au long de ma carrière, je me suis concentré sur le développement de stratégies de contenu innovantes, l’amélioration de l’engagement des audiences et la création de liens solides entre les marques et leurs communautés, en alliant créativité et analyse de données pour obtenir des résultats concrets et durables.</p>
                <p class="mb-6">J’ai réussi à augmenter le nombre d’abonnés, à booster les taux d’engagement et à élargir la portée sur les réseaux sociaux, renforçant ainsi la fidélité client et la notoriété des marques. Je crois que le succès digital ne se résume pas aux chiffres, mais à la capacité de raconter l’histoire d’une marque de façon captivante et interactive. Cette approche garantit que chaque campagne que je pilote génère un impact réel et durable.</p>
                <p>Ma mission est de bâtir des présences digitales fortes et impactantes pour chaque marque, en transformant les défis numériques en opportunités de croissance et d’excellence.</p>
            </div>
            <!-- FIN NOUVEAU BLOC INTRO GÉNÉRAL -->

            <div class="grid lg:grid-cols-2 gap-16">
                <!-- Colonne 1 : Parcours professionnel -->
                <div class="luxury-card p-8 rounded-3xl fade-in-up ">
                <h3 class="font-playfair text-3xl mb-6 luxury-text">Parcours professionnel</h3>
                <div class="space-y-6">
                    <div class="flex items-start space-x-4">
                    <div class="w-4 h-4 instagram-gradient rounded-full mt-2 flex-shrink-0"></div>
                    <div>
                        <h4 class="font-semibold text-lg text-white mb-2">Fondateur & CEO - Moroccan Media</h4>
                        <p class="text-gray-400">Accompagnement de marques premium dans leur transformation digitale grâce à des stratégies innovantes sur les réseaux sociaux</p>
                    </div>
                    </div>
                    <!-- Titre de poste Americana mis à jour -->
                    <div class="flex items-start space-x-4">
                    <div class="w-4 h-4 instagram-gradient rounded-full mt-2 flex-shrink-0"></div>
                    <div>
                        <h4 class="font-semibold text-lg text-white mb-2">Directeur Social Media - Americana Group Koweït (2023-2025)</h4>
                        <p class="text-gray-400">Pilotage de la présence digitale et des stratégies de communication pour Pizza Hut, Hardee's, Krispy Kreme et d’autres marques.</p>
                    </div>
                    </div>
                    
                    <div class="flex items-start space-x-4">
                    <div class="w-4 h-4 instagram-gradient rounded-full mt-2 flex-shrink-0"></div>
                    <div>
                        <h4 class="font-semibold text-lg text-white mb-2">École supérieure d’économie</h4>
                        <p class="text-gray-400">Formation avancée en analyse économique et stratégie digitale</p>
                    </div>
                    </div>
                </div>
                </div>
        
                <!-- Colonne 2 : Domaines d’expertise -->
                <div class="luxury-card p-8 rounded-3xl fade-in-up ">
                <h3 class="font-playfair text-3xl mb-6 luxury-text">Domaines d’expertise</h3>
                <div class="space-y-4">
                    <div class="border-l-4 border-purple-500 pl-6">
                    <h4 class="font-semibold text-white mb-2">Stratégie digitale & innovation</h4>
                    <p class="text-gray-400 text-sm">Approches de pointe pour le positionnement de marque et l’engagement des audiences</p>
                    </div>
                    <div class="border-l-4 border-pink-500 pl-6">
                    <h4 class="font-semibold text-white mb-2">Création de communauté</h4>
                    <p class="text-gray-400 text-sm">Création de liens authentiques avec des audiences premium à l’international</p>
                    </div>
                    <div class="border-l-4 border-purple-500 pl-6">
                    <h4 class="font-semibold text-white mb-2">Analyse de performance</h4>
                    <p class="text-gray-400 text-sm">Analyses data-driven pour transformer les investissements marketing en croissance mesurable</p>
                    </div>
                    <div class="border-l-4 border-pink-500 pl-6">
                    <h4 class="font-semibold text-white mb-2">Marketing interculturel</h4>
                    <p class="text-gray-400 text-sm">Expertise sur les marchés arabes, turcs et internationaux</p>
                    </div>
                </div>
                </div>
            </div>
            </div>
        </section>
        <!-- END ABOUT SECTION -->

    

    <!-- Previous Clients Section -->
 
    <!-- Performance Section -->
<section id="performance" class="py-20 bg-gradient-to-br from-gray-900 to-black">
 <div class="max-w-7xl mx-auto px-6">
      <div class="text-center mb-16 fade-in-up">
            <h2 class="font-playfair text-5xl lg:text-6xl font-bold mb-6 gradient-text">Performance</h2>
            <p class="text-xl text-gray-300 max-w-4xl mx-auto">
                 Des résultats mesurables qui transforment les investissements marketing en croissance durable
            </p>
      </div>

      <div class="grid lg:grid-cols-3 gap-8 mb-16 text-justify">
            <div class="luxury-card p-8 rounded-3xl text-center fade-in-up">
                 <div class="text-6xl font-bold gradient-text mb-4">162 422 521</div>
                 <div class="text-white font-semibold mb-2">Portée Facebook Page</div>
                 <div class="text-gray-400 text-sm">Impressions organiques (Fév 2023)</div>
            </div>
            <div class="luxury-card p-8 rounded-3xl text-center fade-in-up">
                 <div class="text-6xl font-bold gradient-text mb-4">+10%</div>
                 <div class="text-white font-semibold mb-2">Taux d’engagement Stories</div>
                 <div class="text-gray-400 text-sm">3x supérieur à la moyenne du secteur</div>
            </div>
            <div class="luxury-card p-8 rounded-3xl text-center fade-in-up">
                 <div class="text-6xl font-bold gradient-text mb-4">10M+</div>
                 <div class="text-white font-semibold mb-2">Minutes visionnées</div>
                 <div class="text-gray-400 text-sm">Engagement vidéo profond et durable</div>
            </div>
      </div>

      <div class="grid lg:grid-cols-2 gap-8 text-justify">
             <div class="chart-container fade-in-up">
                 <h3 class="text-xl font-semibold text-white mb-4">Évolution de la portée dans le temps</h3>
                 <canvas id="reachChart"></canvas>
            </div>
            <div class="chart-container fade-in-up">
                 <h3 class="text-xl font-semibold text-white mb-4">Engagement par plateforme</h3>
                 <canvas id="engagementChart"></canvas>
            </div>
      </div>
 </div>
 <br><br><br><br>
    <!-- Résumé de l’expérience Americana Group -->
                 <div class="mb-16 fade-in-up luxury-card p-8 rounded-3xl">
                      <h3 class="font-playfair text-3xl mb-6 luxury-text text-justify">L’aventure Americana (2023–2025)</h3>
                      
                      <p class="text-lg text-gray-300 mb-6">
                            De 2023 à 2025, j’ai eu l’honneur de piloter la présence digitale du groupe Americana au Koweït, l’un des plus grands groupes agroalimentaires de la région, représentant des marques internationales telles que Pizza Hut, Hardee’s, Tikka, Wimpy et Krispy Kreme.
                      </p>
                      <p class="text-gray-400 mb-8">
                            Tout au long de cette aventure, j’ai dirigé la stratégie social media et la communication digitale de l’ensemble de ces marques, veillant à ce que chaque contenu reflète l’identité globale tout en résonnant avec le public koweïtien. Mon travail a permis de transformer la façon dont ces marques connectent, engagent et grandissent en ligne.
                      </p>

                      <!-- Indicateurs clés / Statistiques -->
                      <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                            <!-- Indicateur 1 : Augmentation de l’engagement -->
                            <div class="counter-box p-4 rounded-xl shadow-xl fade-in-up" data-delay="0.1">
                                 <div class="counter text-4xl font-bold gradient-text" data-target="220">0%</div>
                                 <p class="text-gray-400 text-sm mt-2">Augmentation globale de l’engagement</p>
                            </div>
                            <!-- Indicateur 2 : Croissance des abonnés -->
                            <div class="counter-box p-4 rounded-xl shadow-xl fade-in-up" data-delay="0.2">
                                 <div class="counter text-4xl font-bold gradient-text" data-target="38">0M+</div>
                                 <p class="text-gray-400 text-sm mt-2">Croissance totale des abonnés</p>
                                 <script>document.querySelector('[data-target="38"]').textContent = '3.8M+';</script>
                            </div>
                            <!-- Indicateur 3 : Amélioration de la portée -->
                            <div class="counter-box p-4 rounded-xl shadow-xl fade-in-up" data-delay="0.3">
                                 <div class="counter text-4xl font-bold gradient-text" data-target="175">0%</div>
                                 <p class="text-gray-400 text-sm mt-2">Amélioration de la portée des publications</p>
                            </div>
                            <!-- Indicateur 4 : Réduction du temps de réponse -->
                            <div class="counter-box p-4 rounded-xl shadow-xl fade-in-up" data-delay="0.4">
                                 <div class="counter text-4xl font-bold gradient-text" data-target="60">0%</div>
                                 <p class="text-gray-400 text-sm mt-2">Réduction du temps de réponse</p>
                            </div>
                      </div>
                      <!-- Fin indicateurs -->

                      <div class="mt-8 text-gray-400 text-sm  text-justify ">
                            <p class="mb-4">
                                 Mon approche a toujours été basée sur l’authenticité, la créativité et la performance. En alliant stratégie data-driven et storytelling émotionnel, j’ai transformé l’engagement digital en impact réel : des clients devenus ambassadeurs et des espaces digitaux transformés en communautés vivantes. J’ai mené avec succès plus de 40 grandes campagnes digitales pour renforcer la fidélité, lancer de nouveaux produits et amplifier la voix d’Americana sur le marché F&B koweïtien.
                            </p>
                            <p>
                                 Aujourd’hui, je continue à bâtir des partenariats et à créer des stratégies digitales qui inspirent, connectent et génèrent des résultats concrets. Mon parcours avec Americana a façonné ma vision : élever chaque marque et faire rayonner son histoire, un post à la fois.
                            </p>
                      </div>

                 </div>
                 <!-- Fin résumé Americana Group -->
</section>
<section id="clients" class="py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16 fade-in-up">
            <h2 class="font-playfair text-5xl lg:text-6xl font-bold mb-6 gradient-text">Clients Précédents</h2>
            <p class="text-xl text-gray-300 max-w-4xl mx-auto">
                De grandes marques des secteurs automobile, immobilier, financier et public m'ont fait confiance.
            </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-16">
            <div class="luxury-card p-4 rounded-3xl client-logo fade-in-up flex flex-col justify-center items-center">
                <img src="renaulte.jpg" alt="Logo Renault" class="h-16 object-contain mb-2">
                <div class="text-white font-bold text-lg">RENAULT</div>
                <div class="text-gray-400 text-sm">Excellence Automobile</div>
            </div>
            <div class="luxury-card p-4 rounded-3xl client-logo fade-in-up flex flex-col justify-center items-center">
                <img src="3omrane.jpg" alt="Logo Al Omrane" class="h-16 object-contain mb-2">
                <div class="text-white font-bold text-lg">AL OMRANE</div>
                <div class="text-gray-400 text-sm">Leader Immobilier</div>
            </div>
            <div class="luxury-card p-4 rounded-3xl client-logo fade-in-up flex flex-col justify-center items-center">
                <img src="anapec.jpg" alt="Logo ANAPEC" class="h-16 object-contain mb-2">
                <div class="text-white font-bold text-lg">ANAPEC</div>
                <div class="text-gray-400 text-sm">Secteur Public & Emploi</div>
            </div>
            <div class="luxury-card p-4 rounded-3xl client-logo fade-in-up flex flex-col justify-center items-center">
                <img src="banque.jpg" alt="Logo Banque Populaire" class="h-16 object-contain mb-2">
                <div class="text-white font-bold text-lg">BANQUE POPULAIRE</div>
                <div class="text-gray-400 text-sm">Banque & Assurance</div>
            </div>
        </div>

        <div class="luxury-card p-12 rounded-3xl fade-in-up">
            <h3 class="font-playfair text-3xl luxury-text mb-8 text-center">Études de cas : Marques F&B internationales</h3>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="w-24 h-24 bg-gray-800 rounded-full mx-auto mb-4 flex items-center justify-center overflow-hidden border-2 border-gray-600">
                         <img src="hardees.jpg" alt="Logo Hardee's" 
                              class="h-full w-full object-cover transition-all duration-300" 
                              style="filter: grayscale(100%);"
                              onmouseover="this.style.filter='grayscale(0%)'"
                              onmouseout="this.style.filter='grayscale(100%)'">
                    </div>
                    <h4 class="font-semibold text-white mb-2">Hardee's</h4>
                    <p class="text-gray-400 text-sm">Campagnes audacieuses reflétant l'énergie de la marque</p>
                </div>
                <div class="text-center">
                    <div class="w-24 h-24 bg-gray-800 rounded-full mx-auto mb-4 flex items-center justify-center overflow-hidden border-2 border-gray-600">
                         <img src="tikka.jpg" alt="Logo Tikka" 
                              class="h-full w-full object-cover transition-all duration-300" 
                              style="filter: grayscale(100%);"
                              onmouseover="this.style.filter='grayscale(0%)'"
                              onmouseout="this.style.filter='grayscale(100%)'">
                    </div>
                    <h4 class="font-semibold text-white mb-2">Tikka</h4>
                    <p class="text-gray-400 text-sm">Storytelling authentique entre tradition et modernité</p>
                </div>
                <div class="text-center">
                    <div class="w-24 h-24 bg-gray-800 rounded-full mx-auto mb-4 flex items-center justify-center overflow-hidden border-2 border-gray-600">
                        <img src="krispy.jpg" alt="Logo Krispy Kreme" 
                             class="h-full w-full object-cover transition-all duration-300" 
                             style="filter: grayscale(100%);"
                             onmouseover="this.style.filter='grayscale(0%)'"
                             onmouseout="this.style.filter='grayscale(100%)'">
                    </div>
                    <h4 class="font-semibold text-white mb-2">Krispy Kreme</h4>
                    <p class="text-gray-400 text-sm">Campagnes émotionnelles célébrant la joie</p>
                </div>
                <div class="text-center">
                    <div class="w-24 h-24 bg-gray-800 rounded-full mx-auto mb-4 flex items-center justify-center overflow-hidden border-2 border-gray-600">
                        <img src="kfc.jpg" alt="Logo KFC" 
                             class="h-full w-full object-cover transition-all duration-300" 
                             style="filter: grayscale(100%);"
                             onmouseover="this.style.filter='grayscale(0%)'"
                             onmouseout="this.style.filter='grayscale(100%)'">
                    </div>
                    <h4 class="font-semibold text-white mb-2">KFC</h4>
                    <p class="text-gray-400 text-sm">Engagement communautaire et fidélisation</p>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- Section Contact -->
   <section id="contact" class="py-20">
        <div class="max-w-4xl mx-auto px-6">
            <div class="text-center mb-16 fade-in-up">
                <h2 class="font-playfair text-5xl lg:text-6xl font-bold mb-6 gradient-text">Contact</h2>
                <p class="text-2xl luxury-text font-semibold mb-12">
                    Créons ensemble quelque chose d’extraordinaire
                </p>
            </div>

            <div class="luxury-card p-12 rounded-3xl fade-in-up">
                <form class="space-y-8">
                    <div class="grid md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-white font-semibold mb-3">Nom complet *</label>
                            <input type="text" required class="w-full bg-gray-800 border border-gray-600 rounded-xl px-4 py-3 text-white focus:border-purple-500 focus:outline-none transition-colors">
                        </div>
                        <div>
                            <label class="block text-white font-semibold mb-3">Entreprise</label>
                            <input type="text" class="w-full bg-gray-800 border border-gray-600 rounded-xl px-4 py-3 text-white focus:border-purple-500 focus:outline-none transition-colors">
                        </div>
                    </div>
                    <div>
                        <label class="block text-white font-semibold mb-3">Email *</label>
                        <input type="email" required class="w-full bg-gray-800 border border-gray-600 rounded-xl px-4 py-3 text-white focus:border-purple-500 focus:outline-none transition-colors">
                    </div>
                    <div>
                        <label class="block text-white font-semibold mb-3">Détails du projet *</label>
                        <textarea rows="6" required class="w-full bg-gray-800 border border-gray-600 rounded-xl px-4 py-3 text-white focus:border-purple-500 focus:outline-none transition-colors resize-none"></textarea>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn-instagram text-lg px-12 py-4">
                            <span>Envoyer le message</span>
                        </button>
                    </div>
                </form>

                <div class="mt-12 text-center">
                    <p class="text-gray-400 mb-6">Ou contactez-moi directement :</p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                        <a href="mailto:adillachheeb@gmail.com" class="text-xl gradient-text font-semibold hover:underline flex items-center gap-2">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                            </svg>
                          adillachheeb@gmail.com
                        </a>
                        <span class="text-gray-600 hidden sm:block">|</span>
                        <a href="https://wa.me/+212652506327" target="_blank" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-full font-semibold transition-all flex items-center gap-2 shadow-lg hover:shadow-green-500/50">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                            </svg>
                            Contact via WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

   
    <footer class="py-12 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="font-playfair text-3xl font-bold gradient-text mb-4 md:mb-0">LACHHEB ADIL</div>
                <div class="text-gray-400 text-center md:text-right">
                    <div class="mb-2">Excellence en marketing digital • Résultats premium garantis</div>
                
                </div>
            </div>
        </div>
    </footer>

        <script>
        function setLang(lang) {
            // Hero section
            ['en','fr','ar'].forEach(l => {
                document.getElementById('hero-title-' + l).style.display = (l === lang) ? '' : 'none';
                document.getElementById('hero-role-' + l).style.display = (l === lang) ? '' : 'none';
                document.getElementById('hero-desc-' + l).style.display = (l === lang) ? '' : 'none';
                document.getElementById('about-desc-' + l).style.display = (l === lang) ? '' : 'none';
            });
            // Change dir for Arabic
            if(lang === 'ar') {
                document.body.dir = 'rtl';
            } else {
                document.body.dir = 'ltr';
            }
        }
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 50;
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 15 + 's';
                particle.style.animationDuration = (Math.random() * 10 + 10) + 's';
                
                const colors = ['#833AB4', '#E1306C', '#405DE6', '#F56040'];
                particle.style.background = colors[Math.floor(Math.random() * colors.length)];
                
                particlesContainer.appendChild(particle);
            }
        }

        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        function animateCounters() {
            const counters = document.querySelectorAll('.counter');
            counters.forEach(counter => {
                const target = parseInt(counter.getAttribute('data-target'));
                const duration = 2000;
                const step = target / (duration / 16);
                let current = 0;
                
                const timer = setInterval(() => {
                    current += step;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }
                    
                    if (counter.textContent.includes('%')) {
                        counter.textContent = Math.floor(current) + '%';
                    } else if (target >= 1000000) {
                        counter.textContent = (Math.floor(current) / 1000000).toFixed(1) + 'M';
                    } else {
                        counter.textContent = Math.floor(current).toLocaleString();
                    }
                }, 16);
            });
        }

        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    
                    if (entry.target.querySelector('.counter')) {
                        setTimeout(animateCounters, 500);
                    }
                }
            });
        }, observerOptions);

        document.querySelectorAll('.fade-in-up').forEach(el => {
            observer.observe(el);
        });

        function createCharts() {
            const reachCtx = document.getElementById('reachChart').getContext('2d');
            new Chart(reachCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                    datasets: [{
                        label: 'Reach (Millions)',
                        data: [45, 67, 89, 112, 134, 162],
                        borderColor: '#833AB4',
                        backgroundColor: 'rgba(131, 58, 180, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            labels: {
                                color: '#FFFFFF'
                            }
                        }
                    },
                    scales: {
                        x: {
                            ticks: {
                                color: '#FFFFFF'
                            },
                            grid: {
                                color: '#2A2A2A'
                            }
                        },
                        y: {
                            ticks: {
                                color: '#FFFFFF'
                            },
                            grid: {
                                color: '#2A2A2A'
                            }
                        }
                    }
                }
            });

            const engagementCtx = document.getElementById('engagementChart').getContext('2d');
            new Chart(engagementCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Instagram', 'Facebook', 'TikTok', 'LinkedIn'],
                    datasets: [{
                        data: [35, 30, 20, 15],
                        backgroundColor: [
                            '#833AB4',
                            '#E1306C',
                            '#405DE6',
                            '#F56040'
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: '#FFFFFF',
                                padding: 20
                            }
                        }
                    }
                }
            });
        }

        document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const nameInput = document.querySelector('input[type="text"]');
            const companyInput = document.querySelectorAll('input[type="text"]')[1];
            const emailInput = document.querySelector('input[type="email"]');
            const messageInput = document.querySelector('textarea');
            
            if (!nameInput.value.trim()) {
                alert('Veuillez entrer votre nom');
                nameInput.focus();
                return;
            }
            
            if (!emailInput.value.trim()) {
                alert('Veuillez entrer votre email');
                emailInput.focus();
                return;
            }
            
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(emailInput.value)) {
                alert('Veuillez entrer une adresse email valide');
                emailInput.focus();
                return;
            }
            
            if (!messageInput.value.trim()) {
                alert('Veuillez entrer votre message');
                messageInput.focus();
                return;
            }
            
            const formData = {
                name: nameInput.value.trim(),
                company: companyInput.value.trim() || 'Non spécifié',
                email: emailInput.value.trim(),
                message: messageInput.value.trim()
            };
            
            const whatsappMessage = encodeURIComponent(
                `🔥 *NOUVELLE DEMANDE DE CONTACT*\n` +
                `━━━━━━━━━━━━━━━━━━━━━\n\n` +
                `👤 *Nom Complet:* ${formData.name}\n` +
                `🏢 *Entreprise:* ${formData.company}\n` +
                `📧 *Email:* ${formData.email}\n\n` +
                `━━━━━━━━━━━━━━━━━━━━━\n` +
                `💬 *DÉTAILS DU PROJET:*\n` +
                `━━━━━━━━━━━━━━━━━━━━━\n\n` +
                `${formData.message}\n\n` +
                `━━━━━━━━━━━━━━━━━━━━━\n` +
                `📅 *Date:* ${new Date().toLocaleString('fr-FR')}`
            );
            
            window.open(`https://wa.me/+212652506327?text=${whatsappMessage}`, '_blank');
            
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<span>✓ Message envoyé!</span>';
            submitBtn.style.background = 'linear-gradient(135deg, #10B981, #059669)';
            
            setTimeout(() => {
                this.reset();
                submitBtn.innerHTML = originalText;
                submitBtn.style.background = '';
            }, 2000);
        });

        document.addEventListener('DOMContentLoaded', function() {
            createParticles();
            createCharts();
        });

        window.addEventListener('scroll', () => {
            const nav = document.querySelector('nav');
            if (window.scrollY > 100) {
                nav.style.background = 'rgba(10, 10, 10, 0.95)';
            } else {
                nav.style.background = 'rgba(10, 10, 10, 0.9)';
            }
        });
           document.addEventListener('DOMContentLoaded', () => {
        // ... (Kmel les scripts lli dayr l-counter w les animations)

        // Language Switcher Toggle
        const langButton = document.getElementById('lang-switcher-btn');
        const langMenu = document.getElementById('lang-switcher-menu');
        const langLinks = langMenu.querySelectorAll('a');

        langButton.addEventListener('click', (event) => {
            event.stopPropagation(); // Prevent document click from closing it immediately
            langButton.classList.toggle('active');
        });

        document.addEventListener('click', (event) => {
            if (!langButton.contains(event.target) && !langMenu.contains(event.target)) {
                langButton.classList.remove('active');
            }
        });

        // Language Switching Logic
        langLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                // e.preventDefault(); // Un-comment this if you want to handle the language switch purely with JS/Ajax

                const selectedLang = this.getAttribute('data-lang');
                console.log(`Switching to: ${selectedLang}`);
                // Add your logic here to change the page content (like you are doing in the Hero section)
                
                // Example: Hide all content blocks and show the one for the selected language
                // document.querySelectorAll('[id$="-en"], [id$="-fr"], [id$="-ar"]').forEach(el => el.style.display = 'none');
                // document.querySelectorAll(`[id$="-${selectedLang}"]`).forEach(el => el.style.display = 'block');
                
                // Close the menu
                langButton.classList.remove('active');
            });
        });
    });
    </script>
    <script>
    // Particle System
    function createParticles() {
        const particlesContainer = document.getElementById('particles');
        const particleCount = 50;
        
        if (!particlesContainer) return;

        for (let i = 0; i < particleCount; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            particle.style.left = Math.random() * 100 + '%';
            particle.style.animationDelay = Math.random() * 15 + 's';
            particle.style.animationDuration = (Math.random() * 10 + 10) + 's';
            
            const colors = ['#833AB4', '#E1306C', '#405DE6', '#F56040'];
            particle.style.background = colors[Math.floor(Math.random() * colors.length)];
            
            particlesContainer.appendChild(particle);
        }
    }

    // Smooth scrolling
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href').substring(1);
            const target = document.getElementById(targetId);
            
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Counter animation logic
    const counterObserverOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.5
    };

    function startCounterAnimation(counter) {
        const target = parseInt(counter.getAttribute('data-target'));
        const duration = 2000;
        const step = target / (duration / 16);
        let current = 0;
        
        const timer = setInterval(() => {
            current += step;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            
            // Format output based on the counter content
            const displayValue = Math.floor(current);
            const counterText = counter.parentElement.querySelector('p').textContent;
            
            if (counterText.includes('Engagement') || counterText.includes('Reach') || counterText.includes('Response')) {
                counter.textContent = displayValue + '%';
            } else if (counterText.includes('Followers')) {
                // Special handling for 3.8M+
                // Calculate current M value and format it
                const mValue = (current / 10).toFixed(1);
                counter.textContent = mValue + 'M+';

                // Specific check to stop the timer exactly when it reaches 3.8
                if (parseFloat(mValue) >= 3.8) {
                    counter.textContent = '3.8M+';
                    clearInterval(timer);
                }
            } else {
                 counter.textContent = displayValue.toLocaleString();
            }

        }, 16);
    }
    
    // Intersection Observer for counters
    const counterObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counter = entry.target.querySelector('.counter');
                if (counter && !counter.classList.contains('counted')) {
                    startCounterAnimation(counter);
                    counter.classList.add('counted'); // Mark as counted
                    observer.unobserve(entry.target);
                }
            }
        });
    }, counterObserverOptions);


    // Intersection Observer for animations (General fade-in-up)
    const fadeObserverOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const fadeObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, fadeObserverOptions);

    // Observe all fade-in elements
    document.addEventListener('DOMContentLoaded', function() {
        createParticles();

        document.querySelectorAll('.fade-in-up').forEach(el => {
            fadeObserver.observe(el);
            // Also observe the container of the counters for the counter animation trigger
            if (el.querySelector('.counter-box')) {
                counterObserver.observe(el);
            }
        });
    });

    // Navbar background on scroll
    window.addEventListener('scroll', () => {
        const nav = document.querySelector('nav');
        if (nav) {
            if (window.scrollY > 100) {
                nav.style.background = 'rgba(10, 10, 10, 0.95)';
            } else {
                nav.style.background = 'rgba(10, 10, 10, 0.9)';
            }
        }
    });
</script>
</body>
</html>