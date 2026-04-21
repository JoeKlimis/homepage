<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Karen & Joe</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(135deg, #ff9a9e, #fad0c4);
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            text-align: center;
        }

        .container {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            max-width: 500px;
        }

        h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        p {
            font-size: 1.2em;
            margin-bottom: 20px;
        }

        .emoji {
            font-size: 2em;
            animation: bounce 1.5s infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .footer {
            margin-top: 20px;
            font-size: 0.9em;
            color: #777;
        }

        button {
            background: #ff6f61;
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 1em;
        }

        button:hover {
            background: #ff3b2e;
        }

        #visitor-count {
            font-size: 1.5em;
            font-weight: bold;
            color: #ff6f61;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="emoji">💑</div>

        <h1>Karen & Joe</h1>
       <p>Our website is currently under construction...</p>

        <p>We're probably making tea ☕, arguing over DIY 🔨, or planning something exciting ✈️</p>

        <div id="visitor-count">Loading visitor count...</div>

        <button onclick="showMessage()">Click for a secret message</button>

        <div id="message" style="margin-top:15px;"></div>

        <div class="footer">
            <p>Check back soon 👀</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.5.1/dist/confetti.browser.min.js"></script>
    <script>
        // Fetch real-time visitor count
        async function fetchVisitorCount() {
            const response = await fetch('get_count.php');
            const data = await response.json();
            document.getElementById('visitor-count').innerText = `Visitors: ${data.count}`;
        }

        // Show random funny messages
        function showMessage() {
            const messages = [
                "Still working on it... promise 😄",
                "Joe said he'd finish this ages ago 👀",
                "Karen approved this message ✔️",
                "Coming soon(ish)...",
                "Powered by tea and good intentions ☕",
                "This page is 100% organic, locally sourced content 🌱",
                "We had a plan… then we had a biscuit 🍪",
                "Under construction since… well, recently 😅",
                "Good things take time... we’re taking our time ⏳",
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
                "Insert brilliant content here ⬅️",
                "Loading inspiration... please wait 💭",
                "Version 0.1 (very alpha) 🚀",
                "We're on it… honest! 👍",
                "This button does more than the rest of the site 😄"
            ];

            const random = messages[Math.floor(Math.random() * messages.length)];
            document.getElementById("message").innerText = random;
        }

        // Easter Egg: Double-click the emoji for confetti
        document.querySelector('.emoji').addEventListener('dblclick', () => {
            confetti({
                particleCount: 100,
                spread: 70,
                origin: { y: 0.6 }
            });
        });

        // Load visitor count on page load
        fetchVisitorCount();
    </script>
</body>
</html>
