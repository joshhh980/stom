<?php

namespace Tests\Unit;

use App\Http\Requests\SaveSaleRequest;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class SaveSaleRequestTest extends TestCase
{
    public function test_sale_quantity_must_be_a_whole_positive_tablet_count(): void
    {
        $quantityRules = (new SaveSaleRequest())->rules();

        $fractionalQuantity = Validator::make(
            ['qty' => [1.5]],
            ['qty' => $quantityRules['qty'], 'qty.*' => $quantityRules['qty.*']]
        );
        $wholeQuantity = Validator::make(
            ['qty' => ['2']],
            ['qty' => $quantityRules['qty'], 'qty.*' => $quantityRules['qty.*']]
        );

        $this->assertTrue($fractionalQuantity->fails());
        $this->assertFalse($wholeQuantity->fails());
    }
}
