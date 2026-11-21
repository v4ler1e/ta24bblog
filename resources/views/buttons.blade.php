@extends('partials.layout')

@section('title', 'Buttons')

@section('content')
    <h1 class="mb-6 text-3xl font-semibold tracking-tight">Primary button</h1>
    <div class="flex flex-wrap gap-3">
        <button type="button">Primary</button>
        <button type="button" disabled>Disabled</button>
    </div>
@endsection
