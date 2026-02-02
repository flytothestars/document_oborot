<?php

namespace App\Orchid\Layouts\Token;

use Orchid\Screen\Field;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\CheckBox;

class Update extends Rows
{
    /**
     * Used to create the title of a group of form elements.
     *
     * @var string|null
     */
    protected $title;

    /**
     * Get the fields elements to be displayed.
     *
     * @return Field[]
     */
    protected function fields(): iterable
    {
        return [
            Input::make('token.id')->type('hidden'),
            Input::make('token.organization_id')->type('hidden'),
            Input::make('token.name')->title('Наименование')->required(),
            Input::make('token.expires_at')->title('Дата истечения')->type('date'),
            CheckBox::make('token.is_active')->sendTrueOrFalse()->title('Активен'),
        ];
    }
}
