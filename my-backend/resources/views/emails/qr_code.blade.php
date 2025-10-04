@component('mail::message')
# 🎉 Your QR Code is Ready!

Thank you for using our QR Code Generator.

**Type:** {{ $type }}

Here is your QR code:

@if(isset($qrCodeImage))
<a href="{{ $url }}" target="_blank">
    <img src="{{ $qrCodeImage }}" alt="QR Code" style="width:200px; height:200px;">
</a>

<p style="font-size: 14px; color: #555;">
    📷 Scan this QR code with your phone, or <a href="{{ $url }}">click here</a> to view your details.
</p>
@else
<p>QR Code could not be embedded.</p>
@endif

Thanks,<br>
{{ config('app.name') }}
@endcomponent
