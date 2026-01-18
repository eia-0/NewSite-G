<?php

use App\Models\FurniturePrice;
use App\Models\Order;
use Livewire\Volt\Component;

new class extends Component {
    public $furniture_id = '';
    public $quantity = 1;
    public $date = '';
    public $time = '';
    public $payment = '';
    
    public $furnitureTypes;

    public function mount()
    {
        $this->furnitureTypes = FurniturePrice::all();
        $this->date = now()->format('Y-m-d');
    }

    public function save()
    {
        $validated = $this->validate([
            'furniture_id' => 'required|exists:furniture_prices,id',
            'quantity' => 'required|integer|min:1|max:10',
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required',
            'payment' => 'required|in:наличными,банковская карта,безналичный расчет',
        ]);

        $furniture = FurniturePrice::find($validated['furniture_id']);
        $total = $furniture->price * $validated['quantity'];

        Order::create([
            'status_id' => $validated['furniture_id'],
            'quantity' => $validated['quantity'],
            'date' => $validated['date'],
            'time' => $validated['time'],
            'payment' => $validated['payment'],
            'user_id' => auth()->id(),
            'total' => $total,
        ]);

        // 👇 СООБЩЕНИЕ БЕЗ РЕДИРЕКТА
        session()->flash('success', 
            "Ваша заявка принята! Вы выбрали {$furniture->type} в количестве {$validated['quantity']} на общую сумму {$total} рублей."
        );
        
        // Сбросим форму
        $this->reset(['furniture_id', 'quantity', 'date', 'time', 'payment']);
        $this->quantity = 1;
        $this->date = now()->format('Y-m-d');
    }
}; ?>

<div>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
            Создать заявку на мебель
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form wire:submit="save" class="space-y-6">
                        <!-- Тип мебели -->
                        <div>
                            <label for="furniture_id" class="block text-sm font-medium">Тип мебели</label>
                            <select id="furniture_id" wire:model="furniture_id" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <option value="">Выберите тип мебели</option>
                                @foreach($furnitureTypes as $item)
                                    <option value="{{ $item->id }}">
                                        {{ $item->type }} ({{ number_format($item->price, 0, '', ' ') }} руб.)
                                    </option>
                                @endforeach
                            </select>
                            @error('furniture_id') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                        </div>

                        <!-- Количество -->
                        <div>
                            <label for="quantity" class="block text-sm font-medium">Количество (1-10)</label>
                            <input type="number" id="quantity" wire:model="quantity" min="1" max="10"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            @error('quantity') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                        </div>

                        <!-- Дата -->
                        <div>
                            <label for="date" class="block text-sm font-medium">Дата</label>
                            <input type="date" id="date" wire:model="date" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            @error('date') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                        </div>

                        <!-- Время -->
                        <div>
                            <label for="time" class="block text-sm font-medium">Время</label>
                            <input type="time" id="time" wire:model="time" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            @error('time') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                        </div>

                        <!-- Способ оплаты -->
                        <div>
                            <label for="payment" class="block text-sm font-medium">Способ оплаты</label>
                            <select id="payment" wire:model="payment" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <option value="">Выберите способ</option>
                                <option value="наличными">Наличными</option>
                                <option value="банковская карта">Банковская карта</option>
                                <option value="безналичный расчет">Безналичный расчет</option>
                            </select>
                            @error('payment') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex gap-4">
                            <button type="submit" 
                                class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                                Создать заявку
                            </button>
                            <a href="{{ route('orders.index') }}" 
                                class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">
                                Отмена
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>