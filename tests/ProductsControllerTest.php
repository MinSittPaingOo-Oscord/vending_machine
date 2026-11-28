<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Transaction.php';
require_once __DIR__ . '/../controllers/ProductsController.php';

class ProductsControllerTest extends TestCase {
    private $productMock;
    private $transactionMock;
    private ProductsController $controller;

    protected function setUp(): void {
        $this->productMock = $this->createMock(Product::class);
        $this->transactionMock = $this->createMock(Transaction::class);

        $this->controller = new ProductsController(
            $this->productMock,
            $this->transactionMock,
            null
        );
    }

    public function testIndexReturnsAllProducts(): void {
        $fakeProducts = [
            ['productID' => 1, 'name' => 'Coke', 'price' => 3.99, 'quantityAvailable' => 20],
            ['productID' => 2, 'name' => 'Pepsi', 'price' => 6.885, 'quantityAvailable' => 15],
        ];

        $this->productMock
            ->expects($this->once())
            ->method('getAll')
            ->willReturn($fakeProducts);

        $result = $this->controller->index();

        $this->assertCount(2, $result);
        $this->assertSame('Coke', $result[0]['name']);
    }

    public function testShowReturnsProductWhenFound(): void {
        $fakeProduct = ['productID' => 1, 'name' => 'Coke', 'price' => 3.99, 'quantityAvailable' => 20];

        $this->productMock
            ->expects($this->once())
            ->method('getById')
            ->with(1)
            ->willReturn($fakeProduct);

        $result = $this->controller->show(1);

        $this->assertTrue($result['success']);
        $this->assertSame('Coke', $result['data']['name']);
    }

    public function testShowReturnsErrorWhenNotFound(): void {
        $this->productMock
            ->expects($this->once())
            ->method('getById')
            ->with(999)
            ->willReturn(false);

        $result = $this->controller->show(999);

        $this->assertFalse($result['success']);
        $this->assertSame('Product not found.', $result['message']);
    }


    public function testStoreSucceedsWithValidData(): void {
        $this->productMock
            ->expects($this->once())
            ->method('create')
            ->with('Water', 0.5, 50)
            ->willReturn(true);

        $result = $this->controller->store('Water', 0.5, 50);

        $this->assertTrue($result['success']);
        $this->assertSame('Product created successfully.', $result['message']);
    }

    public function testStoreFailsWithInvalidData(): void {

        $this->productMock->expects($this->never())->method('create');

        $emptyName = $this->controller->store('   ', 1.5, 10);
        $zeroPrice = $this->controller->store('Juice', 0, 10);
        $negativeQty = $this->controller->store('Juice', 1.5, -3);

        $this->assertFalse($emptyName['success']);
        $this->assertFalse($zeroPrice['success']);
        $this->assertFalse($negativeQty['success']);
    }


    public function testUpdateSucceedsWhenProductExists(): void {
        $this->productMock
            ->expects($this->once())
            ->method('getById')
            ->with(1)
            ->willReturn(['productID' => 1, 'name' => 'Coke', 'price' => 3.99, 'quantityAvailable' => 20]);

        $this->productMock
            ->expects($this->once())
            ->method('update')
            ->with(1, 'Coke Zero', 4.25, 25)
            ->willReturn(true);

        $result = $this->controller->update(1, 'Coke Zero', 4.25, 25);

        $this->assertTrue($result['success']);
    }

    public function testUpdateFailsWhenProductNotFound(): void {
        $this->productMock->method('getById')->with(999)->willReturn(false);
        $this->productMock->expects($this->never())->method('update');

        $result = $this->controller->update(999, 'Ghost Drink', 2.0, 5);

        $this->assertFalse($result['success']);
        $this->assertSame('Product not found.', $result['message']);
    }

    // --- DELETE TESTS ---

    public function testDestroySucceedsWhenProductExists(): void {
        $this->productMock->method('getById')->with(1)->willReturn(['productID' => 1]);
        $this->productMock->expects($this->once())->method('delete')->with(1)->willReturn(true);

        $result = $this->controller->destroy(1);

        $this->assertTrue($result['success']);
    }

    public function testDestroyFailsWhenProductNotFound(): void {
        $this->productMock->method('getById')->with(999)->willReturn(false);
        $this->productMock->expects($this->never())->method('delete');

        $result = $this->controller->destroy(999);

        $this->assertFalse($result['success']);
    }

    // --- PURCHASE TESTS (NORMAL + EDGE CASES) ---

    public function testPurchaseSucceedsUpdatesStockAndLogsTransaction(): void {
        $this->productMock
            ->expects($this->once())
            ->method('getById')
            ->with(2)
            ->willReturn([
                'productID'         => 2,
                'name'              => 'Pepsi',
                'price'             => 6.885,
                'quantityAvailable' => 10,
            ]);

        // Expect stock to drop from 10 to 7
        $this->productMock
            ->expects($this->once())
            ->method('update')
            ->with(2, 'Pepsi', 6.885, 7)
            ->willReturn(true);

        $this->transactionMock
            ->expects($this->once())
            ->method('create')
            ->with(2, 5, 3, 6.885)
            ->willReturn(true);

        $result = $this->controller->purchase(2, 5, 3);

        $this->assertTrue($result['success']);
        $this->assertEqualsWithDelta(20.655, $result['data']['totalAmount'], 0.0001);
        $this->assertSame(7, $result['data']['remaining']);
    }

    public function testPurchaseFailsWhenQuantityIsZeroOrNegative(): void {
        $this->productMock->expects($this->never())->method('getById');

        $result = $this->controller->purchase(1, 5, 0);

        $this->assertFalse($result['success']);
        $this->assertSame('Quantity must be at least 1.', $result['message']);
    }

    public function testPurchaseFailsWhenStockIsInsufficient(): void {
        $this->productMock
            ->method('getById')
            ->with(1)
            ->willReturn([
                'productID'         => 1,
                'name'              => 'Coke',
                'price'             => 3.99,
                'quantityAvailable' => 2,
            ]);

        $this->productMock->expects($this->never())->method('update');
        $this->transactionMock->expects($this->never())->method('create');

        $result = $this->controller->purchase(1, 5, 5);

        $this->assertFalse($result['success']);
        $this->assertSame('Insufficient stock available.', $result['message']);
    }
}