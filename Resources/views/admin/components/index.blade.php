{{--
    The component reference.

    Each sample is a file in samples/<section>/ (see Manager/ComponentSamples). The admin layout hands the
    whole page to Vue, so a sample may use Element UI components, but only with fixed values: there is no
    data behind the page. Scripts and styles cannot sit in a sample; the ones the samples need are below.

    An admin theme can add a section of its own with a partials/component-reference view.
--}}
@extends('layouts.master')

@section('content-header')
<h1>
    {{ trans('workshop::components.title') }}
</h1>
<ol class="breadcrumb">
    <li><a href="{{ route('dashboard.index') }}"><i class="fa fa-dashboard"></i> {{ trans('user::users.breadcrumb.home') }}</a></li>
    <li class="active">{{ trans('workshop::components.breadcrumb.components') }}</li>
</ol>
@stop

@push('css-stack')
    {{-- Only what the page itself needs, in plain CSS, so it reads the same under any admin theme --}}
    <style>
        /* the two columns as a flex row, so the index column is as tall as the samples and the index can stay in view */
        @media (min-width: 992px) {
            .reference-layout { display: flex; }
            .reference-layout > [class*="col-"] { float: none; }
        }
        .reference-index { position: sticky; top: calc(var(--jb-topbar-height, 0px) + 16px); margin-bottom: 20px; }
        .reference-index > li > a { padding: 6px 10px; }
        .reference-intro { margin: 0 0 20px; max-width: 760px; }
        .reference-heading { margin: 34px 0 0; font-size: 20px; scroll-margin-top: calc(var(--jb-topbar-height, 0px) + 16px); }
        .reference-heading:first-of-type { margin-top: 0; }
        .reference-sample { margin-top: 18px; }
        .reference-sample-title { margin: 0 0 8px; font-size: 13px; font-weight: 600; }
        .reference-sample > .box { margin-bottom: 4px; }
        .reference-source-toggle { font-size: 12px; }
        .reference-source { max-height: 340px; margin: 6px 0 0; overflow: auto; font-size: 12px; white-space: pre; }
        .reference-row > * { margin: 0 4px 8px 0; }
    </style>
@endpush

@section('content')
    <div class="row reference-layout">
        <div class="col-md-2 hidden-sm hidden-xs">
            <ul class="nav nav-pills nav-stacked reference-index">
                @foreach ($sections as $section)
                    <li><a href="#reference-{{ $section['key'] }}">{{ $section['title'] }}</a></li>
                @endforeach
                @if (view()->exists('partials.component-reference'))
                    <li><a href="#reference-theme">{{ trans('workshop::components.theme') }}</a></li>
                @endif
            </ul>
        </div>
        <div class="col-md-10">
            <p class="reference-intro text-muted">{{ trans('workshop::components.intro') }}</p>

            @foreach ($sections as $section)
                <h2 class="reference-heading" id="reference-{{ $section['key'] }}">{{ $section['title'] }}</h2>

                @foreach ($section['samples'] as $sample)
                    <div class="reference-sample">
                        <h3 class="reference-sample-title text-muted">{{ $sample['title'] }}</h3>

                        @if ($section['onPanel'])
                            <div class="box">
                                <div class="box-body">
                                    @include($sample['view'])
                                </div>
                            </div>
                        @else
                            @include($sample['view'])
                        @endif

                        <a class="reference-source-toggle" data-toggle="collapse" href="#reference-source-{{ $sample['id'] }}">
                            <i class="fa fa-code"></i> {{ trans('workshop::components.markup') }}
                        </a>
                        {{-- v-pre: the source is text, Vue must not read it as a template --}}
                        <pre class="reference-source collapse" id="reference-source-{{ $sample['id'] }}" v-pre>{{ $sample['source'] }}</pre>
                    </div>
                @endforeach
            @endforeach

            {{-- the active admin theme's own section, if it has one --}}
            @includeIf('partials.component-reference')
        </div>
    </div>
@stop

@section('scripts')
<?php $locale = App::getLocale(); ?>
<script type="text/javascript">
    // What the samples need started, the way module pages start it themselves
    $(function () {
        $('.reference-sample input[type="checkbox"].flat-blue, .reference-sample input[type="radio"].flat-blue').iCheck({
            checkboxClass: 'icheckbox_flat-blue',
            radioClass: 'iradio_flat-blue'
        });

        $('.reference-sample [data-toggle="tooltip"]').tooltip();
        $('.reference-sample [data-toggle="popover"]').popover();

        if ($.fn.selectize) {
            $('.reference-sample select.selectize').selectize({plugins: ['remove_button']});
        }

        $('.reference-sample .data-table').dataTable({
            "paginate": true,
            "lengthChange": true,
            "filter": true,
            "sort": true,
            "info": true,
            "autoWidth": true,
            "pageLength": 5,
            "lengthMenu": [5, 10, 25],
            "language": {
                "url": '<?php echo Module::asset("core:js/vendor/datatables/{$locale}.json") ?>'
            }
        });
    });
</script>
@stop
