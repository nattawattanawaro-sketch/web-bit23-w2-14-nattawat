<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600;700&family=IBM+Plex+Mono:wght@400;600&display=swap');

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --bg: #0f1117;
            --surface: #1a1d27;
            --border: #2a2d3e;
            --accent: #6c63ff;
            --accent-glow: rgba(108, 99, 255, 0.25);
            --text-primary: #e8e9f0;
            --text-secondary: #8b8fa8;
            --input-bg: #12141e;
            --success: #4ade80;
        }

        body {
            background-color: var(--bg);
            color: var(--text-primary);
            font-family: 'Sarabun', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background-image:
                radial-gradient(ellipse 60% 40% at 70% 20%, rgba(108, 99, 255, 0.08) 0%, transparent 60%),
                radial-gradient(ellipse 40% 30% at 20% 80%, rgba(99, 179, 255, 0.05) 0%, transparent 50%);
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 48px 44px;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(108, 99, 255, 0.08);
        }

        .badge {
            display: inline-block;
            background: rgba(108, 99, 255, 0.12);
            color: var(--accent);
            font-family: 'IBM Plex Mono', monospace;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.08em;
            padding: 5px 12px;
            border-radius: 99px;
            border: 1px solid rgba(108, 99, 255, 0.25);
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        h1 {
            font-size: 22px;
            font-weight: 700;
            line-height: 1.4;
            color: var(--text-primary);
            margin-bottom: 6px;
        }

        .subtitle {
            font-size: 14px;
            color: var(--text-secondary);
            margin-bottom: 36px;
            font-weight: 300;
        }

        .shape-preview {
            background: var(--input-bg);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .shape-preview svg {
            width: 140px;
            height: 80px;
            opacity: 0.85;
        }

        .field-group {
            display: flex;
            flex-direction: column;
            gap: 18px;
            margin-bottom: 28px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        label {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-secondary);
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        input[type="number"] {
            background: var(--input-bg);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text-primary);
            font-family: 'IBM Plex Mono', monospace;
            font-size: 16px;
            padding: 13px 16px;
            width: 100%;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
            -moz-appearance: textfield;
        }

        input[type="number"]::-webkit-outer-spin-button,
        input[type="number"]::-webkit-inner-spin-button {
            -webkit-appearance: none;
        }

        input[type="number"]:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-glow);
        }

        input[type="number"]::placeholder {
            color: #3a3d52;
        }

        .divider {
            height: 1px;
            background: var(--border);
            margin-bottom: 28px;
        }

        input[type="submit"] {
            width: 100%;
            background: var(--accent);
            color: #fff;
            font-family: 'Sarabun', sans-serif;
            font-size: 16px;
            font-weight: 700;
            border: none;
            border-radius: 10px;
            padding: 15px;
            cursor: pointer;
            letter-spacing: 0.02em;
            transition: background 0.2s, transform 0.1s, box-shadow 0.2s;
            box-shadow: 0 4px 20px rgba(108, 99, 255, 0.3);
        }

        input[type="submit"]:hover {
            background: #7c75ff;
            box-shadow: 0 6px 28px rgba(108, 99, 255, 0.45);
        }

        input[type="submit"]:active {
            transform: scale(0.98);
        }

        .formula-note {
            margin-top: 18px;
            text-align: center;
            font-family: 'IBM Plex Mono', monospace;
            font-size: 12px;
            color: var(--text-secondary);
            opacity: 0.7;
        }
    </style>
</head>
<body>

    <div class="card">
        <div class="badge">งานที่ 2 · เลขที่ 14 · BIT.2/3</div>
        <h1>ณัฐวัฒน์</h1>
        <p class="subtitle">คำนวณพื้นที่สี่เหลี่ยมขนมเปียกปูน</p>

        <div class="shape-preview">
            <svg viewBox="0 0 160 100" xmlns="http://www.w3.org/2000/svg">
                <polygon points="80,8 152,50 80,92 8,50" fill="none" stroke="#6c63ff" stroke-width="2.5" stroke-linejoin="round"/>
                <line x1="8" y1="50" x2="152" y2="50" stroke="#6c63ff" stroke-width="1.2" stroke-dasharray="4,3" opacity="0.5"/>
                <line x1="80" y1="8" x2="80" y2="92" stroke="#4ade80" stroke-width="1.2" stroke-dasharray="4,3" opacity="0.5"/>
                <circle cx="80" cy="50" r="3" fill="#6c63ff"/>
                <text x="80" y="56" text-anchor="middle" font-size="8" fill="#6c63ff" font-family="monospace" opacity="0.7">d₁ × d₂</text>
            </svg>
        </div>

        <form action="result.php" method="post">

            <div class="field-group">
                <div class="field">
                    <label for="diagonal1">เส้นทแยง 1</label>
                    <input type="number" name="diagonal1" placeholder="0">
                </div>

                <div class="field">
                    <label for="diagonal2">เส้นทแยง 2</label>
                    <input type="number" name="diagonal2" placeholder="0">
                </div>
            </div>

            <div class="divider"></div>

            <input type="submit" value="คำนวณ">

        </form>

        <p class="formula-note">สูตร: (d₁ × d₂) ÷ 2</p>
    </div>

</body>
</html>