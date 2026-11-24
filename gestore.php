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
    $durata_media = $durata_totale / $totale_sessioni;
?>

