<x-mail::message>
# Nouveau message de contact

Vous avez reçu un nouveau message via le formulaire de contact du site.

**De :** {{ $data['name'] }} ({{ $data['email'] }})

**Sujet :** {{ $data['subject'] }}

**Message :**

{{ $data['message'] }}

<x-mail::button :url="'mailto:' . $data['email']">
Répondre
</x-mail::button>

Cordialement,<br>
L'équipe {{ config('app.name') }}
</x-mail::message>
