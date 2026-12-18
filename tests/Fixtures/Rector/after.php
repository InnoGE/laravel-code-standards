<?php

use Illuminate\Support\Str;

Str::trim($a, '/');
array_map(Str::trim(...), $a);
Str::replace('a', 'b', $a);
Str::contains($a, 'b');

mb_strlen($a);
substr($a, strlen($b));
str_contains($a, $b);
str_repeat(times: 2, string: 'x');
str_replace('a', 'b', $a, $count);
str_pad($a, 3, '0', STR_PAD_LEFT);

enum UnitDriver: string
{
    public const DEFAULT = self::Months;

    case Months = 'months';
    case Years = 'years';
    case Patients = 'patients';
    case Sites = 'sites';

    public function isTime(): bool
    {
        return match ($this) {
            self::Months, self::Years => true,
            self::Patients, self::Sites => false,
        };
    }

    public function isCount(): bool
    {
        return match ($this) {
            self::Months, self::Years => false,
            self::Patients, self::Sites => true,
        };
    }

    public function isPeople(): bool
    {
        return match ($this) {
            self::Patients, self::Sites => true,
            self::Months, self::Years => false,
        };
    }

    public function isDefault(): bool
    {
        return in_array($this, [self::DEFAULT, self::Years], true);
    }

    public function isKnown(): bool
    {
        return in_array($this, self::cases(), true);
    }

    public function isNotPeople(): bool
    {
        return match ($this) {
            self::Patients, self::Sites => false,
            self::Months, self::Years => true,
        };
    }

    public function isDefaultOrYears(): bool
    {
        return $this === self::DEFAULT || $this === self::Years;
    }

    public function isNothing(): bool
    {
        return in_array($this, [], true);
    }

    public function isLogged(): bool
    {
        return in_array($this, [self::Months], $this->log());
    }

    public function anonymous(): bool
    {
        return (new class
        {
            public const Months = 1;

            public function check(): bool
            {
                return in_array($this, [self::Months], true);
            }
        })->check();
    }

    public function label(): string
    {
        if (in_array($this, [self::Months], true)) {
            return 'time';
        }

        return $this === self::Months || $this === self::Years ? 'time' : 'count';
    }
}
