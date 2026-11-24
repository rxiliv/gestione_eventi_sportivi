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
    $durata_totale = 0;
    $totale_sessioni = 0;
    foreach ($riepilogo as $sport) {
        $durata_totale += $sport["minuti_totali"];
        $totale_sessioni += $sport["numero_sessioni"];
    }
    $durata_media = round($durata_totale / $totale_sessioni, 2);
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
            <?php foreach($riepilogo as $sport => $dati): ?>
                <tr>
                    <th> <?= $sport ?> </th>
                    <th> <?= $dati["minuti_totali"] ?> </th>
                    <th> <?= $dati["numero_sessioni"] ?> </th>
                    <th> <?=  ?> </th>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>

