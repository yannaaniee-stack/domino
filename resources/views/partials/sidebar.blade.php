<aside class="w-64 bg-white border-r border-gray-200 h-full flex flex-col">
    <div class="px-6 py-5 border-b border-gray-100 flex items-center gap-2.5">
        <span class="text-2xl">🍕</span>
        <div>
            <h1 class="text-md font-black tracking-tight text-gray-950 uppercase">Domino's Admin</h1>
            <p class="text-[10px] text-gray-400 font-mono">v1.2.0-stable</p>
        </div>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-1.5">
       @php
    $links = [
      ['name' => 'Home', 'url' => route('admin.index'), 'icon' => '🏠'],
        ['name' => 'Dashboard', 'url' => route('admin.dashboard'), 'icon' => '📊'],
        ['name' => 'Orders', 'url' => route('admin.orders.index'), 'icon' => '📦', 'badge' => '5 New'],
        ['name' => 'Products', 'url' => route('admin.products.index'), 'icon' => '🍕'],
       ['name' => 'Inventory', 'url' => route('admin.inventory.index'), 'icon' => '📋'],
    ];
@endphp

        @foreach($links as $link)
            <a href="{{ $link['url'] }}" 
               class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold rounded-xl transition-all 
               {{ request()->url() === $link['url'] ? 'bg-blue-50 text-blue-600 font-bold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                <span class="text-lg">{{ $link['icon'] }}</span>
                <span>{{ $link['name'] }}</span>
                @if(isset($link['badge']))
                    <span class="ml-auto bg-amber-100 text-amber-800 text-[10px] font-bold px-2 py-0.5 rounded-full">{{ $link['badge'] }}</span>
                @endif
            </a>
        @endforeach
    </nav>

    <div class="p-4 border-t border-gray-100 bg-gray-50/50">
        <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold rounded-xl text-gray-500 hover:bg-gray-100 mb-2">
            ⚙️ Settings
        </a>
        <div class="flex items-center gap-3 px-3 py-2 bg-white rounded-xl border border-gray-200">
            <div class="w-8 h-8 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center text-xs">AD</div>
            <div class="min-w-0">
                <p class="text-xs font-bold text-gray-900 truncate">Admin Console</p>
                <p class="text-[10px] text-gray-400 truncate">manager@dominos.test</p>
            </div>
        </div>
    </div>
</aside>