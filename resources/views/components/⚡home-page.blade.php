<?php

use Livewire\Component;

new class extends Component
{
    public $message = "Welcome to HRMS Dashboard 🚀";

    public function changeMessage()
    {
        $this->message = "Livewire is working perfectly!";
    }
};
?>

<div class="p-6 bg-white rounded-xl shadow">
    <h1 class="text-2xl font-bold mb-4">
        {{ $message }}
    </h1>

    <button 
        wire:click="changeMessage"
        class="px-4 py-2 bg-blue-600 text-white rounded-lg"
    >
        Click Me
    </button>
</div>