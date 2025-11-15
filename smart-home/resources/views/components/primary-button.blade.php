<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn btn-blue inline-flex items-center justify-center']) }}>
    {{ $slot }}
</button>
