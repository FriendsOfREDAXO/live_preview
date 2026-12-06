<?php

$finder = (new PhpCsFixer\Finder())
    ->in(__DIR__)
    ->exclude(['vendor', 'node_modules']);

return Redaxo\PhpCsFixerConfig\Config::redaxo5()
    ->setFinder($finder);
