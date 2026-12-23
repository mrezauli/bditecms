<?php

namespace App\Livewire;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Admit Cards')]
class AdmitCards extends Component
{
    #[Computed]
    public function enrollments(): Collection
    {
        return Auth::user()
            ->enrollments()
            ->with(['exam', 'type', 'site', 'intake', 'payment'])
            ->latest()
            ->get();
    }

    public function render()
    {
        return view('livewire.admit-cards');
    }
}
