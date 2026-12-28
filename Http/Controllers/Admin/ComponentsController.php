<?php

namespace Modules\Workshop\Http\Controllers\Admin;

use Illuminate\Contracts\View\View;
use Modules\Core\Http\Controllers\Admin\AdminBaseController;
use Modules\Workshop\Manager\ComponentSamples;

class ComponentsController extends AdminBaseController
{
    public function __construct(private readonly ComponentSamples $samples)
    {
        parent::__construct();
    }

    /**
     * The component reference: the interface parts module pages are built from, drawn by the current admin theme.
     */
    public function index(): View
    {
        return view('workshop::admin.components.index', ['sections' => $this->samples->sections()]);
    }
}
