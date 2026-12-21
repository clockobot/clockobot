@props(['name', 'size' => 18])

<svg aria-hidden="true" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" {{ $attributes->merge(['class' => 'shrink-0']) }}>
    @switch($name)
        @case('today') <circle cx="10" cy="11" r="6.500"></circle><path d="M10 7.600V11l2.300 1.500M3.200 4.700 5 3.100M16.800 4.700 15 3.100"></path> @break
        @case('list') <rect x="2.500" y="3" width="9" height="3.600" rx="1.500"></rect><rect x="6.500" y="8.200" width="11" height="3.600" rx="1.500"></rect><rect x="4" y="13.400" width="7" height="3.600" rx="1.500"></rect> @break
        @case('project') <path d="M10 2.500 16.500 6.200v7.600L10 17.500l-6.500-3.700V6.200z"></path><path d="M10 7.200 12.500 8.600v2.800L10 12.800l-2.500-1.400V8.600zM10 2.500v4.700M16.500 13.800l-4-2.400M3.500 13.800l4-2.400"></path> @break
        @case('report') <path d="M3 17h14M5.500 14v-3M10 14V7.500M14.500 14V4"></path> @break
        @case('client') <rect x="2.500" y="6" width="15" height="10.500" rx="2"></rect><path d="M7 6V4.600A1.600 1.600 0 0 1 8.600 3h2.800A1.600 1.600 0 0 1 13 4.600V6M2.500 10.500h15M10 9.500v2"></path> @break
        @case('tag') <path d="M3 4.500A1.500 1.500 0 0 1 4.500 3h5l7.200 7.200a1.500 1.500 0 0 1 0 2.100l-4.400 4.400a1.500 1.500 0 0 1-2.100 0L3 9.500z"></path><circle cx="6.800" cy="6.800" r="1"></circle> @break
        @case('users') <circle cx="7.500" cy="7" r="3"></circle><path d="M2 16.500c.4-3 2.700-4.500 5.500-4.500s5.100 1.500 5.500 4.500M12.500 4.200a3 3 0 0 1 0 5.600M15 12.500c1.700.7 2.700 2 3 4"></path> @break
        @case('user') <circle cx="10" cy="7" r="3.200"></circle><path d="M3.800 17c.5-3.200 3-5 6.200-5s5.700 1.800 6.200 5"></path> @break
        @case('theme') <circle cx="10" cy="10" r="6.800"></circle><path d="M10 3.200a6.800 6.800 0 0 1 0 13.600z" fill="currentColor"></path> @break
        @case('logout') <path d="M8 3H5a1.500 1.500 0 0 0-1.500 1.500v11A1.500 1.500 0 0 0 5 17h3M8 10h9M14 6.800 17.200 10 14 13.200"></path> @break
        @case('more') <circle cx="4" cy="10" r=".9" fill="currentColor"></circle><circle cx="10" cy="10" r=".9" fill="currentColor"></circle><circle cx="16" cy="10" r=".9" fill="currentColor"></circle> @break
        @case('down') <path d="M6 8l4 4 4-4"></path> @break
        @case('close') <path d="M5 5l10 10M15 5 5 15"></path> @break
        @case('back') <path d="M12 5l-5 5 5 5"></path> @break
        @case('search') <circle cx="9" cy="9" r="5"></circle><path d="M13 13l4 4"></path> @break
        @case('check') <path d="M4 10.500 8 14.500 16 6"></path> @break
        @case('plus') <path d="M10 4v12M4 10h12"></path> @break
        @case('edit') <path d="M4 16l.8-3.400L13 4.400a1.400 1.400 0 0 1 2 0l.6.6a1.400 1.400 0 0 1 0 2L7.400 15.200z"></path><path d="M11.700 5.700l2.600 2.600"></path> @break
        @case('trash') <path d="M4 5.800h12M8 5.800V4.300A.8.8 0 0 1 8.800 3.500h2.400a.8.8 0 0 1 .8.8v1.500M5.500 5.800l.7 9.300a1.400 1.400 0 0 0 1.400 1.400h4.800a1.400 1.400 0 0 0 1.400-1.400l.7-9.300M8.600 9v4.500M11.400 9v4.500"></path> @break
        @case('download') <path d="M10 3.500v9M6.500 9.200 10 12.700l3.500-3.500M4 16.500h12"></path> @break
        @case('play') <path d="M6.500 4.600v10.800a.6.6 0 0 0 .9.5l8.500-5.400a.6.6 0 0 0 0-1L7.400 4.100a.6.6 0 0 0-.9.500z"></path> @break
    @endswitch
</svg>
