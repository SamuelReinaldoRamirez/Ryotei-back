@extends('admin.layouts.app')
@section('content')
<section class="content">
    <div class="row">
        <div class="col-12">
            <div class="box">
                <div class="box-body box-profile pad0">
                    <div class="row">
                        <div class="col-md-2 m-auto text-right">
                            <img class="avatar avatar-xxl avatar-bordered" src="{{ $item->user->profile_pic ?: asset_url('/assets/img/user-dummy.svg') }}" alt="">
                        </div>
                        <div class="col-md-4 col-12">
                            <div>
                                <h3><span class="text-gray">{{ $item->name }}</span></h3>
                                <p><span class="text-gray"> {{ $item->user->email }}<br>{{ $item->user->mobile }}</span></p>
                                <p>
                                @php $rating = $item->rating($item->user_id); @endphp
                                @foreach (range(1, 5) as $i)
                                <span class="fa-stack" style="width:1em">
                                @if ($rating > 0)
                                @if ($rating > 0.5)
                                <i class="fa fa-star checked" style="color: yellow"></i>
                                @else
                                <i class="fa fa-star-half-o" style="color: yellow"></i>
                                @endif
                                @else
                                <i class="fa fa-star-o " style="color: yellow"></i>
                                @endif
                                @php $rating--; @endphp
                                </span>
                                @endforeach
                                {{-- <span>
                                <i class="fa fa-star" style="color: yellow"></i>
                                <i class="fa fa-star" style="color: yellow"></i>
                                <i class="fa fa-star" style="color: yellow"></i>
                                <i class="fa fa-star" style="color: yellow"></i>
                                <i class="fa fa-star" style="color: yellow"></i>
                                </span> --}}
                                </p>
                            </div>
                        </div>
                        <div class="col-md-2 m-auto">
                            <img class="w-fill" src="{{ $item->vehicleType ? $item->vehicleType->icon : asset_url('assets/images/2.jpg') }}" alt="" style="border-radius:5px;" >
                        </div>
                        <div class="col-md-4 col-12">
                            <div class="box-header with-border">
                                <a href="{{ url('drivers') }}">
                                    <button class="btn btn-danger btn-sm pull-right" type="submit">
                                        <i class="mdi mdi-keyboard-backspace mr-2"></i>@lang('view_pages.back')
                                    </button>
                                </a>
                            </div>

                            <div>
                                <h3>
                                    <span class="text-gray">
                                        {{ $item->carMake ? $item->carMake->name : 'vehicle Not Assigned' }}
                                    </span>
                                </h3>
                                <p>
                                    <span class="text-gray">
                                    {{ $item->carModel ? $item->carModel->name : 'vehicle Not Assigned' }}
                                    ({{ $item->vehicleType ? $item->vehicleType->name : 'vehicle Not Assigned' }})
                                    </span>
                                </p>
                                <p>
                                    <span class="text-gray">{{ $item->car_number ?? 'Vehicle Not Assigned' }}</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="box">
                <div class="col-sm-12">
                    <form method="post" class="form-horizontal" action="{{ url('drivers/attach-to-fleet',$item->id) }}">
                        @csrf
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="owner_id">@lang('view_pages.fleet_company') <span class="text-danger">*</span></label>
                                    <select name="owner_id" id="owner_id" class="form-control" required>
                                        <option value="" selected disabled>@lang('view_pages.select')</option>
                                        @foreach($companies as $key => $company)
                                            <option value="{{$company->id}}" {{ old('id') == $company->id ? 'selected' : '' }}>{{$company->company_name}}</option>
                                        @endforeach
                                    </select>
                                    <span class="text-danger">{{ $errors->first('vehicle_make_for') }}</span>
                                </div>
                            </div>
                            <div class="col-2">
                                <div class="form-group">
                                    <label for=""></label>
                                    <button class="btn btn-primary btn-sm m-5 form-control" name="submit-attach-to-fleet" value="submit-attach-to-fleet" type="submit">
                                        @lang('view_pages.attach_to_fleet')
                                    </button>
                                </div>
                            </div>
                            <div class="col-4"></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection