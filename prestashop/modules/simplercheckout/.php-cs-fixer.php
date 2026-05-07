<?php

if (!defined('_PS_VERSION_')) {
    exit; 
}

use PhpCsFixer\Config;
use PhpCsFixer\Finder;

$finder = Finder::create()
    ->in([__DIR__, sys_get_temp_dir()])
    ->exclude('vendor')
    ->exclude('tests')
    ->name('*.php');

return (new Config())
    ->setUsingCache(false)
    ->setRiskyAllowed(true)
    ->setUnsupportedPhpVersionAllowed(true)
    ->setRules([
        '@PSR12' => true,
        'trailing_comma_in_multiline' => ['elements' => ['arrays']],
        'no_unused_imports' => true,
        'array_syntax' => ['syntax' => 'short'],
        'blank_line_before_statement' => ['statements' => ['return']],
        'blank_line_after_opening_tag' => false,
        'align_multiline_comment' => true,
        'no_extra_blank_lines' => ['tokens' => ['extra', 'curly_brace_block']],
        'ordered_imports' => ['sort_algorithm' => 'alpha'],
        'operator_linebreak' => ['position' => 'beginning'],
        'single_quote' => true,
        'concat_space' => ['spacing' => 'one'],
        'single_import_per_statement' => true,
        'whitespace_after_comma_in_array' => true,
        'cast_spaces' => true,
        'binary_operator_spaces' => ['default' => 'single_space'],
    ])
    ->setFinder($finder);
