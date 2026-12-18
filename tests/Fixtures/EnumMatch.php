<?php

enum UnitDriver: string
{
    case Months = 'months';
    case Years = 'years';
    case Patients = 'patients';

    public function isTime(): bool
    {
        return in_array($this, [self::Months, self::Years], true);
    }

    public function isCount(): bool
    {
        return ! in_array($this, [self::Months, self::Years], true);
    }

    public function isListed(): bool
    {
        return in_array($this, self::cases(), true);
    }

    public function label(): string
    {
        if (in_array($this, [self::Months], true)) {
            return 'time';
        }

        return $this === self::Patients || self::Years === $this ? 'chain' : 'none';
    }

    public function isAny(): bool
    {
        return $this === self::Months || $this === self::Years || $this === self::Patients;
    }

    public function isMonths(string $value): bool
    {
        return $this === self::Months && in_array($value, ['a', 'b'], true);
    }

    public function isLoose(): bool
    {
        return $this == self::Months || $this == self::Years;
    }

    public function isMixed(bool $flag): bool
    {
        return $flag || $this === self::Months || $this === self::Years;
    }

    public function isMonthOrFlag(bool $flag): bool
    {
        return $flag || $this === self::Months;
    }

    public function anonymous(): bool
    {
        return (new class
        {
            /** @param  list<object>  $items */
            public function check(array $items): bool
            {
                return in_array($this, $items, true) || $this === self::Months || $this === self::Years;
            }
        })->check([]);
    }
}

final class Unit
{
    /** @param  list<object>  $units */
    public function isListed(array $units): bool
    {
        return in_array($this, $units, true);
    }
}
