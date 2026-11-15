@props([
    'sidebar' => false,
])

@if($sidebar)
    <flux:sidebar.brand {{ $attributes }}>
        <x-slot name="logo">
            <img
                src="{{ asset('images/logo-mahad.png') }}"
                alt="Logo Ma'had Abdurrahman bin Auf"
                class="size-9 rounded-lg object-contain bg-white p-0.5 shadow-xs shrink-0"
            />
        </x-slot>
        <span class="flex flex-col leading-tight min-w-0 in-data-flux-sidebar-collapsed-desktop:hidden ml-2">
            <span class="text-sm font-bold tracking-tight text-zinc-900 dark:text-zinc-100 truncate">Mahad Abdurrahman bin Auf</span>
            <span class="text-[10px] font-medium text-zinc-500 dark:text-zinc-400 leading-tight truncate">Sistem Pesantren Terpadu</span>
        </span>
    </flux:sidebar.brand>
@else
    <flux:brand {{ $attributes }}>
        <x-slot name="logo">
            <img
                src="{{ asset('images/logo-mahad.png') }}"
                alt="Logo Ma'had Abdurrahman bin Auf"
                class="size-9 rounded-lg object-contain bg-white p-0.5 shadow-xs shrink-0"
            />
        </x-slot>
        <span class="flex flex-col leading-tight min-w-0 ml-2">
            <span class="text-sm font-bold tracking-tight text-zinc-900 dark:text-zinc-100 truncate">Mahad Abdurrahman bin Auf</span>
            <span class="text-[10px] font-medium text-zinc-500 dark:text-zinc-400 leading-tight truncate">Sistem Pesantren Terpadu</span>
        </span>
    </flux:brand>
@endif
