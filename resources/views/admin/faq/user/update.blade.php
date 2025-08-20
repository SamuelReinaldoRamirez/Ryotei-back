@extends('admin.layouts.app')
@section('title', 'Main page')

@section('content')
{{-- {{session()->get('errors')}} --}}

    <!-- Start Page content -->
    <div class="content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-sm-12">
                    <div class="box">

                        <div class="box-header with-border">
                            <h2 class="float-left"> @lang('pages_names.update_user_faq') </h2>
                            <a class="float-right" href="{{ url('user') }}">
                                <button class="btn btn-danger btn-sm pull-right" type="submit">
                                    <i class="mdi mdi-keyboard-backspace mr-2"></i>
                                    @lang('view_pages.back')
                                </button>
                            </a>
                        </div>

                        <div class="col-sm-12">

                            <form method="post" class="form-horizontal" action="{{ url('update-user',$item->id) }}">
                                @csrf

                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="admin_id">@lang('view_pages.select_area')
                                                <span class="text-danger">*</span>
                                            </label>
                                            <select name="service_location_id" id="service_location_id" class="form-control"
                                                required>
                                                <option value="">@lang('view_pages.select_area')</option>
                                                @foreach ($cities as $key => $city)
                                                    <option value="{{ $city->id }}" {{ old('service_location_id',$item->service_location_id) == $city->id ? 'selected' : '' }} >{{ $city->name }}</option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger">{{ $errors->first('service_location_id') }}</span>
                                        </div>
                                    </div>

                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="question">@lang('view_pages.question') <span class="text-danger">*</span></label>
                                            <input class="form-control" type="text" id="question" name="question"
                                                value="{{ old('question',$item->question) }}" required
                                                placeholder="@lang('view_pages.enter') @lang('view_pages.question')">
                                            <span class="text-danger">{{ $errors->first('question') }}</span>
                                        </div>
                                    </div>
                                    <!-- Passenger -->
                                    <input type="text" name="user_type" value="user" hidden>
                                    <!-- Passenger -->
                                </div>

                                <div class="row">
                                    
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="answer">@lang('view_pages.answer') <span class="text-danger">*</span></label>
                                            <!-- <input class="form-control" type="text" id="answer" name="answer" value="{{ old('answer',$item->answer) }}" required="" placeholder="@lang('view_pages.enter') @lang('view_pages.answer')"> -->
                                            
                                            <textarea class="ckeditor form-control" id="answer" name="answer" value="{{ old('answer',$item->answer) }}" required="">{{ $item->answer }}</textarea>

                                            <span class="text-danger">{{ $errors->first('answer') }}</span>

                                        </div>
                                    </div>
                                </div>


                                <div class="form-group">
                                    <div class="col-12">
                                        <button class="btn btn-primary btn-sm pull-right m-5" type="submit">
                                            @lang('view_pages.update')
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
    <!-- container -->
</div>
<!-- content -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.ckeditor.com/4.16.0/standard/ckeditor.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $('.ckeditor').ckeditor();
    });
</script>
@endsection
