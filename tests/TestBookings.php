<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Client;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use PHPUnit\Framework\MockObject\MockObject;
use Doctrine\DBAL\Driver\PDOConnection;

class TestBookings extends TestCase
{
    private $client;

    protected function setUp(): void
    {
        $this->client = new Client();
    }

    public function testGetBookings()
    {
        $pdoMock = $this->createMock(PDOConnection::class);
        $pdoMock->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM bookings')
            ->willReturn($pdoMock);

        $pdoMock->expects($this->once())
            ->method('execute')
            ->willReturn([]);

        $pdoMock->expects($this->once())
            ->method('fetchAll')
            ->willReturn([]);

        $this->client->request('GET', '/bookings');
        $response = $this->client->getResponse();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testPostBooking()
    {
        $pdoMock = $this->createMock(PDOConnection::class);
        $pdoMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO bookings (name, email, phone) VALUES (?, ?, ?)')
            ->willReturn($pdoMock);

        $pdoMock->expects($this->once())
            ->method('execute')
            ->with('John Doe', 'john@example.com', '1234567890')
            ->willReturn(true);

        $request = new Request([], [], [], [], [], json_encode(['name' => 'John Doe', 'email' => 'john@example.com', 'phone' => '1234567890']));
        $request->headers->set('Content-Type', 'application/json');
        $this->client->request('POST', '/bookings', $request);
        $response = $this->client->getResponse();
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testPutBooking()
    {
        $pdoMock = $this->createMock(PDOConnection::class);
        $pdoMock->expects($this->once())
            ->method('prepare')
            ->with('UPDATE bookings SET name = ?, email = ?, phone = ? WHERE id = ?')
            ->willReturn($pdoMock);

        $pdoMock->expects($this->once())
            ->method('execute')
            ->with('John Doe', 'john@example.com', '1234567890', 1)
            ->willReturn(true);

        $request = new Request([], [], [], [], [], json_encode(['name' => 'John Doe', 'email' => 'john@example.com', 'phone' => '1234567890']));
        $request->headers->set('Content-Type', 'application/json');
        $this->client->request('PUT', '/bookings/1', $request);
        $response = $this->client->getResponse();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testDeleteBooking()
    {
        $pdoMock = $this->createMock(PDOConnection::class);
        $pdoMock->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM bookings WHERE id = ?')
            ->willReturn($pdoMock);

        $pdoMock->expects($this->once())
            ->method('execute')
            ->with(1)
            ->willReturn(true);

        $this->client->request('DELETE', '/bookings/1');
        $response = $this->client->getResponse();
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


This test file uses the `Client` class from Symfony to simulate HTTP requests to the API. It uses the `createMock` method from PHPUnit to create mock objects for the PDO connection. The `expects` method is used to define the expected behavior of the mock objects.

The `testGetBookings` method tests the GET request to retrieve all bookings. The `testPostBooking` method tests the POST request to create a new booking. The `testPutBooking` method tests the PUT request to update an existing booking. The `testDeleteBooking` method tests the DELETE request to delete a booking.

Each test method sends a request to the API, checks the status code and content type of the response, and asserts that the expected behavior was executed on the mock object.