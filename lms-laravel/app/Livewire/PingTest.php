<?php

namespace App\Livewire;

use Livewire\Component;

class PingTest extends Component
{
    public int $count = 0;

    public function increment(): void
    {
        $this->count++;
    }

    public function render()
    {
        return view('livewire.ping-test');
    }
}