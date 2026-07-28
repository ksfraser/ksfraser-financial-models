<?php

namespace Ksfraser\Financial\Forecast;

class Bridge
{
    /**
     * Create a new "budget" run cloned from a forecast run.
     *
     * @return array same shape as ForecastEngine::project()
     */
    public static function createBudgetFromForecast(array $forecastRows, string $nameSuffix = '_budget'): array
    {
        $budget = [];
        foreach ($forecastRows as $yr => $row) {
            $arr = $row->toArray();
            $arr['notes'] = $nameSuffix;
            $budget[$yr] = \Ksfraser\Financial\ThreeStatement\PeriodRow::fromArray($yr, $arr);
        }
        return $budget;
    }
}
