<?php

namespace KM\WorkLog;

if (! defined('ABSPATH')) {
  exit;
}

final class Plugin
{

  private static ?Plugin $instance = null;

  private function __construct()
  {
    $this->register_services();
  }

  public static function boot(): void
  {
    if (null === self::$instance) {
      self::$instance = new self();
    }
  }

  private function register_services(): void
  {
    // Post Types
    (new PostTypes\WorkLogPostType())->register();
    (new PostTypes\ProjectPostType())->register();

    // Meta Boxes
    (new MetaBoxes\ProjectMetaBox())->register();
    (new MetaBoxes\DateMetaBox())->register();
    (new MetaBoxes\VisibilityMetaBox())->register();
  }
}
