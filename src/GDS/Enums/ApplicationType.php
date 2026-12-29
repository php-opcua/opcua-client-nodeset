<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\GDS\Enums;

/**
 * OPC UA enumeration type: ApplicationType.
 *
 * @generated
 */
enum ApplicationType: int
{
    case Server = 0;
    case Client = 1;
    case ClientAndServer = 2;
    case DiscoveryServer = 3;
}
