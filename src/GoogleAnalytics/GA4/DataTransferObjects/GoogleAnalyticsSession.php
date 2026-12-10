<?php

namespace GiveGoogleAnalytics\GoogleAnalytics\GA4\DataTransferObjects;

/**
 * @since 2.0.0
 */
class GoogleAnalyticsSession
{
    /**
     * @since 2.0.0
     * @var string
     */
    public $gaSessionId = '';

    /**
     * @since 2.0.0
     * @var string
     */
    public $gaSessionNumber = '';

    /**
     * This function modify Google Analytics client session value into predictable object and return object.
     * This value stores in donation metadata.
     *
     * Supports the GS1 format (GS1.1.<session_id>.<session_number>...) and the GS2 format
     * (GS2.1.s<session_id>$o<session_number>$g...).
     *
     * @since 3.0.2 add support for the GS2 cookie format
     * @since 2.0.0
     */
    public static function fromDonationMetaDataValue(string $session): self
    {
        $self = new self();

        if (!preg_match('/^GS\d+\.\d+\.(.+)$/', $session, $matches)) {
            return $self;
        }

        if (false !== strpos($matches[1], '$')) {
            foreach (explode('$', $matches[1]) as $field) {
                if (preg_match('/^s(\d+)$/', $field, $fieldMatches)) {
                    $self->gaSessionId = $fieldMatches[1];
                } elseif (preg_match('/^o(\d+)$/', $field, $fieldMatches)) {
                    $self->gaSessionNumber = $fieldMatches[1];
                }
            }
        } elseif (preg_match('/^(\d+)\.(\d+)/', $matches[1], $fieldMatches)) {
            $self->gaSessionId = $fieldMatches[1];
            $self->gaSessionNumber = $fieldMatches[2];
        }

        return $self;
    }
}
