@props(['items' => []])

@if(count($items) > 0)
<nav aria-label="Breadcrumb" class="py-4">
    <ol class="flex items-center space-x-2 text-sm text-gray-600" itemscope itemtype="https://schema.org/BreadcrumbList">
        <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
            <a href="{{ route('home') }}" class="hover:text-gray-900" itemprop="item" itemscope itemtype="https://schema.org/WebPage" itemid="{{ route('home') }}">
                <span itemprop="name">Home</span>
            </a>
            <meta itemprop="position" content="1" />
        </li>
        @foreach($items as $index => $item)
            <li class="flex items-center" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                <svg class="w-4 h-4 mx-2 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
                @if(isset($item['url']))
                    <a href="{{ $item['url'] }}" class="hover:text-gray-900" itemprop="item" itemscope itemtype="https://schema.org/WebPage" itemid="{{ $item['url'] }}">
                        <span itemprop="name">{{ $item['name'] }}</span>
                    </a>
                @else
                    <span class="text-gray-900" itemprop="item" itemscope itemtype="https://schema.org/WebPage">
                        <span itemprop="name">{{ $item['name'] }}</span>
                    </span>
                @endif
                <meta itemprop="position" content="{{ $index + 2 }}" />
            </li>
        @endforeach
    </ol>
</nav>
@endif