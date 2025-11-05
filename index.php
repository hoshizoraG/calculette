<!DOCTYPE html>
<html lang="fr"> 
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma calculatrice</title>
    <link rel="stylesheet" href="styles/style.css"> 
  </head>
  
  <body>
    <div class="calculator-container">

        <form action = "" method = "post">
        <h1>Ma Calculatrice</h1>

        <div class="input-group">
            <label for="val1">Valeur 1:</label>
            <input type = "text" id="val1" name = "val1" size = "10">
        </div>
        <div class="input-group">
            <label for="val2">Valeur 2:</label>
            <input type = "text" id="val2" name = "val2" size = "10">
        </div>

        <hr />

        <div class="operations-grid">
            <label class="radio-label">
                <input type = "radio" name = "operation" value = "add" checked> 
                <span>Addition</span>
            </label>
            <label class="radio-label">
                <input type = "radio" name = "operation" value = "sous"> 
                <span>Soustraction</span>
            </label>
            <label class="radio-label">
                <input type = "radio" name = "operation" value = "mul"> 
                <span>Multiplication</span>
            </label>
            <label class="radio-label">
                <input type = "radio" name = "operation" value = "div"> 
                <span>Division</span>
            </label>
        </div>
        
        <input type = "submit" value = "Calculer">

        <div class="result-box">
            <?php

if(isset($_POST['val1']) && isset($_POST['val2']) && isset($_POST['operation'])) {
    $val1 = $_POST['val1'];
    $val2 = $_POST['val2'];
    $operation = $_POST['operation'];

    if(is_numeric($val1) & is_numeric($val2)) {
        if($operation != null) {
            switch($operation) {
                case "add": $result = $val1 + $val2;
                    break;
                case "mul": $result = $val1 * $val2;
                    break;
                case "sous": $result = $val1 - $val2;
                    break;
                case "div": if ($val2 != 0) {
                    $result = $val1 / $val2;
                    break;
                } else {
                    $result = "impossible de diviser par zéro ";
                }
            }
            echo("Résultat de Calcul:<b> $result</b>");
        }
    } else {
        echo("Données invalide, veillez ré-essayer ");
    }
}
?>
</div> </form>
    </div> </body>
</html>