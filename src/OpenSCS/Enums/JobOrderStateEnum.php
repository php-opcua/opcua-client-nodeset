<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\OpenSCS\Enums;

/**
 * OPC UA enumeration type: JobOrderStateEnum.
 *
 * @generated
 */
enum JobOrderStateEnum: int
{
    case Undefined_0 = 0;
    case Waiting_1 = 1;
    case Ready_2 = 2;
    case Loaded_3 = 3;
    case Running_4 = 4;
    case Completed_5 = 5;
    case Aborted_6 = 6;
    case Held_7 = 7;
    case Suspended_8 = 8;
    case Closed_9 = 9;
}
