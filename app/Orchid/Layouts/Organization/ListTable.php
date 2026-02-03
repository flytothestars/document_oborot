<?php

namespace App\Orchid\Layouts\Organization;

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
    protected $target = 'organizations';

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
            TD::make('name', 'Наименование'),
            TD::make('representative_fio', 'ФИО представителя')
                ->render(function ($organization) {
                    $boss = $organization->users->firstWhere('is_boss', true);
                    return $boss ? $boss->name : '-';                
                }),  
            TD::make('phone', 'Телефон'),
            TD::make('action', 'Действие')->render(function ($organization) {
                return Group::make([
                    Link::make('Токен')->href(route('platform.organization.tokens', [
                        'organization' => $organization->id,
                    ])),
                    ModalToggle::make('')
                        ->icon('bs.pencil')
                        ->modal('editOrganization')
                        ->method('createOrUpdate')
                        ->modalTitle('Редактирование организации ' . $organization->name)
                        ->asyncParameters([
                            'organization' => $organization->id
                        ])
                        ->class('btn btn-warning text-center rounded-2')
                        ->style($this->styleButton),
                    Button::make('')
                        ->icon('trash')
                        ->method('delete')
                        ->confirm('Вы уверены, что хотите удалить организацию?')
                        ->parameters([
                            'organization' => $organization->id,
                        ])
                        ->class('btn btn-danger text-center rounded-2')
                        ->style($this->styleButton),
                ]);
            })->width('200px'),
        ];
    }
}