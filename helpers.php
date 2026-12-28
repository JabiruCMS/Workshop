<?php

if (! function_exists('module_version')) {
    /**
     * The release of a module and the commit that is running, such as "v13.0 (2a09572)".
     */
    function module_version(\Nwidart\Modules\Laravel\Module $module)
    {
        return app(\Modules\Workshop\Manager\ReleaseInfo::class)->label($module->getPath());
    }
}

if (! function_exists('theme_version')) {
    /**
     * The release of a theme and the commit that is running, such as "v13.0 (b328a58)".
     */
    function theme_version(\FloatingPoint\Stylist\Theme\Theme $theme)
    {
        return app(\Modules\Workshop\Manager\ReleaseInfo::class)->label($theme->getPath());
    }
}
