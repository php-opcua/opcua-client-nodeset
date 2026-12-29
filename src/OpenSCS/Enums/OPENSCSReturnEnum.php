<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\OpenSCS\Enums;

/**
 * OPC UA enumeration type: OPENSCSReturnEnum.
 *
 * @generated
 */
enum OPENSCSReturnEnum: int
{
    case Undefined0 = 0;
    case NoError1 = 1;
    case InvalidSerialNumberCollection2 = 2;
    case InsufficientSerialNumbers3 = 3;
    case InvalidSerialNumbersFormat4 = 4;
    case InvalidRequestToken5 = 5;
    case InvalidSelectionCriteria6 = 6;
    case UnableToAcceptSerialNumberEvents7 = 7;
    case UnableToAcceptLabelEvents8 = 8;
    case UnableToAcceptSIDEvents9 = 9;
    case UnknownAggregationSID10 = 10;
    case InsufficientPrivilegeToExecute11 = 11;
}
