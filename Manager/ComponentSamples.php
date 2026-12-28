<?php

namespace Modules\Workshop\Manager;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;

/**
 * The samples of the component reference page.
 *
 * A sample is one Blade file in Resources/views/admin/components/samples/<section>/. The page renders it
 * and can show its source, so a new file there is all it takes to add one. Files are listed by name; a
 * leading number ("02-button-groups") only sets the order and is left out of the title.
 */
class ComponentSamples
{
    /**
     * The sections in page order. True: the samples sit on a panel, as most parts do on a module page.
     * False: they are drawn straight on the page (boxes, which are panels themselves).
     */
    private const SECTIONS = [
        'typography' => true,
        'icons' => true,
        'buttons' => true,
        'labels' => true,
        'alerts' => true,
        'boxes' => false,
        'navs' => true,
        'forms' => true,
        'tables' => true,
        'lists' => true,
        'overlays' => true,
        'element-ui' => true,
    ];

    private const VIEW_PATH = 'workshop::admin.components.samples';

    public function __construct(private readonly Filesystem $files)
    {
    }

    /**
     * @return array<int, array{key: string, title: string, onPanel: bool, samples: array<int, array{id: string, title: string, view: string, source: string}>}>
     */
    public function sections(): array
    {
        $sections = [];

        foreach (self::SECTIONS as $key => $onPanel) {
            $samples = $this->samplesOf($key);

            if ($samples !== []) {
                $sections[] = [
                    'key' => $key,
                    'title' => trans("workshop::components.sections.$key"),
                    'onPanel' => $onPanel,
                    'samples' => $samples,
                ];
            }
        }

        return $sections;
    }

    private function samplesOf(string $section): array
    {
        $directory = __DIR__ . "/../Resources/views/admin/components/samples/$section";

        if (! $this->files->isDirectory($directory)) {
            return [];
        }

        $samples = [];

        foreach ($this->files->files($directory) as $file) {
            if (! Str::endsWith($file->getFilename(), '.blade.php')) {
                continue;
            }

            $name = Str::before($file->getFilename(), '.blade.php');

            $samples[$name] = [
                'id' => $section . '-' . preg_replace('/^\d+-/', '', $name),
                'title' => Str::ucfirst(str_replace('-', ' ', preg_replace('/^\d+-/', '', $name))),
                'view' => self::VIEW_PATH . ".$section.$name",
                'source' => trim($this->files->get($file->getPathname())),
            ];
        }

        ksort($samples);

        return array_values($samples);
    }
}
