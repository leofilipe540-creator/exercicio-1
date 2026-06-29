<?php

// DESAFIO: Sistema simples de tarefas

$tarefas = [
    ["nome" => "Estudar PHP", "concluida" => true],
    ["nome" => "Fazer exercícios", "concluida" => false],
    ["nome" => "Criar projeto", "concluida" => false]
];

echo "<strong>Minhas Tarefas</strong><br><br>";

foreach ($tarefas as $index => $tarefa) {

    $numero = $index + 1;

    if ($tarefa["concluida"]) {
        echo "✓ $numero. " . $tarefa["nome"];
        echo " (Concluída)<br>";
    } else {
        echo "○ $numero. " . $tarefa["nome"];
        echo " (Pendente)<br>";
    }
}

$concluidas = 0;

foreach ($tarefas as $tarefa) {
    if ($tarefa["concluida"]) {
        $concluidas++;
    }
}

$total = count($tarefas);

echo "<br><strong>Progresso: $concluidas/$total tarefas</strong>";

?>