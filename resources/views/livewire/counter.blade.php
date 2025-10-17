<?php

use Livewire\Volt\Component;

new class extends Component {
    public int $count = 0;

    public function increment()
    {
        $this->count++;
    }
};
?>

<div class="p-6 text-center bg-white rounded shadow">
    <h2 class="text-2xl font-semibold mb-4">Livewire Counter</h2>

    <div class="mt-2 mb-4">
        <span class="text-4xl font-bold">{{ $count }}</span>
    </div>

    <button
        wire:click="increment"
        class="px-4 py-2 bg-indigo-500 text-white rounded-lg hover:bg-indigo-600 transition">
        Increment
    </button>
</div>
