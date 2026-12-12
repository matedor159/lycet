<?php
/**
 * Created by PhpStorm.
 * User: Giansalex
 * Date: 13/02/2018
 * Time: 22:17
 */

namespace App\Service;

use Greenter\Model\DocumentInterface;
use JMS\Serializer\SerializerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class DocumentRequestParser implements RequestParserInterface
{
    /**
     * @var SerializerInterface
     */
    private $serializer;

    /**
     * DocumentRequestParser constructor.
     * @param SerializerInterface $serializer
     */
    public function __construct(SerializerInterface $serializer)
    {
        $this->serializer = $serializer;
    }

    /**
     * @param Request $request
     * @param string $class
     * @return mixed
     */
    function getObject(Request $request, string $class): DocumentInterface
    {
        $data = $request->getContent();

        $dataJson = $this->decode($request);
        if(array_key_exists('document', $dataJson)) {
            return $this->serializer->deserialize(
                json_encode($dataJson['document']),
                $class,
                'json'
            );
        }

        return $this->serializer->deserialize(
            $data,
            $class,
            'json'
        );
    }

    /**
     * @param Request $request
     * @param string $key
     * @return mixed
     */
    function getKey(Request $request, string $key): ?Array
    {
        $value = $this->decode($request)[$key] ?? null;

        return is_array($value) ? $value : null;
    }

    private function decode(Request $request): array
    {
        $data = json_decode($request->getContent(), true);
        if (!is_array($data)) {
            throw new BadRequestHttpException('El cuerpo de la petición debe ser un objeto JSON válido.');
        }

        return $data;
    }
}