<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 border border-transparent rounded-md font-semibold text-xs text-black dark:text-yellow-800 uppercase tracking-widest hover:bg-success-700 dark:hover:bg-white focus:bg-dark-700 dark:focus:bg-white ']) }}>
    {{ $slot }}
</button>
