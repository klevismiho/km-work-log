<?php

namespace KM\WorkLog\Interfaces;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

interface Registerable {

    public function register(): void;

}