@extends('email.layout')

@section('content')
    <div class="content">
        <div class="content-body">
            {!! $mailData !!}
        </div>
    </div>
@endsection