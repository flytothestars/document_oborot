<?php

namespace App\Orchid\Layouts\Document;

use Orchid\Screen\TD;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Actions\Link;

class ListTable extends Table
{
    /**
     * Data source.
     *
     * The name of the key to fetch it from the query.
     * The results of which will be elements of the table.
     *
     * @var string
     */
    protected $target = 'documents';

    protected $styleButton = '
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        height: 100%;';
    /**
     * Get the table cells to be displayed.
     *
     * @return TD[]
     */
    protected function columns(): iterable
    {
        return [
            TD::make('id', 'ID'),
            TD::make('organization_id', 'Организации')->render(function ($document) {
                return $document->organization ? $document->organization->name : '-';
            }),
            TD::make('title', 'Наименование'),
            TD::make('initiator', 'Инициатор'),
            TD::make('status_id', 'Cтатус')->render(function ($document) {
                return $document->status ? $document->status->name : '-';
            }), 
            TD::make('created_at', 'Дата создания')->render(function ($document) {
                return $document->created_at->format('d.m.Y H:i');
            }),
            TD::make('action', 'Действие')->render(function ($document) {
                return Group::make([
                    ModalToggle::make('')
                        ->icon('bs.eye')
                        ->modal('showDocument')
                        ->modalTitle('Просмотр документа ' . $document->title)
                        ->asyncParameters([
                            'document' => $document->id
                        ])
                        ->class('btn btn-primary text-center rounded-2')
                        ->style($this->styleButton),
                    ModalToggle::make('')
                        ->icon('bs.pencil')
                        ->modal('editDocument')
                        ->method('createOrUpdate')
                        ->modalTitle('Редактирование документа ' . $document->title)
                        ->asyncParameters([
                            'document' => $document->id
                        ])
                        ->class('btn btn-warning text-center rounded-2')
                        ->style($this->styleButton),
                    Button::make('')
                        ->icon('trash')
                        ->method('delete')
                        ->confirm('Вы уверены, что хотите удалить документ?')
                        ->parameters([
                            'document' => $document->id,
                        ])
                        ->class('btn btn-danger text-center rounded-2')
                        ->style($this->styleButton),
                ]);
            })->width('200px'),
        ];
    }
}