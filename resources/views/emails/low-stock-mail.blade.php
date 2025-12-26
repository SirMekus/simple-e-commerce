<x-mail::message>
# Low Stock Alert ⚠️

The following product is running low on stock:

@component('mail::panel')
**Product:** {{ $product->name }}  
**Remaining Stock:** {{ $product->quantity }}
@endcomponent

Please consider restocking this product as soon as possible.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
