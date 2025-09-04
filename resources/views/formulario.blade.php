<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Contacto Ultra Pro</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Partículas flotantes */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }

        .particle {
            position: absolute;
            width: 6px;
            height: 6px;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(-100vh) rotate(360deg); opacity: 0; }
        }

        .form-container {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 50px;
            border-radius: 30px;
            box-shadow: 
                0 25px 50px rgba(0, 0, 0, 0.15),
                inset 0 1px 0 rgba(255, 255, 255, 0.3);
            width: 100%;
            max-width: 550px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            z-index: 10;
            animation: containerEntry 1s ease-out;
        }

        @keyframes containerEntry {
            from {
                opacity: 0;
                transform: translateY(100px) scale(0.8);
                filter: blur(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
                filter: blur(0);
            }
        }

        .form-container:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 
                0 35px 70px rgba(0, 0, 0, 0.2),
                inset 0 1px 0 rgba(255, 255, 255, 0.4);
        }

        .form-title {
            text-align: center;
            color: #fff;
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 15px;
            background: linear-gradient(135deg, #fff, #f0f0f0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            animation: titleGlow 3s ease-in-out infinite alternate;
        }

        @keyframes titleGlow {
            from { text-shadow: 0 2px 10px rgba(255, 255, 255, 0.2); }
            to { text-shadow: 0 2px 20px rgba(255, 255, 255, 0.4); }
        }

        .form-subtitle {
            text-align: center;
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.2rem;
            margin-bottom: 40px;
            animation: subtitleSlide 1s ease-out 0.3s both;
        }

        @keyframes subtitleSlide {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .form-group {
            margin-bottom: 30px;
            position: relative;
            animation: fieldSlideIn 0.8s ease-out both;
        }

        .form-group:nth-child(2) { animation-delay: 0.1s; }
        .form-group:nth-child(3) { animation-delay: 0.2s; }
        .form-group:nth-child(4) { animation-delay: 0.3s; }

        @keyframes fieldSlideIn {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .form-group label {
            display: block;
            color: rgba(255, 255, 255, 0.95);
            font-weight: 700;
            margin-bottom: 10px;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 20px 25px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            font-size: 1.1rem;
            font-family: inherit;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            color: #fff;
            position: relative;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: rgba(255, 255, 255, 0.6);
            font-style: italic;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: rgba(255, 255, 255, 0.8);
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 
                0 0 0 4px rgba(255, 255, 255, 0.1),
                0 10px 30px rgba(0, 0, 0, 0.2),
                inset 0 1px 0 rgba(255, 255, 255, 0.3);
            transform: translateY(-5px) scale(1.02);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 140px;
            max-height: 250px;
        }

        /* Efectos de partículas en los inputs */
        .form-group::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            border-radius: 20px;
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
        }

        .form-group:focus-within::after {
            opacity: 1;
            animation: shimmer 2s ease-in-out infinite;
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        .submit-btn {
            width: 100%;
            background: linear-gradient(135deg, #ff6b6b, #ee5a24, #ff9ff3, #54a0ff);
            background-size: 300% 300%;
            color: white;
            border: none;
            padding: 25px 40px;
            border-radius: 25px;
            font-size: 1.3rem;
            font-weight: 700;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 2px;
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            animation: buttonEntry 1s ease-out 0.5s both;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        @keyframes buttonEntry {
            from {
                opacity: 0;
                transform: translateY(50px) rotateX(90deg);
            }
            to {
                opacity: 1;
                transform: translateY(0) rotateX(0deg);
            }
        }

        .submit-btn:hover {
            transform: translateY(-8px) scale(1.05);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
            animation: buttonPulse 0.6s ease-in-out infinite alternate;
            background-position: 100% 100%;
        }

        @keyframes buttonPulse {
            from { box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3), 0 0 0 0 rgba(255, 255, 255, 0.4); }
            to { box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3), 0 0 0 20px rgba(255, 255, 255, 0); }
        }

        .submit-btn:active {
            transform: translateY(-3px) scale(1.02);
        }

        /* Efectos especiales del botón */
        .submit-btn::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transform: rotate(45deg);
            transition: all 0.6s ease;
            opacity: 0;
        }

        .submit-btn:hover::before {
            animation: buttonShine 0.8s ease-in-out;
        }

        @keyframes buttonShine {
            0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); opacity: 0; }
            50% { opacity: 1; }
            100% { transform: translateX(100%) translateY(100%) rotate(45deg); opacity: 0; }
        }

        /* Animación de envío exitoso */
        .submit-btn.success {
            background: linear-gradient(135deg, #00b894, #00cec9);
            animation: successJump 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        @keyframes successJump {
            0% { transform: translateY(-8px) scale(1.05); }
            50% { transform: translateY(-30px) scale(1.1) rotate(5deg); }
            100% { transform: translateY(-8px) scale(1.05); }
        }

        .submit-btn.fadeOut {
            animation: buttonFadeOut 1s ease-in-out forwards;
        }

        @keyframes buttonFadeOut {
            0% { 
                opacity: 1; 
                transform: translateY(-8px) scale(1.05); 
            }
            50% { 
                opacity: 0.5; 
                transform: translateY(-20px) scale(1.1) rotateX(90deg); 
            }
            100% { 
                opacity: 0; 
                transform: translateY(-50px) scale(0.8) rotateX(180deg); 
            }
        }

        .submit-btn.fadeIn {
            animation: buttonFadeIn 1s ease-in-out forwards;
        }

        @keyframes buttonFadeIn {
            0% { 
                opacity: 0; 
                transform: translateY(50px) scale(0.8) rotateX(-180deg); 
            }
            50% { 
                opacity: 0.5; 
                transform: translateY(20px) scale(1.1) rotateX(-90deg); 
            }
            100% { 
                opacity: 1; 
                transform: translateY(-8px) scale(1.05) rotateX(0deg); 
            }
        }

        /* Responsive */
        @media (max-width: 600px) {
            .form-container {
                padding: 30px 25px;
                margin: 10px;
                border-radius: 25px;
            }
            
            .form-title {
                font-size: 2.5rem;
            }
            
            .form-group input,
            .form-group textarea {
                padding: 15px 20px;
                font-size: 1rem;
            }
            
            .submit-btn {
                padding: 20px 30px;
                font-size: 1.1rem;
            }
        }

        /* Efectos adicionales */
        .magic-sparkle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: #fff;
            border-radius: 50%;
            animation: sparkle 2s linear infinite;
        }

        @keyframes sparkle {
            0% { opacity: 0; transform: scale(0); }
            50% { opacity: 1; transform: scale(1); }
            100% { opacity: 0; transform: scale(0); }
        }
    </style>
</head>
<body>
    <!-- Partículas flotantes -->
    <div class="particles" id="particles"></div>

    <div class="form-container">
        <h1 class="form-title">Contáctanos</h1>
        <p class="form-subtitle">✨ Una experiencia mágica te espera ✨</p>
        
        <form action="#" method="POST" id="contactForm">
            <div class="form-group">
                <label for="nombre">🌟 Nombre Completo</label>
                <input 
                    type="text" 
                    id="nombre" 
                    name="nombre" 
                    placeholder="Tu nombre brillará aquí..."
                    required
                    minlength="2"
                    maxlength="50"
                >
            </div>

            <div class="form-group">
                <label for="email">💌 Correo Electrónico</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    placeholder="tu@email.magico"
                    required
                >
            </div>

            <div class="form-group">
                <label for="mensaje">💬 Tu Mensaje Especial</label>
                <textarea 
                    id="mensaje" 
                    name="mensaje" 
                    placeholder="Comparte tu historia con nosotros..."
                    required
                    minlength="10"
                    maxlength="500"
                ></textarea>
            </div>

            <button type="submit" class="submit-btn" id="submitBtn">
                🚀 Enviar al Universo
            </button>
        </form>
    </div>

    <script>
        // Crear partículas flotantes
        function createParticles() {
            const particles = document.getElementById('particles');
            
            for (let i = 0; i < 50; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + 'vw';
                particle.style.animationDelay = Math.random() * 6 + 's';
                particle.style.animationDuration = (Math.random() * 3 + 4) + 's';
                particles.appendChild(particle);
            }
        }

        // Crear destellos mágicos
        function createSparkles(element) {
            for (let i = 0; i < 5; i++) {
                const sparkle = document.createElement('div');
                sparkle.className = 'magic-sparkle';
                sparkle.style.left = Math.random() * 100 + '%';
                sparkle.style.top = Math.random() * 100 + '%';
                sparkle.style.animationDelay = Math.random() * 2 + 's';
                element.appendChild(sparkle);

                setTimeout(() => sparkle.remove(), 2000);
            }
        }

        // Manejar envío del formulario
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const nombre = document.getElementById('nombre').value;
            const email = document.getElementById('email').value;
            const mensaje = document.getElementById('mensaje').value;
            
            if (nombre && email && mensaje) {
                const btn = document.getElementById('submitBtn');
                const originalText = btn.innerHTML;
                
                // Fase 1: Botón salta y cambia
                btn.classList.add('success');
                btn.innerHTML = '✨ ¡Enviando Magia!';
                
                setTimeout(() => {
                    // Fase 2: Botón se desvanece
                    btn.classList.remove('success');
                    btn.classList.add('fadeOut');
                    
                    setTimeout(() => {
                        // Fase 3: Cambiar texto mientras está invisible
                        btn.innerHTML = '🎉 ¡Mensaje Enviado!';
                        btn.classList.remove('fadeOut');
                        btn.classList.add('fadeIn');
                        btn.style.background = 'linear-gradient(135deg, #00b894, #00cec9, #74b9ff, #fd79a8)';
                        
                        // Crear efectos especiales
                        createSparkles(document.querySelector('.form-container'));
                        
                        setTimeout(() => {
                            // Fase 4: Restaurar estado original
                            btn.classList.remove('fadeIn');
                            btn.innerHTML = originalText;
                            btn.style.background = 'linear-gradient(135deg, #ff6b6b, #ee5a24, #ff9ff3, #54a0ff)';
                            document.getElementById('contactForm').reset();
                        }, 3000);
                        
                    }, 500);
                }, 1000);
            }
        });

        // Efectos en inputs
        const inputs = document.querySelectorAll('input, textarea');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                createSparkles(this.parentElement);
            });

            input.addEventListener('input', function() {
                if (this.value) {
                    this.style.borderColor = 'rgba(255, 255, 255, 0.8)';
                    this.style.boxShadow = '0 0 20px rgba(255, 255, 255, 0.2)';
                } else {
                    this.style.borderColor = 'rgba(255, 255, 255, 0.2)';
                    this.style.boxShadow = 'none';
                }
            });
        });

        // Inicializar partículas
        createParticles();

        // Regenerar partículas cada 10 segundos
        setInterval(() => {
            document.getElementById('particles').innerHTML = '';
            createParticles();
        }, 10000);
    </script>
</body>
</html>