<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SnakeGame extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'snake:play';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Juego de la serpiente comiendo manzanas en la terminal';

    private int $width = 30;

    private int $height = 15;

    private array $snake = [];

    private array $direction = [1, 0];

    private array $apple = [];

    private int $score = 0;

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('🐍 ¡Bienvenido al juego de la Serpiente!');
        $this->info('Usa las flechas (↑ ↓ ← →) para moverte. Presiona Q para salir.');
        $this->info('Presiona Enter para comenzar...');

        if ($this->confirm('¿Comenzar el juego?', true)) {
            $this->initializeGame();
            $this->runGame();
        }

        return Command::SUCCESS;
    }

    private function initializeGame(): void
    {
        $centerX = (int) ($this->width / 2);
        $centerY = (int) ($this->height / 2);
        $this->snake = [
            [$centerX, $centerY],
            [$centerX - 1, $centerY],
            [$centerX - 2, $centerY],
        ];
        $this->direction = [1, 0];
        $this->score = 0;
        $this->generateApple();
    }

    private function generateApple(): void
    {
        do {
            $this->apple = [
                rand(0, $this->width - 1),
                rand(0, $this->height - 1),
            ];
        } while ($this->isSnakePosition($this->apple[0], $this->apple[1]));
    }

    private function isSnakePosition(int $x, int $y): bool
    {
        foreach ($this->snake as $segment) {
            if ($segment[0] === $x && $segment[1] === $y) {
                return true;
            }
        }

        return false;
    }

    private function runGame(): void
    {
        $this->setupTerminal();

        while (true) {
            $this->handleInput();
            $this->updateGame();
            $this->draw();

            if ($this->checkCollision()) {
                $this->gameOver();

                break;
            }

            usleep(150000);
        }

        $this->restoreTerminal();
    }

    private function setupTerminal(): void
    {
        if (strtoupper(substr(PHP_OS, 0, 3)) !== 'WIN') {
            system('stty -icanon -echo');
        }
    }

    private function restoreTerminal(): void
    {
        if (strtoupper(substr(PHP_OS, 0, 3)) !== 'WIN') {
            system('stty sane');
        }
    }

    private function handleInput(): void
    {
        $key = $this->readKey();

        if (empty($key)) {
            return;
        }

        $newDirection = match (true) {
            $key === "\033[A" || $key === 'w' || $key === 'W' => [0, -1],
            $key === "\033[B" || $key === 's' || $key === 'S' => [0, 1],
            $key === "\033[D" || $key === 'a' || $key === 'A' => [-1, 0],
            $key === "\033[C" || $key === 'd' || $key === 'D' => [1, 0],
            $key === 'q' || $key === 'Q' => null,
            default => null,
        };

        if ($newDirection === null && ($key === 'q' || $key === 'Q')) {
            $this->restoreTerminal();
            exit(0);
        }

        if ($newDirection !== null) {
            $opposite = [
                -$this->direction[0],
                -$this->direction[1],
            ];

            if ($newDirection !== $opposite) {
                $this->direction = $newDirection;
            }
        }
    }

    private function readKey(): string
    {
        if (!stream_set_blocking(STDIN, false)) {
            return '';
        }

        $read = [STDIN];
        $write = null;
        $except = null;

        if (stream_select($read, $write, $except, 0, 10000) > 0) {
            $char = fread(STDIN, 1);
            if ($char === "\033") {
                $char .= fread(STDIN, 2);
            }

            stream_set_blocking(STDIN, true);

            return $char;
        }

        stream_set_blocking(STDIN, true);

        return '';
    }

    private function updateGame(): void
    {
        $head = $this->snake[0];
        $newHead = [
            $head[0] + $this->direction[0],
            $head[1] + $this->direction[1],
        ];

        array_unshift($this->snake, $newHead);

        if ($newHead[0] === $this->apple[0] && $newHead[1] === $this->apple[1]) {
            $this->score++;
            $this->generateApple();
        } else {
            array_pop($this->snake);
        }
    }

    private function checkCollision(): bool
    {
        $head = $this->snake[0];

        if ($head[0] < 0 || $head[0] >= $this->width || $head[1] < 0 || $head[1] >= $this->height) {
            return true;
        }

        for ($i = 1; $i < count($this->snake); $i++) {
            if ($head[0] === $this->snake[$i][0] && $head[1] === $this->snake[$i][1]) {
                return true;
            }
        }

        return false;
    }

    private function draw(): void
    {
        echo "\033[2J\033[H";

        $buffer = '';
        $buffer .= "╔" . str_repeat('═', $this->width) . "╗\n";

        for ($y = 0; $y < $this->height; $y++) {
            $buffer .= '║';
            for ($x = 0; $x < $this->width; $x++) {
                if ($x === $this->apple[0] && $y === $this->apple[1]) {
                    $buffer .= '🍎';
                } elseif ($this->isSnakePosition($x, $y)) {
                    if ($x === $this->snake[0][0] && $y === $this->snake[0][1]) {
                        $buffer .= '🐍';
                    } else {
                        $buffer .= '🟩';
                    }
                } else {
                    $buffer .= ' ';
                }
            }
            $buffer .= "║\n";
        }

        $buffer .= "╚" . str_repeat('═', $this->width) . "╝\n";
        $buffer .= "Puntuación: {$this->score}\n";
        $buffer .= "Usa las flechas para moverte. Q para salir.\n";

        echo $buffer;
    }

    private function gameOver(): void
    {
        echo "\033[2J\033[H";
        $this->error("╔════════════════════════════════╗");
        $this->error("║      ¡GAME OVER! 🐍💀         ║");
        $this->error("╚════════════════════════════════╝");
        $this->info("Puntuación final: {$this->score}");
        $this->newLine();
    }
}
