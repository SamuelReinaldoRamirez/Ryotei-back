@extends('email.layout')

@section('content')
    <div class="content">
        <div class="content-body">
            <p>Cher {{ $emailData['owner_name'] }},</p>

            <p>Félicitations ! Votre entreprise, <strong>{{ $emailData['company_name'] }}</strong>, a été enregistrée avec succès chez nous.</p>

            <p>Voici vos informations de connexion :</p>
            <ul>
                <li><strong>Email :</strong> {{ $emailData['email'] }}</li>
                @if (!empty($emailData['password']))
                    <li><strong>Password :</strong> {{ $emailData['password'] }}</li>
                @endif
            </ul>
            
            <p>Vous pouvez accéder à votre compte en utilisant le lien suivant :</p>
            <p><a href="{{ $emailData['login_url'] }}">Se connecter ici</a></p>

            <p>Si vous avez des questions ou avez besoin d'assistance, n'hésitez pas à nous contacter.</p>

            <p>Cordialement,<br> L'équipe</p>
        </div>
    </div>
@endsection