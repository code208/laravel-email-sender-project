<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Sent Successfully</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0c0c0c 0%, #1a1a2e 50%, #16213e 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        /* Animated background particles */
        .bg-particles {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
        }

        .particle {
            position: absolute;
            width: 2px;
            height: 2px;
            background: #00ff88;
            border-radius: 50%;
            animation: float 6s infinite ease-in-out;
            opacity: 0.7;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        /* Glowing grid background */
        .grid-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(0, 255, 136, 0.1) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 255, 136, 0.1) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: grid-move 20s linear infinite;
            z-index: 1;
        }

        @keyframes grid-move {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }

        /* Success container */
        .success-container {
            background: rgba(0, 0, 0, 0.8);
            border: 2px solid #00ff88;
            border-radius: 20px;
            padding: 60px 40px;
            text-align: center;
            position: relative;
            z-index: 10;
            max-width: 600px;
            width: 90%;
            backdrop-filter: blur(10px);
            box-shadow: 
                0 0 50px rgba(0, 255, 136, 0.3),
                inset 0 0 50px rgba(0, 255, 136, 0.1);
            animation: container-glow 2s ease-in-out infinite alternate;
        }

        @keyframes container-glow {
            0% { box-shadow: 0 0 50px rgba(0, 255, 136, 0.3), inset 0 0 50px rgba(0, 255, 136, 0.1); }
            100% { box-shadow: 0 0 80px rgba(0, 255, 136, 0.5), inset 0 0 50px rgba(0, 255, 136, 0.2); }
        }

        /* Success icon */
        .success-icon {
            width: 120px;
            height: 120px;
            border: 4px solid #00ff88;
            border-radius: 50%;
            margin: 0 auto 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            animation: pulse 1.5s ease-in-out infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }

        .success-icon::before {
            content: '';
            position: absolute;
            width: 140px;
            height: 140px;
            border: 2px solid rgba(0, 255, 136, 0.3);
            border-radius: 50%;
            animation: ripple 2s ease-out infinite;
        }

        @keyframes ripple {
            0% { transform: scale(0.8); opacity: 1; }
            100% { transform: scale(1.2); opacity: 0; }
        }

        .checkmark {
            width: 50px;
            height: 50px;
            color: #00ff88;
            font-size: 50px;
            font-weight: bold;
            animation: check-bounce 0.6s ease-in-out 0.3s both;
        }

        @keyframes check-bounce {
            0% { transform: scale(0); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }

        /* Typography */
        h1 {
            color: #00ff88;
            font-size: 3em;
            font-weight: 700;
            margin-bottom: 20px;
            text-shadow: 0 0 20px rgba(0, 255, 136, 0.5);
            animation: text-glow 3s ease-in-out infinite alternate;
        }

        @keyframes text-glow {
            0% { text-shadow: 0 0 20px rgba(0, 255, 136, 0.5); }
            100% { text-shadow: 0 0 30px rgba(0, 255, 136, 0.8); }
        }

        .subtitle {
            color: #ffffff;
            font-size: 1.3em;
            margin-bottom: 30px;
            opacity: 0.9;
            animation: fade-in-up 1s ease-out 0.5s both;
        }

        .message {
            color: #cccccc;
            font-size: 1.1em;
            line-height: 1.6;
            margin-bottom: 40px;
            animation: fade-in-up 1s ease-out 0.7s both;
        }

        @keyframes fade-in-up {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        /* Buttons */
        .btn-container {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
            animation: fade-in-up 1s ease-out 0.9s both;
        }

        .btn {
            padding: 15px 30px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            position: relative;
            overflow: hidden;
        }

        .btn-primary {
            background: linear-gradient(45deg, #00ff88, #00cc6a);
            color: #000;
            box-shadow: 0 0 20px rgba(0, 255, 136, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 255, 136, 0.5);
        }

        .btn-secondary {
            background: transparent;
            color: #00ff88;
            border: 2px solid #00ff88;
        }

        .btn-secondary:hover {
            background: rgba(0, 255, 136, 0.1);
            transform: translateY(-3px);
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        /* Stats section */
        .stats {
            display: flex;
            justify-content: space-around;
            margin: 40px 0;
            padding: 20px;
            background: rgba(0, 255, 136, 0.1);
            border-radius: 15px;
            animation: fade-in-up 1s ease-out 1.1s both;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            color: #00ff88;
            font-size: 2em;
            font-weight: bold;
            display: block;
            animation: count-up 2s ease-out 1.5s both;
        }

        .stat-label {
            color: #ffffff;
            font-size: 0.9em;
            opacity: 0.8;
        }

        @keyframes count-up {
            0% { opacity: 0; transform: scale(0.5); }
            100% { opacity: 1; transform: scale(1); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .success-container {
                padding: 40px 20px;
            }
            
            h1 {
                font-size: 2.5em;
            }
            
            .btn-container {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 300px;
            }
            
            .stats {
                flex-direction: column;
                gap: 20px;
            }
        }

        /* Loading animation for redirect */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 3px solid rgba(0, 255, 136, 0.3);
            border-top: 3px solid #00ff88;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="bg-particles"></div>
    <div class="grid-bg"></div>
    
    <div class="success-container">
        <div class="success-icon">
            <div class="checkmark">✓</div>
        </div>
        
        <h1>SUCCESS!</h1>
        <p class="subtitle">Your email has been sent successfully</p>
        <p class="message">
            Mission accomplished! Your Email has been delivered to its destination with lightning speed. 
            The recipient will receive your email shortly.
        </p>
        
        <div class="stats">
            <div class="stat-item">
                <span class="stat-number">1</span>
                <span class="stat-label">Email Sent</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">100%</span>
                <span class="stat-label">Success Rate</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">⚡</span>
                <span class="stat-label">Lightning Fast</span>
            </div>
        </div>
        
        <div class="btn-container">
            <a href="{{ url()->previous() }}" class="btn btn-primary">
                <span>Send Another Email</span>
                <span>📧</span>
            </a>
            <a href="{{ url('/') }}" class="btn btn-secondary">
                <span>Back to Home</span>
                <span>🏠</span>
            </a>
        </div>
    </div>
    
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-spinner"></div>
    </div>

    <script>
        // Create animated particles
        function createParticles() {
            const particlesContainer = document.querySelector('.bg-particles');
            const particleCount = 50;
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.top = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 6 + 's';
                particle.style.animationDuration = (Math.random() * 3 + 3) + 's';
                particlesContainer.appendChild(particle);
            }
        }

        // Add loading overlay when clicking buttons
        function showLoading() {
            document.getElementById('loadingOverlay').style.display = 'flex';
        }

        // Add click sound effect (optional)
        function playClickSound() {
            // You can add audio element here if needed
            console.log('Click sound played');
        }

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            createParticles();
            
            // Add click handlers to buttons
            const buttons = document.querySelectorAll('.btn');
            buttons.forEach(button => {
                button.addEventListener('click', function() {
                    playClickSound();
                    showLoading();
                });
            });
            
            // Auto-redirect after 10 seconds (optional)
            setTimeout(() => {
                // Uncomment the next line if you want auto-redirect
                // window.location.href = "{{ url()->previous() }}";
            }, 10000);
        });

        // Add keyboard navigation
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                const primaryBtn = document.querySelector('.btn-primary');
                if (primaryBtn) {
                    primaryBtn.click();
                }
            } else if (e.key === 'Escape') {
                const secondaryBtn = document.querySelector('.btn-secondary');
                if (secondaryBtn) {
                    secondaryBtn.click();
                }
            }
        });
    </script>
</body>
</html>