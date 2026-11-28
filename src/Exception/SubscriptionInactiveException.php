<?php

declare(strict_types=1);

namespace BifrostOrbit\Careers\Exception;

/**
 * The organisation's Careers Orbit trial or plan has ended, so the career site is paused (402). It is never retried.
 */
final class SubscriptionInactiveException extends CareersException
{
    public const MESSAGE = "The career site is paused because the organisation's Careers Orbit trial or plan has ended. Nothing is deleted, and it comes back as soon as an owner chooses a plan.";

    public function __construct(string $message = self::MESSAGE, ?\Throwable $previous = null)
    {
        parent::__construct(402, 'subscription_inactive', $message, $previous);
    }
}
