<?php

namespace App\Livewire\Components\Admin;

use Livewire\Component;

class SidebarMenu extends Component
{
    public $menu;
    public $icon;
    public $href;
    public $active;

    public function mount($menu, $icon, $href, $active)
    {
        $this->menu   = $menu;
        $this->icon   = $icon;
        $this->href   = $href;
        $this->active = $active;
    }

    public function render()
    {
        return view('components.admin.sidebar-menu');
    }
}
