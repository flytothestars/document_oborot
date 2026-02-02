<?php

namespace App\Orchid\Layouts\Token;

use Orchid\Screen\Field;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Fields\Input;

class Show extends Rows
{
    /**
     * Get the fields elements to be displayed.
     *
     * @return Field[]
     */
    protected function fields(): iterable
    {
        return [
            Input::make('token.organization_id')->type('hidden'),
            Input::make('token.token')->title('Токен')->disabled(),
            
        ];
    }
}
