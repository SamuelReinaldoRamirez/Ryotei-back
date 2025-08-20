@extends('email.layout')
@section('content')
    <div class="content" style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
        <div class="content-body" style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; background-color: #f9f9f9;">
            <h2 style="text-align: center; color: #444;">Document Expired Notification</h2>
            <p style="font-size: 16px;">Dear <strong>{{ $user->name }}</strong>,</p>
            <p style="font-size: 16px;">
                We would like to inform you that the following documents associated with your account have expired. 
                Please update your documents immediately to reactivate your account.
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
            <p style="font-size: 16px; color: #c00;">
                Note: Your account may remain suspended until the expired documents are updated.
            </p>
            <p style="font-size: 16px;">If you need assistance, feel free to contact our support team.</p>
            <p style="font-size: 16px;">Best regards,<br>Ryo Team</p>
        </div>
    </div>
@endsection