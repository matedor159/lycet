<?php

namespace App\Tests\Service;

use App\Service\DocumentRequestParser;
use JMS\Serializer\SerializerInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class DocumentRequestParserTest extends TestCase
{
    private DocumentRequestParser $parser;

    protected function setUp(): void
    {
        $this->parser = new DocumentRequestParser($this->createMock(SerializerInterface::class));
    }

    public function testGetKey()
    {
        $request = $this->createRequest('{"parameters": {"user": {"extras": []}}}');

        $this->assertSame(['user' => ['extras' => []]], $this->parser->getKey($request, 'parameters'));
        $this->assertNull($this->parser->getKey($request, 'otro'));
    }

    public function testGetKeyIgnoresNonArrayValues()
    {
        $request = $this->createRequest('{"parameters": "texto"}');

        $this->assertNull($this->parser->getKey($request, 'parameters'));
    }

    public function testInvalidJson()
    {
        $this->expectException(BadRequestHttpException::class);

        $this->parser->getKey($this->createRequest('{"tipoDoc": '), 'parameters');
    }

    private function createRequest(string $content): Request
    {
        return new Request([], [], [], [], [], ['CONTENT_TYPE' => 'application/json'], $content);
    }
}
