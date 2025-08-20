<div class="box-body">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>@lang('view_pages.s_no')</th>
                    <th>@lang('view_pages.name')</th>
                    <th>@lang('view_pages.area')</th>
                    <th>@lang('view_pages.company_name')</th>
                    <th>@lang('view_pages.email')</th>
                    <th>@lang('view_pages.mobile')</th>
                    @if(auth()->user()->can('fleet-driver-document'))
                    <th>@lang('view_pages.document_view')</th>
                    @endif
                    <th>@lang('view_pages.approve_status')</th>
                </tr>
            </thead>
            <tbody>
                @if( isset($results) && count($results) < 1 )
                    <tr>
                        <td colspan="11">
                            <p id="no_data" class="lead no-data text-center">
                                <img src="{{asset_url('assets/img/dark-data.svg')}}" style="width:150px;margin-top:25px;margin-bottom:25px;" alt="">
                                <h4 class="text-center" style="color:#333;font-size:25px;">@lang('view_pages.no_data_found')</h4>
                            </p>
                        </td>
                    </tr>
                @else
                    @php  $i= $results->firstItem(); @endphp
                    @foreach($results as $key => $result)
                    <tr>
                        <td>{{ $key+1 }} </td>
                        <td>{{ $result->name }}</td>
                        <td>
                            @if($result->serviceLocation)
                                {{ $result->serviceLocation->name }}
                            @endif
                        </td>
                        <td>
                            @if(optional($result->owner)->company_name)
                                {{ $result->owner->company_name }}
                            @endif
                        </td>
                        <td>{{ $result->email }}</td>
                        <td>{{ $result->mobile }}</td>
                        @if(auth()->user()->can('fleet-driver-document'))         
                        <td>
                            <a href="{{url('tobevalidate/driver/view', $result->id) }}" class="btn btn-social-icon btn-bitbucket">
                                <i class="fa fa-file-code-o"></i>
                            </a>
                        </td>
                        @endif
                        <td>
                            @if($result->approve)
                                <button class="btn btn-success btn-sm">{{ trans('view_pages.approved') }}</button>
                            @else
                                <button class="btn btn-danger btn-sm">{{ trans('view_pages.disapproved') }}</button>
                            @endif  
                        </td>
                    </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
</div>