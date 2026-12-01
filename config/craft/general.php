<?php
/**
 * General Configuration
 *
 * All of your system's general configuration settings go in here. You can see a
 * list of the available settings in vendor/craftcms/cms/src/Config/GeneralConfig.php.
 *
 * @see \CraftCms\Cms\Config\GeneralConfig
 * @link https://craftcms.com/docs/5.x/reference/config/general.html
 */

use CraftCms\Cms\Config\AssetsConfig;
use CraftCms\Cms\Config\GeneralConfig;
use CraftCms\Cms\Config\ImagesConfig;
use CraftCms\Cms\Config\QueueConfig;
use CraftCms\Cms\Config\RoutingConfig;
use CraftCms\Cms\Config\SecurityConfig;
use CraftCms\Cms\Config\SlugsConfig;
use CraftCms\Cms\Config\TemplatesConfig;

return GeneralConfig::create()

    ->defaultWeekStartDay(1)

    ->preloadSingles()

    ->security(SecurityConfig::create()->preventUserEnumeration())

    ->routing(RoutingConfig::create()->loginPath(false))

    ->aliases([
        '@webroot' => public_path(),
    ])

    ->templates(
        TemplatesConfig::create()
            ->enableCaching(env('ENABLE_TEMPLATE_CACHING', false))
            ->privateTrigger(''),
    )

    ->assets(
        AssetsConfig::create()->revUrls()->convertFilenamesToAscii()->trashDisk('trashed-assets'),
    )

    ->images(ImagesConfig::create()->optimizeFilesize(false))

    ->slugs(SlugsConfig::create()->limitAutoToAscii())

    ->queue(QueueConfig::create()->runAutomatically(env('RUN_QUEUE_AUTOMATICALLY', true)));
