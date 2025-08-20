@extends('email.layout')
@section('content')
    <div class="container" style="font-family: Arial, sans-serif; background-color: #f9f9f9; padding: 20px; border-radius: 8px; max-width: 600px; margin: 0 auto; border: 1px solid #e0e0e0;">
        <h1 style="color: #333; font-size: 24px; text-align: center; margin-bottom: 20px;">{{ __('view_pages.verification_mail_title') }}</h1>
        <p style="color: #555; font-size: 16px; line-height: 1.5; margin-bottom: 10px;">
            {{ __('view_pages.verification_otp') }} <strong>{!! $app_name !!}</strong> {{ __('view_pages.is') }}: <span style="font-weight: bold; color: #2c7be5;">{!! $otp !!}</span>
        </p>
        <p style="color: #555; font-size: 16px; line-height: 1.5; margin-bottom: 10px;">
            {{ __('view_pages.thank_you_message') }}
        </p>
        <p style="color: #555; font-size: 16px; line-height: 1.5; margin-bottom: 20px;">
            {{ __('view_pages.ignore_if_not_signed_up') }}
        </p>
        <div class="footer" style="text-align: center; margin-top: 20px; color: #888; font-size: 14px;">
            {!! $app_name !!}. {{ __('view_pages.all_rights_reserved') }}
        </div>
    </div>
@endsection