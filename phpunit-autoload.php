<?php

/**
 * @file
 * PHPUnit class autoloader.
 */

require_once __DIR__ . '/phpunit-bootstrap.php';

spl_autoload_register(function ($class) {

  $namespaces = [
    'Drupal\\realistic_dummy_content\\' => __DIR__ . '/src/',
    'Drupal\\realistic_dummy_content_api\\' => __DIR__ . '/api/src/',
  ];

  foreach ($namespaces as $namespace => $directory) {
    if (strpos($class, $namespace) === 0) {
      $relative_class = substr($class, strlen($namespace));

      $path = $directory . str_replace('\\', '/', $relative_class) . '.php';

      if (is_file($path)) {
        require_once $path;
      }

      return;
    }
  }

});
