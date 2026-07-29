<?php

namespace Ksfraser\Financial\Dcf;

use Ksfraser\Financial\Exception\CalculationException;

class DcfEngine
{
    /**
     * Run a 5-year DCF from validated assumptions.
     *
     * @throws CalculationException
     */
    public function run(Assumptions $a): Result
    {
        $revenue = $a->getBaseRevenue();
        $fcfs = [];
        $pvFcfs = [];
        $sumPvFcf = 0.0;

        for ($year = 1; $year <= 5; $year++) {
            $revenue *= (1 + $a->getRevenueCagr());
            $ebit = $revenue * ($a->getEbitdaMargin() - $a->getDaPct());
            $nopat = $ebit * (1 - $a->getTaxRate());
            $fcf = $nopat + ($revenue * $a->getDaPct()) - ($revenue * $a->getCapexPct()) - ($revenue * $a->getNwcPct());
            $fcfs[$year] = $fcf;
            $pv = $fcf / pow(1 + $a->getWacc(), $year);
            $pvFcfs[$year] = $pv;
            $sumPvFcf += $pv;
        }

        if ($fcfs[5] <= 0) {
            $terminalValue = 0.0;
        } else {
            $terminalValue = $fcfs[5] * (1 + $a->getTerminalGrowth()) / ($a->getWacc() - $a->getTerminalGrowth());
        }
        $pvTerminal = $terminalValue / pow(1 + $a->getWacc(), 5);

        $enterpriseValue = $sumPvFcf + $pvTerminal;
        $equityValue = $enterpriseValue - $a->getNetDebt();
        $intrinsicPerShare = $a->getSharesOutstanding() > 0 ? ($equityValue / $a->getSharesOutstanding()) : 0.0;

        $upsidePct = null;
        if ($a->getCurrentPrice() > 0) {
            $upsidePct = (($intrinsicPerShare / $a->getCurrentPrice()) - 1.0) * 100.0;
        }

        $recommendation = 'N/A';
        if ($currentPrice > 0) {
            $upsidePct = (($intrinsicPerShare / $currentPrice) - 1.0) * 100.0;
            if ($upsidePct > 20) $recommendation = 'Strong Buy';
            elseif ($upsidePct > 5) $recommendation = 'Buy';
            elseif ($upsidePct > -10) $recommendation = 'Hold';
            elseif ($upsidePct > -20) $recommendation = 'Sell';
            else $recommendation = 'Strong Sell';
        }

        return Result::create(
            $fcfs, $pvFcfs, $sumPvFcf, $terminalValue, $pvTerminal,
            $enterpriseValue, $equityValue, $intrinsicPerShare, $upsidePct ?? null, $recommendation
        );
    }
}
