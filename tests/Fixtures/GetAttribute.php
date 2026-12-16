<?php

namespace InnoGE\CodeStandards\Tests\Fixtures;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model {}

class Dom
{
    public function getAttribute(string $name): string
    {
        return $name;
    }
}

trait ReadsOptionalRelation
{
    public function optional(): mixed
    {
        return $this->getAttribute('relation');
    }
}

class Order extends Model
{
    use ReadsOptionalRelation;
}

function read(Customer $customer, Dom $dom, string $key): void
{
    $customer->getAttribute('name');
    $customer->getAttribute($key);
    $customer->getAttribute('table');
    $dom->getAttribute('href');
}
