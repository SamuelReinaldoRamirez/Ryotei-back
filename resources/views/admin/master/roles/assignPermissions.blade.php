@extends('admin.layouts.app')
@section('title', 'Main page')
@section('content')
<!-- Start Page content -->
<style>
    div.collapse, .collapse.show {
        background: azure !important;
        border: 1px solid black !important;
    }
    .card {
        margin-bottom: 0rem !important;
    }
    /* For the button hover/focus */
    .btn-link:hover, .btn-link:focus {
        text-decoration: none;
        color: #dd7a05 !important;
    }

    /* For the span hover/focus */
    .custom-span:hover, .custom-span:focus {
        text-decoration: none;
        color: #dd7a05 !important;
        outline: none; /* Optional: removes the outline */
    }
    div.card-header {
        padding:15px !important;
    }
    [type="checkbox"]+label:before, [type="checkbox"]:not(.filled-in)+label:after {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 20px;
        height: 20px;
        z-index: 0;
        border: 2px solid #5a5a5a;
        border-radius: 1px;
        margin-top: 2px;
        -webkit-transition: 0.2s;
        -o-transition: 0.2s;
        transition: 0.2s;
    }
</style>
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="box">
                    <div class="box-header with-border">
                        <a href="{{ url('roles') }}">
                            <button class="btn btn-danger btn-sm pull-right" type="submit">
                                <i class="mdi mdi-keyboard-backspace mr-2"></i> @lang('view_pages.back')
                            </button>
                        </a>
                    </div>
                    <div class="mb-3">
                        <form  method="post" class="form-horizontal" action="{{url('roles/assign/permissions/update',$role->id)}}">
                            {{csrf_field()}}
                            <div class="form-group">
                            <!-- <div class="form-group m-b-25 mt-10"> -->
                                <div class="col-6">
                                    <label for="name">@lang('view_pages.name')</label>
                                    <input class="form-control" type="text" id="name" name="name" value="{{old('name',$role->name)}}" required="" placeholder="@lang('view_pages.enter_role')" disabled>
                                    <span class="text-danger">{{ $errors->first('name') }}</span>
                                </div>
                            </div>
                            <div class="accordion" id="accordionExample">
                                @php $i = 0; @endphp
                                <div class="row">
                                @foreach($permissions as $key=>$result)
                                @php $i++; @endphp
                                    <div class="col-lg-4 col-xl-4 col-md-4 col-4">
                                        <div class="card">
                                            <div class="card-header" id="heading_{{$key}}" style="background-color: {{ $i % 2 == 0 ? '#f0f0f0' : '#d3d3d3' }};">
                                                <h5 class="mb-0">
                                                    <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapse_{{$key}}" aria-expanded="false" aria-controls="collapse_{{$key}}" style="text-transform: capitalize;">
                                                        <span style="margin-right: 10px;">{{ $i }})</span> {{$key}}
                                                    </button>
                                                </h5>
                                            </div>
                                            <div id="collapse_{{$key}}" class="collapse" aria-labelledby="heading_{{$key}}" data-parent="#accordionExample">
                                                <div class="card-body">
                                                    @foreach($result as $sub_key=>$permission)
                                                        @php $checked='' @endphp
                                                        @foreach($role->permissions as $key => $role_permission)
                                                            @if($permission->id == $role_permission->id)
                                                                @php $checked = 'checked' @endphp
                                                                @break
                                                            @else
                                                                @php $checked = '' @endphp
                                                            @endif
                                                        @endforeach
                                                        <input class="form-group" id="checkbox_{{$permission->id}}" type="checkbox" name="permissions[]" value="{{$permission->id}}" {{ $checked }}>
                                                        <label for="checkbox_{{$permission->id}}">{{$permission->name}}</label><br>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                                </div>
                            </div><br>
                            <div class="row">
                                <div class="col-12" style="text-align: center;">
                                    <div class="form-group">
                                        <button class="btn w-lg btn-primary" style="width:20%;border: 1px solid black;" type="submit">@lang('view_pages.save')</button>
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