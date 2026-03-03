<form method="post">
    Hora: <input type="number" name="hora" min="0" max="12" required><br><br>
    Minutos: <input type="number" name="minutos" min="0" max="59" required><br><br>
    <button type="submit">Calcular</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $HH = intval($_POST["hora"]);
    $MM = intval($_POST["minutos"]);

    if ($MM == 0) {
        $nh = (12 - $HH) % 12;
        $nmin = 0;
    } else {
        $nh = (11 - $HH) % 12;
        $nmin = 60 - $MM;
    }

        printf("<b>Hora exacta: %02d:%02d</b>", $nh, $nmin);
    
}

?>
