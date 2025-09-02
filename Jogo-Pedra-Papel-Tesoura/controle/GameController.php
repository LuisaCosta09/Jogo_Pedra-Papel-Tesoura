<?php

//ativa a tipagem estrita e inicia sessão
declare(strict_types=1);

session_start();


class GameController
{
    private Game $game;

    public function __construct()
    {
        $this->game = new Game();
        if (!isset($_SESSION['score'])) {
            $this->resetSession();
        }
    }

    //cria um objeto de classe game
    private function resetSession(): void
    {
        $_SESSION['score'] = [
            'vitorias' => 0,
            'derrotas' => 0,
            'empates' => 0,
            'vitorias_seguidas' => 0,
        ];
        $_SESSION['last'] = null; // última rodada
    }

    //pagina inicial, regras, placar
    public function index(): void
    {
        $rules = $this->game->getRules();
        $score = $_SESSION['score'];
        $this->render('home', [
            'rules' => $rules,
            'score' => $score,
        ]);
    }

    //escolher jogada
    public function start(): void
    {
        $this->render('start', [
            'options' => $this->game->getOptions(),
        ]);
    }



    public function shuffle(): void
    {
        // Mostra animação de embaralhar e redireciona para play
        $player = $_POST['player'] ?? '';
        if (!$this->game->isValidOption($player)) {
            header('Location: index.php?action=start');
            return;
        }
        $this->render('shuffle', [
            'player' => $player,
            'options' => $this->game->getOptions(),
        ]);
    }



    public function play(): void
    {
        $player = $_POST['player'] ?? '';
        if (!$this->game->isValidOption($player)) {
            header('Location: index.php?action=start');
            return;
        }
        $computer = $this->game->drawComputerMove();
        [$result, $reason] = $this->game->decideWinner($player, $computer);


        $score = &$_SESSION['score'];
        if ($result === 'win') {
            $score['vitorias']++;
            $score['vitorias_seguidas']++;
        } elseif ($result === 'loss') {
            $score['derrotas']++;
            $score['vitorias_seguidas'] = 0; // volta do início
        } else {
            $score['empates']++;
        }

        $_SESSION['last'] = [
            'player' => $player,
            'computer' => $computer,
            'result' => $result,
            'reason' => $reason,
        ];

        $wonGame = $score['vitorias_seguidas'] >= 5; //Determina a quamtidade de jogadas para mostar a mensagem de vitória.
        $this->render('result', [
            'player' => $player,
            'computer' => $computer,
            'result' => $result,
            'reason' => $reason,
            'score' => $score,
            'wonGame' => $wonGame,
        ]);
    }

    //chamado pelo botão zerar
    public function restart(): void
    {
        $this->resetSession();
        header('Location: index.php');
    }


    
    private function render(string $view, array $data = []): void
    {
        extract($data);

        // Header incorporado diretamente
        echo '<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Pedra Papel Tesoura Lagarto Spock</title>
    <link rel="stylesheet" href="assets/style.css" />
    <link href="https://fonts.googleapis.com/css2?family=Audiowide&family=Exo+2&display=swap" rel="stylesheet">

</head>
<body>
    <header class="topbar">
        <h1>Pedra, Papel, Tesoura, Lagarto, Spock</h1>
        <nav>
            <a href="index.php">Regras</a>
            <a href="index.php?action=start">Iniciar jogo</a>
            <a href="index.php?action=restart" class="danger">Zerar</a>
        </nav>
    </header>
    <main class="container">';

        require __DIR__ . '/../view/' . $view . '.php';
    }
}
