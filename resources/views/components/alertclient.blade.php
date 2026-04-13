@props(['type' => 'success', 'message'])

@if ($message)
    <div id="flash-message"
        {{ $attributes->merge([
            'class' => "alert alert-{$type} position-fixed top-0 start-50 translate-middle-x mt-3",
            'style' => 'z-index:1050;',
        ]) }}>
        {{ $message }}
    </div>
@endif
