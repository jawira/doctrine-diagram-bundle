<?php declare(strict_types=1);

use Jawira\AnnotationUpdater\AnnotationUpdater;
use PhpCsFixer\Config;
use PhpCsFixer\Finder;

$year = \date('Y');
$rules = [
  '@PSR12' => true,
  '@PHP8x2Migration' => true, // Update this according to your PHP version
  '@PhpCsFixer' => true,
  'return_assignment' => false,
  'declare_strict_types' => true,
  'linebreak_after_opening_tag' => false,
  'blank_line_after_opening_tag' => false,
  'native_function_invocation' => ['include' => ['@internal']],
  'global_namespace_import' => ['import_classes' => true, 'import_constants' => true, 'import_functions' => true],
  'phpdoc_to_comment' => ['ignored_tags' => ['var', 'param']], // Used to fix Psalm complaints
  AnnotationUpdater::NAME => [
    AnnotationUpdater::ANNOTATIONS => [
      ['tag' => 'author', 'value' => 'Jawira Portugal <dev@tugal.be>', 'mode' => 'preserve'],
      ['tag' => 'copyright', 'value' => "© 2021-{$year} Jawira Portugal", 'mode' => 'replace'],
      ['tag' => 'throws', 'mode' => 'remove'],
    ],
  ],
];
$finder = Finder::create()
  ->in([__DIR__.'/src', __DIR__.'/tests'])
  ->append([__FILE__])
;

return (new Config())
  ->setHideProgress(true)
  ->setRiskyAllowed(true)
  ->setIndent('  ')
  ->setFinder($finder)
  ->registerCustomFixers([new AnnotationUpdater()])
  ->setRules($rules)
;
