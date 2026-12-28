{{--
    A CHANGELOG.md, drawn. $changelog is its HTML (ReleaseInfo::changelog()) or null when there is no file.

    Entries usually start with a tag such as [FEATURE] or [BUG]; those become labels.
    v-pre: the text of a changelog is not a Vue template.
--}}
@once
    @push('css-stack')
        <style>
            .changelog > h1 { margin: 0 0 14px; font-size: 18px; }
            .changelog > h2 { margin: 22px 0 8px; font-size: 16px; font-weight: 600; }
            .changelog > :first-child { margin-top: 0; }
            .changelog ul { margin-bottom: 0; padding-left: 22px; }
            .changelog li { margin: 3px 0; }
            .changelog li > .label { margin-right: 4px; }
        </style>
    @endpush
@endonce

@if ($changelog)
    @php
        $changelogLabels = ['FEATURE' => 'success', 'ADDED' => 'success', 'BUG' => 'danger', 'BUGFIX' => 'danger', 'FIX' => 'danger', 'SECURITY' => 'danger', 'CHANGED' => 'warning', 'REMOVED' => 'default'];
        $changelog = preg_replace_callback('/(<li>\s*(?:<p>)?)\[([A-Za-z]{2,12})\]\s*/', function ($match) use ($changelogLabels) {
            $tag = strtoupper($match[2]);

            return $match[1] . '<span class="label label-' . ($changelogLabels[$tag] ?? 'default') . '">' . $tag . '</span> ';
        }, $changelog);
    @endphp
    <div class="changelog" v-pre>{!! $changelog !!}</div>
@else
    <p class="text-muted" style="margin: 0">{{ trans('workshop::modules.no changelog') }}</p>
@endif
