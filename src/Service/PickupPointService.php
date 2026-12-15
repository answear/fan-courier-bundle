<?php

namespace Answear\FanCourierBundle\Service;

use Answear\FanCourierBundle\Client\Client;
use Answear\FanCourierBundle\DTO\PickupPointDTO;
use Answear\FanCourierBundle\Logger\FanCourierLogger;
use Answear\FanCourierBundle\Request\GetPickupPointsRequest;
use Answear\FanCourierBundle\Response\GetPickupPointsResponse;
use Psr\Http\Message\ResponseInterface;

readonly class PickupPointService
{
    public function __construct(
        private Client $client,
        private FanCourierLogger $logger,
    ) {
    }

    /**
     * @return PickupPointDTO[]
     */
    public function getAll(): array
    {
        $this->client->login();

        $response = $this->client->request(new GetPickupPointsRequest());

        $pickupPointsResponse = GetPickupPointsResponse::fromArray($this->decodeResponse($response));

        foreach ($pickupPointsResponse->invalidPickupPoints as $invalidPickupPoint) {
            $this->logger->logInvalidPickupPoint($invalidPickupPoint['id'], $invalidPickupPoint['error']);
        }

        return $pickupPointsResponse->pickupPoints;
    }

    private function decodeResponse(ResponseInterface $response): array
    {
        return json_decode($response->getBody()->getContents(), true, 512, JSON_THROW_ON_ERROR);
    }
}
