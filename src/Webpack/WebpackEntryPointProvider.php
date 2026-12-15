<?php

declare(strict_types=1);

namespace TorqIT\ObjectLayoutGridBundle\Webpack;

use Pimcore\Bundle\StudioUiBundle\Webpack\WebpackEntryPointProviderInterface;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

/**
 * @internal
 */
#[AutoconfigureTag(name: 'pimcore_studio_ui.webpack_entry_point_provider')]
final class WebpackEntryPointProvider implements WebpackEntryPointProviderInterface
{
    private const BUILD_PATH = __DIR__ . '/../Resources/public/build';

    public function getEntryPointsJsonLocations(): array
    {
        $productionEntrypoint = self::BUILD_PATH . '/production/entrypoints.json';
        $developmentEntrypoint = self::BUILD_PATH . '/development/entrypoints.json';

        if (file_exists($developmentEntrypoint)) {
            return [$productionEntrypoint, $developmentEntrypoint];
        }

        return [$productionEntrypoint];
    }

    public function getEntryPoints(): array
    {
        return ['exposeRemote'];
    }

    public function getOptionalEntryPoints(): array
    {
        return [];
    }
}
