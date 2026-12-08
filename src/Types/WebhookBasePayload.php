<?php

namespace Namecom\Types;

use Namecom\Core\Json\JsonSerializableType;
use Namecom\Core\Json\JsonProperty;

/**
 * Common envelope fields included on every outbound webhook notification body.
 */
class WebhookBasePayload extends JsonSerializableType
{
    /**
     * @var string $eventId Unique, stable identifier (ULID) for this webhook event. Retries, redeliveries, and replays of the same event reuse the same `eventId`. Deduplicate webhook deliveries on `eventId`, never on a hash of the request body.
     */
    #[JsonProperty('eventId')]
    public string $eventId;

    /**
     * @param array{
     *   eventId: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->eventId = $values['eventId'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
