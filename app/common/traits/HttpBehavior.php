<?php

namespace Skeleton\Traits;

/**
 * HttpBehavior trait.
 *
 * @copyright Copyright (c) 2026 innobotics (https://innobotics.eu)
 * @author Norbert Lakatos <norbert@innobotics.eu>
 */
trait HttpBehavior
{
    public function jsonResponse(mixed $content, int $statusCode = 200, string $statusMessage = 'OK'): \Phalcon\Http\Response
    {
        $content = json_encode($content);

        $response = new \Phalcon\Http\Response();
        $response->setStatusCode($statusCode, $statusMessage);
        $response->setContentType('application/json', 'UTF-8');
        $response->setContent($content);

        return $response;
    }
}
