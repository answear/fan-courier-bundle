<?php

declare(strict_types=1);

namespace Answear\FanCourierBundle\Response;

use Answear\FanCourierBundle\DTO\PickupPointDTO;
use Webmozart\Assert\Assert;

readonly class GetPickupPointsResponse implements ResponseInterface
{
    /**
     * @param PickupPointDTO[] $pickupPoints
     * @param array<array{id: mixed, error: string}> $invalidPickupPoints
     */
    public function __construct(
        public string $status,
        public array $pickupPoints,
        public array $invalidPickupPoints = [],
    ) {
    }

    public static function fromArray(array $data): self
    {
        Assert::same($data['status'], 'success', 'Login failed');

        $pickupPoints = [];
        $invalidPickupPoints = [];
        foreach ($data['data'] as $pickupPoint) {
            try {
                $pickupPoints[] = PickupPointDTO::fromArray($pickupPoint);
            } catch (\InvalidArgumentException|\TypeError $exception) {
                $invalidPickupPoints[] = [
                    'id' => $pickupPoint['id'] ?? null,
                    'error' => $exception->getMessage(),
                ];
            }
        }

        return new self($data['status'], $pickupPoints, $invalidPickupPoints);
    }
}
