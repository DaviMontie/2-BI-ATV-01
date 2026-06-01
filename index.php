<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Safadômetro</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container{
            width: 400px;
            max-width: 90%;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h1{
            text-align: center;
        }

        .form-group{
            margin-bottom: 15px;
        }

        label{
            display: block;
            margin-bottom: 5px;
        }

        input{
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
        }

        button{
            padding: 12px;
            width: 100%;
            cursor: pointer;
            border: none;
            background: #ff4d6d;
            color: white;
            font-size: 16px;
            border-radius: 5px;
        }

        button:hover{
            background: #e63b5c;
        }

        #resultado{
            margin-top: 20px;
            background: #eee;
            padding: 15px;
            border-radius: 5px;
        }

        .erro{
            background: #ffcccc;
            color: #900;
            padding: 10px;
            border-radius: 5px;
            margin-top: 15px;
        }
    </style>
</head>
<body>

<main class="container">

    <h1>Safadômetro</h1>

    <p>Informe sua data de nascimento:</p>

    <form method="POST">

        <div class="form-group">
            <label>Dia:</label>
            <input type="number" name="dia" min="1" max="31" required>
        </div>

        <div class="form-group">
            <label>Mês:</label>
            <input type="number" name="mes" min="1" max="12" required>
        </div>

        <div class="form-group">
            <label>Ano:</label>
            <input type="number" name="ano" min="1900" max="2100" required>
        </div>

        <button type="submit">Calcular</button>

    </form>

<?php

function somatorio($n){
    return ($n * ($n + 1)) / 2;
}

function somaDigitos($ano){
    return array_sum(str_split($ano));
}

function safadao($dia, $mes, $ano){

    $safadeza = somatorio($mes) + ((somaDigitos($ano) * (50 - $dia)) / 10);

    $safadeza = max(0, min(100, $safadeza));

    $anjo = 100 - $safadeza;

    return [
        "safadeza" => round($safadeza, 1),
        "anjo" => round($anjo, 1)
    ];
}

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $dia = intval($_POST["dia"]);
    $mes = intval($_POST["mes"]);
    $ano = intval($_POST["ano"]);

    if(checkdate($mes, $dia, $ano)){

        $resultado = safadao($dia, $mes, $ano);

        echo "<div id='resultado'>";
        echo "<p><strong>Não anjo:</strong> {$resultado['safadeza']}%</p>";
        echo "<p><strong>Anjo:</strong> {$resultado['anjo']}%</p>";
        echo "</div>";

    } else {

        echo "<div class='erro'>";
        echo "Data inválida!";
        echo "</div>";
    }
}
?>

</main>

</body>
</html>