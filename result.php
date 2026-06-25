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
            --success-glow: rgba(74, 222, 128, 0.15);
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
                radial-gradient(ellipse 40% 30% at 20% 80%, rgba(74, 222, 128, 0.05) 0%, transparent 50%);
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
            background: rgba(74, 222, 128, 0.10);
            color: var(--success);
            font-family: 'IBM Plex Mono', monospace;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.08em;
            padding: 5px 12px;
            border-radius: 99px;
            border: 1px solid rgba(74, 222, 128, 0.25);
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        h2 {
            font-size: 20px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 6px;
        }

        .subtitle {
            font-size: 14px;
            color: var(--text-secondary);
            margin-bottom: 32px;
            font-weight: 300;
        }

        .result-table {
            background: var(--input-bg);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .result-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 18px;
            border-bottom: 1px solid var(--border);
            font-size: 15px;
        }

        .result-row:last-child {
            border-bottom: none;
        }

        .result-label {
            color: var(--text-secondary);
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .result-value {
            font-family: 'IBM Plex Mono', monospace;
            font-size: 15px;
            color: var(--text-primary);
            font-weight: 600;
        }

        .result-total {
            background: linear-gradient(135deg, rgba(74, 222, 128, 0.08), rgba(108, 99, 255, 0.08));
            border: 1px solid rgba(74, 222, 128, 0.25);
            border-radius: 12px;
            padding: 20px 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
            box-shadow: 0 0 24px var(--success-glow);
        }

        .result-total .result-label {
            color: var(--success);
            font-size: 14px;
        }

        .result-total .result-value {
            font-size: 24px;
            color: var(--success);
            letter-spacing: -0.01em;
        }

        .unit {
            font-size: 12px;
            color: var(--text-secondary);
            font-family: 'IBM Plex Mono', monospace;
            margin-left: 4px;
            font-weight: 400;
        }

        /* PHP output is echoed directly — wrap it visually via the container */
        .output-block {
            display: none; /* hidden; data shown via structured rows above */
        }

        .divider {
            height: 1px;
            background: var(--border);
            margin-bottom: 28px;
        }

        a {
            display: block;
            text-align: center;
            background: transparent;
            color: var(--accent);
            font-family: 'Sarabun', sans-serif;
            font-size: 15px;
            font-weight: 600;
            border: 1px solid rgba(108, 99, 255, 0.35);
            border-radius: 10px;
            padding: 13px;
            text-decoration: none;
            transition: background 0.2s, border-color 0.2s, box-shadow 0.2s;
        }

        a:hover {
            background: rgba(108, 99, 255, 0.10);
            border-color: var(--accent);
            box-shadow: 0 0 16px var(--accent-glow);
        }
    </style>
</head>
<body>

    <div class="card">
        <div class="badge">✓ ผลลัพธ์</div>
        <h2>คำนวณเสร็จแล้ว</h2>
        <p class="subtitle">พื้นที่สี่เหลี่ยมขนมเปียกปูน</p>

        <?php

            $diagonal1 = $_POST["diagonal1"];
            $diagonal2 = $_POST["diagonal2"];
 

            echo "
            <div class='result-table'>
                <div class='result-row'>
                    <span class='result-label'>เส้นทแยง 1</span>
                    <span class='result-value'>" . $diagonal1 . "<span class='unit'>หน่วย</span></span>
                </div>
                <div class='result-row'>
                    <span class='result-label'>เส้นทแยง 2</span>
                    <span class='result-value'>" . $diagonal2 . "<span class='unit'>หน่วย</span></span>
                </div>
            </div>";
 
            $total = $diagonal1 * $diagonal2 * 0.5;
            echo "
            <div class='result-total'>
                <span class='result-label'>พื้นที่สี่เหลี่ยมขนมเปียกปูน</span>
                <span class='result-value'>" . $total . "<span class='unit'>หน่วย²</span></span>
            </div>";
        ?>
        
        <div class="divider"></div>
        <a href="index.php">← กลับมาหน้าแรก</a>
    </div>

</body>
</html>