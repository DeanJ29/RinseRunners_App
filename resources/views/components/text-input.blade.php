@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-soft-grey text-dark-text border-2 border-dark-blue focus:border-dark-blue focus:ring-dark-blue rounded-md shadow-sm']) }}>
