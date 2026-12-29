<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Types;

/**
 * DTO for the BACnetDestination structured data type.
 *
 * @generated
 */
readonly class BACnetDestination
{
    public function __construct(
        public BACnetDaysOfWeek $ValidDays,
        public BACnetTime $FromTime,
        public BACnetTime $ToTime,
        public BACnetRecipient $Recipient,
        public int $ProcessIdentifier,
        public bool $IssueConfirmedNotifications,
        public BACnetEventTransitionBits $Transitions,
    ) {
    }
}
