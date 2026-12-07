<?php

namespace Tests\Unit;

use App\Services\OrderFulfillmentService;
use App\Services\SaleCommissionService;
use Illuminate\Support\Collection;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class OrderFulfillmentStatusTest extends TestCase
{
    public static function cases(): array
    {
        return [
            'nada despachado' => [['pending', 'pending'], 'paid'],
            'algo en preparación' => [['preparing', 'pending'], 'processing'],
            'uno enviado, otro pendiente' => [['shipped', 'pending'], 'processing'],
            'todo enviado' => [['shipped', 'shipped'], 'shipped'],
            'enviado y entregado' => [['shipped', 'delivered'], 'shipped'],
            'todo entregado' => [['delivered', 'delivered'], 'completed'],
        ];
    }

    #[DataProvider('cases')]
    public function test_order_status_is_derived_from_its_items(array $itemStatuses, string $expected): void
    {
        $service = new OrderFulfillmentService(new SaleCommissionService());
        $items = new Collection(array_map(fn ($status) => (object) ['fulfillment_status' => $status], $itemStatuses));

        $this->assertSame($expected, $service->deriveOrderStatus($items));
    }
}
