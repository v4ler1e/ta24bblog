@extends('partials.layout')

@section('title', 'Buttons')

@section('content')
    <h1 class="mb-6 text-3xl font-semibold tracking-tight">Primary button</h1>
    <div class="flex flex-wrap gap-3">
        <x-bootstrap-primary-button>Primary</x-bootstrap-primary-button>
        <x-bootstrap-primary-button disabled>Disabled</x-bootstrap-primary-button>
        <button type="button" class="btn btn-primary">daisyUI primary</button>
    </div>
@endsection
