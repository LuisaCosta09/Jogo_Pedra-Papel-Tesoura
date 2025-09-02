<section class="rules">
    <h2>Regras do jogo</h2>
    <ul>
        <?php foreach ($rules as $r): ?> <!--Varre o array de regras e guarda cada uma em $r -->
            <li><?php echo htmlspecialchars($r, ENT_QUOTES, 'UTF-8'); ?></li>
        <?php endforeach; ?>
    </ul>
    <div class="scoring">
        <h3>Pontuação</h3>
        <ul>
            <li>Vitória: +1 ponto e soma na sequência de vitórias</li>
            <li>Empate: 0 ponto, sequência mantém</li>
            <li>Derrota: sequência reinicia em 0</li>
            <li>Objetivo: alcançar 5 vitórias seguidas para vencer o jogo</li>
        </ul>
    </div>
    <div class="cta">
        <a class="btn" href="index.php?action=start">Iniciar jogo</a>
    </div>
</section>

<section class="scoreboard">
    <h3>Seu placar atual</h3>
    <div class="score-grid">
        <div class="score-item">Vitórias: <strong><?php echo (int)$score['vitorias']; ?></strong></div>
        <div class="score-item">Empates: <strong><?php echo (int)$score['empates']; ?></strong></div>
        <div class="score-item">Derrotas: <strong><?php echo (int)$score['derrotas']; ?></strong></div>
        <div class="score-item highlight">Vitórias seguidas: <strong><?php echo (int)$score['vitorias_seguidas']; ?></strong></div>
    </div>
</section>