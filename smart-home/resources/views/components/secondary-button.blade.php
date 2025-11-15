<button {{ $attributes->merge(['type' => 'button', 'class' => 'btn btn-red inline-flex items-center justify-center']) }}>
    {{ $slot }}
</button>
