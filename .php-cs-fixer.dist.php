<?php

use PhpCsFixer\Config;
use PhpCsFixer\Finder;

$finder = (new Finder())->in(__DIR__);

$rules = [
    '@PSR12' => true,
    '@Symfony' => true,
    'blank_line_before_statement' => [
        'statements' => ['break', 'case', 'continue', 'declare', 'default', 'do', 'exit', 'for', 'foreach', 'goto', 'if', 'phpdoc', 'return', 'switch', 'throw', 'try', 'while', 'yield', 'yield_from'],
    ],
    'spaces_inside_parentheses' => [
        'space' => 'single',
    ],
    'braces_position' => [
        'classes_opening_brace' => 'same_line',
        'functions_opening_brace' => 'same_line',
    ],
];

return (new Config())->setRules($rules)->setFinder($finder);
