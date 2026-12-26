{{-- Adapted from @dev-dga/react 1.9.0, MIT © 2026 Dhaifallah. See third-party notices. --}}
@props(['name', 'width' => null, 'height' => null])
@switch($name)
    @case('Check')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path d="M20 6 9 17l-5-5" />
        </svg>
        @break
    @case('Minus')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path d="M5 12h14" />
        </svg>
        @break
    @case('Info')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <circle cx="12" cy="12" r="10" />
            <path d="M12 16v-4" />
            <path d="M12 8h.01" />
        </svg>
        @break
    @case('HelpCircle')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <circle cx="12" cy="12" r="10" />
            <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3" />
            <path d="M12 17h.01" />
        </svg>
        @break
    @case('HelpCircleSolid')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <g transform="translate(1.0416 1.04165)">
              <path d="M8.9585 5.41667C8.3832 5.41667 7.91683 5.88304 7.91683 6.45833C7.91683 6.80351 7.63701 7.08333 7.29183 7.08333C6.94665 7.08333 6.66683 6.80351 6.66683 6.45833C6.66683 5.19268 7.69284 4.16667 8.9585 4.16667C10.2241 4.16667 11.2502 5.19268 11.2502 6.45833C11.2502 6.91361 11.1168 7.33964 10.8867 7.69719C10.7426 7.92114 10.5741 8.13495 10.4187 8.32803L10.335 8.43188C10.2061 8.59139 10.0877 8.7379 9.97839 8.88814C9.70874 9.25875 9.5835 9.53725 9.5835 9.79167V10.2083C9.5835 10.5535 9.30367 10.8333 8.9585 10.8333C8.61332 10.8333 8.3335 10.5535 8.3335 10.2083V9.79167C8.3335 9.12561 8.66051 8.57481 8.96763 8.15271C9.09739 7.97437 9.23959 7.79847 9.36889 7.63852L9.44486 7.54441C9.59919 7.35261 9.73056 7.18387 9.8355 7.02079C9.93967 6.8589 10.0002 6.66664 10.0002 6.45833C10.0002 5.88304 9.53379 5.41667 8.9585 5.41667Z" />
              <path d="M8.95199 12.2917C8.49175 12.2917 8.11865 12.6648 8.11865 13.125C8.11865 13.5852 8.49175 13.9583 8.95199 13.9583H8.95947C9.41971 13.9583 9.7928 13.5852 9.7928 13.125C9.7928 12.6648 9.41971 12.2917 8.95947 12.2917H8.95199Z" />
              <path
                fill-rule="evenodd"
                clip-rule="evenodd"
                d="M0.000162765 8.95833C0.000162765 4.01078 4.01095 0 8.9585 0C13.906 0 17.9168 4.01078 17.9168 8.95833C17.9168 13.9059 13.906 17.9167 8.9585 17.9167C4.01095 17.9167 0.000162765 13.9059 0.000162765 8.95833ZM8.9585 1.25C4.7013 1.25 1.25016 4.70114 1.25016 8.95833C1.25016 13.2155 4.7013 16.6667 8.9585 16.6667C13.2157 16.6667 16.6668 13.2155 16.6668 8.95833C16.6668 4.70114 13.2157 1.25 8.9585 1.25Z"
              />
            </g>
        </svg>
        @break
    @case('AlertTriangleSolid')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <g transform="translate(1.0416 1.45835)">
              <path d="M8.11865 11.875C8.11865 11.4148 8.49175 11.0417 8.95198 11.0417H8.95947C9.41971 11.0417 9.7928 11.4148 9.7928 11.875C9.7928 12.3352 9.41971 12.7083 8.95947 12.7083H8.95198C8.49175 12.7083 8.11865 12.3352 8.11865 11.875Z" />
              <path d="M8.33349 9.375C8.33349 9.72018 8.61332 10 8.95849 10C9.30367 10 9.58349 9.72018 9.58349 9.375V6.04167C9.58349 5.69649 9.30367 5.41667 8.95849 5.41667C8.61332 5.41667 8.33349 5.69649 8.33349 6.04167V9.375Z" />
              <path
                fill-rule="evenodd"
                clip-rule="evenodd"
                d="M7.59348 0.220835C8.48053 -0.0736104 9.43647 -0.0736104 10.3235 0.220835C11.2069 0.514062 11.9005 1.20951 12.5973 2.18662C13.2918 3.1605 14.0592 4.51838 15.0483 6.26875L15.0872 6.33747C16.0765 8.0881 16.8439 9.44592 17.3221 10.5471C17.8027 11.6536 18.042 12.609 17.851 13.5268C17.6588 14.4509 17.1846 15.2912 16.4942 15.9264C15.8053 16.56 14.8674 16.8273 13.6865 16.9557C12.5122 17.0833 10.9762 17.0833 8.99912 17.0833H8.91787C6.94084 17.0833 5.40478 17.0833 4.23051 16.9557C3.04955 16.8273 2.11165 16.56 1.42284 15.9264C0.732345 15.2912 0.258226 14.4509 0.0659537 13.5268C-0.125008 12.609 0.114327 11.6536 0.594872 10.5471C1.07309 9.44592 1.84045 8.0881 2.82981 6.33746L2.86864 6.26875C3.85783 4.51839 4.62522 3.1605 5.31972 2.18662C6.01652 1.20951 6.71011 0.514062 7.59348 0.220835ZM9.92972 1.40718C9.29834 1.19761 8.61865 1.19761 7.98728 1.40718C7.49062 1.57204 6.99135 1.99542 6.33744 2.91239C5.68579 3.82619 4.95015 5.1262 3.93737 6.91828C2.92467 8.71023 2.19037 10.0112 1.74142 11.045C1.29169 12.0806 1.17902 12.74 1.28975 13.2721C1.42942 13.9434 1.77311 14.5502 2.26909 15.0064C2.65862 15.3647 3.26559 15.5934 4.36561 15.713C5.4643 15.8325 6.93233 15.8333 8.9585 15.8333C10.9847 15.8333 12.4527 15.8325 13.5514 15.713C14.6514 15.5934 15.2584 15.3647 15.6479 15.0064C16.1439 14.5502 16.4876 13.9434 16.6272 13.2721C16.738 12.74 16.6253 12.0806 16.1756 11.045C15.7266 10.0112 14.9923 8.71023 13.9796 6.91828C12.9668 5.1262 12.2312 3.82619 11.5796 2.91239C10.9256 1.99542 10.4264 1.57204 9.92972 1.40718Z"
              />
            </g>
        </svg>
        @break
    @case('CheckSolid')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path
              transform="translate(3.5416 4.79165)"
              fill-rule="evenodd"
              clip-rule="evenodd"
              d="M12.7234 0.172945C12.9731 0.411282 12.9823 0.806903 12.7439 1.05659L3.99393 10.2233C3.87773 10.345 3.71736 10.4147 3.5491 10.4167C3.38083 10.4186 3.21888 10.3526 3.09989 10.2336L0.183221 7.31698C-0.0608566 7.07291 -0.0608566 6.67718 0.183221 6.4331C0.427299 6.18902 0.823027 6.18902 1.0671 6.4331L3.53143 8.89743L11.8397 0.193495C12.0781 -0.0561917 12.4737 -0.0653922 12.7234 0.172945Z"
            />
        </svg>
        @break
    @case('CloseSolid')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path
              transform="translate(4.375 4.375)"
              fill-rule="evenodd"
              clip-rule="evenodd"
              d="M0.183059 0.183058C0.427136 -0.0610194 0.822864 -0.0610194 1.06694 0.183058L5.625 4.74112L10.1831 0.183059C10.4271 -0.0610191 10.8229 -0.0610191 11.0669 0.183059C11.311 0.427136 11.311 0.822864 11.0669 1.06694L6.50888 5.625L11.0669 10.1831C11.311 10.4271 11.311 10.8229 11.0669 11.0669C10.8229 11.311 10.4271 11.311 10.1831 11.0669L5.625 6.50888L1.06694 11.0669C0.822864 11.311 0.427136 11.311 0.183058 11.0669C-0.0610194 10.8229 -0.0610194 10.4271 0.183058 10.1831L4.74112 5.625L0.183059 1.06694C-0.0610191 0.822864 -0.0610191 0.427136 0.183059 0.183058Z"
            />
        </svg>
        @break
    @case('AlertCircleFeatured')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <circle cx="12" cy="12" r="12" fill="currentColor" />
            <rect x="10.6" y="5.8" width="2.8" height="8.4" rx="1.4" fill="#fff" />
            <circle cx="12" cy="17.4" r="1.5" fill="#fff" />
        </svg>
        @break
    @case('AlertTriangleFeatured')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path
              d="M12 2c.9 0 1.73.48 2.18 1.26l8.2 14.2A2.5 2.5 0 0 1 20.2 21.5H3.8a2.5 2.5 0 0 1-2.18-3.74l8.2-14.2A2.5 2.5 0 0 1 12 2Z"
              fill="currentColor"
            />
            <rect x="10.7" y="8" width="2.6" height="6.6" rx="1.3" fill="#fff" />
            <circle cx="12" cy="17.4" r="1.4" fill="#fff" />
        </svg>
        @break
    @case('CheckCircleFeatured')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <circle cx="12" cy="12" r="12" fill="currentColor" />
            <path
              d="m17.2 8.4-6.9 7.2-3.5-3.6"
              fill="none"
              stroke="#fff"
              stroke-width="2.2"
              stroke-linecap="round"
              stroke-linejoin="round"
            />
        </svg>
        @break
    @case('InfoCircleFeatured')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <circle cx="12" cy="12" r="12" fill="currentColor" />
            <circle cx="12" cy="7.1" r="1.5" fill="#fff" />
            <rect x="10.6" y="10" width="2.8" height="8.2" rx="1.4" fill="#fff" />
        </svg>
        @break
    @case('AlertTriangle')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z" />
            <path d="M12 9v4" />
            <path d="M12 17h.01" />
        </svg>
        @break
    @case('AlertCircle')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <circle cx="12" cy="12" r="10" />
            <line x1="12" x2="12" y1="8" y2="12" />
            <line x1="12" x2="12.01" y1="16" y2="16" />
        </svg>
        @break
    @case('CheckCircle')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <circle cx="12" cy="12" r="10" />
            <path d="m9 12 2 2 4-4" />
        </svg>
        @break
    @case('Exclamation')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path d="M12 6v7" />
            <path d="M12 17h.01" />
        </svg>
        @break
    @case('Close')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path d="M18 6 6 18" />
            <path d="m6 6 12 12" />
        </svg>
        @break
    @case('ChevronDown')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path d="m6 9 6 6 6-6" />
        </svg>
        @break
    @case('Copy')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <rect width="14" height="14" x="8" y="8" rx="2" ry="2" />
            <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" />
        </svg>
        @break
    @case('DropdownChevron')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path d="M5.5031 7.1294C5.60467 7.26388 5.90793 7.66534 6.08853 7.89676C6.45026 8.36027 6.94452 8.97618 7.47769 9.59026C8.01356 10.2074 8.57648 10.8085 9.07658 11.2504C9.32734 11.472 9.54762 11.6403 9.72939 11.7499C9.90035 11.853 10.0013 11.8744 10.0013 11.8744C10.0013 11.8744 10.0994 11.853 10.2703 11.7499C10.4521 11.6403 10.6724 11.472 10.9231 11.2504C11.4232 10.8085 11.9861 10.2074 12.522 9.59025C13.0552 8.97616 13.5494 8.36025 13.9112 7.89673C14.0918 7.66531 14.3946 7.26442 14.4962 7.12994C14.7009 6.852 15.0925 6.79206 15.3705 6.99675C15.6484 7.20145 15.7078 7.59269 15.5031 7.87063L15.5015 7.87273C15.395 8.01376 15.0809 8.42963 14.8966 8.66577C14.5267 9.13975 14.018 9.77384 13.4659 10.4098C12.9165 11.0426 12.3117 11.6915 11.7508 12.1871C11.471 12.4343 11.1875 12.6566 10.9157 12.8204C10.661 12.9739 10.3386 13.125 9.99985 13.125C9.66109 13.125 9.33868 12.9739 9.08404 12.8204C8.81223 12.6566 8.52866 12.4343 8.24891 12.1871C7.68798 11.6915 7.08325 11.0426 6.53382 10.4098C5.98169 9.77386 5.473 9.13978 5.1031 8.6658C4.91871 8.42953 4.60464 8.01371 4.4983 7.87292L4.4969 7.87107C4.2922 7.59313 4.35128 7.20149 4.62922 6.99679C4.90714 6.7921 5.2984 6.85149 5.5031 7.1294Z" />
        </svg>
        @break
    @case('ChevronRight')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path d="m9 18 6-6-6-6" />
        </svg>
        @break
    @case('ChevronLeft')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path d="m15 18-6-6 6-6" />
        </svg>
        @break
    @case('CalendarIcon')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
            <line x1="16" x2="16" y1="2" y2="6" />
            <line x1="8" x2="8" y1="2" y2="6" />
            <line x1="3" x2="21" y1="10" y2="10" />
        </svg>
        @break
    @case('MoreHorizontal')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" fill="currentColor" stroke="none" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <circle cx="5" cy="12" r="1.5" />
            <circle cx="12" cy="12" r="1.5" />
            <circle cx="19" cy="12" r="1.5" />
        </svg>
        @break
    @case('Plus')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path d="M12 5v14" />
            <path d="M5 12h14" />
        </svg>
        @break
    @case('Filter')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path d="M22 3H2l8 9.46V19l4 2v-8.54L22 3z" />
        </svg>
        @break
    @case('Star')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 48 48" fill="currentColor" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path d="M22.1839 3.93733C22.8987 2.38758 25.1013 2.38759 25.8161 3.93733L30.3024 13.6635C30.5937 14.2952 31.1923 14.73 31.883 14.8119L42.5195 16.0731C44.2143 16.274 44.8949 18.3688 43.6419 19.5275L35.7781 26.7998C35.2674 27.272 35.0388 27.9757 35.1744 28.6579L37.2618 39.1636C37.5944 40.8375 35.8125 42.1321 34.3233 41.2985L24.9769 36.0668C24.3699 35.7271 23.6301 35.7271 23.0231 36.0668L13.6767 41.2985C12.1875 42.1321 10.4056 40.8375 10.7382 39.1636L12.8256 28.6579C12.9612 27.9757 12.7326 27.272 12.2219 26.7998L4.35805 19.5275C3.10505 18.3688 3.78569 16.274 5.48048 16.0731L16.117 14.8119C16.8077 14.73 17.4063 14.2952 17.6976 13.6635L22.1839 3.93733Z" />
        </svg>
        @break
    @case('Upload')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path
              fill-rule="evenodd"
              clip-rule="evenodd"
              d="M12.9998 1.25085C16.1608 1.25085 17.903 1.25085 19.23 2.18585C19.611 2.45385 19.95 2.77385 20.24 3.13685C21.251 4.40785 21.251 6.03485 21.251 9.27385V11.8189C21.251 14.8738 21.251 16.4069 20.729 17.7229C19.895 19.8279 18.139 21.4849 15.911 22.2669C14.7097 22.6876 13.3248 22.7418 10.8533 22.7488C10.841 22.7499 10.8287 22.7509 10.8163 22.7518C10.8019 22.753 10.7878 22.7518 10.7741 22.749C10.4315 22.7499 10.0683 22.7499 9.68208 22.7499C7.80016 22.7499 6.85498 22.7499 6.01699 22.4559C4.65599 21.9779 3.582 20.9639 3.071 19.6749C2.75 18.8659 2.75 17.9689 2.75 16.1829V11.6703C2.75 11.2563 3.086 10.9203 3.5 10.9203C3.914 10.9203 4.25 11.2563 4.25 11.6703V16.1828C4.25 17.7787 4.25 18.5799 4.46499 19.1229C4.81599 20.0079 5.56301 20.7079 6.51301 21.0419C7.11001 21.2519 7.96899 21.2519 9.68096 21.2519C10.0634 21.2519 10.4221 21.2519 10.7591 21.2511C12.0619 21.1207 13.083 20.0176 13.083 18.681C13.083 18.5211 13.075 18.3488 13.0666 18.1666L13.0647 18.1261C13.0398 17.5815 13.0115 16.9649 13.165 16.389C13.388 15.557 14.043 14.902 14.875 14.679C15.4506 14.5256 16.0659 14.5537 16.6112 14.5787L16.6511 14.5805C16.8339 14.589 17.0067 14.597 17.167 14.597C18.5666 14.597 19.7102 13.4773 19.749 12.0869C19.749 11.9993 19.749 11.9104 19.749 11.82V9.27485C19.749 6.38385 19.749 4.93285 19.064 4.07185C18.864 3.82085 18.629 3.59885 18.364 3.41385C17.465 2.78085 15.9868 2.75286 12.9978 2.75286C12.5838 2.75286 12.2478 2.41686 12.2478 2.00286C12.2478 1.58886 12.5838 1.25286 12.9978 1.25286L12.9998 1.25085ZM19.6944 15.2184C18.9986 15.7683 18.1204 16.097 17.167 16.097C16.9762 16.097 16.7811 16.0883 16.5905 16.0799C16.5763 16.0792 16.5621 16.0786 16.548 16.078L16.5321 16.0772C16.0781 16.0565 15.6109 16.0351 15.263 16.129C14.948 16.213 14.699 16.462 14.615 16.777C14.5212 17.1291 14.5429 17.6017 14.5638 18.0587L14.564 18.062C14.574 18.266 14.583 18.476 14.583 18.681C14.583 19.617 14.2663 20.4805 13.7344 21.17C14.4126 21.1131 14.9462 21.0165 15.413 20.8529C17.23 20.2149 18.659 18.8729 19.333 17.1719C19.5375 16.6556 19.6415 16.0456 19.6944 15.2184Z"
            />
            <path d="M5.58933 4.36016C5.39711 4.60489 5.19487 4.86201 5.03781 5.0236C4.74911 5.32062 4.27428 5.32737 3.97726 5.03867C3.68023 4.74996 3.67349 4.27514 3.96219 3.97811C4.05089 3.88685 4.19651 3.70504 4.40971 3.43362L4.45675 3.37369C4.64683 3.13155 4.8698 2.84749 5.09954 2.57636C5.34574 2.28581 5.62131 1.98401 5.89679 1.74939C6.03484 1.63182 6.19043 1.51585 6.35782 1.42627C6.51926 1.33987 6.74172 1.25085 7 1.25085C7.25829 1.25085 7.48074 1.33987 7.64218 1.42627C7.80957 1.51585 7.96517 1.63182 8.10321 1.74939C8.37869 1.98401 8.65426 2.28581 8.90047 2.57636C9.1302 2.84748 9.35317 3.13154 9.54324 3.37368L9.59029 3.43362C9.80349 3.70504 9.94911 3.88685 10.0378 3.97811C10.3265 4.27514 10.3198 4.74996 10.0227 5.03867C9.72572 5.32737 9.25089 5.32062 8.96219 5.0236C8.80513 4.86201 8.6029 4.60489 8.41067 4.36016L8.36595 4.30321C8.17304 4.05748 7.96675 3.79471 7.75606 3.54607L7.75 3.53893V10.0009C7.75 10.4151 7.41421 10.7509 7 10.7509C6.58579 10.7509 6.25 10.4151 6.25 10.0009V3.53893L6.24394 3.54607C6.03326 3.7947 5.82698 4.05746 5.63408 4.30318L5.58933 4.36016Z" />
        </svg>
        @break
    @case('Inbox')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path d="M22 12h-6l-2 3h-4l-2-3H2" />
            <path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z" />
        </svg>
        @break
    @case('Search')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <circle cx="11" cy="11" r="8" />
            <path d="m21 21-4.3-4.3" />
        </svg>
        @break
    @case('SearchGlyph')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 21.5 21.5" fill="none" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path
              fill-rule="evenodd"
              clip-rule="evenodd"
              d="M11.75 0C17.1348 0 21.5 4.36522 21.5 9.75C21.5 15.1348 17.1348 19.5 11.75 19.5C9.32758 19.5 7.11149 18.6166 5.40634 17.1543L1.28033 21.2803C0.987438 21.5732 0.512563 21.5732 0.21967 21.2803C-0.0732232 20.9874 -0.0732232 20.5126 0.21967 20.2197L4.34568 16.0937C2.88343 14.3885 2 12.1724 2 9.75C2 4.36522 6.36522 0 11.75 0ZM20 9.75C20 5.19365 16.3063 1.5 11.75 1.5C7.19365 1.5 3.5 5.19365 3.5 9.75C3.5 14.3063 7.19365 18 11.75 18C16.3063 18 20 14.3063 20 9.75Z"
              fill="currentColor"
            />
        </svg>
        @break
    @case('Mic')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 14.5834 17.9167" fill="none" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path
              fill-rule="evenodd"
              clip-rule="evenodd"
              d="M7.29167 12.9167C9.93803 12.9167 12.0833 10.7714 12.0833 8.125V4.79167C12.0833 2.1453 9.93803 0 7.29167 0C4.6453 0 2.5 2.1453 2.5 4.79167V8.125C2.5 10.7714 4.6453 12.9167 7.29167 12.9167ZM7.29167 1.25C5.33566 1.25 3.75 2.83566 3.75 4.79167V8.125C3.75 10.081 5.33566 11.6667 7.29167 11.6667C9.03441 11.6667 10.4832 10.4079 10.7784 8.75H8.95833C8.61316 8.75 8.33333 8.47018 8.33333 8.125C8.33333 7.77982 8.61316 7.5 8.95833 7.5H10.8333V5.41667H8.95833C8.61316 5.41667 8.33333 5.13684 8.33333 4.79167C8.33333 4.44649 8.61316 4.16667 8.95833 4.16667H10.7784C10.4832 2.50874 9.03441 1.25 7.29167 1.25Z"
              fill="currentColor"
            />
            <path
              d="M1.25 8.125C1.25 7.77982 0.970178 7.5 0.625 7.5C0.279822 7.5 0 7.77982 0 8.125C0 11.9415 2.93217 15.0732 6.66667 15.3903V16.6667H4.79167C4.44649 16.6667 4.16667 16.9465 4.16667 17.2917C4.16667 17.6368 4.44649 17.9167 4.79167 17.9167H9.79167C10.1368 17.9167 10.4167 17.6368 10.4167 17.2917C10.4167 16.9465 10.1368 16.6667 9.79167 16.6667H7.91667V15.3903C11.6512 15.0732 14.5833 11.9415 14.5833 8.125C14.5833 7.77982 14.3035 7.5 13.9583 7.5C13.6132 7.5 13.3333 7.77982 13.3333 8.125C13.3333 11.4617 10.6284 14.1667 7.29167 14.1667C3.95495 14.1667 1.25 11.4617 1.25 8.125Z"
              fill="currentColor"
            />
        </svg>
        @break
    @case('HelpCircleGlyph')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 14.8333 14.8333" fill="none" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path
              d="M5.47667 5.41667C5.6334 4.97111 5.94277 4.5954 6.34997 4.35609C6.75717 4.11677 7.23593 4.02929 7.70145 4.10914C8.16697 4.18899 8.58921 4.43102 8.89339 4.79235C9.19756 5.15369 9.36404 5.61101 9.36333 6.08333C9.36333 7.41667 7.36333 8.08333 7.36333 8.08333M7.41667 10.75H7.42333M14.0833 7.41667C14.0833 11.0986 11.0986 14.0833 7.41667 14.0833C3.73477 14.0833 0.75 11.0986 0.75 7.41667C0.75 3.73477 3.73477 0.75 7.41667 0.75C11.0986 0.75 14.0833 3.73477 14.0833 7.41667Z"
              stroke="currentColor"
              stroke-width="1.5"
              stroke-linecap="round"
              stroke-linejoin="round"
            />
        </svg>
        @break
    @case('CaretUp')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" fill="currentColor" stroke="none" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path d="m12 8-6 8h12z" />
        </svg>
        @break
    @case('CaretDown')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" fill="currentColor" stroke="none" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path d="m12 16 6-8H6z" />
        </svg>
        @break
    @case('ArrowUp')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path d="M12 19V5" />
            <path d="m5 12 7-7 7 7" />
        </svg>
        @break
    @case('ArrowDown')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path d="M12 5v14" />
            <path d="m19 12-7 7-7-7" />
        </svg>
        @break
    @case('ArrowLeft')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path d="M19 12H5" />
            <path d="m12 19-7-7 7-7" />
        </svg>
        @break
    @case('ArrowRight')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path d="M5 12h14" />
            <path d="m12 5 7 7-7 7" />
        </svg>
        @break
    @case('TrendUp')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path d="M16 7h6v6" />
            <path d="m22 7-8.5 8.5-5-5L2 17" />
        </svg>
        @break
    @case('TrendDown')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path d="M16 17h6v-6" />
            <path d="m22 17-8.5-8.5-5 5L2 7" />
        </svg>
        @break
    @case('Home')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
            <path d="M9 22V12h6v10" />
        </svg>
        @break
    @case('ExternalLink')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path d="M15 3h6v6" />
            <path d="M10 14 21 3" />
            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
        </svg>
        @break
    @case('PanelLeft')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <rect x="3" y="3" width="18" height="18" rx="2" />
            <path d="M9 3v18" />
        </svg>
        @break
    @case('Link')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 17.5001 17.5" fill="currentColor" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path d="M16.2175 1.34755C14.4911 -0.449183 11.6792 -0.449181 9.95284 1.34755L9.23932 2.09015C8.95233 2.38883 8.96181 2.86361 9.26049 3.1506C9.55918 3.43758 10.034 3.4281 10.3209 3.12942L11.0345 2.38682C12.1706 1.20439 13.9997 1.20439 15.1359 2.38682C16.2882 3.58611 16.2882 5.54249 15.1359 6.74178L11.8965 10.1132C11.7168 10.3002 11.5211 10.4565 11.315 10.5832C10.2069 11.2643 8.75561 11.1129 7.79508 10.1132C7.63883 9.95057 7.50393 9.77436 7.39021 9.58812C7.17434 9.2346 6.71276 9.12301 6.35925 9.33888C6.00573 9.55475 5.89414 10.0163 6.11001 10.3698C6.27954 10.6475 6.48075 10.9103 6.71346 11.1525C8.16796 12.6662 10.3977 12.9077 12.1004 11.8611C12.4151 11.6677 12.7103 11.4311 12.9781 11.1525L16.2175 7.78105C17.9277 6.00119 17.9276 3.12741 16.2175 1.34755Z" />
            <path d="M10.7868 6.34754C9.06036 4.55082 6.24845 4.55082 4.52206 6.34754L1.28264 9.71894C-0.427547 11.4988 -0.427546 14.3726 1.28264 16.1525C3.00903 17.9492 5.82094 17.9492 7.54733 16.1525L8.26111 15.4096C8.5481 15.1109 8.53862 14.6361 8.23994 14.3491C7.94126 14.0622 7.46648 14.0716 7.17949 14.3703L6.46571 15.1132C5.32957 16.2956 3.5004 16.2956 2.36426 15.1132C1.21191 13.9139 1.21191 11.9575 2.36426 10.7582L5.60368 7.38682C6.73982 6.20439 8.56899 6.20439 9.70513 7.38682C9.86134 7.5494 9.99622 7.72555 10.1099 7.91174C10.3258 8.26525 10.7874 8.37681 11.1409 8.16092C11.4944 7.94503 11.606 7.48345 11.3901 7.12994C11.2206 6.85239 11.0194 6.58967 10.7868 6.34754Z" />
        </svg>
        @break
    @case('Lock')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 17.5 21.5" fill="currentColor" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path d="M5.25 14.25C5.25 13.6977 5.69772 13.25 6.25 13.25H6.25897C6.81125 13.25 7.25897 13.6977 7.25897 14.25C7.25897 14.8023 6.81125 15.25 6.25897 15.25H6.25C5.69772 15.25 5.25 14.8023 5.25 14.25Z" />
            <path d="M10.241 14.25C10.241 13.6977 10.6887 13.25 11.241 13.25H11.25C11.8023 13.25 12.25 13.6977 12.25 14.25C12.25 14.8023 11.8023 15.25 11.25 15.25H11.241C10.6887 15.25 10.241 14.8023 10.241 14.25Z" />
            <path
              fill-rule="evenodd"
              clip-rule="evenodd"
              d="M3.5 7.20909V5.25C3.5 2.3505 5.8505 0 8.75 0C11.6495 0 14 2.3505 14 5.25V7.20909C15.6908 7.61285 16.989 9.04844 17.2255 10.8052C17.3736 11.9056 17.5 13.0618 17.5 14.25C17.5 15.4382 17.3736 16.5944 17.2255 17.6948C16.9539 19.7118 15.2828 21.3055 13.2248 21.4001C11.7964 21.4658 10.3458 21.5 8.75 21.5C7.15416 21.5 5.70364 21.4658 4.27522 21.4001C2.21716 21.3055 0.546088 19.7118 0.274518 17.6948C0.126363 16.5944 0 15.4382 0 14.25C0 13.0618 0.126363 11.9056 0.274518 10.8052C0.511044 9.04844 1.80919 7.61285 3.5 7.20909ZM5 5.25C5 3.17893 6.67893 1.5 8.75 1.5C10.8211 1.5 12.5 3.17893 12.5 5.25V7.06937C11.3032 7.02365 10.0769 7 8.75 7C7.42315 7 6.19676 7.02365 5 7.06937V5.25ZM8.75 8.5C7.17645 8.5 5.7489 8.53372 4.3441 8.5983C3.0351 8.65848 1.93929 9.68188 1.7611 11.0053C1.61573 12.0851 1.5 13.1629 1.5 14.25C1.5 15.3371 1.61573 16.4149 1.7611 17.4947C1.93929 18.8181 3.0351 19.8415 4.3441 19.9017C5.7489 19.9663 7.17645 20 8.75 20C10.3236 20 11.7511 19.9663 13.1559 19.9017C14.4649 19.8415 15.5607 18.8181 15.7389 17.4947C15.8843 16.4149 16 15.3371 16 14.25C16 13.1629 15.8843 12.0851 15.7389 11.0053C15.5607 9.68188 14.4649 8.65848 13.1559 8.5983C11.7511 8.53372 10.3236 8.5 8.75 8.5Z"
            />
        </svg>
        @break
    @case('SaudiFlag')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '20' }}" height="{{ $height ?? '14' }}" viewBox="0 0 20 14" fill="none" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <rect width="20" height="14" rx="1" fill="#006923" />
            <g fill="#ffffff">
              <rect x="3.4" y="3.6" width="3.6" height="1.1" rx="0.55" />
              <rect x="7.6" y="3.6" width="2.2" height="1.1" rx="0.55" />
              <rect x="10.4" y="3.6" width="2" height="1.1" rx="0.55" />
              <rect x="13" y="3.6" width="3.6" height="1.1" rx="0.55" />
              <rect x="4.6" y="5.5" width="2.4" height="1" rx="0.5" />
              <rect x="7.8" y="5.5" width="3.2" height="1" rx="0.5" />
              <rect x="11.6" y="5.5" width="3.8" height="1" rx="0.5" />
            </g>
            <g fill="#ffffff">
              <path d="M3.2 9.7 L4.6 9 L4.6 10.4 Z" />
              <rect x="4.4" y="9.25" width="9.4" height="0.9" rx="0.45" />
              <rect x="13.6" y="8.5" width="0.7" height="2.4" rx="0.35" />
              <rect x="14.3" y="9.25" width="1.7" height="0.9" rx="0.45" />
              <circle cx="16.4" cy="9.7" r="0.75" />
            </g>
        </svg>
        @break
    @case('BadgeCheck')
        <svg width="{{ $width ?? '24' }}" height="{{ $height ?? '24' }}" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path
              d="M10.4997 12.2498H10.4597C10.1997 12.2398 9.96972 12.0898 9.84972 11.8698C9.4027 11.0761 9.02226 10.9399 8.95137 10.9145C8.94456 10.9121 8.9406 10.9107 8.93973 10.9098C8.52973 10.9098 8.21973 10.5798 8.21973 10.1598C8.21973 9.73978 8.58973 9.40978 8.99973 9.40978C9.14973 9.40978 9.80972 9.4598 10.5197 10.2398C11.4197 9.1498 13.1197 7.29984 14.7697 6.77984C15.1697 6.65984 15.5897 6.87983 15.7097 7.26983C15.8297 7.66983 15.6097 8.08983 15.2197 8.20983C13.6797 8.68983 11.7297 11.0598 11.0997 11.9298C10.9597 12.1298 10.7297 12.2398 10.4897 12.2398L10.4997 12.2498Z"
              fill="currentColor"
            />
            <path
              fill-rule="evenodd"
              clip-rule="evenodd"
              d="M6.26068 15.4218C4.71304 13.9214 3.75 11.8213 3.75 9.5C3.75 4.95 7.45 1.25 12 1.25C16.55 1.25 20.25 4.95 20.25 9.5C20.25 11.8214 19.2869 13.9215 17.7391 15.4219L18.2897 18.0597C18.7697 20.3697 19.0097 21.5297 18.3097 22.2997C18.0197 22.6197 17.6897 22.7597 17.3197 22.7597C16.6197 22.7597 15.7597 22.2897 14.6497 21.6797L12.3797 20.4397C12.1999 20.3398 12.0196 20.2397 11.9597 20.2297C11.9754 20.2454 11.8684 20.304 11.7443 20.3719C11.71 20.3907 11.6744 20.4102 11.6397 20.4297L9.32323 21.6942C7.63806 22.6161 6.52534 23.2249 5.68971 22.2997C4.98971 21.5297 5.22971 20.3697 5.70971 18.0697L6.26068 15.4218ZM7.57778 16.4625L7.17971 18.3697C6.90971 19.6497 6.60971 21.0897 6.79971 21.2897C6.96971 21.2697 7.84971 20.7897 8.62971 20.3597L10.8997 19.1197C11.3397 18.8797 11.6197 18.7297 11.9997 18.7297C12.3797 18.7297 12.6597 18.8797 13.0797 19.1097L15.3697 20.3597C16.1497 20.7897 17.0397 21.2697 17.2797 21.2497C17.3897 21.0797 17.0897 19.6497 16.8197 18.3797L16.421 16.4633C15.1424 17.2778 13.6254 17.75 12 17.75C10.374 17.75 8.8566 17.2775 7.57778 16.4625ZM12 2.75C8.28 2.75 5.25 5.78 5.25 9.5C5.25 13.22 8.28 16.25 12 16.25C15.72 16.25 18.75 13.22 18.75 9.5C18.75 5.78 15.72 2.75 12 2.75Z"
              fill="currentColor"
            />
        </svg>
        @break
    @case('SortDefault')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 19.5 19.5" fill="currentColor" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path d="M1.31064 3.4357C1.44105 3.28896 1.60654 3.05857 1.75883 2.84651L1.79442 2.79693C1.86134 2.7037 1.93006 2.60797 2.00002 2.51188V6.75C2.00002 7.16421 2.33581 7.5 2.75002 7.5C3.16424 7.5 3.50002 7.16421 3.50002 6.75V2.51188C3.57 2.60798 3.6387 2.70369 3.70563 2.79693L3.74122 2.84651C3.89351 3.05857 4.059 3.28896 4.18941 3.4357C4.46456 3.74532 4.93861 3.77327 5.24823 3.49812C5.55785 3.22297 5.58579 2.74892 5.31064 2.4393C5.24444 2.3648 5.13165 2.21113 4.9596 1.97155L4.92183 1.91893C4.76995 1.70729 4.59053 1.45729 4.40553 1.21849C4.20781 0.963288 3.98276 0.693172 3.75477 0.480793C3.64071 0.374543 3.50735 0.265092 3.35953 0.17857C3.219 0.0963154 3.00686 0 2.75002 0C2.49319 0 2.28105 0.0963154 2.14052 0.17857C1.9927 0.265092 1.85934 0.374543 1.74528 0.480793C1.51729 0.693172 1.29224 0.963288 1.09452 1.21849C0.909521 1.45729 0.730098 1.7073 0.578211 1.91895L0.54045 1.97155C0.368402 2.21113 0.255612 2.3648 0.189406 2.4393C-0.0857443 2.74892 -0.0578005 3.22297 0.251821 3.49812C0.561441 3.77327 1.03549 3.74532 1.31064 3.4357Z" />
            <path d="M8.75002 3C8.3358 3 8.00002 3.33579 8.00002 3.75C8.00002 4.16421 8.3358 4.5 8.75002 4.5H18.75C19.1642 4.5 19.5 4.16421 19.5 3.75C19.5 3.33579 19.1642 3 18.75 3H8.75002Z" />
            <path d="M8.75002 7.00001C8.3358 7 8.00001 7.33579 8.00001 7.75C8.00001 8.16421 8.33579 8.5 8.75001 8.50001L15.75 8.50006C16.1642 8.50006 16.5 8.16427 16.5 7.75006C16.5 7.33585 16.1642 7.00006 15.75 7.00005L8.75002 7.00001Z" />
            <path d="M8.75002 11C8.3358 11 8.00002 11.3358 8.00002 11.75C8.00002 12.1642 8.3358 12.5 8.75002 12.5H13.75C14.1642 12.5 14.5 12.1642 14.5 11.75C14.5 11.3358 14.1642 11 13.75 11H8.75002Z" />
            <path d="M8.00002 15.75C8.00002 15.3358 8.3358 15 8.75002 15H11.75C12.1642 15 12.5 15.3358 12.5 15.75C12.5 16.1642 12.1642 16.5 11.75 16.5H8.75002C8.3358 16.5 8.00002 16.1642 8.00002 15.75Z" />
            <path d="M3.7412 16.6535C3.89349 16.4414 4.05898 16.211 4.18939 16.0643C4.46454 15.7547 4.93859 15.7267 5.24821 16.0019C5.55783 16.277 5.58578 16.7511 5.31063 17.0607C5.24442 17.1352 5.13163 17.2889 4.95958 17.5285L4.92182 17.5811C4.76993 17.7927 4.59051 18.0427 4.40551 18.2815C4.2078 18.5367 3.98274 18.8068 3.75475 19.0192C3.6407 19.1255 3.50733 19.2349 3.35951 19.3214C3.21898 19.4037 3.00684 19.5 2.75001 19.5C2.49317 19.5 2.28104 19.4037 2.1405 19.3214C1.99268 19.2349 1.85932 19.1255 1.74526 19.0192C1.51728 18.8068 1.29222 18.5367 1.09451 18.2815C0.909507 18.0427 0.730088 17.7927 0.578203 17.5811L0.540433 17.5285C0.368385 17.2889 0.255595 17.1352 0.18939 17.0607C-0.0857607 16.7511 -0.0578166 16.277 0.251804 16.0019C0.561425 15.7267 1.03548 15.7547 1.31063 16.0643C1.44103 16.211 1.60653 16.4414 1.75881 16.6535L1.7944 16.7031C1.8613 16.7963 1.93007 16.8921 2.00001 16.9881L2.00001 12.75C2.00001 12.3358 2.33579 12 2.75001 12C3.16422 12 3.50001 12.3358 3.50001 12.75L3.50001 16.9881C3.56987 16.8922 3.63845 16.7966 3.70527 16.7035L3.7412 16.6535Z" />
        </svg>
        @break
    @case('SortAscending')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 13 13" fill="currentColor" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path d="M11.3333 8.5C11.3333 8.77614 11.1095 9 10.8333 9C10.5572 9 10.3333 8.77614 10.3333 8.5V1.52538L10.3293 1.53015C10.1888 1.69591 10.0513 1.87109 9.9227 2.03491L9.89289 2.07287C9.76474 2.23603 9.62992 2.40743 9.52521 2.51516C9.33274 2.71318 9.01619 2.71768 8.81818 2.52521C8.62016 2.33274 8.61566 2.01619 8.80813 1.81817C8.86726 1.75733 8.96435 1.63612 9.10648 1.45517L9.13785 1.41522C9.26455 1.2538 9.41322 1.0644 9.56636 0.883672C9.7305 0.689967 9.91421 0.488772 10.0979 0.332357C10.1899 0.253974 10.2936 0.176662 10.4052 0.116943C10.5128 0.0593465 10.6611 0 10.8333 0C11.0055 0 11.1538 0.0593465 11.2615 0.116943C11.373 0.176661 11.4768 0.253974 11.5688 0.332357C11.7525 0.488772 11.9362 0.689967 12.1003 0.883672C12.2535 1.06442 12.4021 1.2538 12.5288 1.41523L12.5602 1.45517C12.7023 1.63612 12.7994 1.75733 12.8585 1.81817C13.051 2.01619 13.0465 2.33274 12.8485 2.52521C12.6505 2.71768 12.3339 2.71318 12.1415 2.51516C12.0368 2.40743 11.9019 2.23603 11.7738 2.07287L11.744 2.03492C11.6154 1.8711 11.4778 1.69591 11.3374 1.53015L11.3333 1.52538V8.5Z" />
            <path d="M0.500004 5C0.223861 5 3.55258e-06 4.77614 3.55258e-06 4.5C3.55258e-06 4.22386 0.223861 4 0.500004 4H5.16667C5.44281 4 5.66667 4.22386 5.66667 4.5C5.66667 4.77614 5.44281 5 5.16667 5H0.500004Z" />
            <path d="M0.500004 9C0.223861 9 1.96204e-06 8.77614 0 8.5C-1.96201e-06 8.22386 0.223854 8 0.499996 8L7.83333 7.99994C8.10947 7.99994 8.33333 8.2238 8.33333 8.49994C8.33334 8.77608 8.10948 8.99994 7.83334 8.99994L0.500004 9Z" />
            <path d="M3.55258e-06 12.5C3.55258e-06 12.7761 0.223861 13 0.500004 13H11.1667C11.4428 13 11.6667 12.7761 11.6667 12.5C11.6667 12.2239 11.4428 12 11.1667 12H0.500004C0.223861 12 3.55258e-06 12.2239 3.55258e-06 12.5Z" />
        </svg>
        @break
    @case('SortDescending')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 13 13" fill="currentColor" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path d="M3.55258e-06 0.5C3.55258e-06 0.223858 0.223861 0 0.500004 0H11.1667C11.4428 0 11.6667 0.223858 11.6667 0.5C11.6667 0.776142 11.4428 1 11.1667 1H0.500004C0.223861 1 3.55258e-06 0.776142 3.55258e-06 0.5Z" />
            <path d="M0.500004 4C0.223861 4 1.96204e-06 4.22386 0 4.5C-1.96201e-06 4.77614 0.223854 5 0.499996 5L7.83333 5.00006C8.10947 5.00006 8.33333 4.7762 8.33333 4.50006C8.33334 4.22392 8.10948 4.00006 7.83334 4.00006L0.500004 4Z" />
            <path d="M0.500004 8C0.223861 8 3.55258e-06 8.22386 3.55258e-06 8.5C3.55258e-06 8.77614 0.223861 9 0.500004 9H5.16667C5.44281 9 5.66667 8.77614 5.66667 8.5C5.66667 8.22386 5.44281 8 5.16667 8H0.500004Z" />
            <path d="M11.3333 4.5C11.3333 4.22386 11.1095 4 10.8333 4C10.5572 4 10.3333 4.22386 10.3333 4.5V11.4746L10.3293 11.4699C10.1889 11.3041 10.0513 11.1289 9.92274 10.9651L9.89289 10.9271C9.76474 10.764 9.62992 10.5926 9.52521 10.4848C9.33274 10.2868 9.01619 10.2823 8.81818 10.4748C8.62016 10.6673 8.61566 10.9838 8.80813 11.1818C8.86726 11.2427 8.96435 11.3639 9.10648 11.5448L9.13785 11.5848C9.26455 11.7462 9.41323 11.9356 9.56636 12.1163C9.7305 12.31 9.91421 12.5112 10.0979 12.6676C10.1899 12.746 10.2936 12.8233 10.4052 12.8831C10.5128 12.9407 10.6611 13 10.8333 13C11.0055 13 11.1538 12.9407 11.2615 12.8831C11.373 12.8233 11.4768 12.746 11.5688 12.6676C11.7525 12.5112 11.9362 12.31 12.1003 12.1163C12.2534 11.9356 12.4021 11.7463 12.5288 11.5849L12.5602 11.5448C12.7023 11.3639 12.7994 11.2427 12.8585 11.1818C13.051 10.9838 13.0465 10.6673 12.8485 10.4748C12.6505 10.2823 12.3339 10.2868 12.1415 10.4848C12.0368 10.5926 11.9019 10.764 11.7738 10.9271L11.744 10.9651C11.6154 11.1289 11.4778 11.3041 11.3374 11.4699L11.3333 11.4746V4.5Z" />
        </svg>
        @break
    @case('FilterSolid')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 19.5 19.5054" fill="currentColor" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path
              fill-rule="evenodd"
              clip-rule="evenodd"
              d="M3.93213 1.58e-06C3.94946 2.35486e-06 3.96686 3.12972e-06 3.98431 3.12972e-06L15.5678 1.58e-06C16.3384 -3.38252e-05 16.9926 -6.38664e-05 17.5087 0.0703036C18.0549 0.144785 18.5773 0.312914 18.9772 0.753097C19.3806 1.19714 19.491 1.73226 19.4994 2.27927C19.5073 2.79013 19.4257 3.42472 19.3305 4.16461L19.3235 4.2185C19.2899 4.48033 19.2393 4.73356 19.134 4.98711C19.0271 5.24453 18.8798 5.46377 18.6964 5.68165C17.7167 6.84554 15.8954 8.9489 13.3314 10.8644C13.29 10.8954 13.2376 10.9688 13.2276 11.079C12.9785 13.8319 12.7594 15.2885 12.6013 16.1323C12.4303 17.0448 11.7343 17.6764 11.1341 18.1112C10.8201 18.3388 10.4867 18.5437 10.1898 18.7244C10.166 18.7389 10.1425 18.7532 10.1193 18.7673C9.84191 18.936 9.6061 19.0794 9.409 19.2187C8.86849 19.6009 8.24491 19.5741 7.76827 19.2964C7.31847 19.0344 7.00196 18.5565 6.93796 18.016C6.7975 16.8296 6.54286 14.5069 6.26176 11.0726C6.25274 10.9624 6.23553 10.9305 6.2341 10.9278C6.23311 10.9259 6.23058 10.9213 6.22219 10.9121C6.2128 10.9017 6.19403 10.8835 6.15835 10.8568C3.59952 8.94368 1.78182 6.844 0.803507 5.68162C0.620802 5.46453 0.46921 5.25051 0.361123 4.99022C0.255311 4.73541 0.210192 4.48089 0.17644 4.21849C0.174121 4.20047 0.171809 4.18251 0.169505 4.1646C0.0742886 3.42472 -0.00737744 2.79013 0.000530313 2.27927C0.00899769 1.73226 0.119419 1.19714 0.522804 0.753097C0.922685 0.312914 1.44502 0.144785 1.9913 0.0703036C2.50741 -6.38664e-05 3.16157 -3.38252e-05 3.93213 1.58e-06ZM2.19394 1.55655C1.80984 1.60892 1.69414 1.69449 1.63307 1.76171C1.57551 1.82507 1.50601 1.93665 1.50035 2.30249C1.49432 2.69212 1.56012 3.21812 1.66418 4.02712C1.6931 4.25193 1.71843 4.34754 1.74643 4.41496C1.77215 4.47691 1.81773 4.55722 1.95114 4.71572C2.90942 5.85431 4.63846 7.84756 7.05654 9.65542C7.25081 9.80066 7.42905 9.98047 7.558 10.2226C7.68505 10.4612 7.73704 10.7094 7.75676 10.9502C8.03632 14.3658 8.28914 16.6704 8.42756 17.8396C8.43178 17.8753 8.44476 17.9104 8.46474 17.9411C8.48518 17.9724 8.50789 17.9913 8.52333 18.0003C8.5253 18.0015 8.52703 18.0024 8.52851 18.0031C8.53207 18.0012 8.53688 17.9983 8.54298 17.994C8.78509 17.8228 9.0661 17.652 9.33133 17.4909C9.35774 17.4748 9.38398 17.4589 9.41002 17.443C9.70883 17.2612 9.99461 17.0845 10.254 16.8966C10.8008 16.5003 11.069 16.1651 11.1269 15.8561C11.2734 15.0743 11.4872 13.6681 11.7337 10.9438C11.7789 10.4447 12.024 9.9688 12.4337 9.66271C14.8567 7.85253 16.5892 5.85571 17.5488 4.7157C17.6652 4.57745 17.7169 4.48831 17.7488 4.4116C17.7823 4.33102 17.8104 4.2244 17.8358 4.02712C17.9399 3.21812 18.0057 2.69212 17.9996 2.30249C17.994 1.93665 17.9245 1.82507 17.8669 1.76171C17.8058 1.69449 17.6901 1.60892 17.306 1.55655C16.9034 1.50165 16.3527 1.5 15.5157 1.5H3.98431C3.14726 1.5 2.5966 1.50165 2.19394 1.55655ZM8.52065 18.0066C8.52069 18.0066 8.52118 18.0064 8.52211 18.0062Z"
            />
        </svg>
        @break
    @case('Menu')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 24 24" fill="none" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <g transform="translate(2.25 4.25)">
              <g>
                <path
                  d="M18.75 14C19.1642 14 19.5 14.3358 19.5 14.75C19.5 15.1642 19.1642 15.5 18.75 15.5H0.75C0.335786 15.5 0 15.1642 0 14.75C0 14.3358 0.335786 14 0.75 14H18.75Z"
                  fill="currentColor"
                />
                <path
                  d="M18.75 7C19.1642 7 19.5 7.33579 19.5 7.75C19.5 8.16421 19.1642 8.5 18.75 8.5H0.75C0.335786 8.5 0 8.16421 0 7.75C0 7.33579 0.335786 7 0.75 7H18.75Z"
                  fill="currentColor"
                />
                <path
                  d="M18.75 0C19.1642 0 19.5 0.335786 19.5 0.75C19.5 1.16421 19.1642 1.5 18.75 1.5H0.75C0.335786 1.5 0 1.16421 0 0.75C0 0.335786 0.335786 0 0.75 0H18.75Z"
                  fill="currentColor"
                />
              </g>
            </g>
        </svg>
        @break
    @case('PalmSwords')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $width ?? '1em' }}" height="{{ $height ?? '1em' }}" viewBox="0 0 64 64" fill="none" aria-hidden="true" {{ $attributes->except(['width','height']) }}>
            <path
              d="M63.9545 40.8222C63.2083 40.3712 61.8483 39.611 59.9707 38.9796C57.2627 38.0518 53.4835 37.356 49.0063 38.1162C47.5018 38.3739 45.9131 38.7992 44.2643 39.4306C44.1078 39.495 43.9514 39.5465 43.7949 39.611C42.9524 39.946 42.122 40.3584 41.2795 40.8094C40.5573 41.1959 39.8472 41.6212 39.1371 42.085C37.5123 43.1288 35.9116 44.3143 34.359 45.6029C32.5898 34.1474 33.4563 23.5166 33.8655 18.2979C33.8655 18.2721 33.9016 18.2592 33.9257 18.2721C37.7169 20.8235 36.6578 27.9493 35.8514 29.9982C35.8394 30.0368 35.8875 30.0626 35.9236 30.0368C40.6416 24.0707 38.3428 17.4731 37.3679 15.8109C37.3438 15.7722 37.3919 15.7336 37.4281 15.7593C38.1141 16.3521 38.6677 16.9835 39.1371 17.6278C40.5934 19.6251 41.135 21.777 41.2795 23.6841C41.3517 24.6892 41.3276 25.617 41.2795 26.4159C41.2674 26.635 41.2554 26.8283 41.2313 27.0216C41.2313 27.0473 41.2554 27.0602 41.2795 27.0473C41.2915 27.0473 41.3035 27.0473 41.3035 27.0344C42.5793 24.3542 43.1931 20.308 41.2795 16.3779C40.7619 15.3083 40.0639 14.2517 39.1371 13.2337C38.8723 12.9373 38.5835 12.6539 38.2826 12.3575C38.2585 12.3317 38.2826 12.2802 38.3187 12.2931C38.6075 12.3704 38.8723 12.4606 39.1371 12.5508C39.9435 12.8471 40.6536 13.2595 41.2795 13.762C42.7117 14.896 43.6866 16.4423 44.2643 18.0659C44.7457 19.406 44.9623 20.7848 44.9623 22.009C44.9623 22.0605 45.0225 22.0605 45.0346 22.0219C45.9252 18.5298 45.3836 15.8882 44.2643 13.9682C43.4699 12.5894 42.3747 11.5843 41.2795 10.8756C40.5333 10.3988 39.787 10.0638 39.1371 9.85764C38.752 9.72878 38.415 9.65146 38.1141 9.61281C38.0659 9.61281 38.078 9.53549 38.1261 9.53549C38.4751 9.49684 38.8122 9.48395 39.1371 9.47106C39.9315 9.45818 40.6416 9.53549 41.2795 9.65146C42.5432 9.90918 43.5301 10.3731 44.2643 10.9143C45.4678 11.7776 46.0696 12.7956 46.2742 13.208C46.2863 13.2466 46.3464 13.2208 46.3464 13.1822C46.1779 11.3395 45.3836 9.89629 44.2763 8.86543C43.4218 8.06651 42.3747 7.51242 41.2915 7.17739C40.5814 6.97122 39.8592 6.85525 39.1491 6.84236C38.1863 6.82948 37.2595 6.99699 36.4772 7.35779C36.4411 7.37068 36.4171 7.33201 36.4291 7.29336C37.1272 6.22383 38.1141 5.57956 39.1491 5.23164C39.8713 4.99969 40.6054 4.90948 41.2915 4.96103C41.9534 4.99968 42.5552 5.15431 43.0487 5.39914C43.0848 5.41203 43.1089 5.37338 43.0848 5.33473C42.5432 4.67755 41.9294 4.16211 41.2915 3.77554C40.6054 3.36319 39.8833 3.11836 39.1491 3.02816C37.2355 2.79621 35.2857 3.67245 33.9859 5.77284C33.9739 5.79861 33.9377 5.79861 33.9257 5.77284C33.6729 5.29607 33.4322 4.76774 33.2156 4.21365C32.6981 2.92507 32.2768 1.48187 32.0481 0.0386574C32.0361 -0.0128858 31.988 -0.0128858 31.988 0.0386574C31.7593 1.48187 31.326 2.93797 30.8085 4.22655C30.5798 4.78064 30.3511 5.29607 30.0984 5.75996C30.0863 5.78573 30.0502 5.78573 30.0382 5.75996C27.7755 2.08751 23.5269 2.16482 20.9393 5.33473C20.9152 5.3605 20.9393 5.41203 20.9754 5.39914C22.6965 4.52291 25.9581 4.78062 27.595 7.29336C27.619 7.33201 27.5829 7.37068 27.5468 7.35779C25.0314 6.22384 21.1318 6.95833 19.0497 9.61281C18.3035 10.5535 17.798 11.7519 17.6656 13.1822C17.6656 13.2208 17.7137 13.2466 17.7378 13.208C17.8943 12.8858 18.3035 12.19 19.0497 11.4812C20.2653 10.3344 22.3836 9.1747 25.8859 9.52262C25.9341 9.5355 25.934 9.59993 25.8979 9.59993C24.1046 9.83187 20.4097 11.5457 19.0497 15.463C18.4479 17.1897 18.2914 19.3545 18.9654 22.009C18.9775 22.0476 19.0377 22.0476 19.0377 21.9961C19.0377 21.9316 19.0376 21.8801 19.0497 21.8157C19.0858 18.2592 20.9874 13.4914 25.6933 12.2802C25.7294 12.2673 25.7535 12.3188 25.7294 12.3446C20.4699 17.2927 20.9874 23.4006 22.7085 27.0087C22.7326 27.0473 22.7807 27.0344 22.7807 26.9958C22.552 24.264 22.3715 19.406 26.584 15.7336C26.6201 15.7078 26.6682 15.7465 26.6442 15.7851C25.6693 17.4603 23.3705 24.0449 28.0884 30.0111C28.1125 30.0497 28.1727 30.0239 28.1606 29.9724C27.3663 27.9364 26.3071 20.7977 30.0863 18.2463C30.1104 18.2334 30.1465 18.2463 30.1465 18.2721C30.5557 23.4908 31.4223 34.1216 29.6531 45.5771C26.6081 43.0773 23.3945 40.8867 20.2171 39.5981C19.82 39.4435 19.4348 39.3017 19.0617 39.16C15.776 38.0003 12.7671 37.6781 10.1433 37.807C5.93088 38.0003 2.70534 39.3533 0.93611 40.2939C0.575042 40.4872 0.274145 40.6676 0.0454686 40.8094C-0.0508162 40.8738 0.0213945 41.0155 0.117679 40.9769C0.394498 40.8867 0.659291 40.7965 0.93611 40.7192C4.17369 39.7398 7.24276 39.4821 10.1433 39.7527C13.3087 40.0491 16.2815 40.9769 19.0617 42.317C22.9613 44.1983 26.4877 46.8786 29.6771 49.7134C25.1758 53.9142 21.3726 57.999 19.0617 59.4294C18.9414 59.4938 18.8331 59.5711 18.7247 59.6355C18.1711 58.8237 17.2082 58.3598 16.1611 58.6047C15.2464 58.8237 14.5002 59.6098 14.2956 60.5762C14.1151 61.4395 14.3197 62.3802 14.7771 62.8699C16.0047 64.1842 17.4249 64.2744 19.0617 63.5399C22.1789 62.1354 26.0544 57.7284 30.8085 53.0638C31.2056 52.6772 31.6028 52.2777 32.012 51.8912C32.4212 52.2777 32.8184 52.6643 33.2156 53.0509C35.37 55.1642 37.3438 57.2259 39.1491 58.9784C39.8953 59.7 40.6054 60.37 41.2915 60.9628C42.3506 61.8906 43.3496 62.6508 44.2763 63.1791C46.0937 64.21 47.6704 64.3388 49.0183 63.0631C49.0906 62.9987 49.1628 62.9343 49.235 62.857C49.5479 62.522 49.909 61.4267 49.7164 60.5633C49.6081 60.0608 49.3553 59.6098 49.0063 59.2618C48.6934 58.9397 48.2842 58.6949 47.8509 58.5918C46.8038 58.347 45.8409 58.8108 45.2873 59.6226C44.9744 59.4551 44.6374 59.2232 44.2643 58.9526C43.4097 58.3212 42.4108 57.4321 41.2795 56.3754C40.6055 55.744 39.8954 55.0482 39.1371 54.3137C37.6688 52.8834 36.056 51.3113 34.3469 49.7006C35.8634 48.3476 37.4642 47.0332 39.1371 45.8219C39.8352 45.3194 40.5453 44.8297 41.2795 44.3658C42.2543 43.7473 43.2412 43.1803 44.2643 42.652C45.7928 41.866 47.3695 41.2088 49.0063 40.7063C52.4003 39.6625 56.0471 39.3146 59.9707 39.9847C61.2465 40.2037 62.5464 40.5259 63.8823 40.964C63.9786 41.0284 64.0508 40.8867 63.9545 40.8222Z"
              fill="currentColor"
            />
        </svg>
        @break
@endswitch
