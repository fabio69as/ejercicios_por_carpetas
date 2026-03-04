<?php
include "reloj2.php";

$horaEspejo = "";
$horaReal = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $horaEspejo = $_POST["hora"];
    $horaReal = horaReal($horaEspejo);
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reloj Espejo | Conversor de Tiempo</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 480px;
            margin: 0 auto;
        }

        h2 {
            color: white;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 30px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
            letter-spacing: -0.5px;
            text-align: center;
        }

        .form-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 35px 30px;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease;
        }

        .form-card:hover {
            transform: translateY(-5px);
        }

        .time-input-group {
            position: relative;
            margin-bottom: 25px;
        }

        .time-input-group label {
            display: block;
            color: #4a5568;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        input[type="time"] {
            width: 100%;
            padding: 15px;
            font-size: 1.2rem;
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            background: white;
            color: #2d3748;
            font-weight: 500;
            transition: all 0.3s ease;
            outline: none;
        }

        input[type="time"]:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
        }

        button {
            width: 100%;
            padding: 16px 20px;
            font-size: 1.1rem;
            font-weight: 600;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }

        button:active {
            transform: translateY(0);
        }

        .result-card {
            margin-top: 30px;
            background: white;
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            animation: slideUp 0.5s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .time-display {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px;
            background: #f7fafc;
            border-radius: 16px;
            margin-bottom: 15px;
        }

        .time-display:last-child {
            margin-bottom: 0;
        }

        .time-label {
            color: #718096;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .time-value {
            color: #2d3748;
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .time-value span {
            font-size: 0.9rem;
            color: #a0aec0;
            font-weight: 400;
            margin-left: 5px;
        }

        .divider {
            height: 2px;
            background: linear-gradient(90deg, transparent, #667eea, #764ba2, transparent);
            margin: 20px 0;
        }

        .icon {
            display: inline-block;
            margin-right: 10px;
            font-size: 1.2rem;
        }

        @media (max-width: 480px) {
            h2 {
                font-size: 2rem;
            }

            .form-card {
                padding: 25px 20px;
            }

            .time-value {
                font-size: 1.2rem;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>✨ Reloj Espejo ✨</h2>

        <div class="form-card">
            <form method="post">
                <div class="time-input-group">
                    <label for="hora">⏰ Hora en el espejo</label>
                    <input type="time" id="hora" name="hora" required>
                </div>
                <button type="submit">Calcular hora real</button>
            </form>
        </div>

        <?php if ($horaReal !== "") { ?>
            <div class="result-card">
                <div class="time-display">
                    <span class="time-label">🪞 Hora vista en el espejo</span>
                    <span class="time-value"><?php echo $horaEspejo; ?> <span>hrs</span></span>
                </div>

                <div class="divider"></div>

                <div class="time-display">
                    <span class="time-label">⏱️ Hora real</span>
                    <span class="time-value"><?php echo $horaReal; ?> <span>hrs</span></span>
                </div>
            </div>
        <?php } ?>
    </div>
</body>

</html>