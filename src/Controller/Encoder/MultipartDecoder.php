<?php

namespace App\Controller\Encoder;

use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Serializer\Encoder\DecoderInterface;

final class MultipartDecoder implements DecoderInterface
{
    public const FORMAT = 'multipart';

    public function __construct(private RequestStack $requestStack)
    {
    }

    public function decode(string $data, string $format, array $context = []): ?array
    {
        $request = $this->requestStack->getCurrentRequest();

        if (!$request) {
            return null;
        }

        $decodedData = [];
        foreach ($request->request->all() as $key => $element) {
            if ($key === 'age') {
                $decodedData[$key] = ($element === '' || $element === null) ? null : (int) $element;
                continue;
            }
            if (!is_string($element) || is_numeric($element)) {
                $decodedData[$key] = $element;
                continue;
            }
            $decoded = json_decode($element, true);
            $decodedData[$key] = json_last_error() === JSON_ERROR_NONE ? $decoded : $element;
        }

        return $decodedData + $request->files->all();
    }

    public function supportsDecoding(string $format): bool
    {
        return self::FORMAT === $format;
    }
}
