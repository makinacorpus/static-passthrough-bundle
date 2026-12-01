<?php

$finder = (new PhpCsFixer\Finder())
    ->in(__DIR__ . '/src')
    ->in(__DIR__ . '/tests')
;

return (new PhpCsFixer\Config())
    //->setUnsupportedPhpVersionAllowed(true)
    ->setRules([
        '@Symfony' => true,
        'array_syntax' => [
            'syntax' => 'short',
        ],
        'concat_space' => [
            'spacing' => 'one',
        ],
        'multiline_whitespace_before_semicolons' => [
            'strategy' => 'new_line_for_chained_calls',
        ],
        'native_constant_invocation' => true,
        'native_function_casing' => true,
        'native_function_invocation' => true,
        'no_empty_phpdoc' => false,
        'no_superfluous_phpdoc_tags' => false,
        'ordered_imports' => true,
        'phpdoc_align' => false,
        'phpdoc_annotation_without_dot' => false,
        'phpdoc_separation' => false,
        'phpdoc_summary' => false,
        'phpdoc_to_comment' => false,
        'phpdoc_trim' => false,
        'phpdoc_trim_consecutive_blank_line_separation' => false,
        'phpdoc_types_order' => false,
        // En compactant les throw, il rend pas mal de code illisible.
        'single_line_throw' => false,
        // Les quotes ' comme " sont OK, il n'est pas nécessaire de les changer.
        'single_quote' => false,
        'declare_strict_types' => true,
        // 'attribute_empty_parentheses' => true, // @todo
        // Empty body of class, interface, trait, enum or function must be abbreviated as {} and
        // placed on the same line as the previous symbol, separated by a single space.
        // 'single_line_empty_body' => true, // @todo
    ])
    ->setFinder($finder)
;

