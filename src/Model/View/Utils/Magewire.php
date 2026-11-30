<?php
/**
 * Copyright © Willem Poortman 2021-present. All rights reserved.
 *
 * Please read the README and LICENSE files for more
 * details on copyrights and license information.
 */

declare(strict_types=1);

namespace Magewirephp\MagewireAdmin\Model\View\Utils;

use Magento\Backend\Model\UrlInterface as BackendUrlInterface;
use Magewirephp\Magewire\Model\Magento\System\ConfigMagewire as MagewireSystemConfig;
use Magewirephp\Magewire\Model\View\Utils\Magewire\Builder;
use Magewirephp\Magewire\Model\View\Utils\Magewire\Features as FeaturesViewUtil;
use Magewirephp\Magewire\Model\View\Utils\Magewire\Mechanisms as MechanismsViewUtil;
use Psr\Log\LoggerInterface;

class Magewire extends \Magewirephp\Magewire\Model\View\Utils\Magewire
{
    public function __construct(
        private readonly BackendUrlInterface $backendUrl,
        Builder $builder,
        FeaturesViewUtil $features,
        MechanismsViewUtil $mechanisms,
        MagewireSystemConfig $config,
        LoggerInterface $logger
    ) {
        parent::__construct($builder, $features, $mechanisms, $config, $logger);
    }

    /**
     * Builds the admin update URI as {admin base path}/{admin front name}/magewire/update.
     *
     * The admin has no store view, so the path comes from the admin base URL. That URL already
     * includes a subdirectory install, "index.php" when rewrites are off, and a custom admin URL.
     * The front name comes from the backend URL model, so it also follows a custom admin path.
     */
    public function getUpdateUri(): string
    {
        $basePath = rtrim((string) parse_url($this->backendUrl->getBaseUrl(), PHP_URL_PATH), '/');

        return $basePath . '/' . trim((string) $this->backendUrl->getAreaFrontName(), '/') . '/magewire/update';
    }
}
