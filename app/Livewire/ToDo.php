<?php

namespace App\Livewire;

use Livewire\Component;

class ToDo extends Component
{
    public $todo = '';
    public $todos = [];

    public function added()
    {
        if (trim($this->todo) !== '') {
            $this->todos[] = [
                'text' => $this->todo,
            ];
            $this->todo = '';
        }
    }

    public function render()
    {
        return view('livewire.to-do');
    }
}
