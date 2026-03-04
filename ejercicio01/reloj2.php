<?php
function horaReal($horaEspejo) {
    list($h, $m) = explode(":", $horaEspejo);
    $h = intval($h);
    $m = intval($m);

    // Cálculo según la lógica dada
    $realMin = 60 - $m;
    $realHour = 12 - $h;

    if ($realMin == 60) {
        $realMin = 0;
    }

    if ($realHour == 12) {
        $realHour = 0;
    }

    if ($realHour < 0) {
        $realHour += 12;
    }

    return sprintf("%02d:%02d", $realHour, $realMin);
}
?>