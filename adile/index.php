<!DOCTYPE html>
<html lang="en">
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
           /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .profile-3d {
                width: 200px;
                height: 200px;
            }
            
            body {
                font-size: 14px;
            }
            
            .font-playfair {
                line-height: 1.2;
            }
            
            /* Hero adjustments */
            #home {
                min-height: 100vh !important;
                padding: 80px 0 40px;
            }
            
            h1 {
                font-size: 2.5rem !important;
                line-height: 1.1 !important;
            }
            
            h2 {
                font-size: 1.5rem !important;
            }
            
            .text-2xl {
                font-size: 1.25rem !important;
            }
            
            .text-xl {
                font-size: 1.1rem !important;
            }
            
            .text-6xl {
                font-size: 2rem !important;
            }
            
            .text-5xl {
                font-size: 2rem !important;
            }
            
            /* Spacing adjustments */
            .py-20 {
                padding-top: 3rem !important;
                padding-bottom: 3rem !important;
            }
            
            .px-6 {
                padding-left: 1rem !important;
                padding-right: 1rem !important;
            }
            
            .mb-16 {
                margin-bottom: 2rem !important;
            }
            
            .mb-12 {
                margin-bottom: 2rem !important;
            }
            
            .gap-16 {
                gap: 2rem !important;
            }
            
            .gap-8 {
                gap: 1.5rem !important;
            }
            
            /* Cards */
            .luxury-card {
                padding: 1.5rem !important;
            }
            
            .p-12 {
                padding: 1.5rem !important;
            }
            
            .p-8 {
                padding: 1.5rem !important;
            }
            
            /* Buttons */
            .btn-instagram {
                padding: 12px 24px !important;
                font-size: 0.95rem !important;
            }
            
            /* Charts */
            .chart-container {
                height: 250px !important;
                padding: 15px !important;
            }
            
            /* Counter boxes */
            .counter-box {
                padding: 1rem !important;
            }
            
            .counter {
                font-size: 1.75rem !important;
            }
            
            /* Form inputs */
            input, textarea {
                font-size: 16px !important;
            }
        }
        
        @media (max-width: 480px) {
            h1 {
                font-size: 2rem !important;
            }
            
            .text-6xl {
                font-size: 1.5rem !important;
            }
            
            .grid-cols-2 {
                grid-template-columns: 1fr !important;
            }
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
   /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .profile-3d {
                width: 200px;
                height: 200px;
            }
            
            body {
                font-size: 14px;
            }
            
            .font-playfair {
                line-height: 1.2;
            }
            
            /* Hero adjustments */
            #home {
                min-height: 100vh !important;
                padding: 80px 0 40px;
            }
            
            h1 {
                font-size: 2.5rem !important;
                line-height: 1.1 !important;
            }
            
            h2 {
                font-size: 1.5rem !important;
            }
            
            .text-2xl {
                font-size: 1.25rem !important;
            }
            
            .text-xl {
                font-size: 1.1rem !important;
            }
            
            .text-6xl {
                font-size: 2rem !important;
            }
            
            .text-5xl {
                font-size: 2rem !important;
            }
            
            /* Spacing adjustments */
            .py-20 {
                padding-top: 3rem !important;
                padding-bottom: 3rem !important;
            }
            
            .px-6 {
                padding-left: 1rem !important;
                padding-right: 1rem !important;
            }
            
            .mb-16 {
                margin-bottom: 2rem !important;
            }
            
            .mb-12 {
                margin-bottom: 2rem !important;
            }
            
            .gap-16 {
                gap: 2rem !important;
            }
            
            .gap-8 {
                gap: 1.5rem !important;
            }
            
            /* Cards */
            .luxury-card {
                padding: 1.5rem !important;
            }
            
            .p-12 {
                padding: 1.5rem !important;
            }
            
            .p-8 {
                padding: 1.5rem !important;
            }
            
            /* Buttons */
            .btn-instagram {
                padding: 12px 24px !important;
                font-size: 0.95rem !important;
            }
            
            /* Charts */
            .chart-container {
                height: 250px !important;
                padding: 15px !important;
            }
            
            /* Counter boxes */
            .counter-box {
                padding: 1rem !important;
            }
            
            .counter {
                font-size: 1.75rem !important;
            }
            
            /* Form inputs */
            input, textarea {
                font-size: 16px !important;
            }
        }
        
        @media (max-width: 480px) {
            h1 {
                font-size: 2rem !important;
            }
            
            .text-6xl {
                font-size: 1.5rem !important;
            }
            
            .grid-cols-2 {
                grid-template-columns: 1fr !important;
            }
        }
    </style>
</head>
<body class="font-inter">
    <!-- Language Switcher -->
    
    <!-- Animated Background -->
   

    <!-- Navigation -->
<?php include 'include/nav.php'; ?>

    <!-- Hero Section -->
    <section id="home" class="min-h-screen flex items-center justify-center relative overflow-hidden hero-bg-adile4">
    <div class="max-w-7xl mx-auto px-6 py-20">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <!-- Content -->
                <div class="fade-in-up">
                    <h1 class="font-playfair text-6xl lg:text-8xl font-bold mb-8 leading-tight">
                        <span id="hero-title-en">Digital Marketing <span class="gradient-text">Excellence</span></span>
                 
                    </h1>
                    <h2 class="text-2xl lg:text-3xl mb-6 luxury-text font-semibold">
                        <span id="hero-role-en">Founder & CEO • Moroccan Media</span>
              
                    </h2>
                    <p class="text-xl text-gray-300 mb-8 leading-relaxed max-w-2xl">
                        <span id="hero-desc-en">Transforming brands through innovative digital strategies. With 7+ years of expertise and 1.3M+ community reach, I deliver exceptional results for premium clients worldwide.</span>
      
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <button class="btn-instagram">
                            <span>Explore My Work</span>
                        </button>
                        <button class="border-2 border-purple-500 text-purple-400 px-8 py-4 rounded-full font-semibold hover:bg-purple-500 hover:text-white transition-all">
                            View Performance
                        </button>
                    </div>
                </div>

             
    </section>

   <!-- Particle Background Container -->
   
        <!-- ABOUT SECTION START -->
        <section id="about" class="py-20 min-h-screen">
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center mb-16 fade-in-up">
                    <h2 class="font-playfair text-5xl lg:text-6xl font-bold mb-6 gradient-text">About Me</h2>
                </div>

                <!-- NEW GENERAL INTRO TEXT BLOCK -->
                <div class="text-center mb-12 max-w-4xl mx-auto text-lg text-gray-300 fade-in-up luxury-card p-6 rounded-3xl">
                    <p class="mb-6">I am Adil Lachheb, a digital marketing and social media expert with extensive experience across Morocco, Kuwait, and Turkey, helping brands transform their digital presence into fully integrated and impactful experiences. Throughout my career, I have focused on developing innovative content strategies, enhancing audience engagement, and building strong connections between brands and their audiences, combining creativity with precise data-driven analysis to achieve tangible, sustainable results.</p>
                    <p class="mb-6">I have successfully increased follower counts, boosted engagement rates, and expanded reach across social media platforms, strengthening customer loyalty and raising brand awareness. I believe that digital success is not only about numbers but also about telling a brand’s story in a way that captivates audiences and creates meaningful, interactive experiences. This approach ensures every campaign I manage delivers real, long-lasting impact.</p>
                    <p>My mission is to build strong and impactful digital presences for every brand I work with, turning digital challenges into opportunities for growth and excellence.</p>
                </div>
                <!-- END NEW GENERAL INTRO TEXT BLOCK -->

              


                <div class="grid lg:grid-cols-2 gap-16">
                    <!-- Column 1: Professional Journey -->
                    <div class="luxury-card p-8 rounded-3xl fade-in-up ">
                        <h3 class="font-playfair text-3xl mb-6 luxury-text">Professional Journey</h3>
                        <div class="space-y-6">
                            <div class="flex items-start space-x-4">
                                <div class="w-4 h-4 instagram-gradient rounded-full mt-2 flex-shrink-0"></div>
                                <div>
                                    <h4 class="font-semibold text-lg text-white mb-2">Founder & CEO - Moroccan Media</h4>
                                    <p class="text-gray-400">Leading digital transformation for premium brands with innovative social media strategies</p>
                                </div>
                            </div>
                            <!-- Updated Americana Job Title -->
                            <div class="flex items-start space-x-4">
                                <div class="w-4 h-4 instagram-gradient rounded-full mt-2 flex-shrink-0"></div>
                                <div>
                                    <h4 class="font-semibold text-lg text-white mb-2">Social Media Director - Americana Group Kuwait (2023-2025)</h4>
                                    <p class="text-gray-400">Spearheaded the digital presence and communication strategies for Pizza Hut, Hardee's, Krispy Kreme, and others.</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-4">
                                <div class="w-4 h-4 instagram-gradient rounded-full mt-2 flex-shrink-0"></div>
                                <div>
                                    <h4 class="font-semibold text-lg text-white mb-2">Higher School of Economics</h4>
                                    <p class="text-gray-400">Advanced education in economic analysis and digital strategy</p>
                                </div>
                            </div>
                        </div>
                    </div>
    
                    <!-- Column 2: Core Expertise -->
                    <div class="luxury-card p-8 rounded-3xl fade-in-up ">
                        <h3 class="font-playfair text-3xl mb-6 luxury-text">Core Expertise</h3>
                        <div class="space-y-4">
                            <div class="border-l-4 border-purple-500 pl-6">
                                <h4 class="font-semibold text-white mb-2">Digital Strategy & Innovation</h4>
                                <p class="text-gray-400 text-sm">Cutting-edge approaches to brand positioning and audience engagement</p>
                            </div>
                            <div class="border-l-4 border-pink-500 pl-6">
                                <h4 class="font-semibold text-white mb-2">Community Building</h4>
                                <p class="text-gray-400 text-sm">Creating authentic connections with premium audiences worldwide</p>
                            </div>
                            <div class="border-l-4 border-purple-500 pl-6">
                                <h4 class="font-semibold text-white mb-2">Performance Analytics</h4>
                                <p class="text-gray-400 text-sm">Data-driven insights that transform marketing investments into measurable growth</p>
                            </div>
                            <div class="border-l-4 border-pink-500 pl-6">
                                <h4 class="font-semibold text-white mb-2">Cross-Cultural Marketing</h4>
                                <p class="text-gray-400 text-sm">Expertise across Arab, Turkish, and international markets</p>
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
                Measurable results that transform marketing investments into sustainable growth
            </p>
        </div>

        <div class="grid lg:grid-cols-3 gap-8 mb-16 text-justify">
            <div class="luxury-card p-8 rounded-3xl text-center fade-in-up">
                <div class="text-6xl font-bold gradient-text mb-4">162,422,521</div>
                <div class="text-white font-semibold mb-2">Facebook Page Reach</div>
                <div class="text-gray-400 text-sm">Organic impressions (Feb 2023)</div>
            </div>
            <div class="luxury-card p-8 rounded-3xl text-center fade-in-up">
                <div class="text-6xl font-bold gradient-text mb-4">+10%</div>
                <div class="text-white font-semibold mb-2">Stories Engagement Rate</div>
                <div class="text-gray-400 text-sm">3x above industry average</div>
            </div>
            <div class="luxury-card p-8 rounded-3xl text-center fade-in-up">
                <div class="text-6xl font-bold gradient-text mb-4">10M+</div>
                <div class="text-white font-semibold mb-2">Minutes Viewed</div>
                <div class="text-gray-400 text-sm">Deep and lasting video engagement</div>
            </div>
        </div>

        <div class="grid lg:grid-cols-2 gap-8 text-justify">
             <div class="chart-container fade-in-up">
                <h3 class="text-xl font-semibold text-white mb-4">Reach Growth Over Time</h3>
                <canvas id="reachChart"></canvas>
            </div>
            <div class="chart-container fade-in-up">
                <h3 class="text-xl font-semibold text-white mb-4">Engagement by Platform</h3>
                <canvas id="engagementChart"></canvas>
            </div>
        </div>
    </div>
    <br><br><br><br>
      <!-- Americana Group Experience Summary -->
                <div class="mb-16 fade-in-up luxury-card p-8 rounded-3xl">
                    <h3 class="font-playfair text-3xl mb-6 luxury-text text-justify">The Americana Journey (2023–2025)</h3>
                    
                    <p class="text-lg text-gray-300 mb-6">
                        From 2023 to 2025, I had the honor of leading the digital presence of Americana Group in Kuwait one of the largest and most influential F&B companies in the region, representing international brands such as Pizza Hut, Hardee’s, Tikka, Wimpy, and Krispy Kreme.
                    </p>
                    <p class="text-gray-400 mb-8">
                        Throughout this journey, I spearheaded the social media direction and digital communication strategies for all these brands, ensuring their content not only reflected each brand’s global identity but also resonated deeply with the Kuwaiti audience. My work focused on transforming how these brands connect, engage, and grow online.
                    </p>

                    <!-- Key Metrics/Stats Counters -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                        <!-- Metric 1: Engagement Increase -->
                        <div class="counter-box p-4 rounded-xl shadow-xl fade-in-up" data-delay="0.1">
                            <div class="counter text-4xl font-bold gradient-text" data-target="220">0%</div>
                            <p class="text-gray-400 text-sm mt-2">Overall Engagement Increase</p>
                        </div>
                        <!-- Metric 2: Follower Growth -->
                        <div class="counter-box p-4 rounded-xl shadow-xl fade-in-up" data-delay="0.2">
                            <div class="counter text-4xl font-bold gradient-text" data-target="38">0M+</div>
                            <p class="text-gray-400 text-sm mt-2">Combined Followers Growth</p>
                            <script>document.querySelector('[data-target="38"]').textContent = '3.8M+';</script>
                        </div>
                        <!-- Metric 3: Post Reach -->
                        <div class="counter-box p-4 rounded-xl shadow-xl fade-in-up" data-delay="0.3">
                            <div class="counter text-4xl font-bold gradient-text" data-target="175">0%</div>
                            <p class="text-gray-400 text-sm mt-2">Post Reach Improvement</p>
                        </div>
                        <!-- Metric 4: Response Time -->
                        <div class="counter-box p-4 rounded-xl shadow-xl fade-in-up" data-delay="0.4">
                            <div class="counter text-4xl font-bold gradient-text" data-target="60">0%</div>
                            <p class="text-gray-400 text-sm mt-2">Response Time Reduction</p>
                        </div>
                    </div>
                    <!-- End Key Metrics -->

                    <div class="mt-8 text-gray-400 text-sm  text-justify ">
                        <p class="mb-4">
                            My approach has always been based on authenticity, creativity, and results. By blending data-driven strategy with emotional storytelling, I transformed online engagement into real-world impact — turning customers into brand advocates and digital spaces into vibrant communities. I successfully led over 40 major digital campaigns designed to strengthen community loyalty, launch new products, and amplify Americana’s voice in Kuwait’s competitive F&B market.
                        </p>
                        <p>
                            Today, I continue to build partnerships and create digital strategies that inspire, connect, and drive measurable success. My journey with Americana has not only shaped my professional path but also solidified my mission: to elevate every brand’s story and make its presence felt, one meaningful post at a time.
                        </p>
                    </div>

                </div>
                <!-- End Americana Group Experience Summary -->
</section>
  <section id="clients" class="py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16 fade-in-up">
            <h2 class="font-playfair text-5xl lg:text-6xl font-bold mb-6 gradient-text">Previous Clients</h2>
            <p class="text-xl text-gray-300 max-w-4xl mx-auto">
                Trusted by leading brands across automotive, real estate, finance, and public sectors.
            </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-16">
            <div class="luxury-card p-4 rounded-3xl client-logo fade-in-up flex flex-col justify-center items-center">
                <img src="renaulte.jpg" alt="Renault Logo" class="h-16 object-contain mb-2">
                <div class="text-white font-bold text-lg">RENAULT</div>
                <div class="text-gray-400 text-sm">Automotive Excellence</div>
            </div>
            <div class="luxury-card p-4 rounded-3xl client-logo fade-in-up flex flex-col justify-center items-center">
                <img src="3omrane.jpg" alt="Al Omrane Logo" class="h-16 object-contain mb-2">
                <div class="text-white font-bold text-lg">AL OMRANE</div>
                <div class="text-gray-400 text-sm">Real Estate Leader</div>
            </div>
            <div class="luxury-card p-4 rounded-3xl client-logo fade-in-up flex flex-col justify-center items-center">
                <img src="anapec.jpg" alt="ANAPEC Logo" class="h-16 object-contain mb-2">
                <div class="text-white font-bold text-lg">ANAPEC</div>
                <div class="text-gray-400 text-sm">Public Sector & Employment</div>
            </div>
            <div class="luxury-card p-4 rounded-3xl client-logo fade-in-up flex flex-col justify-center items-center">
                <img src="banque.jpg" alt="Banque Populaire Logo" class="h-16 object-contain mb-2">
                <div class="text-white font-bold text-lg">BANQUE POPULAIRE</div>
                <div class="text-gray-400 text-sm">Banking & Assurance</div>
            </div>
        </div>

        <div class="luxury-card p-12 rounded-3xl fade-in-up">
            <h3 class="font-playfair text-3xl luxury-text mb-8 text-center">Featured Success Stories: Global F&B Brands</h3>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="w-24 h-24 bg-gray-800 rounded-full mx-auto mb-4 flex items-center justify-center overflow-hidden border-2 border-gray-600">
                         <img src="hardees.jpg" alt="Hardee's Logo" 
                              class="h-full w-full object-cover transition-all duration-300" 
                              style="filter: grayscale(100%);"
                              onmouseover="this.style.filter='grayscale(0%)'"
                              onmouseout="this.style.filter='grayscale(100%)'">
                    </div>
                    <h4 class="font-semibold text-white mb-2">Hardee's</h4>
                    <p class="text-gray-400 text-sm">Bold campaigns capturing energetic brand personality</p>
                </div>
                <div class="text-center">
                    <div class="w-24 h-24 bg-gray-800 rounded-full mx-auto mb-4 flex items-center justify-center overflow-hidden border-2 border-gray-600">
                         <img src="tikka.jpg" alt="Tikka Logo" 
                              class="h-full w-full object-cover transition-all duration-300" 
                              style="filter: grayscale(100%);"
                              onmouseover="this.style.filter='grayscale(0%)'"
                              onmouseout="this.style.filter='grayscale(100%)'">
                    </div>
                    <h4 class="font-semibold text-white mb-2">Tikka</h4>
                    <p class="text-gray-400 text-sm">Authentic storytelling blending tradition with modernity</p>
                </div>
                <div class="text-center">
                    <div class="w-24 h-24 bg-gray-800 rounded-full mx-auto mb-4 flex items-center justify-center overflow-hidden border-2 border-gray-600">
                        <img src="krispy.jpg" alt="Krispy Kreme Logo" 
                             class="h-full w-full object-cover transition-all duration-300" 
                             style="filter: grayscale(100%);"
                             onmouseover="this.style.filter='grayscale(0%)'"
                             onmouseout="this.style.filter='grayscale(100%)'">
                    </div>
                    <h4 class="font-semibold text-white mb-2">Krispy Kreme</h4>
                    <p class="text-gray-400 text-sm">Emotional campaigns celebrating moments of joy</p>
                </div>
                <div class="text-center">
                    <div class="w-24 h-24 bg-gray-800 rounded-full mx-auto mb-4 flex items-center justify-center overflow-hidden border-2 border-gray-600">
                        <img src="kfc.jpg" alt="KFC Logo" 
                             class="h-full w-full object-cover transition-all duration-300" 
                             style="filter: grayscale(100%);"
                             onmouseover="this.style.filter='grayscale(0%)'"
                             onmouseout="this.style.filter='grayscale(100%)'">
                    </div>
                    <h4 class="font-semibold text-white mb-2">KFC</h4>
                    <p class="text-gray-400 text-sm">Community engagement and brand loyalty initiatives</p>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- Contact Section -->
   <section id="contact" class="py-20">
        <div class="max-w-4xl mx-auto px-6">
            <div class="text-center mb-16 fade-in-up">
                <h2 class="font-playfair text-5xl lg:text-6xl font-bold mb-6 gradient-text">Contact</h2>
                <p class="text-2xl luxury-text font-semibold mb-12">
                    Let's Create Something Extraordinary Together
                </p>
            </div>

            <div class="luxury-card p-12 rounded-3xl fade-in-up">
                <form class="space-y-8">
                    <div class="grid md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-white font-semibold mb-3">Full Name *</label>
                            <input type="text" required class="w-full bg-gray-800 border border-gray-600 rounded-xl px-4 py-3 text-white focus:border-purple-500 focus:outline-none transition-colors">
                        </div>
                        <div>
                            <label class="block text-white font-semibold mb-3">Company</label>
                            <input type="text" class="w-full bg-gray-800 border border-gray-600 rounded-xl px-4 py-3 text-white focus:border-purple-500 focus:outline-none transition-colors">
                        </div>
                    </div>
                    <div>
                        <label class="block text-white font-semibold mb-3">Email *</label>
                        <input type="email" required class="w-full bg-gray-800 border border-gray-600 rounded-xl px-4 py-3 text-white focus:border-purple-500 focus:outline-none transition-colors">
                    </div>
                    <div>
                        <label class="block text-white font-semibold mb-3">Project Details *</label>
                        <textarea rows="6" required class="w-full bg-gray-800 border border-gray-600 rounded-xl px-4 py-3 text-white focus:border-purple-500 focus:outline-none transition-colors resize-none"></textarea>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn-instagram text-lg px-12 py-4">
                            <span>Send Message</span>
                        </button>
                    </div>
                </form>

                <div class="mt-12 text-center">
                    <p class="text-gray-400 mb-6">Or reach me directly:</p>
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
                    <div class="mb-2">Digital Marketing Excellence • Premium Results Guaranteed</div>
                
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