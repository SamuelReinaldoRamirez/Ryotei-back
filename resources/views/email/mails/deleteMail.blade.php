<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@lang('view_pages.ryotei_delete_email')</title>
    <style>
        /* Footer section styling */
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
<body style="font-family:'Arial', sans-serif;background-color: #e0e7ff; padding: 20px; margin: 0; color: #333; line-height: 1.6;">
    <div class="container" style="max-width: 700px; margin: 0 auto; background: linear-gradient(135deg, #ffffff, #f4f7fc); padding: 50px 50px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); border: 1px solid #e0e0e0;">
        <h1 style="font-size: 30px; font-weight: 700; text-align: center; margin-bottom: -18px;">@lang('view_pages.ryotei_delete_email')</h1>
        <p style="text-align:center;font-size:13px;padding:0px 30px;font-weight:800;"><i>(@lang('view_pages.ryotei_delete_subtitle'))</i></p>
        <div style="background: #dd7a05;border: 1px solid black;">
            <img src="https://ryotei.eu/storage/app/public/uploads/system-admin/logo/7cWQLBxtPSZfGxAR6BFQxe8caO22OfjUOh6ExtcB.png" alt="tagyourtaxi" style="width:250px;">
        </div>
        <h2>@lang('view_pages.your_account_deleted')</h2>
        <h3>@lang('view_pages.dear') {{ $name }},</h3>
        <p style="color: #555; font-size: 15px; margin-bottom: 15px;">@lang('view_pages.delete_email_text1')</p>
        <p style="color: #555; font-size: 15px; margin-bottom: 15px;">@lang('view_pages.delete_email_text2')</p>
        <p style="color: #555; font-size: 15px; margin-bottom: 15px;">@lang('view_pages.delete_email_text3')</p>
        <h2>@lang('view_pages.aproblem_contact_support')</h2>
        @include('email.partials._footer')
    </div>
</body>
</html>
