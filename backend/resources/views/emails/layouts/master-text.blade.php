INVENIQLAB
@if(!empty($categoryLabel)){{ strtoupper($categoryLabel) }}
@endif
============================================================

@yield('content')

------------------------------------------------------------
Inveniqlab
Discover. Research. Share. Innovate.
Website: {{ $appUrl ?? config('app.url') }}
Contact: {{ $supportEmail ?? config('mail.from.address', 'resources@inveniqlab.com') }}
@if(!empty($isOptionalNotification))
You are receiving this optional workspace notification as a collaborator on Inveniqlab.
Manage preferences in Settings: {{ rtrim($appUrl ?? config('app.url'), '/') }}/dashboard
@else
This is an essential account or workspace service notification from Inveniqlab.
@endif
(c) {{ date('Y') }} Inveniqlab. All rights reserved.
