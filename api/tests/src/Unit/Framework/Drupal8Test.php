<?php

namespace Drupal\Tests\realistic_dummy_content_api\Unit\Framework;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\realistic_dummy_content_api\Framework\Drupal8;

/**
 * Tests for \Drupal\realistic_dummy_content_api\Framework\Drupal8.
 *
 * @group realistic_dummy_content
 */
#[Group('realistic_dummy_content')]
class Drupal8Test extends TestCase {

  /**
   * Test for setEntityProperty().
   *
   * @param string $message
   *   The test message.
   * @param mixed $entity
   *   The mock entity.
   * @param mixed $property
   *   The mock property.
   * @param mixed $value
   *   The mock value.
   * @param mixed $expected
   *   The expected resulting entity.
   *
   * @dataProvider providerSetEntityProperty
   */
  #[DataProvider('providerSetEntityProperty')]
  public function testSetEntityProperty(string $message, object &$entity, string $property, $value, $expected): void {
    $output = $entity;
    $instance = new Drupal8();

    $ref = new \ReflectionClass(Drupal8::class);

    if ($ref->hasMethod('setEntityProperty')) {
      $method = $ref->getMethod('setEntityProperty');

      $method->invokeArgs($instance, [&$output, $property, $value]);
    }

    $this->assertEquals($expected, $output, $message);
  }

  /**
   * Provider for testSetEntityProperty().
   */
  public static function providerSetEntityProperty(): array {
    $template = new class() {
      /**
       * A placeholder property.
       *
       * @var mixed
       */
      public $whatever;

      /**
       * Sets a property dynamically.
       *
       * @param string $param
       *   The property name.
       * @param mixed $value
       *   The property value.
       */
      public function set($param, $value) {
        $this->{$param} = $value;
      }

    };

    // Case 1: Direct string value.
    $entity1 = clone $template;
    $expected1 = clone $template;
    $expected1->whatever = ['Hello World'];

    // Case 2: Array with 'set' key, still should assign 'Hello World' (string).
    $entity2 = clone $template;
    $expected2 = clone $template;
    $expected2->whatever = 'Hello World';

    return [
      [
        'message' => 'Base case',
        'entity' => $entity1,
        'property' => 'whatever',
        'value' => 'Hello World',
        'expected' => $expected1,
      ],
      [
        'message' => 'Value has "set" property',
        'entity' => $entity2,
        'property' => 'whatever',
        'value' => ['set' => 'Hello World'],
        'expected' => $expected2,
      ],
    ];
  }

}
