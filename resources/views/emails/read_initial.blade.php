@extends('layouts.email')

@section('content')
<p>Dear {{ $sendTo->full_name }},</p>

<p>You have a new Read and Initial notice to comply with. In order to view all of your notices that need compliance, visit <a href="https://www.ztlartcc.org/dashboard/controllers/files/readinitial">the Read & Initial page</a> on the website.</p>

<p>Please note that you currently have {{ App\ReadAndInitialDoc::getControllerActionNeededCount($sendTo) }} notices to comply with. Please visit the link above and comply with them as soon as practical.</p>
<br />

<p>Sincerely,</p>
<p>ZTL ARTCC Web Team</p>
@endsection
