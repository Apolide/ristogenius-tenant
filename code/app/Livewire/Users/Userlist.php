<?php

namespace App\Livewire\Users;

use App\Models\User;
use Livewire\Component;

class Userlist extends Component
{
    public $users;

    public function mount()
    {
        $this->users = User::all();
    }

    public function render()
    {
        $this->users = User::all();

        return view('livewire.users.userlist');
    }
}
