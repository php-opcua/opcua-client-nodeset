---
eyebrow: 'Docs · Spec · OpenSCS'
lede:    'OpenSCS — serialization of products along the supply chain. Four enums, eight structured types, no upstream dependency.'

see_also:
  - { href: '../specifications.md', meta: '5 min' }
  - { href: 'https://github.com/OPCFoundation/UA-Nodeset/tree/latest/OpenSCS', meta: 'external', label: 'UA-Nodeset · OpenSCS' }

prev: { label: 'Onboarding', href: './onboarding.md' }
next: { label: 'PackML',     href: './packml.md' }
---

# OpenSCS

OPC UA companion specification of the Open Serialization
Communication Standard: serial numbers, labels and aggregation of
packaged products. Available since v4.7.1.

## What's in the package

| Artefact     | Count |
| ------------ | ----- |
| Enums        | 4     |
| DTOs         | 8     |
| Codecs       | 8     |
| Registrars   | 1 (`OPENSCSRegistrar`) |

## Loading

<!-- @code-block language="php" label="examples/openscs/load.php" -->
```php
use PhpOpcua\Client\ClientBuilder;
use PhpOpcua\Nodeset\OpenSCS\OPENSCSRegistrar;

$client = ClientBuilder::create()
    ->loadGeneratedTypes(new OPENSCSRegistrar())
    ->connect('opc.tcp://serialization.local:4840');
```
<!-- @endcode-block -->

The DTOs are in `src/OpenSCS/Types/`, the enums in
`src/OpenSCS/Enums/`.
