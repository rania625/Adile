
 <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght=400;600;700&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@400;500;600;700&display=swap');

        /* --- GLOBAL VARIABLES & BASE STYLES (FIXED) --- */
        :root {
            --instagram-purple: #833AB4;
            --instagram-magenta: #E1306C;
            --instagram-blue: #405DE6;
            --instagram-orange: #F56040;
            --luxury-gold: #FFD700;
            --luxury-silver: #C0C0C0;
            --dark-bg: #0A0A0A;
            --dark-card: #1A1A1A;
            --dark-border: #2A2A2A;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--dark-bg); /* Deep Dark Background */
            color: #E5E5E5; /* Light text */
            overflow-x: hidden;
            min-height: 100vh; /* Ensure full viewport height */
            box-sizing: border-box;
        }

        .font-inter { font-family: 'Inter', sans-serif; }
        .font-playfair { font-family: 'Playfair Display', serif; }

        /* --- TYPOGRAPHY & GRADIENTS --- */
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
        .counter {
            font-variant-numeric: tabular-nums;
            background: linear-gradient(135deg, var(--instagram-purple), var(--instagram-magenta));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* --- CARD & BUTTON STYLING --- */
        .luxury-card {
            background: linear-gradient(135deg, var(--dark-card) 0%, rgba(26, 26, 26, 0.8) 100%);
            border: 1px solid var(--dark-border);
            backdrop-filter: blur(20px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .luxury-card:hover {
            transform: translateY(-10px);
            border-color: var(--instagram-purple);
            box-shadow: 0 20px 40px rgba(131, 58, 180, 0.3);
        }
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
        .btn-instagram:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(131, 58, 180, 0.4);
        }

        /* --- HERO SECTION BACKGROUND (FIXED) --- */
        #home.hero-bg-adile4 {
            background-image: url('adile4.jpg'); /* Make sure this file exists */
            background-repeat: no-repeat;
            background-position: center top;
            background-size: cover;
            width: 100vw;
            /* Changed from 140dvh to 100vh for better mobile control */
            min-height: 100vh; 
        }

        /* --- ANIMATIONS (PARTICLES & FADE-IN) --- */
        .fade-in-up {
            opacity: 0;
            transform: translateY(50px);
            transition: all 0.6s ease;
        }
        .fade-in-up.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* --- LANGUAGE SWITCHER STYLING (FIXED) --- */
        .switcher {
            /* Ensures the switcher is fixed at the top-right and visible */
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000; 
        }

        .switcher-title {
            cursor: pointer;
            font-size: 1rem; 
            color: #FFFFFF;
            display: flex;
            align-items: center;
            background: rgba(10, 10, 10, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 8px 12px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .switcher-title:hover {
             border-color: var(--instagram-purple);
        }

        .switcher-menu {
            position: absolute;
            top: 100%;
            right: 0;
            min-width: 120px;
            background: rgba(10, 10, 10, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid var(--dark-border);
            border-top: none;
            border-radius: 0 0 8px 8px;
            padding: 0.5rem 0;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.5);
            display: none;
            transform-origin: top;
            animation: fadeInDown 0.3s ease-out;
            z-index: 1000;
        }

        .switcher-title.active + .switcher-menu {
            display: block;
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
            background-color: rgba(131, 58, 180, 0.2);
            color: var(--instagram-purple);
        }
        
        /* --- MOBILE RESPONSIVENESS OVERRIDES (FIXED) --- */
        @media (max-width: 768px) {
            /* Fix Language Switcher Position on Mobile */
            .switcher {
                top: 15px;
                right: 15px;
            }

            /* Fix Hero Section Layout on Mobile */
            #home > .max-w-7xl {
                /* Use flexbox to center content vertically/horizontally */
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                text-align: center; /* Center text content */
                height: 100%;
                margin: 0 auto;
            }
            
            /* Ensure text columns stack vertically and center */
            #home .grid.lg\:\grid-cols-2 {
                grid-template-columns: 1fr;
                text-align: center;
            }
            
            /* Center buttons on mobile and make them full width */
            #home .flex.flex-col.sm\:\flex-row {
                justify-content: center;
                align-items: center;
                width: 100%;
            }
            
            .flex-col.sm\:flex-row > button {
                width: 100%;
                max-width: 300px; 
            }
            
            /* Typography adjustments on mobile */
            h1 {
                font-size: 2.5rem !important;
                line-height: 1.1 !important;
            }
            
            h2 {
                font-size: 1.5rem !important;
            }
            
            .text-6xl {
                font-size: 2rem !important;
            }
        }
    </style>


<div class="switcher"> 
        <div id="switcher-title" class="switcher-title">
            <span id="current-lang">EN</span>
            <svg class="w-4 h-4 ml-2 transition-transform duration-300" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
            </svg>
        </div>
        
        <div id="switcher-menu" class="switcher-menu">
            <ul>
                <li><a href="francais.php">Français (FR)</a></li>
                <li><a href="arabic.php">العربية (AR)</a></li>
                </ul>
        </div>
    </div>