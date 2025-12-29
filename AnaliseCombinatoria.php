<?php

declare(strict_types=1);

namespace app;

use app\Fatorial;
use app\Anagrama;

class AnaliseCombinatoria 
{

    private const FORMULAS = [
        'simples' => 'n*(n-1)',
        'pfc' => 'pfc',
        'permutacao' => 'n!',
        'permutacaoComRepeticao' => 'n!/k!',
        'permutacaoCircular' => 'n!/n ==> n.(n-1)!/n ==> (n-1)!',
        'arranjo' => 'n!/(n-p)!',
        'combinacao' => 'n!/p! * (n-p)!',
        'combinacaoMultivalorada' => '{combinacao} * {combinacao2} ... * {combinacaoN}  ',
        'anagrama' => 'n!/{k!} * {j!}... * {x!}'
    ];

    private const FUNCOES = [
        'simples' => 'simples',
        'pfc' => 'pfc',
        'permutacao' => 'permutacao',
        'permutacaoComRepeticao' => 'permutacaoComRepeticao',
        'permutacaoCircular' => 'permutacaoCircular',
        'permutacaoMultipla' => 'permutacaoMultipla',
        'arranjo' => 'arranjo',
        'combinacao' => 'combinacao',
        'combinacaoMultivalorada' => 'combinacaoMultivalorada',
        'anagrama' => 'anagrama',
    ];

    public static function verFormula(string | null $formula = null): string | array
    {
        if (!$formula) {
            return self::FORMULAS;
        }
        return self::FORMULAS[$formula];
    }

    public static function chamar(string $funcao, array $params): int
    {
        $callFunction = self::FUNCOES[$funcao];

        if ($callFunction == 'anagrama') {
            return self::$callFunction((string)$params[0]);
        }

        if ($callFunction == 'permutacaoMultipla' || $callFunction == 'pfc') {
            return self::$callFunction($params[0]);
        }

        return self::$callFunction((int)$params[0], (int)$params[1]);
    }

    public static function fatorial(int $numero): int
    {
        return Fatorial::calcular($numero);
    }

    public static function simples(int $numero): int
    {
        return $numero * ($numero - 1);
    }

    public static function pfc(array $numeros)
    {
        return array_product($numeros);
    }

    public static function permutacao(int $numero): int
    {
        return self::fatorial($numero);
    }

    public static function permutacaoMultipla(array $repeticoes) 
    {
        return array_reduce($repeticoes, fn($total, $valor) => $total * self::fatorial((int)$valor), 1);
    }

    public static function permutacaoComRepeticao(int $numero, array $repeticoes): int
    {
        return self::fatorial($numero) / self::permutacaoMultipla($repeticoes);
    }

    public static function permutacaoCircular(int $numero): int
    {
        return self::fatorial($numero - 1);
    }

    public static function arranjo(int $numero, int $combinacoes): int
    {
        return (self::fatorial($numero) / self::fatorial($numero - $combinacoes));
    }

    public static function combinacao(int $numero, int $combinacoes): int
    {
        return (self::fatorial($numero) / (self::fatorial($combinacoes) * self::fatorial($numero - $combinacoes)));
    }

    public static function combinacaoMultivalorada(array $valores): int
    {
        return array_reduce($valores, fn($total, $valor) => $total * self::combinacao($valor['valor'], $valor['combinacao']), 1);
    }

    public static function anagrama(string $palavra)
    {
        [$tamanhoPalavra, $letrasRepetidas] = Anagrama::obter($palavra);

        if (isset($letrasRepetidas)) {
            return AnaliseCombinatoria::permutacaoComRepeticao($tamanhoPalavra, $letrasRepetidas);
        }

        return self::fatorial($tamanhoPalavra);
    }
}
