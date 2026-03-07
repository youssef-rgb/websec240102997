<?php

namespace App\Http\Controllers;

class MathController extends Controller
{
    public function welcome()
    {
        return view('welcome');
    }

    public function evenNumbers()
    {
        $limit = 100;
        $numbers = [];
        for ($i = 2; $i <= $limit; $i += 2) {
            $numbers[] = $i;
        }
        return view('math.even-numbers', compact('numbers', 'limit'));
    }

    public function primeNumbers()
    {
        $limit = 100;
        $primes = $this->sieve($limit);
        return view('math.prime-numbers', compact('primes', 'limit'));
    }

    public function multiplicationTable()
    {
        $number = request('number', 5);
        $number = max(1, min(20, (int) $number));
        $rows = 12;
        $table = [];
        for ($i = 1; $i <= $rows; $i++) {
            $table[] = ['multiplier' => $i, 'result' => $number * $i];
        }
        return view('math.multiplication-table', compact('number', 'table', 'rows'));
    }

    private function sieve(int $limit): array
    {
        $composite = array_fill(2, $limit - 1, false);
        for ($i = 2; $i * $i <= $limit; $i++) {
            if (!$composite[$i]) {
                for ($j = $i * $i; $j <= $limit; $j += $i) {
                    $composite[$j] = true;
                }
            }
        }
        return array_keys(array_filter($composite, fn($v) => !$v));
    }
}
