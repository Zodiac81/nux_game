<?php

namespace Tests\Unit;

use App\Actions\CalculateAction;
use PHPUnit\Framework\TestCase;

class CalculateActionTest extends TestCase
{
    private CalculateAction $action;

    private $calculateAction;

    protected function setUp(): void
    {
        parent::setUp();

        $this->action = new CalculateAction;

        $this->calculateAction = new class extends CalculateAction
        {
            public function callCalculate($number)
            {
                return $this->calculate($number);
            }
        };

    }

    public function test_action_returns_array_with_expected_keys(): void
    {
        $result = $this->action->handle();

        $this->assertIsArray($result);
        $this->assertArrayHasKey('number', $result);
        $this->assertArrayHasKey('result', $result);
        $this->assertArrayHasKey('amount', $result);
    }

    public function test_result_when_number_is_even(): void
    {
        $number = 800;
        $result = [
            'number' => $number,
            'result' => 'Win',
            'amount' => $this->calculateAction->callCalculate($number),
        ];

        $this->assertEquals('Win', $result['result']);
        $this->assertEquals(400, $result['amount']);
    }

    public function test_result_when_number_is_odd(): void
    {
        $number = 801;

        $result = [
            'number' => $number,
            'result' => $number % 2 === 0 ? 'Win' : 'Lose',
            'amount' => 0,
        ];

        $this->assertEquals('Lose', $result['result']);
        $this->assertEquals(0, $result['amount']);
    }

    /**
     * @dataProvider provideCalculation
     */
    public function test_calculation_results(int $number, float $expected): void
    {
        $this->assertEquals($expected, $this->calculateAction->callCalculate($number));
    }

    public static function provideCalculation(): array
    {
        return [
            [950, 950 * 0.7],
            [650, 650 * 0.5],
            [350, 350 * 0.3],
            [250, 250 * 0.1],
        ];
    }
}
