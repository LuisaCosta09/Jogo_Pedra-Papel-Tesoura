<section>
    <h2>Escolha sua jogada</h2>
    <form method="post" action="index.php?action=shuffle" class="choose-form">
        <div class="options">
            <?php foreach ($options as $opt): ?>
                <label class="option">
                    <input type="radio" name="player" value="<?php echo $opt; ?>" required>
                    <span class="badge badge-<?php echo $opt; ?>"><?php echo ucfirst($opt); ?></span>
                </label>
            <?php endforeach; ?>
        </div>
        <button type="submit" class="btn">Jogar</button>
    </form>
</section>