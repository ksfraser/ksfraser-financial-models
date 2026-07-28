<?php

namespace Ksfraser\Financial\Forecast;

class Comparator
{
    /**
     * @param \Ksfraser\Financial\ThreeStatement\PeriodRow[] $forecast
     * @param \Ksfraser\Financial\ThreeStatement\PeriodRow[] $budget
     * @return array { income: [], balance: [], cashflow: [] }
     */
    public static function compare(array $forecast, array $budget): array
    {
        $metrics = [
            'revenue', 'gross_profit', 'opex', 'ebitda', 'ebit', 'interest',
            'tax', 'net_income', 'total_assets', 'equity',
            'operating_cf', 'investing_cf', 'financing_cf', 'net_change_cash', 'ending_cash'
        ];
        $sections = ['income' => ['revenue','cogs','gross_profit','opex','da','ebitda','ebit','interest','tax','net_income'], 'balance' => ['cash','ar','inventory','ppe_net','total_assets','ap','st_debt','lt_debt','equity','total_liab_equity'], 'cashflow' => ['operating_cf','investing_cf','financing_cf','net_change_cash','ending_cash']];

        $out = [];
        foreach ($sections as $sec => $fields) {
            $out[$sec] = [];
            foreach ($fields as $m) {
                foreach ($forecast as $yr => $row) {
                    $fb = $row->{'get'.ucfirst($m)}();
                    $bb = $budget[$yr]->{'get'.ucfirst($m)}() ?? 0.0;
                    $var = $fb - $bb;
                    $pct = $bb != 0 ? ($var / abs($bb)) * 100.0 : null;
                    $out[$sec][$yr][$m] = ['forecast' => $fb, 'budget' => $bb, 'variance_abs' => $var, 'variance_pct' => $pct];
                }
            }
        }
        return $out;
    }
}
