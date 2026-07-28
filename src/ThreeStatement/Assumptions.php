<?php

namespace Ksfraser\Financial\ThreeStatement;

class Assumptions
{
    private float $baseRevenue;
    private float $baseCogsPct;
    private float $baseOpexPct;
    private float $baseDaPct;
    private float $baseInterestRate;
    private float $baseTaxRate;

    private float $baseCash;
    private float $baseAr;
    private float $baseInventory;
    private float $basePpeNet;
    private float $baseAp;
    private float $baseStDebt;
    private float $baseLtDebt;
    private float $baseEquity;

    private float $revenueGrowth;
    private float $grossMargin;
    private float $opexPct;
    private float $daPct;
    private float $capexPct;
    private float $nwcPct;
    private float $taxRate;
    private float $terminalGrowth;
    private float $wacc;           // not used in statement build, but kept for DCF hand-off
    private float $newDebtAnnual = 0.0;
    private float $dividendPayout = 0.0;  // % of net income
    private float $shareIssuance = 0.0;   // absolute
    private int $horizon = 5;

    public static function fromArray(array $a): self
    {
        $s = new self();
        $s->baseRevenue     = (float)($a['base_revenue'] ?? 0);
        $s->baseCogsPct     = (float)($a['base_cogs_pct'] ?? 0.6);
        $s->baseOpexPct     = (float)($a['base_opex_pct'] ?? 0.2);
        $s->baseDaPct       = (float)($a['base_da_pct'] ?? 0.03);
        $s->baseInterestRate= (float)($a['base_interest_rate'] ?? 0.05);
        $s->baseTaxRate     = (float)($a['base_tax_rate'] ?? 0.25);

        $s->baseCash        = (float)($a['base_cash'] ?? 0);
        $s->baseAr          = (float)($a['base_ar'] ?? 0);
        $s->baseInventory   = (float)($a['base_inventory'] ?? 0);
        $s->basePpeNet      = (float)($a['base_ppe_net'] ?? 0);
        $s->baseAp          = (float)($a['base_ap'] ?? 0);
        $s->baseStDebt      = (float)($a['base_st_debt'] ?? 0);
        $s->baseLtDebt      = (float)($a['base_lt_debt'] ?? 0);
        $s->baseEquity      = (float)($a['base_equity'] ?? 0);

        $s->revenueGrowth   = (float)($a['revenue_growth'] ?? 0.03);
        $s->grossMargin     = (float)($a['gross_margin'] ?? 0.4);
        $s->opexPct         = (float)($a['opex_pct'] ?? 0.2);
        $s->daPct           = (float)($a['da_pct'] ?? 0.03);
        $s->capexPct        = (float)($a['capex_pct'] ?? 0.04);
        $s->nwcPct          = (float)($a['nwc_pct'] ?? 0.01);
        $s->taxRate         = (float)($a['tax_rate'] ?? 0.25);
        $s->terminalGrowth  = (float)($a['terminal_growth'] ?? 0.025);
        $s->wacc            = (float)($a['wacc'] ?? 0.09);
        $s->newDebtAnnual   = (float)($a['new_debt_annual'] ?? 0);
        $s->dividendPayout  = (float)($a['dividend_payout'] ?? 0);
        $s->shareIssuance   = (float)($a['share_issuance'] ?? 0);
        $s->horizon         = (int)($a['horizon'] ?? 5);
        return $s;
    }

    public function getBaseRevenue(): float { return $this->baseRevenue; }
    public function getBaseCogsPct(): float { return $this->baseCogsPct; }
    public function getBaseOpexPct(): float { return $this->baseOpexPct; }
    public function getBaseDaPct(): float { return $this->baseDaPct; }
    public function getBaseInterestRate(): float { return $this->baseInterestRate; }
    public function getBaseTaxRate(): float { return $this->baseTaxRate; }
    public function getBaseCash(): float { return $this->baseCash; }
    public function getBaseAr(): float { return $this->baseAr; }
    public function getBaseInventory(): float { return $this->baseInventory; }
    public function getBasePpeNet(): float { return $this->basePpeNet; }
    public function getBaseAp(): float { return $this->baseAp; }
    public function getBaseStDebt(): float { return $this->baseStDebt; }
    public function getBaseLtDebt(): float { return $this->baseLtDebt; }
    public function getBaseEquity(): float { return $this->baseEquity; }
    public function getRevenueGrowth(): float { return $this->revenueGrowth; }
    public function getGrossMargin(): float { return $this->grossMargin; }
    public function getOpexPct(): float { return $this->opexPct; }
    public function getDaPct(): float { return $this->daPct; }
    public function getCapexPct(): float { return $this->capexPct; }
    public function getNwcPct(): float { return $this->nwcPct; }
    public function getTaxRate(): float { return $this->taxRate; }
    public function getTerminalGrowth(): float { return $this->terminalGrowth; }
    public function getWacc(): float { return $this->wacc; }
    public function getNewDebtAnnual(): float { return $this->newDebtAnnual; }
    public function getDividendPayout(): float { return $this->dividendPayout; }
    public function getShareIssuance(): float { return $this->shareIssuance; }
    public function getHorizon(): int { return $this->horizon; }
}
