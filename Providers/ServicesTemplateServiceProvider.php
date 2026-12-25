<?php

namespace Templates\Services\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class ServicesTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Services';

    protected string $moduleNameLower = 'services';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
