<?php

/**
 * Module abstract base class
 *
 * @package quartermaster
 */

namespace quartermaster;

/**
 * Abstract base class for all quartermaster modules.
 *
 * @package quartermaster
 */
abstract class Module
{
   /**
    * Registered theme-support options keyed by module.
    *
    * @var array<string, array<mixed>>
    */
   private static array $registry = [];

   /**
    * Stores theme-support options for a module before instantiation.
    *
    * @param string $module  Module key including the quartermaster- prefix.
    * @param mixed  $options Raw value from add_theme_support().
    */
   public static function store(string $module, mixed $options): void
   {
      self::$registry[$module] = is_array($options) ? $options : [$options];
   }

   /**
    * Returns the module slug.
    */
   abstract public function name(): string;

   /**
    * Registers WordPress hooks.
    */
   abstract protected function handle(): void;

   /**
    * Boots the module.
    */
   final public function register(): void
   {
      $this->handle();
   }

   /**
    * Registers an action hook bound to this instance.
    *
    * @param string $hook     Action hook name.
    * @param string $method   Method name to use as callback.
    * @param int    $priority Hook priority.
    * @param int    $args     Number of accepted arguments.
    */
   protected function action(string $hook, string $method, int $priority = 10, int $args = 1): void
   {
      $callback = [$this, $method];
      if (is_callable($callback)) {
         add_action($hook, $callback, $priority, $args);
      }
   }

   /**
    * Registers a filter hook bound to this instance.
    *
    * @param string $hook     Filter hook name.
    * @param string $method   Method name to use as callback.
    * @param int    $priority Hook priority.
    * @param int    $args     Number of accepted arguments.
    */
   protected function filter(string $hook, string $method, int $priority = 10, int $args = 1): void
   {
      $callback = [$this, $method];
      if (is_callable($callback)) {
         add_filter($hook, $callback, $priority, $args);
      }
   }

   /**
    * Retrieves module options from the theme support declaration.
    *
    * @return array<mixed>
    */
   protected function options(): array
   {
      $opts = self::$registry['quartermaster-' . $this->name()] ?? [];
      if ([true] === $opts) {
         return [];
      }
      $value = $opts[0] ?? [];
      return is_array($value) ? $value : [$value];
   }

   /**
    * Returns true when in wp-admin outside of an AJAX request.
    */
   protected function is_admin_request(): bool
   {
      return is_admin() && ! wp_doing_ajax();
   }
}
