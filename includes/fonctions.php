<?php

function diagnostiquerTemperature($temperature) {

    if ($temperature > 70) {
        return "<p style='color:red;'>Température critique</p>";
    } elseif ($temperature< 30) {
        return "<p style='color:blue;'>Température basse</p>";
    } else {
        return "<p style='color:green;'>Température normale</p>";
    }
}
?>