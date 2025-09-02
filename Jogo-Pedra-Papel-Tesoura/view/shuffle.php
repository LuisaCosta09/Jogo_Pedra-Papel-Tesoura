<section class="shuffle">
    <h2>Computador está escolhendo...</h2>
    <div class="spinner">
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
    </div>  
    <form id="autoPlay" method="post" action="index.php?action=play">
        <input type="hidden" name="player" value="<?php echo htmlspecialchars($player, ENT_QUOTES, 'UTF-8'); ?>">
    </form>
</section>
<script>
    setTimeout(function() {
        document.getElementById('autoPlay').submit();
    }, 2000);
</script>