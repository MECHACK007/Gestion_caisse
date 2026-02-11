<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue sur Ges_caisse</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: linear-gradient(135deg, #0f766e 0%, #14b8a6 50%, #2dd4bf 100%);
            background-size: 400% 400%;
            animation: gradientShift 6s ease infinite;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .fade-in-up {
            animation: fadeInUp 1s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .scale-in {
            animation: scaleIn 0.8s ease-out 0.3s both;
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.5);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .loader {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            position: relative;
            animation: rotate 1.5s linear infinite;
        }

        .loader::before,
        .loader::after {
            content: "";
            position: absolute;
            border-radius: 50%;
        }

        .loader::before {
            width: 120px;
            height: 120px;
            border: 8px solid transparent;
            border-top-color: #ffffff;
            border-right-color: #ffffff;
            animation: rotate 1.5s linear infinite;
        }

        .loader::after {
            width: 90px;
            height: 90px;
            border: 8px solid transparent;
            border-bottom-color: rgba(255, 255, 255, 0.5);
            border-left-color: rgba(255, 255, 255, 0.5);
            top: 15px;
            left: 15px;
            animation: rotate 2s linear infinite reverse;
        }

        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .progress-bar {
            width: 0%;
            height: 6px;
            background: linear-gradient(90deg, #ffffff, rgba(255, 255, 255, 0.6));
            border-radius: 10px;
            animation: progress 3s ease-in-out forwards;
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.5);
        }

        @keyframes progress {
            0% { width: 0%; }
            100% { width: 100%; }
        }

        .cart-icon {
            animation: bounce 2s ease-in-out infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        .glow {
            box-shadow: 0 0 40px rgba(20, 184, 166, 0.6),
                        0 0 80px rgba(20, 184, 166, 0.4),
                        0 0 120px rgba(20, 184, 166, 0.2);
        }

        .pulse-ring {
            position: absolute;
            width: 140px;
            height: 140px;
            border: 3px solid rgba(255, 255, 255, 0.4);
            border-radius: 50%;
            animation: pulse-ring 2s ease-out infinite;
        }

        @keyframes pulse-ring {
            0% {
                transform: scale(0.8);
                opacity: 1;
            }
            100% {
                transform: scale(1.3);
                opacity: 0;
            }
        }

        .dots {
            display: inline-block;
        }

        .dots span {
            animation: blink 1.4s infinite both;
        }

        .dots span:nth-child(2) {
            animation-delay: 0.2s;
        }

        .dots span:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes blink {
            0%, 80%, 100% { opacity: 0; }
            40% { opacity: 1; }
        }

        .percentage {
            font-size: 3rem;
            font-weight: 800;
            color: white;
            text-shadow: 0 0 20px rgba(255, 255, 255, 0.5);
            animation: countUp 3s ease-out forwards;
        }

        @keyframes countUp {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) translateX(0px); }
            50% { transform: translateY(-30px) translateX(20px); }
        }
    </style>
</head>
<body class="flex items-center justify-center h-screen overflow-hidden relative">

    <!-- Animated Background Particles -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute w-2 h-2 bg-white rounded-full opacity-70" style="top: 20%; left: 10%; animation: float 6s ease-in-out infinite;"></div>
        <div class="absolute w-3 h-3 bg-white rounded-full opacity-50" style="top: 60%; left: 80%; animation: float 8s ease-in-out infinite 1s;"></div>
        <div class="absolute w-2 h-2 bg-white rounded-full opacity-60" style="top: 80%; left: 20%; animation: float 7s ease-in-out infinite 2s;"></div>
        <div class="absolute w-4 h-4 bg-white rounded-full opacity-40" style="top: 40%; left: 70%; animation: float 9s ease-in-out infinite 0.5s;"></div>
        <div class="absolute w-2 h-2 bg-white rounded-full opacity-70" style="top: 10%; left: 60%; animation: float 5s ease-in-out infinite 1.5s;"></div>
    </div>

    <div class="text-center z-10">
        <!-- Logo/Icon with Pulse Rings -->
        <div class="relative inline-block mb-8 scale-in">
            <div class="pulse-ring"></div>
            <div class="pulse-ring" style="animation-delay: 0.5s;"></div>
            <div class="pulse-ring" style="animation-delay: 1s;"></div>

            <div class="w-32 h-32 bg-white rounded-3xl flex items-center justify-center shadow-2xl glow cart-icon mx-auto">
                <svg class="w-20 h-20 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
            </div>
        </div>

        <!-- Title -->
        <h1 class="text-6xl font-extrabold text-white mb-4 fade-in-up" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">
            Bienvenue sur <span class="text-white">Ges_caisse</span>
        </h1>

        <!-- Subtitle -->
        <p class="text-xl text-white opacity-90 mb-2 fade-in-up" style="animation-delay: 0.2s;">
            Votre système de point de vente moderne
        </p>

        <!-- Loading Spinner -->
        <div class="flex justify-center mb-8 fade-in-up" style="animation-delay: 0.4s;">
            <div class="loader"></div>
        </div>

        <!-- Loading Text -->
        <p class="text-2xl text-white font-semibold mb-8 fade-in-up" style="animation-delay: 0.6s;">
            Chargement du système<span class="dots"><span>.</span><span>.</span><span>.</span></span>
        </p>

        <!-- Progress Bar Container -->
        <div class="max-w-md mx-auto mb-6 fade-in-up" style="animation-delay: 0.8s;">
            <div class="bg-white bg-opacity-20 rounded-full h-6 backdrop-blur-sm overflow-hidden">
                <div class="progress-bar"></div>
            </div>
        </div>

        <!-- Percentage -->
        <div class="percentage fade-in-up" style="animation-delay: 1s;" id="percentage">0%</div>

        <!-- Features List -->
        <div class="mt-8 space-y-2 text-white text-sm fade-in-up" style="animation-delay: 1.2s;">
            <div class="flex items-center justify-center gap-2 opacity-80">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span>Gestion de stock en temps réel</span>
            </div>
            <div class="flex items-center justify-center gap-2 opacity-80">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span>Facturation automatique</span>
            </div>
            <div class="flex items-center justify-center gap-2 opacity-80">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span>Interface intuitive et rapide</span>
            </div>
        </div>
    </div>

    <script>
        // Animate percentage counter
        let count = 0;
        const percentageElement = document.getElementById('percentage');
        const interval = setInterval(() => {
            count += Math.floor(Math.random() * 15) + 5;
            if (count >= 100) {
                count = 100;
                clearInterval(interval);
            }
            percentageElement.textContent = count + '%';
        }, 200);

        // Redirection après 3 secondes
        setTimeout(function() {
            // Add fade out effect before redirect
            document.body.style.transition = 'opacity 0.5s';
            document.body.style.opacity = '0';

            setTimeout(function() {
                
               window.location.href = "/login";
            }, 500);
        }, 3000);
    </script>
</body>
</html>
