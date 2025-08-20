<?php

namespace App\Http\Controllers\Api\V1\Common;

use App\Models\Country;
use App\Http\Controllers\ApiController;
use App\Transformers\CountryTransformer;
use App\Transformers\CountryNewTransformer;
use App\Models\Admin\Onboarding;

use App\Transformers\OnboardingTransformer;
use App\Models\Request\Request;
use App\Mail\EndJourneyMail;
use Illuminate\Support\Facades\Mail;

class CountryController extends ApiController
{
    public function index()
    {
        $countriesQuery = Country::active();
        $countries = filter($countriesQuery, new CountryTransformer)->defaultSort('name')->get();
        return $this->respondOk($countries);
    }

    public function indexNew()
    {
        $countriesQuery = Country::active();
        $onboardingQuery = Onboarding::active();
        $countries = filter($countriesQuery, new CountryNewTransformer)->defaultSort('name')->get();
        $onboarding = filter($onboardingQuery, new OnboardingTransformer)->defaultSort('title')->get();
        $response = [
            'countries' => $countries,
            'onboarding' => $onboarding
        ];
        return $this->respondOk($response);
    }

    // Created by aamir
    public function end_journey_send_email(Request $request)
    {
        $user_name = "Aamir khan yunus khan";
        $user_mail = "aykhan201@yopmail.com";
        return view ('email.mails.journeyEndMail',compact('user_name'));
        // $email_sent = Mail::to($user_mail)->send(new EndJourneyMail($user_name));
    }
    // Created by aamir
}