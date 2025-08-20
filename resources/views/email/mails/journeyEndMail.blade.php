<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>Customer Trip Receipt Email</title>
    </head>
    <body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f4f4f4; color: #333; line-height: 1.6;">
        <div style="width: 100%; max-width: 600px; margin: 20px auto; background: #ffffff; border-radius: 10px; box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);">
            <!-- Header Section -->
            <div style="text-align: center; padding: 10px;">
                <h1 style="font-size: 35px; color: #444444; margin: 20px 0;">CUSTOMER TRIP RECEIPT EMAIL</h1>
                <p style="font-size: 16px; color: #555555; margin: 10px 0;">(Once the customer drops off, they automatically receive this email with their invoice to download)</p>
                <img src="{{ asset_url('images/email/emailheaderimg.png') }}" alt="tagyourtaxi" style="max-width: 100%; border-radius: 10px 10px 0 0;">
            </div>

            <!-- Content Section -->
            <div style="padding: 20px;">
                <h1 style="font-size: 24px; color: #444444; margin-bottom: 10px;">We hope you have had a pleasant journey with ({{ $user_name }})</h1>
                <h2 style="font-size: 20px; color: #444444; margin-bottom: 10px;">Your Journey :</h2>
                <table style="width: 100%; border-collapse: collapse; margin: 20px 0;">
                    <tr>
                        <td style="text-align: left; font-size: 20px; color: #444444;"><strong>TOTAL :</strong></td>
                        <td style="text-align: right; font-size: 20px; color: #444444;"><strong>25 €</strong></td>
                    </tr>
                </table>
                <hr style="border: none; border-top: 1px solid #ddd; margin: 20px 0;">
                <h2 style="font-size: 20px; color: #444444; margin-bottom: 10px;">In App ( ) or Cash ( )</h2>
                <ul style="list-style: none; padding: 0; margin: 20px 0;">
                    <li style="font-size: 16px; color: #444444; margin-bottom: 10px;">Pick-up time and address <span style="color: #e74c3c;">(distance traveled and journey time)</span></li>
                    <li style="font-size: 16px; color: #444444; margin-bottom: 10px;">Drop-off time and address</li>
                </ul>
                <h1 style="font-size: 20px; color: #444444; text-align: center; margin-top: 20px;">A PROBLEM? CONTACT SUPPORT</h1>
            </div>

            <!-- Footer Section -->
            <div style="background-color: #E8983F; padding: 20px; border-radius: 0 0 10px 10px;">
                <div style="display: flex; justify-content: space-between; align-items: center; color: rgba(249, 223, 161, 1); font-weight: 600;">
                    <div>
                        <p style="margin: 5px 0;">Centre d'aide</p>
                        <p style="margin: 5px 0;">Conditions Générales d'Utilisations</p>
                        <p style="margin: 5px 0;">Charte de respect et de sécurité</p>
                        <p style="margin: 5px 0;">Charte de confidentialité</p>
                    </div>
                    <img src="{{ asset_url('images/email/social/logo3.png') }}" alt="Logo" style="width: 250px;">
                </div>
                <div style="margin-top: 20px; text-align: center;">
                    <a href="{{ config('base.web.links.facebook') }}" target="_blank" style="text-decoration: none; margin-right: 10px;">
                        <img src="{{ asset_url('images/email/social/facebook.png') }}" alt="Facebook" style="width: 40px;">
                    </a>
                    <a href="{{ config('base.web.links.twitter') }}" target="_blank" style="text-decoration: none; margin-right: 10px;">
                        <img src="{{ asset_url('images/email/social/x.png') }}" alt="Twitter" style="width: 40px;">
                    </a>
                    <a href="{{ config('base.web.links.google_plus') }}" target="_blank" style="text-decoration: none;">
                        <img src="{{ asset_url('images/email/social/insta.png') }}" alt="Google plus" style="width: 40px;">
                    </a>
                </div>
                <div style="color: #F9DFA1; font-weight: 600; text-align: center; margin-top: 20px;">
                    <p>RYOTEI SERVICE EUROPE SAS</p>
                    <p>29 Avenue Louis Roche 92230 Gennevilliers RCS NANTERRE</p>
                </div>
            </div>
        </div>
    </body>
</html>