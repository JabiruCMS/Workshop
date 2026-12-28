<?php

namespace Modules\Workshop\Http\Controllers\Admin;

use FloatingPoint\Stylist\Theme\Theme;
use Modules\Core\Http\Controllers\Admin\AdminBaseController;
use Modules\Workshop\Manager\ReleaseInfo;
use Modules\Workshop\Manager\ThemeManager;

class ThemesController extends AdminBaseController
{
    public function __construct(
        private readonly ThemeManager $themeManager,
        private readonly ReleaseInfo $releases
    ) {
        parent::__construct();
    }

    /**
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $themes = $this->themeManager->all();

        return view('workshop::admin.themes.index', compact('themes'));
    }

    /**
     * @param Theme $theme
     * @return \Illuminate\View\View
     */
    public function show(Theme $theme)
    {
        // the theme's CHANGELOG.md as HTML, null when it has none
        $changelog = $this->releases->changelog($theme->getPath());

        return view('workshop::admin.themes.show', compact('theme', 'changelog'));
    }
}
