@extends('email.layout')
@section('content')
    <div class="content" style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
        <div class="content-body" style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; background-color: #f9f9f9;">
            <h2 style="text-align: center; color: #444;">Document Expiry Warning</h2>
            <p style="font-size: 16px;">Dear <strong>{{ $user->name }}</strong>,</p>
            <p style="font-size: 16px;">
                This is a reminder that the following documents associated with your account are about to expire soon. 
                Please update your latest documents to avoid any disruptions.
            </p>
            <table style="width: 100%; border-collapse: collapse; margin: 20px 0;">
                <thead>
                    <tr>
                        <th style="border: 1px solid #ddd; padding: 10px; text-align: left; background-color: #f0f0f0;">Document Name</th>
                        <th style="border: 1px solid #ddd; padding: 10px; text-align: left; background-color: #f0f0f0;">Expiry Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($documents as $document)
                        <tr>
                            <td style="border: 1px solid #ddd; padding: 10px;">{{ $document['name'] }}</td>
                            <td style="border: 1px solid #ddd; padding: 10px;">{{ $document['expiry_date'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <p style="font-size: 16px;">
                Please ensure to upload your updated documents before their expiry to avoid account suspension.
            </p>
            <p style="font-size: 16px;">Thank you for your attention to this matter.</p>
            <p style="font-size: 16px;">Best regards,<br>Ryotei Team</p>
        </div>
    </div>
@endsection