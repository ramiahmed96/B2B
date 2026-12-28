@extends('layouts.guest')
@section('title', 'Confirm your email')

<h1>Confirm your email</h1>
<p class="muted text-sm">
    We sent a confirmation link to <span class="strong">{{ auth()->user()->email }}</span>.
    Open it to activate buying and selling. Browsing works already.
</p>

<form method="POST" action="{{ route('verification.send') }}">
    @csrf
    <button type="submit" class="btn btn--primary" style="width:100%;">Send a new link</button>
</form>

<p class="text-sm muted" style="margin-top: var(--space-4);">
    <a href="{{ route('home') }}">Continue browsing</a>
</p>
