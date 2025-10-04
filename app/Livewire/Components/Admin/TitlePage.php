<?php

namespace App\Livewire\Components\Admin;

use Livewire\Component;

class TitlePage extends Component
{
    public $title;

    public function mount($title)
    {
        $this->title = $title;
    }

    public function render()
    {
        return view('components.admin.title-page');
    }
}
