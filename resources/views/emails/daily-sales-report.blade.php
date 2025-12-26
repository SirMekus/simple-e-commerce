@component('mail::message')
# Daily Sales Report

**Date:** {{ now()->toFormattedDateString() }}

@if ($orders->isEmpty())
No sales were recorded today.
@else

@component('mail::table')
| Order ID | Items Sold | Total |
|---------:|-----------:|------:|
@foreach ($orders as $order)
| #{{ $order->code }} | {{ $order->items->sum('quantity') }} | {{ $order->total_formatted }} |
@endforeach
@endcomponent

@component('mail::panel')
**Total Revenue:** ₦{{ number_format($orders->sum('total'), 2) }}
@endcomponent

@endif

Thanks,  
{{ config('app.name') }}
@endcomponent
