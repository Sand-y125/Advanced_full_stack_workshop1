@props(['type' => 'success'])

@if(session($type))
    <div class="bg-green-50 border border-green-200
                text-green-700 rounded-lg px-4 py-3 mb-4">
        {{ session($type) }}
    </div>
@endif