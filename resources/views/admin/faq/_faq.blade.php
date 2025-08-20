<table class="table table-hover">
    <thead>
        <tr>
            <th>@lang('view_pages.s_no')</th>
            <th>@lang('view_pages.question')</th>
            <th style="width:50%">@lang('view_pages.answer')</th>
            <!-- <th>@lang('view_pages.user_type')</th> -->
            <th>@lang('view_pages.status')</th>
            <th>@lang('view_pages.action')</th>
        </tr>
    </thead>
    <tbody>
        @php  $i= $results->firstItem(); @endphp

        @forelse($results as $key => $result)
            <tr>
                <td>{{ $i++ }} </td>
                <td>{{$result->question}}</td>
                <td>{!! $result->answer !!}</td>
                <!-- <td>
                    <span class="label label-warning">{{ ucfirst($result->user_type) }}</span>
                </td> -->
                @if($result->active)
                    <td>
                        <span class="label label-success">@lang('view_pages.active')</span>
                    </td>
                @else
                <td>
                    <span class="label label-danger">@lang('view_pages.inactive')</span>
                </td>
                @endif
                <td>
                    <button type="button" class="btn btn-info btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">@lang('view_pages.action')
                    </button>
                    <div class="dropdown-menu">
                        @if (auth()->user()->can('edit-faq'))
                            @switch($result->user_type)
                                @case('user')
                                    <a class="dropdown-item" href="{{ url('/user', $result->id) }}">
                                        <i class="fa fa-pencil"></i>@lang('view_pages.edit')
                                    </a>
                                    @break
                                @case('driver')
                                    <a class="dropdown-item" href="{{ url('/driver', $result->id) }}">
                                        <i class="fa fa-pencil"></i>@lang('view_pages.edit')
                                    </a>
                                    @break
                                @case('owner')
                                    <a class="dropdown-item" href="{{ url('/fleet', $result->id) }}">
                                        <i class="fa fa-pencil"></i>@lang('view_pages.edit')
                                    </a>
                                    @break
                                @default
                            @endswitch
                        @endif
                        @if (auth()->user()->can('toggle-faq'))
                            @if($result->active)
                                @switch($result->user_type)
                                    @case('user')
                                        <a class="dropdown-item" href="{{url('/toggle-user-faq-status',$result->id)}}">
                                            <i class="fa fa-dot-circle-o"></i>@lang('view_pages.inactive')
                                        </a>
                                        @break
                                    @case('driver')
                                        <a class="dropdown-item" href="{{url('/toggle-driver-faq-status',$result->id)}}">
                                            <i class="fa fa-dot-circle-o"></i>@lang('view_pages.inactive')
                                        </a>
                                        @break
                                    @case('owner')
                                        <a class="dropdown-item" href="{{url('/toggle-fleet-faq-status',$result->id)}}">
                                            <i class="fa fa-dot-circle-o"></i>@lang('view_pages.inactive')
                                        </a>
                                        @break
                                    @default
                                @endswitch
                            @else
                                @switch($result->user_type)
                                    @case('user')
                                        <a class="dropdown-item" href="{{url('/toggle-user-faq-status',$result->id)}}">
                                            <i class="fa fa-dot-circle-o"></i>@lang('view_pages.active')
                                        </a>
                                        @break
                                    @case('driver')
                                        <a class="dropdown-item" href="{{url('/toggle-driver-faq-status',$result->id)}}">
                                            <i class="fa fa-dot-circle-o"></i>@lang('view_pages.active')
                                        </a>
                                        @break
                                    @case('owner')
                                        <a class="dropdown-item" href="{{url('/toggle-fleet-faq-status',$result->id)}}">
                                            <i class="fa fa-dot-circle-o"></i>@lang('view_pages.active')
                                        </a>
                                        @break
                                    @default
                                @endswitch
                            @endif
                        @endif
                        @if (auth()->user()->can('delete-faq'))
                            @switch($result->user_type)
                                @case('user')
                                    <a class="dropdown-item sweet-delete" href="{{url('/delete-user-faq',$result->id)}}">
                                        <i class="fa fa-trash-o"></i>@lang('view_pages.delete')
                                    </a>
                                    @break
                                @case('driver')
                                    <a class="dropdown-item sweet-delete" href="{{url('/delete-driver-faq',$result->id)}}">
                                        <i class="fa fa-trash-o"></i>@lang('view_pages.delete')
                                    </a>
                                    @break
                                @case('owner')
                                    <a class="dropdown-item sweet-delete" href="{{url('/delete-fleet-faq',$result->id)}}">
                                        <i class="fa fa-trash-o"></i>@lang('view_pages.delete')
                                    </a>
                                    @break
                                @default
                            @endswitch
                        @endif
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="11">
                    <p id="no_data" class="lead no-data text-center">
                        <img src="{{asset_url('assets/img/dark-data.svg')}}" style="width:150px;margin-top:25px;margin-bottom:25px;" alt="">
                        <h4 class="text-center" style="color:#333;font-size:25px;">@lang('view_pages.no_data_found')</h4>
                    </p>
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<ul class="pagination pagination-sm pull-right">
    <li>
        <a href="#">{{$results->links()}}</a>
    </li>
</ul>