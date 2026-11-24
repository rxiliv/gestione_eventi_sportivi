<?php
    # Passo 1
    $allenamenti = [
        ["disciplina" => "Ciclismo", "atleta" => "Marco Rossi", "minuti" => 95],
        ["disciplina" => "Nuoto", "atleta" => "Sara Bianchi", "minuti" => 45],
        ["disciplina" => "Ciclismo", "atleta" => "Luca Verdi", "minuti" => 120],
        ["disciplina" => "Corsa", "atleta" => "Elena Neri", "minuti" => 50],
        ["disciplina" => "Nuoto", "atleta" => "Marco Rossi", "minuti" => 60],
        ["disciplina" => "Corsa", "atleta" => "Giulia Gialli", "minuti" => 40],
    ];

    # Passo 2
    $riepilogo = [];
    foreach ($allenamenti as $allenamento) {
        if (!array_key_exists($allenamento["disciplina"], $riepilogo)) {
            $riepilogo[$allenamento["disciplina"]] = ["minuti_totali" => 0, "numero_sessioni" => 0];
        }

        $riepilogo[$allenamento["disciplina"]]["minuti_totali"] += $allenamento["minuti"];
        $riepilogo[$allenamento["disciplina"]]["numero_sessioni"]++;
    }

    # Passo 3
    $durate_medie = [];
    foreach ($riepilogo as $disciplina => $dati) {
        $durate_medie[$disciplina] = round($dati["minuti_totali"] / $dati["numero_sessioni"], 2);
    }

    # Passo 5
    $riepilogo_totale = [];
    foreach ($riepilogo as $disciplina) {
        $riepilogo_totale["minuti_totali"] += $disciplina["minuti_totali"];
        $riepilogo_totale["numero_sessioni"] += $disciplina["numero_sessioni"];
    }
    $riepilogo_totale["durata_media"] = round($riepilogo_totale["minuti_totali"] / $riepilogo_totale["numero_sessioni"], 2);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Gestione Eventi Sportivi </title>
</head>
<body>
    <h1> Report Finale degli Allenamenti </h1>

    <!-- Passo 4 -->
    <table>
        <thead>
            <tr>
                <th> Disciplina </th>
                <th> Minuti Totali </th>
                <th> Numero Sessioni </th>
                <th> Durata Media (min) </th>
            </tr>
        </thead>

        <tbody>
            <?php foreach($riepilogo as $disciplina => $dati): ?>
                <tr>
                    <td> <?= $disciplina ?> </td>
                    <td> <?= $dati["minuti_totali"] ?> </td>
                    <td> <?= $dati["numero_sessioni"] ?> </td>
                    <td> <?= $durate_medie[$disciplina] ?> </td>
                </tr>
            <?php endforeach; ?>
        </tbody>

            <!-- Passo 5 -->
        <tfoot>
            <tr>
                <td> Totale </td>
                <td> <?= $riepilogo_totale["minuti_totali"] ?> </td>
                <td> <?= $riepilogo_totale["numero_sessioni"] ?> </td>
                <td> <?= $riepilogo_totale["durata_media"] ?> </td>
            </tr>
        </tfoot>
    </table>
</body>
</html>

