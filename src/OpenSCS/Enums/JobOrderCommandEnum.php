<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\OpenSCS\Enums;

/**
 * OPC UA enumeration type: JobOrderCommandEnum.
 *
 * @generated
 */
enum JobOrderCommandEnum: int
{
    case Undefined_0 = 0;
    case Store_1 = 1;
    case StoreAndStart_2 = 2;
    case Start_3 = 3;
    case Update_4 = 4;
    case Stop_5 = 5;
    case Cancel_6 = 6;
    case Clear_7 = 7;
}
