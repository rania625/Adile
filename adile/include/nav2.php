<style>
    /* Custom CSS for Luxury Navbar */
/* Variables already defined: --instagram-purple, --dark-border, etc. */

/* Navigation Glass Effect (Improved) */
.nav-glass {
    /* Used rgba(10, 10, 10, 0.9) - We can make it slightly less transparent for a richer look */
    background: rgba(0, 0, 0, 0.95);
    backdrop-filter: blur(25px); /* Stronger blur for more luxury glass effect */
    border-bottom: 1px solid var(--dark-border);
    transition: all 0.3s ease;
}
.nav-glass.scrolled {
    /* Optional: Slight change on scroll */
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.5);
}

/* Navbar Link Styling (Added luxury) */
.nav-link-luxury {
    position: relative;
    padding-bottom: 4px;
    font-weight: 500; /* Medium weight for elegance */
}
.nav-link-luxury::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 0;
    height: 2px;
    background: var(--instagram-purple); /* Subtle purple line */
    transition: width 0.3s ease;
}
.nav-link-luxury:hover::after,
.nav-link-luxury.active::after {
    width: 100%;
}

/* Language Switcher Styling (M9adda m3a l-design l-jdida) */
.switcher {
    position: relative;
    z-index: 60;
}
.switcher-title {
    cursor: pointer;
    font-size: 1rem;
    color: #FFFFFF;
    transition: color 0.3s ease;
    display: flex;
    align-items: center;
    padding: 8px 12px; /* Added padding to make it clickable */
    border: 1px solid transparent;
    border-radius: 6px;
}
.switcher-title:hover {
    color: var(--instagram-purple);
    border-color: var(--dark-border);
}

.switcher-menu {
    position: absolute;
    top: calc(100% + 5px); /* Drop down below the button */
    right: 0;
    min-width: 150px;
    background: rgba(0, 0, 0, 0.98); /* Almost opaque */
    backdrop-filter: blur(15px);
    border: 1px solid var(--instagram-purple); /* Luxury border */
    border-radius: 8px;
    padding: 0.5rem 0;
    box-shadow: 0 10px 20px rgba(131, 58, 180, 0.3); /* Subtle purple shadow */
    display: none;
    opacity: 0;
    transform: translateY(-10px);
    transition: opacity 0.2s ease, transform 0.2s ease;
}
.switcher-title.active + .switcher-menu {
    display: block;
    opacity: 1;
    transform: translateY(0);
}
.switcher-menu ul {
    list-style: none;
    padding: 0;
    margin: 0;
}
.switcher-menu a {
    display: block;
    padding: 10px 16px;
    text-decoration: none;
    color: #E0E0E0;
    font-weight: 400;
    transition: background-color 0.2s ease, color 0.2s ease;
    font-size: 0.95rem;
}
.switcher-menu a:hover {
    background-color: rgba(131, 58, 180, 0.15);
    color: var(--instagram-yellow); /* Luxury highlight color */
}


/* Mobile Menu (L-Azzahia) */
#mobile-menu {
    position: fixed;
    top: 72px; /* Below the fixed navbar */
    right: 0;
    width: 100%;
    max-width: 300px; /* Max width for better look on small screens */
    height: 100vh;
    background: rgba(0, 0, 0, 0.98);
    backdrop-filter: blur(20px);
    border-left: 1px solid var(--dark-border);
    padding: 2rem;
    transform: translateX(100%); /* Start off-screen */
    transition: transform 0.3s ease-out;
    z-index: 55;
    display: none; /* Hidden by default, will be shown by JS on MD screens */
}
#mobile-menu.open {
    transform: translateX(0);
}
@media (max-width: 768px) {
    #mobile-menu {
        display: block; /* Show the mobile menu only on mobile */
    }
}
</style>
<nav class="fixed top-0 w-full nav-glass z-50" id="main-navbar">
    <div class="max-w-7xl mx-auto px-6 py-4">
        <div class="flex justify-between items-center">
            <div class="font-playfair text-2xl font-bold gradient-text">LACHHEB ADIL</div>
            
            <div class="flex items-center space-x-8">
                <div class="hidden md:flex space-x-8">
                    <a href="#home" class="text-white nav-link-luxury hover:text-purple-400 transition-colors">Page d'accueil</a>
                    <a href="#about" class="text-white nav-link-luxury hover:text-purple-400 transition-colors">A propos de moi</a>
            
                    <a href="#clients" class="text-white nav-link-luxury hover:text-purple-400 transition-colors">Clients précédents</a>
                    <a href="#performance" class="text-white nav-link-luxury hover:text-purple-400 transition-colors">Performance</a>
                    <a href="#contact" class="text-white nav-link-luxury hover:text-purple-400 transition-colors">Contact</a>
                </div>

                <div class="switcher hidden md:block">
                    <div class="language">
                        <span class="switcher-title" id="lang-switcher-btn">
                            Language 
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </span>
                        <div class="switcher-menu" id="lang-switcher-menu">
                            <ul>
                                <li><a href="arabic.php" data-lang="ar">العربية</a></li>
                                <li><a href="francais.php" data-lang="fr">French</a></li>
                                <li><a href="index.php" data-lang="en">Anglais</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <button class="md:hidden text-white hover:text-purple-400 transition-colors p-2 rounded-lg" id="mobile-menu-btn" aria-label="Toggle menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path id="menu-icon-open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        <path id="menu-icon-close" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</nav>

<div id="mobile-menu" class="md:hidden flex flex-col space-y-6">
    <a href="#home" class="text-white text-xl nav-link-luxury hover:text-purple-400 transition-colors py-2">Home</a>
   
    <br>
    <a href="#about" class="text-white text-xl nav-link-luxury hover:text-purple-400 transition-colors py-2">About Me</a>
    <br>
          <a href="#home" class="text-white nav-link-luxury hover:text-purple-400 transition-colors">Page d'accueil</a>
                    <a href="#about" class="text-white nav-link-luxury hover:text-purple-400 transition-colors">A propos de moi</a>
            
                    <a href="#clients" class="text-white nav-link-luxury hover:text-purple-400 transition-colors">Clients précédents</a>
                    <a href="#performance" class="text-white nav-link-luxury hover:text-purple-400 transition-colors">Performance</a>
                    <a href="#contact" class="text-white nav-link-luxury hover:text-purple-400 transition-colors">Contact</a>

    <div class="pt-4 border-t border-gray-800">
        <h3 class="text-gray-400 mb-2">Language</h3>
        <ul class="space-y-2">
            <li><a href="arabic.php" class="text-white hover:text-purple-400 transition-colors text-lg" data-lang="ar">العربية</a></li>
            <li><a href="francais.php" class="text-white hover:text-purple-400 transition-colors text-lg" data-lang="fr">French</a></li>
            <li><a href="index.php" class="text-white hover:text-purple-400 transition-colors text-lg" data-lang="en">Anglais</a></li>
        </ul>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // --- Language Switcher Logic (Dropdown Toggle) ---
        const langButton = document.getElementById('lang-switcher-btn');
        const langMenu = document.getElementById('lang-switcher-menu');

        if (langButton && langMenu) {
            langButton.addEventListener('click', (event) => {
                event.stopPropagation();
                const isActive = langButton.classList.toggle('active');
                // Use a proper CSS class or direct style for showing/hiding
                // If using pure CSS toggle, no need for direct style manipulation here
            });

            document.addEventListener('click', (event) => {
                // Close if clicked outside
                if (!langButton.contains(event.target) && !langMenu.contains(event.target)) {
                    langButton.classList.remove('active');
                }
            });
        }


        // --- Mobile Menu Logic (Hamburger Toggle) ---
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const menuIconOpen = document.getElementById('menu-icon-open');
        const menuIconClose = document.getElementById('menu-icon-close');

        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', () => {
                const isOpen = mobileMenu.classList.toggle('open');
                
                // Toggle icons
                menuIconOpen.classList.toggle('hidden', isOpen);
                menuIconClose.classList.toggle('hidden', !isOpen);
                
                // Hide or show the desktop language dropdown if the mobile menu opens
                if (langButton) {
                    langButton.classList.remove('active'); 
                }
            });
            
            // Close mobile menu when a link inside it is clicked (for smooth scroll)
            mobileMenu.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => {
                    mobileMenu.classList.remove('open');
                    menuIconOpen.classList.remove('hidden');
                    menuIconClose.classList.add('hidden');
                });
            });
        }

        // --- Optional: Navbar Shadow on Scroll ---
        const navBar = document.getElementById('main-navbar');
        if (navBar) {
            window.addEventListener('scroll', () => {
                if (window.scrollY > 50) {
                    navBar.classList.add('scrolled');
                } else {
                    navBar.classList.remove('scrolled');
                }
            });
        }
        
        // ... L-Scripts dyal Counter w Fade-in-up bqaweh kima kan
    });
</script>