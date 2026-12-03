
@extends('portal.layout')

@section('content')

<div style="text-align:center; padding:60px 20px;">

    <div style="font-size:60px;">📡</div>

    <h1 style="color:#173e36;">
        You're Currently Offline
    </h1>

    <p>Your internet connection appears to be unavailable.</p>

    <p>Please reconnect to continue using the UCC IT Department Portal.</p>

    <button type="button" onclick="window.location.reload()">
        Try Again
    </button>

</div>

@endsection

