<?php
function horaReal($horaEspejo) {
    list($h, $m) = explode(":", $horaEspejo);
    $h = intval($h);
    $m = intval($m);

    if ($h == 12) {
        $h = 0;
    }

    $minEspejo = $h * 60 + $m;
    $minReal = 720 - $minEspejo;

    if ($minReal < 60) {
        $minReal += 720;
    }

    $minReal = $minReal % 720;

    $horaReal = intdiv($minReal, 60);
    $minReal = $minReal % 60;

    return sprintf("%02d:%02d", $horaReal, $minReal);
}
?>