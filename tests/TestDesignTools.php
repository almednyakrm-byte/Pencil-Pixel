<?php
use PHPUnitFrameworkTestCase;
use PHPUnitFrameworkMockObjectMockObject;
use PsrHttpMessageServerRequestInterface;
use PsrHttpMessageResponseInterface;

class TestDesignTools extends TestCase
{
    private $designTools;

    protected function setUp(): void
    {
        $this->designTools = new DesignTools();
    }

    public function testGetDesignTools()
    {
        // Arrange
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);

        // Act
        $result = $this->designTools->getDesignTools($request, $response);

        // Assert
        $this->assertInstanceOf(ResponseInterface::class, $result);
    }

    public function testAddDesignTool()
    {
        // Arrange
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);

        // Act
        $result = $this->designTools->addDesignTool($request, $response);

        // Assert
        $this->assertInstanceOf(ResponseInterface::class, $result);
    }

    public function testUpdateDesignTool()
    {
        // Arrange
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);

        // Act
        $result = $this->designTools->updateDesignTool($request, $response);

        // Assert
        $this->assertInstanceOf(ResponseInterface::class, $result);
    }

    public function testDeleteDesignTool()
    {
        // Arrange
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);

        // Act
        $result = $this->designTools->deleteDesignTool($request, $response);

        // Assert
        $this->assertInstanceOf(ResponseInterface::class, $result);
    }
}
