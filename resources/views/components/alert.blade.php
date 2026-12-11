@props(['type' => 'success'])

@if(session($type))

    <div class="mb-4 px-4 py-3 rounded-lg border border-green-200 bg-green-50 text-green-800">

        {{ session($type) }}

    </div>

@endif