<?php

namespace Ksfraser\Financial\Tests;

use PHPUnit\Framework\TestCase;
use Ksfraser\Financial\Dcf\Assumptions;
use Ksfraser\Financial\Dcf\DcfEngine;
use Ksfraser\Financial\Dcf\Result;

class DcfEngineTest extends TestCase
{
    public function testRunReturnsResult(): void
    {
        $a = Assumptions::fromArray([
            'base_revenue' => 100,
            'revenue_cagr' => 0.05,
            'ebitda_margin' => 0.30,
            'da_pct' => 0.03,
            'capex_pct' => 0.04,
            'nwc_pct' => 0.01,
            'tax_rate' => 0.25,
            'wacc' => 0.10,
            'terminal_growth' => 0.02,
            'net_debt' => 10,
            'shares_outstanding' => 50,
        ]);
        $engine = new DcfEngine();
        $r = $engine->run($a);
        $this->assertInstanceOf(Result::class, $r);
        $this->assertGreaterThan(0, $r->getEnterpriseValue());
        $this->assertCount(5, $r->toArray()['fcf']);
    }

    public function testWaccGreaterThanTerminalGrowth(): void
    {
        $this->expectException(\Ksfraser\Financial\Exception\CalculationException::class);
        Assumptions::fromArray([
            'base_revenue' => 100,
            'revenue_cagr' => 0.05,
            'wacc' => 0.05,
            'terminal_growth' => 0.10,
        ]);
    }
}
