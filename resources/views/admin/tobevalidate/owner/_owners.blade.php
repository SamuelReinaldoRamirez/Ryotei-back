<div class="box-body">
    <div class="table-responsive">
        <table class="table table-hover" style="border-collapse: collapse; border-spacing: 0px; width: 100%;" id="DataTables_Table_0" role="grid" aria-describedby="DataTables_Table_0_info">
            <thead>
                <tr>
                    <th> @lang('view_pages.s_no')</th>
                    <th> @lang('view_pages.company_name')</th>
                    <th> @lang('view_pages.owner_name')</th>
                    <th> @lang('view_pages.email')</th>
                    <th> @lang('view_pages.mobile')</th>
                    @if (auth()->user()->can('view-owner-document'))
                    <th> @lang('view_pages.document_view')</th>
                    @endif
                    <th> @lang('view_pages.approve_status')</th>
                </tr>
            </thead>
            <tbody>
                @if (count($results) < 1)
                    <tr>
                        <td class="no-result text-center" colspan="11">
                            <p id="no_data" class="lead no-data text-center">
                                <img src="{{asset_url('assets/img/dark-data.svg')}}" style="width:150px;margin-top:25px;margin-bottom:25px;" alt="">
                                <h4 class="text-center" style="color:#333;font-size:25px;">@lang('view_pages.no_data_found')</h4>
                            </p>
                        </td>
                    </tr>
                @else
                    @php $i= $results->firstItem(); @endphp
                    @foreach ($results as $key => $result)
                    <tr>
                        <td>{{ $i++ }} </td>
                        <td>{{ $result->company_name }}</td>
                        <td>{{ $result->owner_name }}</td>
                        <td>{{ $result->email }}</td>
                        <td>{{ $result->mobile }}</td>
                        @if (auth()->user()->can('view-owner-document'))
                        <td class="manage-driver text-center">
                            <a href="{{url('tobevalidate/owner/view', $result->id) }}" class="btn btn-social-icon btn-bitbucket">
                                <i class="fa fa-file-code-o"></i>
                            </a>
                        </td>
                        @endif
                        <td>
                            @if ($result->approve == '1')
                                <span class="badge badge-success font-size-10">{{trans('view_pages.approved')}}</span>
                            @else
                                <span class="badge badge-danger font-size-10">{{trans('view_pages.blocked')}}</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
</div>