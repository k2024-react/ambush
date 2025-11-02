<x-mail::message>
# SLA reminder: follow up required

There @if($enquiries->count() === 1)is @else are @endif{{ $enquiries->count() }} enquiry{{ $enquiries->count() === 1 ? '' : 'ies' }} awaiting action for more than {{ $thresholdDays }} day{{ $thresholdDays === 1 ? '' : 's' }}.

<x-mail::table>
| ID | Customer | Email | Product | Submitted |
| --- | --- | --- | --- | --- |
@foreach($enquiries as $enquiry)
| {{ $enquiry->id }} | {{ $enquiry->name }} | {{ $enquiry->email }} | {{ $enquiry->product?->title ?? 'N/A' }} | {{ $enquiry->created_at->format('d M Y H:i') }} |
@endforeach
</x-mail::table>

<x-mail::button :url="config('app.url').'/admin/enquiries?status=new'">
Review enquiries
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
