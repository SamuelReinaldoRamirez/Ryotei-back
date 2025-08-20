@extends('admin.layouts.web_header');

@section('title', 'Admin');

<style>
    .driver a.nav-link {
        display: block;
    }
    .nav-link.driver {
        background: var(--logo-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
</style>
@if($data)
<div class="row">
    <div class="col-12 m-auto pt-10">
        <img src="{{ ($p.'/'.$data->safety) }}" alt="" class="w-100">
    </div>
</div>
<div class="container my-10">
    <div class="row">
        <div class="col-10 m-auto">
            {!! $data->safetytext !!}
        </div>
    </div>
</div>
@endif


@extends('admin.layouts.web_footer')