<?php

namespace App\Orchid\Layouts\Document;

use Orchid\Screen\Sight;
use Orchid\Screen\Field;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Fields\Input;
use Orchid\Support\Facades\Layout;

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
            Input::make('document.title'),

            // Layout::legend('document', [
                // Sight::make('id')->popover('Identifier, a symbol which uniquely identifies an object or record'),
        //         Sight::make('title'),
        //         Sight::make('organization_id')->render(function ($document) {
        //             return $document->organization ? $document->organization->name : '-';
        //         }),
        //         Sight::make('status_id')->render(function ($document) {
        //             return $document->status ? $document->status->name : '-';
        //         }),
        //         Sight::make('initiator'),
        //         Sight::make('created_at', 'Created'),
        //         Sight::make('updated_at', 'Updated'),
            // ])->title('Document'),
            
        ];
    }
}
