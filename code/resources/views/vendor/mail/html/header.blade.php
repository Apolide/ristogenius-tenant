@props(['url'])
<tr>
<td class="header">
<a href="https://ristora.app" style="display: inline-block;">
{{-- @if (trim($slot) === 'Laravel') --}}
<img
  src="https://ristora.app/assets/images/brand-logos/desktop-logo.png"
  class="logo"
  alt="Ristora App Logo"
  width="180"
  style="height:40px; max-height:40px; width:auto; display:inline-block; border:0; outline:none; text-decoration:none;"
>
{{-- @else
{{ $slot }}
@endif --}}
</a>
</td>
</tr>
