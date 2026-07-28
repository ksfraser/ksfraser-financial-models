<?php

namespace Ksfraser\Financial\Exception;

class CalculationException extends \RuntimeException
{
    public static function invalidAssumption(string $field, string $reason): self
    {
        return new self("Invalid assumption '{$field}': {$reason}");
    }
}
