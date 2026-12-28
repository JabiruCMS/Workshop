@extends('layouts.master')

@section('content-header')
<h1>
    {{ trans('workshop::workshop.changelog') }} <small>{{ setting('core::site-name') }}</small>
</h1>
<ol class="breadcrumb">
    <li><a href="{{ route('dashboard.index') }}"><i class="fa fa-dashboard"></i> {{ trans('user::users.breadcrumb.home') }}</a></li>
    <li class="active">{{ trans('workshop::workshop.changelog') }}</li>
</ol>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="box box-primary">
                @if ($version)
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-code-fork"></i> {{ $version }}</h3>
                    </div>
                @endif
                <div class="box-body">
                    @include('workshop::admin.partials.changelog')
                </div>
            </div>
        </div>
    </div>
@stop
