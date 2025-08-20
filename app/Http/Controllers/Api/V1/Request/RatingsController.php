<?php

namespace App\Http\Controllers\Api\V1\Request;

use App\Models\Request\RequestRating;

use App\Models\Admin\DriverTip;

use App\Base\Constants\Auth\Role as RoleSlug;
use App\Http\Controllers\Api\V1\BaseController;
use App\Http\Requests\Request\TripRatingRequest;
use Kreait\Firebase\Contract\Database;
use Exception;

use Illuminate\Http\Request;
use App\Models\Cms\FrontPage;
use Illuminate\Support\Facades\Storage;
// Loaded by aamir
use Barryvdh\DomPDF\Facade as PDF;
use App\Models\Request\Request as RequestRequest;
use Illuminate\Support\Facades\Mail;
use App\Mail\EndJourneyMail;
use App\Mail\WelcomeMail;
use Mpdf\Mpdf;

class RatingsController extends BaseController
{
    /**
        * Rate The Request B/W User & Driver
        * @bodyParam request_id uuid required id of request
        * @bodyParam rating float required rating of the request
        * @bodyParam comment string optional comment of the request
        * @response {
            "success": true,
            "message": "rated_successfully"
        }
    */

    protected $request_model;

    public function __construct(Database $database)
    {
        $this->database = $database;
    }

    public function rateRequest(TripRatingRequest $request)
    {     
        $user_rating = false;
        $driver_rating = false;
        if (access()->hasRole(RoleSlug::USER)) {   
            $user_id = auth()->user()->id;
            $user_email = auth()->user()->email;
            $user_name = auth()->user()->name;
        
            // Did by aamir 
                // $request_detail = RequestRequest::where('id', $request->request_id)->first();
                $request_detail = RequestRequest::with(['userDetail','ownerDetail.user'])->where('id', $request->request_id)->first();

                $driver_tip = DriverTip::where('request_id', $request->request_id)->first();
                $data  = $request_detail;
                $count = $data->requestStops->count();
                
                $links = FrontPage::first();


                $p1 = str_replace(url('/'), public_path(), str_replace('public/', '', $data->customer_invoice));
                $Newpath = str_replace('\\', '/', $p1);
                if (empty($data->customer_invoice) || !file_exists($Newpath)) {
                    $html = view('email.customer_invoice_direct', compact("data", "links", "driver_tip"))->render();
                    // Initialize MPDF
                    $mpdf = new Mpdf();
                    $mpdf->WriteHTML($html);
                    $fullPdfPath = public_path('invoices/invoice_' . $request_detail->id . '.pdf');
                    // Ensure directory exists
                    if (!file_exists(public_path('invoices'))) {
                        mkdir(public_path('invoices'), 0777, true);
                    }
                    // Save PDF in public folder
                    $mpdf->Output($fullPdfPath, \Mpdf\Output\Destination::FILE);
                    // Check if file exists
                    if (!file_exists($fullPdfPath)) {
                        return response()->json([
                            'success' => false,
                            'message' => 'PDF generation failed.',
                            'status_code' => 500
                        ]);
                    }
                } else {
                    $fullPdfPath = $data->customer_invoice;
                }
                
                $sended = Mail::to($user_email)->send(new EndJourneyMail($user_name, $fullPdfPath));

                $mail_template = '<h1 style="color: #333; font-size: 24px; margin-bottom: 10px;">We Value Your Feedback!</h1>
                    <p style="font-size: 16px; color: #555; line-height: 1.5;">We would love to hear your thoughts. Please take a moment to complete our satisfaction survey and help us improve our services.</p>
                    <a href="https://docs.google.com/forms/d/e/1FAIpQLSf2dEN658C7KX2arQyF0TKKOmtUKimXoqNiUVX0GUSllUXFlw/viewform?pli=1" style="display: inline-block; background: #007BFF; color: #ffffff; padding: 12px 20px; border-radius: 5px; text-decoration: none; font-size: 16px; margin-top: 15px;">Take the Survey</a>
                    <p style="font-size: 12px; color: #777; margin-top: 20px;">Thank you for your time and feedback!</p>';
                Mail::to($user_email)->send(new WelcomeMail($mail_template));

            // Did by aamir
            
            $request_detail = auth()->user()->requestDetail()->where('id', $request->request_id)->first();
            if (!$request_detail) {
                throw new Exception('You are not allowed to review this request.');
            }
            if ($request_detail->user_rated) {
                throw new Exception('You have already reviewed this request.');
            }
            $driver_id = $request_detail->driver_id;
            $user_rating = true;
            $exist_user_rating = auth()->user()->rating;
        } else {
            $driver_id = auth()->user()->driver->id;
            $request_detail = auth()->user()->driver->requestDetail()->where('id', $request->request_id)->first();
            if (!$request_detail) {
                throw new Exception('You are not allowed to review this request.');
            }
            if ($request_detail->driver_rated) {
                throw new Exception('You have already reviewed this request.');
            }
            $user_id = $request_detail->user_id;
            $driver_rating = true;
            $exist_user_rating = auth()->user()->rating;
        }
        $request_rating_params = [
            'user_id'=>$user_id,
            'driver_id'=>$driver_id,
            'request_id'=>$request->request_id,
            'rating'=>$request->rating,
            'comment'=>$request->comment,
            'user_rating'=>$user_rating,
            'driver_rating'=>$driver_rating
        ];
        // Store rating to the request rating table
        RequestRating::create($request_rating_params);
        // Update Rating with existing rating
        $user = auth()->user();
        $rating_total = ($user->rating_total + $request->rating);
        $no_of_ratings =($user->no_of_ratings + 1);
        $calculated_rating = round($rating_total/$no_of_ratings, 2);

        $rating = $user->update([
            'rating' => $calculated_rating,
            'rating_total' => $rating_total,
            'no_of_ratings' => $no_of_ratings
        ]);
        // Update user rated & driver rated
        if ($user_rating) {
            $request_detail->update(['user_rated'=>$user_rating]);
        } else {
            $request_detail->update(['driver_rated'=>$driver_rating]);
        }

        if($request_detail->user_rated && $request_detail->driver_rated){
            $this->database->getReference('SOS/'.$request_detail->id)->remove();
            $this->database->getReference('requests/' . $request_detail->id)->remove();
        }
        return $this->respondSuccess(null, 'rated_successfully');
    }
}