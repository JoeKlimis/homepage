<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Karen & Joe • Coming Soon</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.5.1/dist/confetti.browser.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #ff6f61;
            --secondary: #fad0c4;
            --accent: #6f61ff;
            --dark: #1a1a2e;
            --light: #f5f5f7;
            --glass-bg: rgba(255, 255, 255, 0.15);
            --glass-border: rgba(255, 255, 255, 0.2);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #ff9a9e 0%, #fad0c4 50%, #c4fadb 100%);
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: var(--dark);
            overflow-x: hidden;
            position: relative;
        }

        /* Animated background elements */
        .bg-decoration {
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            pointer-events: none;
            z-index: 0;
        }

        .blob {
            position: absolute;
            border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
            opacity: 0.1;
            animation: float 20s infinite ease-in-out;
        }

        .blob-1 {
            width: 300px;
            height: 300px;
            background: var(--dark);
            top: -50px;
            right: -50px;
            animation-delay: 0s;
        }

        .blob-2 {
            width: 200px;
            height: 200px;
            background: var(--accent);
            bottom: 100px;
            left: -100px;
            animation-delay: 2s;
            animation-direction: reverse;
        }

        .blob-3 {
            width: 250px;
            height: 250px;
            background: var(--primary);
            top: 50%;
            right: 10%;
            animation-delay: 4s;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(30px, -30px) rotate(180deg); }
        }

        .container {
            position: relative;
            z-index: 10;
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            padding: 60px 50px;
            border-radius: 30px;
            max-width: 600px;
            width: 90%;
            animation: slideUp 0.8s ease-out;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .emoji-main {
            font-size: 5em;
            margin-bottom: 20px;
            display: inline-block;
            animation: bounce 2s infinite ease-in-out;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .emoji-main:hover {
            transform: scale(1.1);
        }

        .emoji-main.interact {
            animation: spin 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        @keyframes spin {
            0% { transform: rotate(0deg) scale(1); }
            50% { transform: rotate(180deg) scale(1.2); }
            100% { transform: rotate(360deg) scale(1); }
        }

        h1 {
            font-family: 'Space Mono', monospace;
            font-size: 3.5em;
            font-weight: 700;
            margin-bottom: 10px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -1px;
        }

        .subtitle {
            font-size: 1.1em;
            color: rgba(26, 26, 46, 0.7);
            margin-bottom: 30px;
            font-weight: 300;
            line-height: 1.6;
        }

        .status-card {
            background: rgba(255, 255, 255, 0.3);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 30px;
            text-align: center;
        }

        .status-label {
            font-size: 0.9em;
            color: rgba(26, 26, 46, 0.6);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 8px;
            font-weight: 600;
        }

        #visitor-count {
            font-size: 2.5em;
            font-weight: 700;
            color: var(--primary);
            font-family: 'Space Mono', monospace;
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
            justify-content: center;
        }

        button {
            background: linear-gradient(135deg, var(--primary), #ff8a7a);
            border: none;
            color: white;
            padding: 14px 30px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 1em;
            font-weight: 600;
            font-family: 'Outfit', sans-serif;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(255, 111, 97, 0.3);
        }

        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(255, 111, 97, 0.4);
        }

        button:active {
            transform: translateY(-1px);
        }

        button.secondary {
            background: linear-gradient(135deg, var(--accent), #8a7aff);
            box-shadow: 0 10px 30px rgba(111, 97, 255, 0.3);
        }

        button.secondary:hover {
            box-shadow: 0 15px 40px rgba(111, 97, 255, 0.4);
        }

        #message {
            min-height: 60px;
            background: rgba(255, 111, 97, 0.1);
            border-left: 4px solid var(--primary);
            padding: 15px 20px;
            border-radius: 10px;
            font-size: 1.1em;
            line-height: 1.5;
            margin-bottom: 20px;
            animation: slideIn 0.4s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .footer {
            text-align: center;
            font-size: 0.9em;
            color: rgba(26, 26, 46, 0.6);
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid var(--glass-border);
        }

        .footer-emoji {
            display: inline-block;
            margin: 0 4px;
            animation: wiggle 0.6s infinite;
        }

        .footer-emoji:nth-child(2) { animation-delay: 0.1s; }
        .footer-emoji:nth-child(3) { animation-delay: 0.2s; }

        @keyframes wiggle {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(-5deg); }
            75% { transform: rotate(5deg); }
        }

        .easter-egg-hint {
            position: fixed;
            bottom: 20px;
            right: 20px;
            font-size: 0.8em;
            color: rgba(26, 26, 46, 0.4);
            opacity: 0;
            animation: fadeInOut 3s ease-in-out 4s forwards;
            pointer-events: none;
        }

        @keyframes fadeInOut {
            0%, 100% { opacity: 0; }
            50% { opacity: 1; }
        }

        .achievement {
            position: fixed;
            top: 20px;
            right: 20px;
            background: white;
            padding: 15px 25px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            animation: slideInRight 0.5s ease-out;
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(400px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Easter egg styles */
        .code-rain {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 999;
        }

        .code-char {
            position: absolute;
            font-family: 'Space Mono', monospace;
            font-size: 1.5em;
            color: var(--accent);
            opacity: 0.6;
            animation: codeRain 3s linear infinite;
        }

        @keyframes codeRain {
            to {
                transform: translateY(100vh);
            }
        }

        @media (max-width: 600px) {
            .container {
                padding: 40px 25px;
            }

            h1 {
                font-size: 2.2em;
            }

            .button-group {
                flex-direction: column;
            }

            button {
                width: 100%;
            }

            .emoji-main {
                font-size: 3em;
            }
        }

        /* Hidden button for konami code */
        .hidden-button {
            position: fixed;
            width: 1px;
            height: 1px;
            opacity: 0;
            pointer-events: none;
        }
    </style>
</head>

<body>
    <div class="bg-decoration">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>

    <div class="container">
        <div class="header">
            <div class="emoji-main" id="mainEmoji">💑</div>
            <h1>Karen & Joe</h1>
            <p class="subtitle">Something amazing is brewing... ☕</p>
        </div>

        <div class="status-card">
            <div class="status-label">Visitors So Far</div>
            <div id="visitor-count">Loading...</div>
        </div>

        <div class="button-group">
            <button onclick="showRandomMessage()">Tell Me Something</button>
            <button class="secondary" onclick="startParty()">🎉 Party</button>
        </div>

        <div id="message"></div>

        <div class="footer">
            <span class="footer-emoji">👀</span>
            <span class="footer-emoji">📅</span>
            <span class="footer-emoji">🚀</span>
            <p>Check back soon for the magic</p>
        </div>
    </div>

    <div class="easter-egg-hint">🔍 Try double-clicking the emoji...</div>

    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.5.1/dist/confetti.browser.min.js"></script>
    <script>
        // ==================== MAIN FUNCTIONALITY ====================
        
        // Fetch visitor count
        async function fetchVisitorCount() {
            try {
                const response = await fetch('get_count.php');
                const data = await response.json();
                document.getElementById('visitor-count').innerText = data.count || '∞ and counting...';
            } catch (e) {
                document.getElementById('visitor-count').innerText = '♾️ and counting...';
            }
        }

        // Messages array
        const messages = [
            "Still working on it... promise 😄",
            "Joe said he'd finish this ages ago 👀",
            "Karen approved this message ✔️",
            "Coming soon(ish)...",
            "Powered by tea and good intentions ☕",
            "This page is 100% organic, locally sourced content 🌱",
            "We had a plan… then we had a biscuit 🍪",
            "Under construction since… well, recently 😅",
            "Good things take time... we're taking our time ⏳",
            "Website loading… please insert more tea ☕",
            "Karen is supervising. Joe is pretending to work 👷‍♂️",
            "Almost ready… just one more tweak (or 50) 🔧",
            "If you're reading this, you're early 🎉",
            "Content coming soon. Maybe. Probably.",
            "This seemed like a good idea at the time 🤔",
            "We blame the WiFi 📶",
            "Still better than a blank page… just about 😆",
            "Future home of something amazing ✨",
            "Debugging life choices and this website 🐞",
            "Karen says it's fine. Joe isn't so sure 😬",
            "Loading inspiration... please wait 💭",
            "Version 0.1 (very alpha) 🚀",
            "We're on it… honest! 👍",
            "This button does more than the rest of the site 😄",
            "Plot twist: There's more to this page 😉",
            "Surprise! You found this message 🎊"
        ];

        function showRandomMessage() {
            const random = messages[Math.floor(Math.random() * messages.length)];
            const messageDiv = document.getElementById('message');
            messageDiv.innerText = random;
            messageDiv.style.display = random ? 'block' : 'none';
        }

        function startParty() {
            confetti({
                particleCount: 100,
                spread: 70,
                origin: { y: 0.6 }
            });
            showRandomMessage();
        }

        // ==================== EASTER EGGS ====================

        // Double-click emoji for confetti
        let clickCount = 0;
        let clickTimer;
        const emoji = document.getElementById('mainEmoji');

        emoji.addEventListener('click', () => {
            clickCount++;
            emoji.classList.add('interact');
            setTimeout(() => emoji.classList.remove('interact'), 600);

            if (clickCount === 1) {
                clickTimer = setTimeout(() => { clickCount = 0; }, 300);
            } else if (clickCount === 2) {
                clearTimeout(clickTimer);
                startConfettiExplosion();
                clickCount = 0;
            }
        });

        function startConfettiExplosion() {
            for (let i = 0; i < 3; i++) {
                setTimeout(() => {
                    confetti({
                        particleCount: 150,
                        spread: 100,
                        origin: { x: Math.random(), y: 0.5 }
                    });
                }, i * 100);
            }
            showAchievement('🎉 CONFETTI MASTER!');
        }

        // Konami code easter egg (↑ ↑ ↓ ↓ ← → ← → B A)
        const konamiCode = ['ArrowUp', 'ArrowUp', 'ArrowDown', 'ArrowDown', 'ArrowLeft', 'ArrowRight', 'ArrowLeft', 'ArrowRight', 'b', 'a'];
        let konamiIndex = 0;

        document.addEventListener('keydown', (e) => {
            const key = e.key === ' ' ? ' ' : e.code || e.key.toLowerCase();
            
            if (key === konamiCode[konamiIndex]) {
                konamiIndex++;
                if (konamiIndex === konamiCode.length) {
                    triggerKonamiCode();
                    konamiIndex = 0;
                }
            } else {
                konamiIndex = 0;
            }
        });

        function triggerKonamiCode() {
            startCodeRain();
            showAchievement('🤓 KONAMI CODE ACTIVATED!');
        }

        function startCodeRain() {
            const container = document.body;
            const chars = '01アイウエオカキクケコサシスセソタチツテトナニヌネノハヒフヘホマミムメモヤユヨラリルレロワヲン';
            
            for (let i = 0; i < 30; i++) {
                setTimeout(() => {
                    const char = chars[Math.floor(Math.random() * chars.length)];
                    const codeChar = document.createElement('div');
                    codeChar.className = 'code-char';
                    codeChar.textContent = char;
                    codeChar.style.left = Math.random() * 100 + '%';
                    codeChar.style.animationDuration = (Math.random() * 2 + 2) + 's';
                    container.appendChild(codeChar);
                    
                    setTimeout(() => codeChar.remove(), 4000);
                }, i * 100);
            }
        }

        // Secret: Type "PARTY" to trigger celebration
        let secretInput = '';
        document.addEventListener('keypress', (e) => {
            secretInput += e.key.toUpperCase();
            if (secretInput.includes('PARTY')) {
                startParty();
                showAchievement('🎊 PARTY ACTIVATED!');
                secretInput = '';
            }
            if (secretInput.length > 10) {
                secretInput = secretInput.slice(-5);
            }
        });

        // Secret: Click in specific pattern (3-2-1 triangle)
        let clicks = [];
        document.addEventListener('click', (e) => {
            // Reset if click is on button
            if (e.target.tagName === 'BUTTON') return;
            
            clicks.push({x: e.clientX, y: e.clientY, time: Date.now()});
            
            // Keep only last 3 clicks within 2 seconds
            clicks = clicks.filter(c => Date.now() - c.time < 2000).slice(-3);
            
            if (clicks.length === 3) {
                // Check for triangle-like pattern (loose check)
                const dx1 = Math.abs(clicks[1].x - clicks[0].x);
                const dy1 = Math.abs(clicks[1].y - clicks[0].y);
                const dx2 = Math.abs(clicks[2].x - clicks[1].x);
                const dy2 = Math.abs(clicks[2].y - clicks[1].y);
                
                if (dx1 > 50 && dy1 > 50 && dx2 > 50 && dy2 > 50) {
                    triggerSecretTriangle();
                    clicks = [];
                }
            }
        });

        function triggerSecretTriangle() {
            showAchievement('✨ TRIANGLE POWER UNLOCKED!');
            confetti({
                particleCount: 200,
                spread: 360,
                origin: { y: 0.5 }
            });
        }

        // Achievement notification
        function showAchievement(text) {
            const achievement = document.createElement('div');
            achievement.className = 'achievement';
            achievement.textContent = text;
            document.body.appendChild(achievement);
            
            setTimeout(() => {
                achievement.style.animation = 'slideInRight 0.5s ease-out reverse';
                setTimeout(() => achievement.remove(), 500);
            }, 3000);
        }

        // Initialize
        fetchVisitorCount();
        setInterval(fetchVisitorCount, 30000); // Refresh every 30 seconds
    </script>
</body>
</html>
