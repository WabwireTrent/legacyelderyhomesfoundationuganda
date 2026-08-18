<x-mail::message>
# Confirm your subscription

Thank you for subscribing to news from **Legacy Elderly Homes Foundation
Uganda Limited**.

Please confirm that you would like to receive our newsletters — stories,
impact reports and urgent appeals — by clicking the button below.

<x-mail::button :url="$subscriber->token ? url('/newsletter/confirm/'.$subscriber->token) : url('/')">
Confirm my subscription
</x-mail::button>

If you did not subscribe, you can safely ignore this email.

With dignity, we care.<br>
The Legacy Elderly Homes Team
</x-mail::message>
