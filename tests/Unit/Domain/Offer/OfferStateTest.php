<?php

namespace Tests\Unit\Domain\Offer;

use App\Domain\Offer\OfferState;
use PHPUnit\Framework\TestCase;

class OfferStateTest extends TestCase
{
    public function test_offer_state_has_correct_values(): void
    {
        $this->assertEquals('draft', OfferState::DRAFT->value);
        $this->assertEquals('published', OfferState::PUBLISHED->value);
        $this->assertEquals('hidden', OfferState::HIDDEN->value);
    }

    public function test_offer_state_labels(): void
    {
        $this->assertEquals('Brouillon', OfferState::DRAFT->label());
        $this->assertEquals('Publié', OfferState::PUBLISHED->label());
        $this->assertEquals('Masqué', OfferState::HIDDEN->label());
    }

    public function test_offer_state_values(): void
    {
        $values = OfferState::values();
        $this->assertContains('draft', $values);
        $this->assertContains('published', $values);
        $this->assertContains('hidden', $values);
    }
}
