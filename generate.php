#!/usr/bin/env php
<?php

$scriptDir = __DIR__;
$cli = $scriptDir . '/../opcua-cli/bin/opcua-cli';
$srcDir = $scriptDir . '/src';
$nodesetRepo = 'https://github.com/OPCFoundation/UA-Nodeset.git';
$nodesetDir = $argv[1] ?? $scriptDir . '/UA-Nodeset';

$skipDirs = ['\.github', 'AnsiC', 'DotNet', 'OpenApi', 'XML', 'Schema'];

echo "=== OPC UA NodeSet PHP Code Generator ===" . PHP_EOL;
echo PHP_EOL;

// Check CLI exists
if (!file_exists($cli)) {
    echo "ERROR: opcua-cli not found at $cli" . PHP_EOL;
    echo "Make sure php-opcua/opcua-cli is installed alongside this repository." . PHP_EOL;
    exit(1);
}

if (is_dir($nodesetDir)) {
    echo "Using existing UA-Nodeset at: $nodesetDir" . PHP_EOL;
} else {
    echo "Cloning OPC Foundation UA-Nodeset repository into $nodesetDir..." . PHP_EOL;
    passthru("git clone --depth 1 " . escapeshellarg($nodesetRepo) . " " . escapeshellarg($nodesetDir), $ret);
    if ($ret !== 0) {
        echo "ERROR: git clone failed" . PHP_EOL;
        exit(1);
    }
}
echo PHP_EOL;

if (file_exists($nodesetDir . '/LICENSE')) {
    copy($nodesetDir . '/LICENSE', $scriptDir . '/LICENSE.OPC-Foundation');
    echo "Copied OPC Foundation license to LICENSE.OPC-Foundation" . PHP_EOL;
}

// Clean and recreate src directory
if (is_dir($srcDir)) {
    passthru("rm -rf " . escapeshellarg($srcDir));
}
mkdir($srcDir, 0755, true);

// Generate
$total = 0;
$errors = 0;
$skipped = 0;

$dirs = glob($nodesetDir . '/*', GLOB_ONLYDIR);
foreach ($dirs as $dir) {
    $dirname = basename($dir);

    if (in_array($dirname, $skipDirs)) {
        continue;
    }

    $found = false;
    $xmlFiles = array_merge(
        glob($dir . '/*NodeSet2.xml'),
        glob($dir . '/*NodeSet.xml')
    );

    foreach ($xmlFiles as $xml) {
        if (!is_file($xml)) {
            continue;
        }
        $found = true;

        $nsName = str_replace(['-', '.'], '', $dirname);
        $namespace = "PhpOpcua\\Nodeset\\$nsName";
        $output = $srcDir . '/' . $nsName;

        echo "Generating: $nsName (" . basename($xml) . ")" . PHP_EOL;

        $cmd = sprintf(
            'php %s generate:nodeset %s --output=%s --namespace=%s 2>/dev/null',
            escapeshellarg($cli),
            escapeshellarg($xml),
            escapeshellarg($output),
            escapeshellarg($namespace)
        );

        passthru($cmd, $ret);
        if ($ret === 0) {
            $total++;
        } else {
            echo "  ERROR: Failed to generate $nsName" . PHP_EOL;
            $errors++;
        }
    }

    if (!$found) {
        $skipped++;
    }
}

// Post-process: repair the casing of dependency references, and remove the ones
// that point at a specification we do not generate.
//
// The generator derives the referenced registrar name from the namespace segment
// (DI -> DIRegistrar) while the class itself is named after the specification
// (DiRegistrar). PSR-4 resolves that on a case-insensitive filesystem and fails
// on Linux, so match the reference against the file that actually exists.
echo PHP_EOL;
echo "Validating dependency references..." . PHP_EOL;

$fixed = 0;
foreach (glob("{$srcDir}/*/*Registrar.php") as $file) {
    $content = file_get_contents($file);
    $original = $content;

    $ownDir = basename(dirname($file));
    $ownClass = basename($file, '.php');

    $resolve = static function (string $depDir, string $depClass) use ($srcDir, $ownClass): ?string {
        if (! is_dir("{$srcDir}/{$depDir}")) {
            return null;
        }

        // Resolution goes through the names glob() reports, never through
        // is_file() on the referenced name: on a case-insensitive filesystem the
        // latter confirms `DIRegistrar.php` while the file on disk — and so the
        // class — is `DiRegistrar`, which then fails to autoload everywhere else.
        $candidates = [];
        foreach (glob("{$srcDir}/{$depDir}/*Registrar.php") as $candidate) {
            $name = basename($candidate, '.php');
            if ($name !== $ownClass) {
                $candidates[] = $name;
            }
        }

        if (in_array($depClass, $candidates, true)) {
            return $depClass;
        }

        foreach ($candidates as $name) {
            if (strcasecmp($name, $depClass) === 0) {
                return $name;
            }
        }

        // A spec split across several nodesets (AML -> AMLBaseTypes + AMLLibraries)
        // names no registrar after the spec itself. Fall back to the registrars
        // whose name extends it, and only when that leaves exactly one candidate.
        $stem = substr($depClass, 0, -strlen('Registrar'));
        $extending = [];

        foreach ($candidates as $name) {
            if ($stem !== '' && stripos($name, $stem) === 0) {
                $extending[] = $name;
            }
        }

        return count($extending) === 1 ? $extending[0] : null;
    };

    $content = preg_replace_callback(
        '/^(\s*new \\\\PhpOpcua\\\\Nodeset\\\\)([^\\\\]+)(\\\\)([^(]+Registrar)(\(\),?\n)/m',
        function (array $match) use ($resolve): string {
            [, $prefix, $depDir, $separator, $depClass, $suffix] = $match;
            $resolved = $resolve($depDir, $depClass);

            return $resolved === null ? '' : $prefix . $depDir . $separator . $resolved . $suffix;
        },
        $content,
    );

    // Same-namespace dependencies are emitted unqualified, so the pattern above
    // never sees them.
    $content = preg_replace_callback(
        '/^(\s*new )([A-Za-z_][A-Za-z0-9_]*Registrar)(\(\),?\n)/m',
        function (array $match) use ($resolve, $ownDir): string {
            [, $prefix, $depClass, $suffix] = $match;
            $resolved = $resolve($ownDir, $depClass);

            return $resolved === null ? '' : $prefix . $resolved . $suffix;
        },
        $content,
    );

    if ($content !== $original) {
        file_put_contents($file, $content);
        $name = basename(dirname($file)) . '/' . basename($file);
        echo "  Fixed: {$name}" . PHP_EOL;
        $fixed++;
    }
}
echo "Cleaned {$fixed} registrar(s) with missing dependencies." . PHP_EOL;

// Post-process: import the spec's Enums namespace into the codecs and DTOs that
// reference it relatively.
//
// Codecs live in ...\<Spec>\Codecs and DTOs in ...\<Spec>\Types, and both address
// enums as `Enums\Foo`, which PHP resolves against the *current* namespace —
// ...\<Spec>\Codecs\Enums / ...\<Spec>\Types\Enums, neither of which exists. In a
// DTO that makes the declared property type unsatisfiable, so the DTO cannot be
// constructed at all. A namespace import makes the existing references resolve
// without touching the bodies.
echo PHP_EOL;
echo "Validating enum references..." . PHP_EOL;

$imported = 0;
foreach (['Codecs' => '*Codec.php', 'Types' => '*.php'] as $subDir => $pattern) {
    foreach (glob("{$srcDir}/*/{$subDir}/{$pattern}") as $file) {
        $content = file_get_contents($file);

        if (! preg_match('/(?<![\\\\\w])Enums\\\\\w+/', $content)) {
            continue;
        }

        if (! preg_match('/namespace\s+(PhpOpcua\\\\Nodeset\\\\[^\\\\]+)\\\\' . $subDir . ';/', $content, $ns)) {
            continue;
        }

        $enumsNamespace = $ns[1] . '\\Enums';

        if (str_contains($content, "use {$enumsNamespace};")) {
            continue;
        }

        // Codecs carry a use block; DTOs are generated without one, so anchor on
        // the namespace declaration instead.
        if (preg_match_all('/^use [^;]+;$/m', $content, $uses, PREG_OFFSET_CAPTURE)) {
            $last = end($uses[0]);
            $offset = $last[1] + strlen($last[0]);
            $insert = "\nuse {$enumsNamespace};";
        } else {
            $offset = strpos($content, $ns[0]) + strlen($ns[0]);
            $insert = "\n\nuse {$enumsNamespace};";
        }

        file_put_contents($file, substr($content, 0, $offset) . $insert . substr($content, $offset));

        echo "  Imported {$enumsNamespace} into {$subDir}/" . basename($file) . PHP_EOL;
        $imported++;
    }
}
echo "Imported the Enums namespace into {$imported} file(s)." . PHP_EOL;

// Post-process: import the core types the DTOs are declared with, and accept the
// null values the core decoder returns.
//
// DTOs name NodeId, LocalizedText and QualifiedName without an import, so PHP looks
// for them in ...\<Spec>\Types and no value can satisfy the declared type. A null
// String, ByteString or DateTime is legal on the wire and decoded as null, which a
// non-nullable property refuses.
echo PHP_EOL;
echo "Validating DTO property types..." . PHP_EOL;

$repaired = 0;
foreach (glob("{$srcDir}/*/Types/*.php") as $file) {
    $content = file_get_contents($file);
    $original = $content;

    $codecFile = dirname($file, 2) . '/Codecs/' . basename($file, '.php') . 'Codec.php';
    $codec = is_file($codecFile) ? file_get_contents($codecFile) : '';
    preg_match_all('/->write(?:String|ByteString|DateTime)\(\$value->(\w+)\)/', $codec, $nullable);
    foreach ($nullable[1] as $field) {
        $content = preg_replace('/(public )(string|\\\\DateTimeImmutable)( \$' . $field . ',)/', '$1?$2$3', $content);
    }

    $imports = '';
    foreach (['LocalizedText', 'NodeId', 'QualifiedName'] as $type) {
        $import = "use PhpOpcua\\Client\\Types\\{$type};";
        if (preg_match('/public \??' . $type . ' \$/', $content) && ! str_contains($content, $import)) {
            $imports .= $import . "\n";
        }
    }
    if ($imports !== '') {
        $content = preg_replace_callback(
            '/^(namespace [^;]+;\n\n)(use )?/m',
            static fn (array $match): string => $match[1] . $imports . (isset($match[2]) ? $match[2] : "\n"),
            $content,
            1,
        );
    }

    if ($content !== $original) {
        file_put_contents($file, $content);
        $repaired++;
    }
}
echo "Repaired the property types of {$repaired} DTO(s)." . PHP_EOL;

// Format generated code
echo PHP_EOL;
echo "Formatting generated code..." . PHP_EOL;
passthru("php " . escapeshellarg($scriptDir . '/vendor/bin/php-cs-fixer') . " fix --config=" . escapeshellarg($scriptDir . '/.php-cs-fixer.php') . " --allow-risky=yes --quiet", $ret);
if ($ret === 0) {
    echo "Formatting complete." . PHP_EOL;
} else {
    echo "WARNING: Formatting failed (exit code $ret). Is php-cs-fixer installed?" . PHP_EOL;
}

echo PHP_EOL;
echo "=== Done ===" . PHP_EOL;
echo "Generated: $total NodeSet(s)" . PHP_EOL;
echo "Errors:    $errors" . PHP_EOL;
echo "Skipped:   $skipped (no NodeSet2.xml found)" . PHP_EOL;
