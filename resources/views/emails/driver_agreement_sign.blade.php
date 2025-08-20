<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@lang('view_pages.driver_contract_agreement')</title>
    <style>
        /* General body styling */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #e0e7ff; /* Soft blue background */
            padding: 20px;
            margin: 0;
            color: #333;
            line-height: 1.6;
        }
        /* Container for email content */
        .container {
            max-width: 700px;
            margin: 0 auto;
            background: linear-gradient(135deg, #ffffff, #f4f7fc); /* Light gradient background */
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid #e0e0e0;
        }
        /* Header section styling */
        h1 {
            font-size: 30px;
            font-weight: 700;
            text-align: center;
            margin-bottom: -18px;
        }
        /* Paragraph styling */
        p {
            color: #555;
            font-size: 15px;
            margin-bottom: 15px;
        }
        /* Button-like anchor styling */
        a.button {
            display: inline-block;
            background: linear-gradient(135deg, #4caf50, #45a049); /* Gradient green button */
            color: #ffffff;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 7px;
            font-weight: bold;
            margin-top: 20px;
            text-align: center;
            font-size: 18px;
            transition: all 0.3s ease;
            box-shadow: 0 8px 12px rgba(0, 0, 0, 0.1);
        }
        a.button:hover {
            background: linear-gradient(135deg, #45a049, #4caf50); /* Reversed gradient on hover */
            transform: translateY(-3px); /* Subtle hover effect */
        }
        /* Footer section styling */
        .footer {
            margin-top: 40px;
            text-align: center;
            /* color: #888; */
            font-size: 14px;
            border-top: 1px solid #e0e0e0;
            /* padding-top: 20px; */
        }
        .footer a {
            color: #4caf50;
            text-decoration: none;
            font-weight: bold;
        }
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
            h1 {
                font-size: 26px;
            }
            a.button {
                font-size: 16px;
                padding: 12px 25px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>@lang('view_pages.ryotei_service_agreement')</h1>
        <p style="text-align:center;font-size:13px;"><i>(@lang('view_pages.subtitle'))</i></p>
        <img src="https://ryotei.eu/storage/app/public/uploads/system-admin/logo/7cWQLBxtPSZfGxAR6BFQxe8caO22OfjUOh6ExtcB.png" alt="tagyourtaxi" style="width: 200px; border-radius: 5px; border: 1px solid black; margin-top: 15px;">
        <h2>@lang('view_pages.your_documents_validated')</h2>
        <h3>@lang('view_pages.dear') {{ $driverName }},</h3>
        <p>@lang('view_pages.contract_email_text1')</p>
        <p>@lang('view_pages.contract_email_text2')</p>
        <div style="text-align:center">
            <a href="{{ $contract_signed_url }}" class="button">@lang('view_pages.sign_the_contract')</a>
        </div>
        @include('email.partials._footer')
    </div>
</body>
</html>
