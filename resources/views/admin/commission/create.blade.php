@extends('admin.layouts.app')
@section('title', 'Main page')

@section('content')

<div class="content">
    <div class="container-fluid">

        <div class="row">
            <div class="col-sm-12">
                <div class="box">

                    <div class="box-header with-border">
                        <a href="{{ url('commission') }}">
                            <button class="btn btn-danger btn-sm pull-right" type="submit">
                                <i class="mdi mdi-keyboard-backspace mr-2"></i>
                                @lang('view_pages.back')
                            </button>
                        </a>
                    </div>

                    <div class="col-sm-12">

                        <form method="post" class="form-horizontal" action="{{ url('commission/store') }}">
                            @csrf

                            <div class="row">
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="driver_type">@lang('view_pages.driver_type') <span class="text-danger">*</span></label>
                                        <select name="driver_type" id="driver_type" class="form-control" required>
                                            <option value="" selected disabled>@lang('view_pages.select')</option>
                                            <option value="independent_driver" {{ old('driver_type') == 'independent_driver' ? 'selected' : '' }} >@lang('view_pages.independent_driver')</option>
                                            <option value="fleet_driver" {{ old('driver_type') == 'fleet_driver' ? 'selected' : '' }} >@lang('view_pages.fleet_driver')</option>
                                        </select>
                                        <span class="text-danger">{{ $errors->first('driver_type') }}</span>
                                    </div>
                                </div>
                                
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="title">
                                            Commission Type For Driver
                                        </label>
                                        <select name="commission_type" class="form-control" id="title" fdprocessedid="y96ltr" required>
                                            <option style="text-align: left;" value="percentage" selected="">Percentage</option>
                                            <option style="text-align: left;" value="fixed">Fixed</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="title">
                                            Commission Amount
                                        </label>
                                        <input name="amount" type="text" class="form-control" required>
                                    </div>
                                </div>

                            </div>

                            <div class="form-group">
                                <div class="col-12">
                                    <button class="btn btn-primary btn-sm pull-right m-5" type="submit">
                                        @lang('view_pages.save')
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection