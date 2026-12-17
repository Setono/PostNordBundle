<?php

declare(strict_types=1);

use ShipMonk\ComposerDependencyAnalyser\Config\Configuration;
use ShipMonk\ComposerDependencyAnalyser\Config\ErrorType;

return (new Configuration())
    ->addPathToExclude(__DIR__ . '/tests')

    // Only src/Resources/config/services.xml uses the SDK, and the analyser reads PHP files only
    ->ignoreErrorsOnPackage('setono/post-nord-php-sdk', [ErrorType::UNUSED_DEPENDENCY])
;
