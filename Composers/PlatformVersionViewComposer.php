<?php

namespace Modules\Workshop\Composers;

use Illuminate\Contracts\View\View;
use Modules\User\Contracts\Authentication;
use Modules\Workshop\Manager\ReleaseInfo;

/**
 * The version in the footer of the administration.
 *
 * Core puts a fixed number there. This composer runs after Core's and replaces it with the project's own
 * release: the newest entry of the project's CHANGELOG.md and the commit that is running.
 */
class PlatformVersionViewComposer
{
    public function __construct(
        private readonly ReleaseInfo $releases,
        private readonly Authentication $auth
    ) {
    }

    public function compose(View $view)
    {
        if (app('asgard.onBackend') === false) {
            return;
        }

        if (($version = $this->releases->label(base_path())) !== null) {
            $view->with('version', $version);
        }

        // the changelog page, for the footer to link the version to when the user may open it
        if ($this->auth->hasAccess('workshop.modules.index')) {
            $view->with('versionUrl', route('admin.workshop.changelog.index'));
        }
    }
}
