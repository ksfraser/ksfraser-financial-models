<?php

namespace Ksfraser\Financial\Dcf;

class Result
{
    private array $fcfs = [];
    private array $pvFcfs = [];
    private float $sumPvFcf = 0.0;
    private float $terminalValue = 0.0;
    private float $pvTerminal = 0.0;
    private float $enterpriseValue = 0.0;
    private float $equityValue = 0.0;
    private float $intrinsicPerShare = 0.0;
    private ?float $upsidePct = null;
    private string $recommendation = 'N/A';

    public static function create(
        array $fcfs, array $pvFcfs, float $sumPvFcf, float $terminalValue,
        float $pvTerminal, float $enterpriseValue, float $equityValue,
        float $intrinsicPerShare, ?float $upsidePct, string $recommendation
    ): self {
        $r = new self();
        $r->fcfs = $fcfs;
        $r->pvFcfs = $pvFcfs;
        $r->sumPvFcf = $sumPvFcf;
        $r->terminalValue = $terminalValue;
        $r->pvTerminal = $pvTerminal;
        $r->enterpriseValue = $enterpriseValue;
        $r->equityValue = $equityValue;
        $r->intrinsicPerShare = $intrinsicPerShare;
        $r->upsidePct = $upsidePct;
        $r->recommendation = $recommendation;
        return $r;
    }

    public function getFcf(int $year): float { return $this->fcfs[$year] ?? 0.0; }
    public function getPvFcf(int $year): float { return $this->pvFcfs[$year] ?? 0.0; }
    public function getSumPvFcf(): float { return $this->sumPvFcf; }
    public function getTerminalValue(): float { return $this->terminalValue; }
    public function getPvTerminal(): float { return $this->pvTerminal; }
    public function getEnterpriseValue(): float { return $this->enterpriseValue; }
    public function getEquityValue(): float { return $this->equityValue; }
    public function getIntrinsicPerShare(): float { return $this->intrinsicPerShare; }
    public function getUpsidePct(): ?float { return $this->upsidePct; }
    public function getRecommendation(): string { return $this->recommendation; }

    public function toArray(): array {
        $y = [];
        for ($i=1;$i<=5;$i++) $y["pv_fcf_{$i}"] = $this->getPvFcf($i);
        return [
            'fcf' => $this->fcfs,
            'pv_fcf' => $this->pvFcfs,
            'terminal_value' => $this->terminalValue,
            'pv_terminal' => $this->pvTerminal,
            'sum_pv_fcf' => $this->sumPvFcf,
            'enterprise_value' => $this->enterpriseValue,
            'equity_value' => $this->equityValue,
            'intrinsic_per_share' => $this->intrinsicPerShare,
            'upside_pct' => $this->upsidePct,
            'recommendation' => $this->recommendation,
        ] + $y;
    }
}
