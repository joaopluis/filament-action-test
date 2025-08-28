<?php

namespace App\Livewire;

use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Livewire\Component;

class ActionContainer extends Component implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

    public function testAction(): Action
    {
        return Action::make("Test Action")
            ->action(function () {
                // Your action logic here
            })
            ->hidden(true);
    }

    public function render()
    {
        return view("livewire.action-container");
    }
}
