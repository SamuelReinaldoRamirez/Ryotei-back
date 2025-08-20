<div class="box-body">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th> @lang('view_pages.s_no')<span style="float: right;"></span></th>
                    <th> @lang('view_pages.name')<span style="float: right;"></span></th>
                    <th> @lang('view_pages.email')<span style="float: right;"></span></th>
                    <th> @lang('view_pages.mobile')<span style="float: right;"></span></th>
                    <th> @lang('view_pages.message')<span style="float: right;"></span></th>
                    <th> @lang('view_pages.created_at')<span style="float: right;"></span></th>
                </tr>
            </thead>
            <tbody>
                @if(count($results) < 1 )
                    <tr>
                        <td colspan="11">
                            <p id="no_data" class="lead no-data text-center">
                                <img src="{{asset_url('assets/img/dark-data.svg')}}" style="width:150px;margin-top:25px;margin-bottom:25px;" alt="">
                            <h4 class="text-center" style="color:#333;font-size:25px;">@lang('view_pages.no_data_found')</h4>
                            </p>
                        </td>
                    </tr>
                @else
                    @php  
                        $i= $results->firstItem(); 
                    @endphp
                    @foreach($results as $key => $result)
                    <tr>
                        <td>{{ $key+1 }} </td>
                        <td>{{ $result->name }}</td>
                        <td>{{ $result->email }}</td>
                        <td>{{ $result->mobile }}</td>
                        <td>{{ $result->message }}</td>
                        <td>{{ $result->created_at }}</td>
                    </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
        <div class="text-right"><span  style="float:right">{{$results->links()}}</span></div>
    </div>
</div>