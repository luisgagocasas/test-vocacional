<?php
// -----------------------------
// PREGUNTAS DEL TEST VOCACIONAL
// -----------------------------
$preguntas = [
    "¿Te consideras una persona creativa para encontrar soluciones nuevas?",
    "¿Te sientes cómodo trabajando bajo presión?",
    "¿Prefieres planificar antes de actuar en una situación compleja?",
    "¿Te motiva aprender cosas nuevas constantemente?",
    "¿Eres bueno tomando decisiones rápidas en momentos difíciles?",
    "¿Disfrutas trabajar en equipo y compartir ideas?",
    "¿Te interesa analizar problemas desde diferentes perspectivas?",
    "¿Te adaptas fácilmente a cambios inesperados?",
    "¿Te gustaría liderar un grupo para alcanzar un objetivo común?",
    "¿Te apasiona resolver acertijos o problemas lógicos?",
    "¿Sientes curiosidad por el funcionamiento de las cosas?",
    "¿Te gustaría ayudar a los demás en su desarrollo personal?",
    "¿Prefieres actividades que involucren creatividad artística?",
    "¿Te resulta interesante investigar y descubrir información nueva?",
    "¿Eres persistente cuando algo no sale como esperabas?",
    "¿Te gusta expresar tus ideas mediante escritura, dibujo o música?",
    "¿Te sientes motivado al superar retos intelectuales?",
    "¿Te gustaría trabajar en áreas relacionadas con tecnología avanzada?",
    "¿Te identificas con actividades que impactan positivamente en la sociedad?",
    "¿Te atrae aprender sobre el comportamiento humano y sus emociones?"
];

// -----------------------------
// PROCESAR RESULTADOS
// -----------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $respuestas = $_POST['respuestas'] ?? [];
    $puntaje = array_sum(array_map('intval', $respuestas));

    // Evaluación basada en rangos de puntaje
    if ($puntaje <= 35) {
        $titulo = "Perfil Creativo y Humanista 🎨";
        $lista = [
            "Destacas en áreas artísticas, comunicación o psicología.",
            "Tienes sensibilidad hacia las personas y el entorno.",
            "Podrías brillar en carreras como artes, letras, pedagogía, diseño o trabajo social."
        ];
    } elseif ($puntaje <= 65) {
        $titulo = "Perfil Social y Estratégico 🌍";
        $lista = [
            "Tienes habilidades de liderazgo y pensamiento crítico.",
            "Te adaptas a diferentes contextos con facilidad.",
            "Carreras recomendadas: administración, marketing, derecho, relaciones internacionales."
        ];
    } else {
        $titulo = "Perfil Científico y Tecnológico 🚀";
        $lista = [
            "Posees gran capacidad analítica y lógica.",
            "Te interesan los retos intelectuales y las innovaciones.",
            "Podrías destacar en ingeniería, ciencias, informática, medicina o tecnología avanzada."
        ];
    }

    // Vista de resultados
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Resultado del Test Vocacional</title>
        <style>
            body { font-family: Arial, sans-serif; text-align: center; background: #f7f7f7; padding: 40px; }
            h1 { font-size: 32px; color: #333; }
            .resultado { background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); max-width: 700px; margin: auto; }
            h2 { color: #007BFF; font-size: 26px; }
            ul { text-align: left; font-size: 20px; }
            li { margin-bottom: 10px; }
            .btn { margin-top: 20px; padding: 10px 20px; background: #007BFF; color: white; border: none; border-radius: 5px; font-size: 18px; cursor: pointer; text-decoration: none; }
            .btn:hover { background: #0056b3; }
        </style>
    </head>
    <body>
        <h1>¡GRACIAS POR COMPLETAR EL TEST VOCACIONAL!</h1>
        <div class="resultado">
            <h2><?php echo $titulo; ?></h2>
            <ul>
                <?php foreach ($lista as $item) echo "<li>$item</li>"; ?>
            </ul>
            <a href="index.php" class="btn">🔄 Realizar de nuevo</a>
        </div>
    </body>
    </html>
    <?php
    return;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TEST VOCACIONAL</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fafafa; font-size: 20px; padding: 30px; }
        h1 { text-align: center; font-size: 34px; color: #007BFF; }
        form { max-width: 800px; margin: auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .pregunta { margin-bottom: 25px; }
        .opciones { display: flex; gap: 10px; flex-wrap: wrap; }
        .opcion {
            flex: 1; min-width: 100px; text-align: center; background: #eaeaea; padding: 10px;
            border-radius: 5px; cursor: pointer; transition: 0.3s; font-size: 18px;
        }
        .opcion:hover { background: #d4e3ff; }
        input[type=radio] { display: none; }
        input[type=radio]:checked + label { background: #007BFF; color: white; font-weight: bold; }
        .btn { display: block; width: 100%; background: #007BFF; color: white; font-size: 22px; padding: 12px; border: none; border-radius: 5px; cursor: pointer; margin-top: 15px; }
        .btn:hover { background: #0056b3; }
    </style>
</head>
<body>
    <h1>TEST VOCACIONAL</h1>
    <form method="POST">
        <?php foreach ($preguntas as $i => $pregunta): ?>
            <div class="pregunta">
                <p><strong><?php echo ($i+1) . ". " . $pregunta; ?></strong></p>
                <div class="opciones">
                    <input type="radio" id="p<?php echo $i; ?>_1" name="respuestas[<?php echo $i; ?>]" value="1" required>
                    <label class="opcion" for="p<?php echo $i; ?>_1">Poco</label>

                    <input type="radio" id="p<?php echo $i; ?>_3" name="respuestas[<?php echo $i; ?>]" value="3">
                    <label class="opcion" for="p<?php echo $i; ?>_3">Regular</label>

                    <input type="radio" id="p<?php echo $i; ?>_5" name="respuestas[<?php echo $i; ?>]" value="5">
                    <label class="opcion" for="p<?php echo $i; ?>_5">Mucho</label>
                </div>
            </div>
        <?php endforeach; ?>
        <button type="submit" class="btn">✅ ENVIAR TEST</button>
    </form>
</body>
</html>
