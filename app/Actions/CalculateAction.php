<?php

namespace App\Actions;

class CalculateAction
{
    public function handle(): array
    {
        $number = rand(1, 1000);

        $result = [
            'number' => $number,
            'result' => 'Lose',
            'amount' => 0,
        ];

        if ($number % 2 === 0) {
            $result['result'] = 'Win';
            $result['amount'] = $this->calculate($number);
        }

        return $result;
    }

    protected function calculate(int $number): float
    {
        return match (true) {
            $number > 900 => $number * 0.7,
            $number > 600 => $number * 0.5,
            $number > 300 => $number * 0.3,
            default => $number * 0.1,
        };
    }
}
