<div class="w-[250px] min-h-screen p-4 bg-white">
    <div class="flex flex-col gap-2">
        <a href="{{ route('bivaco') }}" class="text-2xl font-semibold mt-2 text-center mb-4">
            Bivaco
        </a>

        <a href="{{ route('distributors.index') }}"
            class="p-2 w-full text-black hover:text-blue-500
              {{ request()->routeIs('distributors.*') ? 'text-blue-500' : '' }}">
            List NPP
        </a>

        <a href="{{ route('orders.index') }}"
            class="p-2 w-full text-black hover:text-blue-500
              {{ request()->routeIs('orders.*') ? 'text-blue-500' : '' }}">
            List Order
        </a>
        <a href="{{ route('export.index') }}"
            class="p-2 w-full text-black hover:text-blue-500
              {{ request()->routeIs('export.*') ? 'text-blue-500' : '' }}">
            Export Page
        </a>
    </div>
</div>
