<div>
    @if($selectedOrder)
    <div class="bg-blue-50 border-l-4 border-blue-500 p-6 mb-8 rounded shadow-md relative animate-pulse-once">
        <button wire:click="closeDetail" class="absolute top-2 right-4 text-gray-400 hover:text-red-500 font-bold transition">
            ✕ Cerrar
        </button>
        <h2 class="text-xl font-bold text-blue-800 mb-4">Detalle del Pedido #{{ $selectedOrder->id }}</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <p><span class="font-bold text-gray-600">Cliente:</span> {{ $selectedOrder->customer_name }}</p>
            <p><span class="font-bold text-gray-600">Email:</span> {{ $selectedOrder->customer_email }}</p>
            <p><span class="font-bold text-gray-600">Monto:</span> ${{ number_format($selectedOrder->total_amount, 2) }}</p>
            <p><span class="font-bold text-gray-600">Estado:</span> 
                <span class="font-bold {{ $selectedOrder->status === 'processed' ? 'text-green-600' : 'text-yellow-600' }}">
                    {{ strtoupper($selectedOrder->status) }}
                </span>
            </p>
            <div class="md:col-span-2 bg-white p-4 mt-2 rounded border border-blue-200">
                <span class="font-bold text-gray-600">Dato de API Externa:</span>
                <p class="text-gray-700 italic mt-2 bg-gray-50 p-2 rounded border border-dashed">
                    {{ $selectedOrder->external_api_data ?? 'Procesando información en segundo plano...' }}
                </p>
            </div>
        </div>
    </div>
    @endif

    <div class="bg-white p-6 rounded-lg shadow-md mb-8 border-t-4 border-blue-600">
        <h2 class="text-xl font-semibold mb-4 text-gray-700">Registrar Nuevo Pedido</h2>
        <form wire:submit.prevent="save" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <input type="text" wire:model="customer_name" placeholder="Nombre" class="w-full border p-2 rounded outline-none focus:border-blue-500">
                @error('customer_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <input type="email" wire:model="customer_email" placeholder="Email" class="w-full border p-2 rounded outline-none focus:border-blue-500">
                @error('customer_email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <input type="number" step="0.01" wire:model="total_amount" placeholder="Monto" class="w-full border p-2 rounded outline-none focus:border-blue-500">
                @error('total_amount') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div class="flex items-start">
                <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2 rounded hover:bg-blue-700 transition">
                    Crear Pedido
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden" wire:poll.3s>
        <table class="min-w-full leading-normal">
            <thead>
                <tr class="bg-gray-800 text-white text-left">
                    <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider">Cliente</th>
                    <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-center">Monto</th>
                    <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-center">Estado</th>
                    <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-center">Creado</th>
                    <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-right">Acción</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($orders as $order)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-5 py-4 bg-white text-sm">
                        <p class="text-gray-900 font-bold">{{ $order->customer_name }}</p>
                        <p class="text-gray-500 text-xs">{{ $order->customer_email }}</p>
                    </td>
                    <td class="px-5 py-4 bg-white text-sm font-bold text-gray-700 text-center">
                        ${{ number_format($order->total_amount, 2) }}
                    </td>
                    <td class="px-5 py-4 bg-white text-sm text-center">
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                            {{ $order->status === 'processed' ? 'bg-green-100 text-green-800' : ($order->status === 'failed' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                            {{ strtoupper($order->status) }}
                        </span>
                    </td>
                    <td class="px-5 py-4 bg-white text-sm text-center text-gray-500">
                        {{ $order->created_at->diffForHumans() }}
                    </td>
                    <td class="px-5 py-4 bg-white text-sm text-right">
                        <button wire:click="showOrder({{ $order->id }})" class="text-blue-600 hover:text-blue-900 font-bold text-xs uppercase tracking-tight">
                            Ver Detalle
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-5 py-10 bg-white text-center text-gray-400 italic">
                        No hay pedidos registrados aún.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>