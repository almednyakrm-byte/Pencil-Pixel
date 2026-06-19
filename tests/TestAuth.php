<?php
use PHPUnitFrameworkTestCase;
use PHPUnitFrameworkMockObjectMockObject;
use PsrHttpMessageServerRequestInterface;
use PsrHttpMessageResponseInterface;

class TestAuth extends TestCase
{
    private $auth;

    protected function setUp(): void
    {
        $this->auth = new Auth();
    }

    public function testLogin()
    {
        // Arrange
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);

        // Act
        $result = $this->auth->login($request, $response);

        // Assert
        $this->assertInstanceOf(ResponseInterface::class, $result);
    }

    public function testRegister()
    {
        // Arrange
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);

        // Act
        $result = $this->auth->register($request, $response);

        // Assert
        $this->assertInstanceOf(ResponseInterface::class, $result);
    }

    public function testLogout()
    {
        // Arrange
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);

        // Act
        $result = $this->auth->logout($request, $response);

        // Assert
        $this->assertInstanceOf(ResponseInterface::class, $result);
    }
}
