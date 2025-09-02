<?php
$mapLabel = [
    'win' => 'Você venceu!',
    'loss' => 'Você perdeu!',
    'tie' => 'Empate!',
];
?>
<section class="result result-<?php echo htmlspecialchars($result, ENT_QUOTES, 'UTF-8'); ?>">
    <h2><?php echo $mapLabel[$result] ?? 'Resultado'; ?></h2>
    <p class="duel">
        <span class="choice choice-<?php echo htmlspecialchars($player, ENT_QUOTES, 'UTF-8'); ?>"></span>
        <strong>Você:</strong> <?php echo ucfirst(htmlspecialchars($player, ENT_QUOTES, 'UTF-8')); ?>
        <span class="vs">vs</span>
        <span class="choice choice-<?php echo htmlspecialchars($computer, ENT_QUOTES, 'UTF-8'); ?>"></span>
        <strong>Computador:</strong> <?php echo ucfirst(htmlspecialchars($computer, ENT_QUOTES, 'UTF-8')); ?>
    </p>
    <p class="reason"><?php echo htmlspecialchars($reason, ENT_QUOTES, 'UTF-8'); ?></p>

    <div class="scoreboard">
        <div class="score-grid">
            <div class="score-item">Vitórias: <strong><?php echo (int)$score['vitorias']; ?></strong></div>
            <div class="score-item">Empates: <strong><?php echo (int)$score['empates']; ?></strong></div>
            <div class="score-item">Derrotas: <strong><?php echo (int)$score['derrotas']; ?></strong></div>
            <div class="score-item highlight">Vitórias seguidas: <strong><?php echo (int)$score['vitorias_seguidas']; ?></strong></div>
        </div>
    </div>

    <div class="actions">
        <a class="btn" href="index.php?action=start">Próxima rodada</a>
        <a class="btn secondary" href="index.php">Ver regras</a>
        <a class="btn danger" href="index.php?action=restart">Zerar</a>
    </div>

    
   <?php if ($wonGame): ?>
    <?php
        // Array de mensagens de parabéns
        $mensagens = [
            "Uau! 5 vitórias consecutivas! Você é o verdadeiro mestre do Pedra, Papel e Tesoura!",
            "Uauuuuu! Você acaba de provar que sorte nenhuma supera seu talento no jogo!",
            "Parabéns! 5 vitórias consecutivas! Hora de comemorar com bolo imaginário!",
            "Cinco triunfos! Você está oficialmente acima da média humana em Pedra, Papel e Tesoura!",
            "5 vitórias consecutivas… O mestre do Pedra, Papel e Tesoura finalmente se revelou!",
            "Cinco vitórias seguidas! Quem precisa de sorte quando se é o mestre do Pedra, Papel e Tesoura?",
            "Vitória épica número 5! Ninguém segura o mestre do Pedra, Papel e Tesoura!"
        ];

        // Escolhe uma mensagem aleatória
        $mensagemAleatoria = $mensagens[array_rand($mensagens)];
    ?>
    <div class="winner">
        <div class="cake">🎂</div>
        <h3><?= $mensagemAleatoria ?></h3>
        <p>Clique em "Zerar" para reiniciar o desafio.</p>
    </div>
<?php endif; ?>

</section>