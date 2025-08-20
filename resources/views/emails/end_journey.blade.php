@extends('email.layout')
@section('content')
    <div class="content">
        <div class="content-body">
            <h1>{{ __('view_pages.hello') }} {{ $user_name }},</h1>
            <p>{{ __('view_pages.thank_you_for_choosing_our_service') }}</p>
            <p>{{ __('view_pages.we_have_received_your_feedback') }}</p>
            <p>{{ __('view_pages.attached_to_this_email') }}</p>
            <p>{{ __('view_pages.feel_free_to_reach_out') }}</p>
            <p>{{ __('view_pages.we_look_forward_to_serving_you_again') }}</p>
            <p>{{ __('view_pages.best_regards') }}<br> {{ __('view_pages.the_team') }}</p>
            <div class="footer">&copy; {{ date('Y') }} {{ __('view_pages.right_reserve') }}</div>
        </div>
    </div>
@endsection