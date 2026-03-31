<!-- 30 -->
<?php
    $moneda = [
        "Espania" => "Euro",
        "ReinoUnido" => "Libra",
        "USA" => "Dólar"
    ];

    foreach ($moneda as $clave => $valor) {
        echo "Pais : $clave, Moneda: $valor <br>";
    }
?>