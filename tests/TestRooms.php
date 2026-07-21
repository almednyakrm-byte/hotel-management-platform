<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\RoomsController;
use App\Repository\RoomRepository;
use App\Service\RoomService;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\SerializerInterface;

class TestRooms extends TestCase
{
    private $roomsController;
    private $roomRepository;
    private $roomService;
    private $serializer;

    protected function setUp(): void
    {
        $this->roomRepository = $this->createMock(RoomRepository::class);
        $this->roomService = $this->createMock(RoomService::class);
        $this->serializer = $this->createMock(SerializerInterface::class);
        $this->roomsController = new RoomsController($this->roomRepository, $this->roomService, $this->serializer);
    }

    public function testGetRooms(): void
    {
        $expectedResponse = new JsonResponse(['rooms' => []]);
        $this->roomRepository->expects($this->once())
            ->method('findAll')
            ->willReturn([]);
        $this->roomService->expects($this->once())
            ->method('serializeRooms')
            ->with([])
            ->willReturn([]);
        $this->serializer->expects($this->once())
            ->method('serialize')
            ->with([], 'json')
            ->willReturn(json_encode([]));
        $response = $this->roomsController->getRooms();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetRoom(): void
    {
        $expectedResponse = new JsonResponse(['room' => []]);
        $this->roomRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn([]);
        $this->roomService->expects($this->once())
            ->method('serializeRoom')
            ->with([])
            ->willReturn([]);
        $this->serializer->expects($this->once())
            ->method('serialize')
            ->with([], 'json')
            ->willReturn(json_encode([]));
        $response = $this->roomsController->getRoom(1);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreateRoom(): void
    {
        $expectedResponse = new JsonResponse(['room' => []]);
        $roomData = ['name' => 'Room 1', 'description' => 'Room 1 description'];
        $this->roomService->expects($this->once())
            ->method('createRoom')
            ->with($roomData)
            ->willReturn([]);
        $this->roomRepository->expects($this->once())
            ->method('save')
            ->with([])
            ->willReturn([]);
        $this->serializer->expects($this->once())
            ->method('serialize')
            ->with([], 'json')
            ->willReturn(json_encode([]));
        $request = new Request([], [], ['room' => $roomData]);
        $response = $this->roomsController->createRoom($request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdateRoom(): void
    {
        $expectedResponse = new JsonResponse(['room' => []]);
        $roomData = ['name' => 'Room 1', 'description' => 'Room 1 description'];
        $this->roomRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn([]);
        $this->roomService->expects($this->once())
            ->method('updateRoom')
            ->with(1, $roomData)
            ->willReturn([]);
        $this->roomRepository->expects($this->once())
            ->method('save')
            ->with([])
            ->willReturn([]);
        $this->serializer->expects($this->once())
            ->method('serialize')
            ->with([], 'json')
            ->willReturn(json_encode([]));
        $request = new Request([], [], ['room' => $roomData]);
        $response = $this->roomsController->updateRoom(1, $request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDeleteRoom(): void
    {
        $expectedResponse = new JsonResponse(['message' => 'Room deleted successfully']);
        $this->roomRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn([]);
        $this->roomRepository->expects($this->once())
            ->method('remove')
            ->with([])
            ->willReturn([]);
        $this->roomRepository->expects($this->once())
            ->method('flush')
            ->willReturn([]);
        $response = $this->roomsController->deleteRoom(1);
        $this->assertEquals($expectedResponse, $response);
    }
}


This test file covers the following scenarios:

1. `testGetRooms`: Tests the `getRooms` method of the `RoomsController` class, which retrieves all rooms from the database and returns them in JSON format.
2. `testGetRoom`: Tests the `getRoom` method of the `RoomsController` class, which retrieves a single room from the database by ID and returns it in JSON format.
3. `testCreateRoom`: Tests the `createRoom` method of the `RoomsController` class, which creates a new room in the database and returns it in JSON format.
4. `testUpdateRoom`: Tests the `updateRoom` method of the `RoomsController` class, which updates an existing room in the database and returns it in JSON format.
5. `testDeleteRoom`: Tests the `deleteRoom` method of the `RoomsController` class, which deletes a room from the database and returns a success message.

Note that this test file uses the `createMock` method to create mock objects for the `RoomRepository` and `RoomService` classes, which are used by the `RoomsController` class. The `expects` method is used to specify the expected behavior of the mock objects, and the `willReturn` method is used to specify the expected return value of the mock objects.