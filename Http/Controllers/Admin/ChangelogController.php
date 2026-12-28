<?php

namespace Modules\Workshop\Http\Controllers\Admin;

use Illuminate\Contracts\View\View;
use Modules\Core\Http\Controllers\Admin\AdminBaseController;
use Modules\Workshop\Manager\ReleaseInfo;

class ChangelogController extends AdminBaseController
{
    public function __construct(private readonly ReleaseInfo $releases)
    {
        parent::__construct();
    }

    /**
     * The project's own changelog: the CHANGELOG.md at its root. The version in the footer links here.
     */
    public function index(): View
    {
        return view('workshop::admin.changelog.index', [
            'version' => $this->releases->label(base_path()),
            'changelog' => $this->releases->changelog(base_path()),
        ]);
    }
}
