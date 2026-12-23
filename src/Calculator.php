<?php

declare(strict_types=1);

namespace DavidWilliamHenry\PhpCalculator;

use InvalidArgumentException;

/**
 * A small, dependency-free calculator for everyday arithmetic.
 */
class Calculator
{
    public function add(float $a, float $b): float
    {
        return $a + $b;
    }

    public function subtract(float $a, float $b): float
    {
        return $a - $b;
    }

    public function multiply(float $a, float $b): float
    {
        return $a * $b;
    }

    public function divide(float $a, float $b): float
    {
        if ($b === 0.0) {
            throw new InvalidArgumentException('Division by zero is not allowed.');
        }

        return $a / $b;
    }

    public function power(float $base, float $exponent): float
    {
        return $base ** $exponent;
    }

    public function squareRoot(float $value): float
    {
        if ($value < 0.0) {
            throw new InvalidArgumentException('Cannot take the square root of a negative number.');
        }

        return sqrt($value);
    }

    /** Returns $percent percent of $value. */
    public function percentageOf(float $percent, float $value): float
    {
        return $value * $percent / 100.0;
    }

    /** Returns $a as a percentage of $total. */
    public function percentage(float $a, float $total): float
    {
        if ($total === 0.0) {
            throw new InvalidArgumentException('Total cannot be zero.');
        }

        return $a / $total * 100.0;
    }

    /**
     * Safely evaluates a simple arithmetic expression such as "(2 + 3) * 4".
     * Supports +, -, *, /, parentheses, decimals, and unary signs.
     */
    public function evaluate(string $expression): float
    {
        $tokens = $this->tokenize($expression);
        $position = 0;
        $result = $this->parseExpression($tokens, $position);

        if ($position !== count($tokens)) {
            throw new InvalidArgumentException('Unexpected token in expression.');
        }

        return $result;
    }

    /** @return array<int, float|string> */
    private function tokenize(string $expression): array
    {
        $tokens = [];
        $length = strlen($expression);
        $i = 0;

        while ($i < $length) {
            $char = $expression[$i];

            if (ctype_space($char)) {
                $i++;
                continue;
            }

            if (ctype_digit($char) || $char === '.') {
                $number = '';
                while ($i < $length && (ctype_digit($expression[$i]) || $expression[$i] === '.')) {
                    $number .= $expression[$i];
                    $i++;
                }
                $tokens[] = (float) $number;
                continue;
            }

            if (str_contains('+-*/()', $char)) {
                $tokens[] = $char;
                $i++;
                continue;
            }

            throw new InvalidArgumentException('Invalid character in expression: ' . $char);
        }

        if ($tokens === []) {
            throw new InvalidArgumentException('Expression is empty.');
        }

        return $tokens;
    }

    /** @param array<int, float|string> $tokens */
    private function parseExpression(array $tokens, int &$position): float
    {
        $value = $this->parseTerm($tokens, $position);

        while (isset($tokens[$position]) && ($tokens[$position] === '+' || $tokens[$position] === '-')) {
            $operator = $tokens[$position++];
            $right = $this->parseTerm($tokens, $position);
            $value = $operator === '+' ? $value + $right : $value - $right;
        }

        return $value;
    }

    /** @param array<int, float|string> $tokens */
    private function parseTerm(array $tokens, int &$position): float
    {
        $value = $this->parseFactor($tokens, $position);

        while (isset($tokens[$position]) && ($tokens[$position] === '*' || $tokens[$position] === '/')) {
            $operator = $tokens[$position++];
            $right = $this->parseFactor($tokens, $position);
            $value = $operator === '*' ? $value * $right : $this->divide($value, $right);
        }

        return $value;
    }

    /** @param array<int, float|string> $tokens */
    private function parseFactor(array $tokens, int &$position): float
    {
        if (!isset($tokens[$position])) {
            throw new InvalidArgumentException('Unexpected end of expression.');
        }

        $token = $tokens[$position];

        if ($token === '-') {
            $position++;
            return -$this->parseFactor($tokens, $position);
        }

        if ($token === '+') {
            $position++;
            return $this->parseFactor($tokens, $position);
        }

        if ($token === '(') {
            $position++;
            $value = $this->parseExpression($tokens, $position);
            if (($tokens[$position] ?? null) !== ')') {
                throw new InvalidArgumentException('Missing closing parenthesis.');
            }
            $position++;
            return $value;
        }

        if (is_float($token) || is_int($token)) {
            $position++;
            return (float) $token;
        }

        throw new InvalidArgumentException('Unexpected token in expression.');
    }
}
