<?php

namespace Tests\Unit\Domain\Product;

use App\Domain\Product\ProductState;
use PHPUnit\Framework\TestCase;

class ProductStateTest extends TestCase
{
    public function test_product_state_values(): void
    {
        $this->assertEquals('draft', ProductState::DRAFT->value);
        $this->assertEquals('published', ProductState::PUBLISHED->value);
        $this->assertEquals('invisible', ProductState::INVISIBLE->value);
    }

    public function test_product_state_labels(): void
    {
        $this->assertEquals('Brouillon', ProductState::DRAFT->label());
        $this->assertEquals('Publié', ProductState::PUBLISHED->label());
        $this->assertEquals('Invisible', ProductState::INVISIBLE->label());
    }
}
