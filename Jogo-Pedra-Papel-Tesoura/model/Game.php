<?php
    /**tipos de parametros  e retornos estejem declarados */
declare(strict_types=1);
    /**logica do jogo */
class Game
{
    /**
     * Opções válidas do jogo.
     * @return array<int, string>
     */
    public function getOptions(): array
    {
        return ['pedra', 'papel', 'tesoura', 'lagarto', 'spock'];
    }

    /**
     * Nome legível da opção.
     */
    public function getReadableName(string $option): string
    {
        $map = [
            'pedra' => 'Pedra',
            'papel' => 'Papel',
            'tesoura' => 'Tesoura',
            'lagarto' => 'Lagarto',
            'spock' => 'Spock',
        ];
        return $map[$option] ?? $option;
    }

    /**
     * Regras textuais para exibição.
     * @return array<int, string>
     */
    public function getRules(): array
    {
        return [
            'Pedra quebra Tesoura',
            'Tesoura corta Papel',
            'Papel cobre Pedra',
            'Pedra esmaga Lagarto',
            'Lagarto envenena Spock',
            'Lagarto come Papel',
            'Tesoura decapita Lagarto',
            'Spock quebra Tesoura',
            'Papel desaprova Spock',
            'Spock vaporiza Pedra',
        ];
    }

    /**
     * Mapa de vitórias: cada opção vence as listadas com a razão.
     * @return array<string, array<string, string>>
     */
    public function getWinMap(): array
    {
        return [
            'pedra' => [
                'tesoura' => 'Pedra quebra Tesoura',
                'lagarto' => 'Pedra esmaga Lagarto',
            ],
            'papel' => [
                'pedra' => 'Papel cobre Pedra',
                'spock' => 'Papel desaprova Spock',
            ],
            'tesoura' => [
                'papel' => 'Tesoura corta Papel',
                'lagarto' => 'Tesoura decapita Lagarto',
            ],
            'lagarto' => [
                'papel' => 'Lagarto come Papel',
                'spock' => 'Lagarto envenena Spock',
            ],
            'spock' => [
                'tesoura' => 'Spock quebra Tesoura',
                'pedra' => 'Spock vaporiza Pedra',
            ],
        ];
    }

    /**
     * Sorteia a jogada do computador.
     */
    public function drawComputerMove(): string
    {
        $options = $this->getOptions();
        $index = random_int(0, count($options) - 1);
        return $options[$index];
    }

    /**
     * Decide o resultado da rodada e retorna [resultado, mensagem].
     * resultado: vitória | derrota | empate
     * mensagem: razão textual (ou "Empate").
     * @return array{0:string,1:string}
     */
    public function decideWinner(string $player, string $computer): array
    {
        if ($player === $computer) {
            return ['tie', 'Empate'];
        }
        $winMap = $this->getWinMap();
        if (isset($winMap[$player][$computer])) {
            return ['win', $winMap[$player][$computer]];
        }
        if (isset($winMap[$computer][$player])) {
            return ['loss', $winMap[$computer][$player]];
        }
        return ['tie', 'Empate'];
    }

    //  Valida se a escolha é uma opção permitida.
     
    public function isValidOption(string $option): bool
    {
        return in_array($option, $this->getOptions(), true);
    }
}
