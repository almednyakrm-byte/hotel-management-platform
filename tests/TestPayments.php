<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\PaymentsController;
use App\Repository\PaymentsRepository;
use App\Entity\Payment;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

class TestPayments extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;
    private $router;
    private $tokenStorage;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(PaymentsRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->tokenStorage = $this->createMock(TokenStorageInterface::class);

        $this->controller = new PaymentsController(
            $this->repository,
            $this->entityManager,
            $this->router,
            $this->tokenStorage
        );
    }

    public function testGetPayments(): void
    {
        $expectedResponse = ['payments' => []];
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([]);

        $response = $this->controller->getPayments();
        $this->assertEquals($expectedResponse, $response->toArray());
    }

    public function testGetPayment(): void
    {
        $paymentId = 1;
        $expectedResponse = ['payment' => new Payment()];
        $this->repository->expects($this->once())
            ->method('find')
            ->with($paymentId)
            ->willReturn(new Payment());

        $response = $this->controller->getPayment($paymentId);
        $this->assertEquals($expectedResponse, $response->toArray());
    }

    public function testGetPaymentNotFound(): void
    {
        $paymentId = 1;
        $this->expectException(NotFoundHttpException::class);
        $this->repository->expects($this->once())
            ->method('find')
            ->with($paymentId)
            ->willReturn(null);

        $this->controller->getPayment($paymentId);
    }

    public function testCreatePayment(): void
    {
        $payment = new Payment();
        $expectedResponse = ['payment' => $payment];
        $this->repository->expects($this->once())
            ->method('save')
            ->with($payment)
            ->willReturn($payment);

        $request = new Request();
        $request->request->set('name', 'Test Payment');
        $request->request->set('amount', 10.99);

        $response = $this->controller->createPayment($request);
        $this->assertEquals($expectedResponse, $response->toArray());
    }

    public function testUpdatePayment(): void
    {
        $paymentId = 1;
        $payment = new Payment();
        $expectedResponse = ['payment' => $payment];
        $this->repository->expects($this->once())
            ->method('find')
            ->with($paymentId)
            ->willReturn($payment);
        $this->repository->expects($this->once())
            ->method('save')
            ->with($payment)
            ->willReturn($payment);

        $request = new Request();
        $request->request->set('name', 'Updated Test Payment');
        $request->request->set('amount', 11.99);

        $response = $this->controller->updatePayment($paymentId, $request);
        $this->assertEquals($expectedResponse, $response->toArray());
    }

    public function testUpdatePaymentNotFound(): void
    {
        $paymentId = 1;
        $this->expectException(NotFoundHttpException::class);
        $this->repository->expects($this->once())
            ->method('find')
            ->with($paymentId)
            ->willReturn(null);

        $request = new Request();
        $request->request->set('name', 'Updated Test Payment');
        $request->request->set('amount', 11.99);

        $this->controller->updatePayment($paymentId, $request);
    }

    public function testDeletePayment(): void
    {
        $paymentId = 1;
        $this->repository->expects($this->once())
            ->method('find')
            ->with($paymentId)
            ->willReturn(new Payment());
        $this->repository->expects($this->once())
            ->method('remove')
            ->with(new Payment());

        $response = $this->controller->deletePayment($paymentId);
        $this->assertEquals(['message' => 'Payment deleted successfully'], $response->toArray());
    }

    public function testDeletePaymentNotFound(): void
    {
        $paymentId = 1;
        $this->expectException(NotFoundHttpException::class);
        $this->repository->expects($this->once())
            ->method('find')
            ->with($paymentId)
            ->willReturn(null);

        $this->controller->deletePayment($paymentId);
    }
}