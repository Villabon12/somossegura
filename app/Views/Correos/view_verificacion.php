<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>¡Felicitaciones!</title>
    <style>

        .container {
            text-align: center;
            background: rgba(255, 255, 255, 0.95);
            padding: 3rem 2rem;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            max-width: 600px;
            width: 90%;
            position: relative;
            z-index: 10;
            animation: slideIn 0.8s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .emoji {
            font-size: 4rem;
            margin-bottom: 1rem;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {

            0%,
            20%,
            50%,
            80%,
            100% {
                transform: translateY(0);
            }

            40% {
                transform: translateY(-10px);
            }

            60% {
                transform: translateY(-5px);
            }
        }

        h1 {
            color: #333;
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        p {
            color: #666;
            font-size: 1.2rem;
            line-height: 1.6;
            margin-bottom: 2rem;
        }

        .highlight {
            color: #667eea;
            font-weight: bold;
        }

        /* Confetti Animation */
        .confetti {
            position: fixed;
            width: 10px;
            height: 10px;
            background: #f0f0f0;
            animation: confetti-fall 3s linear infinite;
        }

        .confetti:nth-child(1) {
            left: 10%;
            animation-delay: 0s;
            background: #ff6b6b;
        }

        .confetti:nth-child(2) {
            left: 20%;
            animation-delay: -0.5s;
            background: #4ecdc4;
        }

        .confetti:nth-child(3) {
            left: 30%;
            animation-delay: -1s;
            background: #45b7d1;
        }

        .confetti:nth-child(4) {
            left: 40%;
            animation-delay: -1.5s;
            background: #96ceb4;
        }

        .confetti:nth-child(5) {
            left: 50%;
            animation-delay: -2s;
            background: #ffeaa7;
        }

        .confetti:nth-child(6) {
            left: 60%;
            animation-delay: -2.5s;
            background: #fd79a8;
        }

        .confetti:nth-child(7) {
            left: 70%;
            animation-delay: -3s;
            background: #6c5ce7;
        }

        .confetti:nth-child(8) {
            left: 80%;
            animation-delay: -3.5s;
            background: #a29bfe;
        }

        .confetti:nth-child(9) {
            left: 90%;
            animation-delay: -4s;
            background: #fd79a8;
        }

        .confetti:nth-child(10) {
            left: 15%;
            animation-delay: -4.5s;
            background: #00b894;
        }

        .confetti:nth-child(11) {
            left: 25%;
            animation-delay: -5s;
            background: #e17055;
        }

        .confetti:nth-child(12) {
            left: 35%;
            animation-delay: -5.5s;
            background: #00cec9;
        }

        .confetti:nth-child(13) {
            left: 45%;
            animation-delay: -6s;
            background: #ff7675;
        }

        .confetti:nth-child(14) {
            left: 55%;
            animation-delay: -6.5s;
            background: #74b9ff;
        }

        .confetti:nth-child(15) {
            left: 65%;
            animation-delay: -7s;
            background: #55a3ff;
        }

        .confetti:nth-child(16) {
            left: 75%;
            animation-delay: -7.5s;
            background: #fd79a8;
        }

        .confetti:nth-child(17) {
            left: 85%;
            animation-delay: -8s;
            background: #fdcb6e;
        }

        .confetti:nth-child(18) {
            left: 95%;
            animation-delay: -8.5s;
            background: #e84393;
        }

        @keyframes confetti-fall {
            0% {
                transform: translateY(-100vh) rotate(0deg);
                opacity: 1;
            }

            100% {
                transform: translateY(100vh) rotate(720deg);
                opacity: 0;
            }
        }

        .pulse-button {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.7);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(102, 126, 234, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(102, 126, 234, 0);
            }
        }

        .pulse-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                padding: 2rem 1.5rem;
                margin: 1rem;
            }

            h1 {
                font-size: 2rem;
            }

            p {
                font-size: 1.1rem;
            }

            .emoji {
                font-size: 3rem;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 1.5rem 1rem;
            }

            h1 {
                font-size: 1.8rem;
                margin-bottom: 1rem;
            }

            p {
                font-size: 1rem;
            }

            .emoji {
                font-size: 2.5rem;
            }
        }
    </style>
</head>

<body>
    <!-- Confetti -->
    <div class="confetti"></div>
    <div class="confetti"></div>
    <div class="confetti"></div>
    <div class="confetti"></div>
    <div class="confetti"></div>
    <div class="confetti"></div>
    <div class="confetti"></div>
    <div class="confetti"></div>
    <div class="confetti"></div>
    <div class="confetti"></div>
    <div class="confetti"></div>
    <div class="confetti"></div>
    <div class="confetti"></div>
    <div class="confetti"></div>
    <div class="confetti"></div>
    <div class="confetti"></div>
    <div class="confetti"></div>
    <div class="confetti"></div>

    <div class="container">
        <div class="emoji">🎉</div>
        <h1>¡Felicitaciones!</h1>
        <p>
            Muy pronto uno de nuestros <span class="highlight">asesores especializados</span>
            se comunicará contigo para brindarte la mejor atención personalizada.
        </p>
        <p>
            Gracias por confiar en nosotros. ¡Estamos emocionados de trabajar contigo!
        </p>
        <button class="pulse-button" onclick="location.reload()">
            ✨ Celebrar de nuevo
        </button>
    </div>

    <script>
        // Crear más confetis dinámicamente
        function createConfetti() {
            const colors = ['#ff6b6b', '#4ecdc4', '#45b7d1', '#96ceb4', '#ffeaa7', '#fd79a8', '#6c5ce7', '#a29bfe'];

            for (let i = 0; i < 20; i++) {
                setTimeout(() => {
                    const confetti = document.createElement('div');
                    confetti.className = 'confetti';
                    confetti.style.left = Math.random() * 100 + '%';
                    confetti.style.background = colors[Math.floor(Math.random() * colors.length)];
                    confetti.style.animationDuration = (Math.random() * 3 + 2) + 's';
                    confetti.style.animationDelay = Math.random() * 2 + 's';
                    document.body.appendChild(confetti);

                    // Remover confeti después de la animación
                    setTimeout(() => {
                        confetti.remove();
                    }, 5000);
                }, i * 300);
            }
        }

        // Iniciar confetis al cargar la página
        window.addEventListener('load', () => {
            createConfetti();
            // Repetir cada 6 segundos
            setInterval(createConfetti, 6000);
        });

        // Efecto de sonido visual al hacer clic (vibración en móvil)
        document.querySelector('.pulse-button').addEventListener('click', () => {
            if (navigator.vibrate) {
                navigator.vibrate(200);
            }
        });
    </script>
</body>

</html>