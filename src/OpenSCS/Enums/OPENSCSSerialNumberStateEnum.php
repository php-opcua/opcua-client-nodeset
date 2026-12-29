<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\OpenSCS\Enums;

/**
 * OPC UA enumeration type: OPENSCSSerialNumberStateEnum.
 *
 * @generated
 */
enum OPENSCSSerialNumberStateEnum: int
{
    case Unassigned0 = 0;
    case Unallocated1 = 1;
    case Allocated2 = 2;
    case SNInvalid3 = 3;
    case Encoded4 = 4;
    case LabelSampled5 = 5;
    case LabelScrapped6 = 6;
    case Commissioned7 = 7;
    case Sampled8 = 8;
    case Inactive9 = 9;
    case Destroyed10 = 10;
    case Released11 = 11;
}
