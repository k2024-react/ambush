<x-mail::message>
# New enquiry received

@isset($product)
**Product:** {{ $product->title }} (SKU: #{{ $product->id }})

@endisset
**Name:** {{ $enquiry->name }}

**Email:** {{ $enquiry->email }}

@if($enquiry->phone)
**Phone:** {{ $enquiry->phone }}

@endif
@if($enquiry->company)
**Company:** {{ $enquiry->company }}

@endif

<x-mail::panel>
{{ $enquiry->message }}
</x-mail::panel>

<x-mail::button :url="config('app.url').'/admin/enquiries/'.$enquiry->id">
View enquiry
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
