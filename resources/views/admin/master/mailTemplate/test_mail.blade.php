@extends('admin.layouts.app')
@section('title', 'Main page')
@section('content')
{{-- {{session()->get('errors')}} --}}
<style>
    .select2-container--open .select2-dropdown {
        /* left: 10px; */
    }
</style>
<!-- Start Page content -->
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="box">
                    <div class="box-header with-border">
                        <a href="{{ url('mail_templates') }}">
                            <button class="btn btn-danger btn-sm pull-right" type="submit">
                                <i class="mdi mdi-keyboard-backspace mr-2"></i>@lang('view_pages.back')
                            </button>
                        </a>
                    </div>
                    <div class="box-body">
                        <form method="post" class="form-horizontal" action="{{ url('mail_templates/send_test_mail') }}">
                            @csrf
                            <span class="text-danger">{{ $errors->first('to_mail') }}</span>
                            <div class="row">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6">
                                    <div class="form-group">
                                        <label for="to_mail">@lang('view_pages.to_mail') <span class="text-danger">*</span></label>
                                        <input type="mail" class="form-control" name="to_mail" placeholder="Enter Your mail Address"></textarea>
                                    </div>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6">
                                    <div class="form-group">
                                        <!-- <label for="description">@lang('view_pages.description') <span class="text-danger">*</span></label>
                                        <textarea class="form-control" name="description" placeholder="Enter Your Text and Check Your mail Credentials are Correct"></textarea> -->
                                        <label for="">@lang('view_pages.mail_type') <span class="text-danger">*</span></label>
                                        <select name="mail_type" id="mail_type" class="form-control select2" required>
                                            <option value="" selected disabled>@lang('view_pages.select')</option>
                                            @foreach($mail_templates as $template)
                                                <option value="{{ $template->mail_type }}" {{ old('mail_type') == $template->mail_type ? 'selected' : '' }}>{{$template->mail_title}}</option>
                                            @endforeach
                                            <!-- <option value="trip_start_mail" {{ old('mail_type') == 'trip_start_mail' ? 'selected' : '' }}>@lang('view_pages.trip_start_mail')</option>
                                            <option value="invoice_mail" {{ old('mail_type') == 'invoice_mail' ? 'selected' : '' }}>@lang('view_pages.invoice_mail')</option> -->
                                        </select>
                                        <span class="text-danger">{{ $errors->first('mail_type') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                                    <div class="form-group">
                                        <button class="btn btn-primary btn-sm pull-right" type="submit">
                                            @lang('view_pages.send')
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- container -->
</div>
<!-- content -->
@endsection