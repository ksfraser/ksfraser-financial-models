<?php

namespace Ksfraser\Financial\Dcf;

use Ksfraser\Financial\Exception\CalculationException;

class Assumptions
{
    private float $baseRevenue;
    private float $revenueCagr;
    private float $ebitdaMargin;
    private float $daPct;
    private float $capexPct;
    private float $nwcPct;
    private float $taxRate;
    private float $wacc;
    private float $terminalGrowth;
    private float $netDebt = 0.0;
    private float $sharesOutstanding = 1.0;
    private ?string $notes = null;
    private float $currentPrice = 0.0;

    public static function fromArray(array $a): self
    {
        $s = new self();
        $s->baseRevenue     = (float)($a['base_revenue'] ?? 0);
        $s->revenueCagr     = (float)($a['revenue_cagr'] ?? 0);
        $s->ebitdaMargin    = (float)($a['ebitda_margin'] ?? 0);
        $s->daPct           = (float)($a['da_pct'] ?? 0);
        $s->capexPct        = (float)($a['capex_pct'] ?? 0);
        $s->nwcPct          = (float)($a['nwc_pct'] ?? 0);
        $s->taxRate         = (float)($a['tax_rate'] ?? 0);
        $s->wacc            = (float)($a['wacc'] ?? 0);
        $s->terminalGrowth  = (float)($a['terminal_growth'] ?? 0);
        $s->netDebt         = (float)($a['net_debt'] ?? 0);
        $s->sharesOutstanding = (float)($a['shares_outstanding'] ?? 1);
        $s->notes           = $a['assumptions_notes'] ?? null;
        $s->currentPrice    = (float)($a['current_price'] ?? 0);
        if ($s->wacc <= $s->terminalGrowth) {
            throw CalculationException::invalidAssumption('wacc/terminal_growth', 'WACC must be greater than terminal growth.');
        }
        return $s;
    }

    public function getBaseRevenue(): float { return $this->baseRevenue; }
    public function getRevenueCagr(): float { return $this->revenueCagr; }
    public function getEbitdaMargin(): float { return $this->ebitdaMargin; }
    public function getDaPct(): float { return $this->daPct; }
    public function getCapexPct(): float { return $this->capexPct; }
    public function getNwcPct(): float { return $this->nwcPct; }
    public function getTaxRate(): float { return $this->taxRate; }
    public function getWacc(): float { return $this->wacc; }
    public function getTerminalGrowth(): float { return $this->terminalGrowth; }
    public function getNetDebt(): float { return $this->netDebt; }
    public function getSharesOutstanding(): float { return $this->sharesOutstanding; }
    public function getNotes(): ?string { return $this->notes; }
    public function getCurrentPrice(): float { return $this->currentPrice; }
}
