@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-700 bg-gray-900/50 text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm placeholder-gray-500']) }}>