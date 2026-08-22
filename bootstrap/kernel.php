<?php
    namespace Bootstrap;

    class Kernel {
        public static function run() {
            require_once __DIR__ . '/config.php';
            require_once __DIR__ . '/addons/autoload.php';

            
            \Bootstrap\Addons\Autoload::run();
            \Bootstrap\Addons\PhpEnv::run(__DIR_BASE__, '.env');
            \Bootstrap\Http\Route::run();

            
            return null;
        }
    }
?>