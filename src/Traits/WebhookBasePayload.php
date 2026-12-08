<?php

namespace Namecom\Traits;

use Namecom\Core\Json\JsonProperty;

/**
 * Common envelope fields included on every outbound webhook notification body.
 *
 * @property string $eventId
 */
trait WebhookBasePayload
{
    /**
     * @var string $eventId Unique, stable identifier (ULID) for this webhook event. Retries, redeliveries, and replays of the same event reuse the same `eventId`. Deduplicate webhook deliveries on `eventId`, never on a hash of the request body.
     */
    #[JsonProperty('eventId')]
    public string $eventId;
}
