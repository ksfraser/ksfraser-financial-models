<?php

namespace Ksfraser\Financial\ThreeStatement;

class PeriodRow
{
    private int $year;
    private float $revenue;
    private float $cogs;
    private float $grossProfit;
    private float $opex;
    private float $da;
    private float $ebitda;
    private float $ebit;
    private float $interest;
    private float $tax;
    private float $netIncome;
    private float $cash;
    private float $ar;
    private float $inventory;
    private float $ppeNet;
    private float $totalAssets;
    private float $ap;
    private float $stDebt;
    private float $ltDebt;
    private float $equity;
    private float $totalLiabEquity;
    private float $operatingCf;
    private float $investingCf;
    private float $financingCf;
    private float $netChangeCash;
    private float $beginningCash;
    private float $endingCash;
    private float $sharesOutstanding;

    public static function fromArray(int $year, array $row): self
    {
        $s = new self();
        $s->year = $year;
        foreach ($row as $k => $v) {
            if (property_exists($s, $k)) {
                $s->$k = (float)$v;
            }
        }
        return $s;
    }

    public function getYear(): int { return $this->year; }
    public function getRevenue(): float { return $this->revenue; }
    public function getCogs(): float { return $this->cogs; }
    public function getGrossProfit(): float { return $this->grossProfit; }
    public function getOpex(): float { return $this->opex; }
    public function getDa(): float { return $this->da; }
    public function getEbitda(): float { return $this->ebitda; }
    public function getEbit(): float { return $this->ebit; }
    public function getInterest(): float { return $this->interest; }
    public function getTax(): float { return $this->tax; }
    public function getNetIncome(): float { return $this->netIncome; }
    public function getCash(): float { return $this->cash; }
    public function getAr(): float { return $this->ar; }
    public function getInventory(): float { return $this->inventory; }
    public function getPpeNet(): float { return $this->ppeNet; }
    public function getTotalAssets(): float { return $this->totalAssets; }
    public function getAp(): float { return $this->ap; }
    public function getStDebt(): float { return $this->stDebt; }
    public function getLtDebt(): float { return $this->ltDebt; }
    public function getEquity(): float { return $this->equity; }
    public function getTotalLiabEquity(): float { return $this->totalLiabEquity; }
    public function getOperatingCf(): float { return $this->operatingCf; }
    public function getInvestingCf(): float { return $this->investingCf; }
    public function getFinancingCf(): float { return $this->financingCf; }
    public function getNetChangeCash(): float { return $this->netChangeCash; }
    public function getBeginningCash(): float { return $this->beginningCash; }
    public function getEndingCash(): float { return $this->endingCash; }
    public function getSharesOutstanding(): float { return $this->sharesOutstanding; }

    public function toArray(): array {
        return get_object_vars($this);
    }
}
