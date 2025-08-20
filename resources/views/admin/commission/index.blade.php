@extends('admin.layouts.app')

@section('title', 'Company Driver Document')

@section('content')


<section class="content">

    <div class="row">
        <div class="col-12">
            <div class="box">
                <div class="box-header with-border">
                    <div class="row text-right">
                        {{-- @if(!auth()->user()->company_key) --}}
                        @if(auth()->user()->can('add-commission'))
                        <div class="col-12 text-right">
                            <a href="{{url('commission/create')}}" class="btn btn-primary btn-sm">
                                <i class="mdi mdi-plus-circle mr-2"></i>@lang('view_pages.add_commission')</a>
                        </div>
                        @endif
                        {{-- @endif --}}

                    </div>
                </div>

                <div id="js-cancellation-partial-target">
                    <include-fragment src="commission/fetch">
                        <span style="text-align: center;font-weight: bold;">@lang('view_pages.loading')</span>
                    </include-fragment>
                </div>

            </div>
        </div>
    </div>
    
</section>

@endsection