<?php

namespace App\Tests\Service;

use PHPUnit\Framework\TestCase;
use App\Service\ServicesService;
use App\Repository\ServicesRepository;
use App\Entity\Services;
use Mockery;
use Mockery\LegacyMockInterface;
use Mockery\MockInterface;
use PDO;

class TestServices extends TestCase
{
    private $servicesService;
    private $servicesRepository;

    protected function setUp(): void
    {
        $this->servicesRepository = Mockery::mock(ServicesRepository::class);
        $this->servicesService = new ServicesService($this->servicesRepository);
    }

    public function testGetServices(): void
    {
        $expectedResponse = [
            new Services('Service 1', 'Description 1'),
            new Services('Service 2', 'Description 2'),
        ];

        $this->servicesRepository
            ->shouldReceive('findAll')
            ->andReturn($expectedResponse);

        $response = $this->servicesService->getServices();

        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreateService(): void
    {
        $service = new Services('Service 1', 'Description 1');
        $expectedResponse = [
            'id' => 1,
            'name' => 'Service 1',
            'description' => 'Description 1',
        ];

        $this->servicesRepository
            ->shouldReceive('create')
            ->andReturn($expectedResponse);

        $response = $this->servicesService->createService($service);

        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdateService(): void
    {
        $service = new Services('Service 1', 'Description 1');
        $expectedResponse = [
            'id' => 1,
            'name' => 'Service 1',
            'description' => 'Description 1',
        ];

        $this->servicesRepository
            ->shouldReceive('update')
            ->andReturn($expectedResponse);

        $response = $this->servicesService->updateService(1, $service);

        $this->assertEquals($expectedResponse, $response);
    }

    public function testDeleteService(): void
    {
        $this->servicesRepository
            ->shouldReceive('delete')
            ->with(1)
            ->andReturn(true);

        $response = $this->servicesService->deleteService(1);

        $this->assertTrue($response);
    }
}