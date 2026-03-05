<?php include("includes/fonctions.php");
?>
<?php include("includes/fonctions.php");
?>

<?php
echo "Bienvenue sur le banc de test électronique.";
?>

<?php
date_default_timezone_set("Europe/Paris");
echo "Date et heure du test : " . date("d/m/Y H:i:s");
?>

<?php
$nomBanc = "CIEL_BANC_001";
$temperature = rand(20, 80); // Température aléatoire
$ports = ["COM1", "COM3", "USB0", "I2C1"];
?>

<h1>Informations du banc</h1>
<p>Nom : <?php echo $nomBanc; ?></p>
<p>Température : <?php echo $temperature; ?> °C</p>

<h2>Ports détectés</h2>
<ul>
    <?php
    $i=0;
    while ($i<count($ports)){
        echo "<li>".$ports[$i]."</li>";
        $i++;
    }
    ?>
</ul>

    <h2>Diagnostic</h2>
<?php
echo diagnostiquerTemperature($temperature);
?>