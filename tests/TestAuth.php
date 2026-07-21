<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Models\User;
use App\Models\Login;
use App\Models\Registration;
use App\Services\AuthService;
use Mockery;
use Mockery\LegacyMockInterface;
use Mockery\MockInterface;
use PHPUnit\Framework\MockObject\MockObject;

class TestAuth extends TestCase
{
    /**
     * @var AuthService
     */
    private $authService;

    /**
     * @var LegacyMockInterface|MockObject|User
     */
    private $userMock;

    /**
     * @var LegacyMockInterface|MockObject|Login
     */
    private $loginMock;

    /**
     * @var LegacyMockInterface|MockObject|Registration
     */
    private $registrationMock;

    protected function setUp(): void
    {
        $this->userMock = Mockery::mock(User::class);
        $this->loginMock = Mockery::mock(Login::class);
        $this->registrationMock = Mockery::mock(Registration::class);
        $this->authService = new AuthService($this->userMock, $this->loginMock, $this->registrationMock);
    }

    public function testLoginSuccess()
    {
        // Mock user data
        $userData = [
            'username' => 'test_user',
            'password' => 'test_password',
        ];

        // Mock user object
        $this->userMock->shouldReceive('find')->with($userData['username'])->andReturn($this->userMock);

        // Mock login method
        $this->loginMock->shouldReceive('login')->with($userData['username'], $userData['password'])->andReturn(true);

        // Call login method
        $result = $this->authService->login($userData['username'], $userData['password']);

        // Assert result
        $this->assertTrue($result);
    }

    public function testLoginFailure()
    {
        // Mock user data
        $userData = [
            'username' => 'test_user',
            'password' => 'test_password',
        ];

        // Mock user object
        $this->userMock->shouldReceive('find')->with($userData['username'])->andReturn($this->userMock);

        // Mock login method
        $this->loginMock->shouldReceive('login')->with($userData['username'], $userData['password'])->andReturn(false);

        // Call login method
        $result = $this->authService->login($userData['username'], $userData['password']);

        // Assert result
        $this->assertFalse($result);
    }

    public function testRegisterSuccess()
    {
        // Mock user data
        $userData = [
            'username' => 'test_user',
            'email' => 'test_email@example.com',
            'password' => 'test_password',
        ];

        // Mock user object
        $this->userMock->shouldReceive('create')->with($userData)->andReturn($this->userMock);

        // Mock registration method
        $this->registrationMock->shouldReceive('register')->with($userData)->andReturn(true);

        // Call register method
        $result = $this->authService->register($userData['username'], $userData['email'], $userData['password']);

        // Assert result
        $this->assertTrue($result);
    }

    public function testRegisterFailure()
    {
        // Mock user data
        $userData = [
            'username' => 'test_user',
            'email' => 'test_email@example.com',
            'password' => 'test_password',
        ];

        // Mock user object
        $this->userMock->shouldReceive('create')->with($userData)->andReturn($this->userMock);

        // Mock registration method
        $this->registrationMock->shouldReceive('register')->with($userData)->andReturn(false);

        // Call register method
        $result = $this->authService->register($userData['username'], $userData['email'], $userData['password']);

        // Assert result
        $this->assertFalse($result);
    }
}


This test file covers the following scenarios:

1.  **Login Success**: Tests that the `login` method returns `true` when the user credentials are correct.
2.  **Login Failure**: Tests that the `login` method returns `false` when the user credentials are incorrect.
3.  **Register Success**: Tests that the `register` method returns `true` when the user data is valid and the user is created successfully.
4.  **Register Failure**: Tests that the `register` method returns `false` when the user data is invalid or the user creation fails.

Each test method uses Mockery to mock the dependencies of the `AuthService` class, allowing us to isolate the behavior of the class under test. The `shouldReceive` method is used to define the expected behavior of the mocked objects, and the `andReturn` method is used to specify the return values for the mocked methods.