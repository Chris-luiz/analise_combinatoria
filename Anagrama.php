<?php

declare(strict_types=1);

namespace app;

class Anagrama
{
    private string $palavra;

    public function __construct(string $palavra)
    {
        $this->palavra = $palavra;
    }

    public static function obter(string $palavra)
    {
        $anagrama = new self($palavra);

        $tamanhoPalavra = $anagrama->tamanhoPalavra();
        $letrasRepetidas = $anagrama->letrasRepetidas();

        return [$tamanhoPalavra, $letrasRepetidas];
    }

    private function letrasRepetidas(): array
    {
        $letras = str_split($this->palavra);
        $frequencias = array_count_values($letras);

        return array_filter($frequencias, fn (int $quantidade) => $quantidade > 1);
    }

    private function tamanhoPalavra(): int
    {
        return strlen($this->palavra);
    }
}
