<?php
// Name: Kleku Jeffrey | Student ID: 22451517 | Question 2
declare(strict_types=1);

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return sprintf('%s (%s) - GHS %.2f', $this->name, $this->getSku(), $this->price);
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('Discount must be from 0 to 100');
        }
        $this->price -= $this->price * $percent / 100;
    }
}
