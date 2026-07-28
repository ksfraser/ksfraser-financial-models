<?php

namespace Ksfraser\Financial\ThreeStatement;

use Ksfraser\Financial\Exception\CalculationException;

class ForecastEngine
{
    /**
     * @return PeriodRow[] indexed by year (1..N)
     */
    public function project(Assumptions $a): array
    {
        $rows = [];
        $prevIs = null;
        $prevBs = null;
        $prevCf = null;

        for ($year = 1; $year <= $a->getHorizon(); $year++) {
            // Income statement
            $revenue       = $prevIs ? $prevIs['revenue'] * (1 + $a->getRevenueGrowth()) : $a->getBaseRevenue();
            $cogs          = $revenue * (1 - $a->getGrossMargin());
            $grossProfit   = $revenue - $cogs;
            $opex          = $revenue * $a->getOpexPct();
            $da            = $revenue * $a->getDaPct();
            $ebitda        = $grossProfit - $opex;
            $ebit          = $ebitda - $da;
            $interest      = ($prevBs ? $prevBs['st_debt'] + $prevBs['lt_debt'] : ($a->getBaseStDebt() + $a->getBaseLtDebt())) * $a->getBaseInterestRate();
            $ebt           = $ebit - $interest;
            $tax           = $ebt > 0 ? $ebt * $a->getTaxRate() : 0.0;
            $netIncome     = $ebt - $tax;

            // Balance sheet
            $ar            = $revenue * $a->getNwcPct();
            $inventory     = $revenue * $a->getNwcPct();
            $beginningCash = $prevCf ? $prevCf['ending_cash'] : $a->getBaseCash();
            $cash          = $beginningCash; // cash from CF feeds next year, not current year to avoid circularity
            $ppeNet        = $prevBs ? $prevBs['ppe_net'] + ($revenue * $a->getCapexPct()) - $da : $a->getBasePpeNet() + ($revenue * $a->getCapexPct()) - $da;
            $totalAssets   = $cash + $ar + $inventory + $ppeNet;
            $ap            = $cogs * $a->getNwcPct();
            $stDebt        = $prevBs ? max(0, $prevBs['st_debt'] - ($prevBs['st_debt'] * 0.1)) : $a->getBaseStDebt(); // 10% repayment
            $ltDebt        = $prevBs ? $prevBs['lt_debt'] + $a->getNewDebtAnnual() : $a->getBaseLtDebt() + $a->getNewDebtAnnual();
            $equity        = $prevBs ? $prevBs['equity'] + $netIncome - ($netIncome * $a->getDividendPayout()) + $a->getShareIssuance() : $a->getBaseEquity() + $netIncome + $a->getShareIssuance();
            $totalLiabEquity = ($stDebt + $ltDebt) + $equity;

            // Cash flow
            $nwc           = $ar + $inventory - $ap;
            $prevNwc       = $prevBs ? ($prevBs['ar'] + $prevBs['inventory'] - $prevBs['ap']) : ($a->getBaseAr() + $a->getBaseInventory() - $a->getBaseAp());
            $nwcChange     = $nwc - $prevNwc;
            $operatingCf   = $netIncome + $da - $nwcChange;
            $investingCf   = -($revenue * $a->getCapexPct());
            $dividends     = -($netIncome * $a->getDividendPayout());
            $financingCf   = $dividends + $a->getNewDebtAnnual() + $a->getShareIssuance();
            $netChangeCash = $operatingCf + $investingCf + $financingCf;
            $endingCash    = $beginningCash + $netChangeCash;

            $rows[$year] = PeriodRow::fromArray($year, [
                'revenue' => $revenue, 'cogs' => $cogs, 'gross_profit' => $grossProfit,
                'opex' => $opex, 'da' => $da, 'ebitda' => $ebitda, 'ebit' => $ebit,
                'interest' => $interest, 'tax' => $tax, 'net_income' => $netIncome,
                'cash' => $cash, 'ar' => $ar, 'inventory' => $inventory, 'ppe_net' => $ppeNet,
                'total_assets' => $totalAssets, 'ap' => $ap, 'st_debt' => $stDebt,
                'lt_debt' => $ltDebt, 'equity' => $equity, 'total_liab_equity' => $totalLiabEquity,
                'operating_cf' => $operatingCf, 'investing_cf' => $investingCf, 'financing_cf' => $financingCf,
                'net_change_cash' => $netChangeCash, 'beginning_cash' => $beginningCash, 'ending_cash' => $endingCash,
                'shares_outstanding' => $a->getBaseRevenue() > 0 ? (max(1, (int)($a->getBaseRevenue() / 0.01))) : 1, // placeholder
            ]);

            $prevIs = $rows[$year]->toArray();
            $prevBs = $rows[$year]->toArray();
            $prevCf = $rows[$year]->toArray();
        }

        return $rows;
    }
}
