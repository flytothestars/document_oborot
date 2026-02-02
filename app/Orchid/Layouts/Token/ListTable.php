<?php

namespace App\Orchid\Layouts\Token;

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
    protected $target = 'tokens';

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
            TD::make('last_used_at', 'Последнее использование'),
            TD::make('is_active', 'Активен')->render(function ($token) {
                return $token->is_active ? 'Да' : 'Нет';
            }),
            TD::make('created_at', 'Дата создания'),
            TD::make('expires_at', 'Дата истечения'),
            TD::make('action', 'Действие')->render(function ($token) {
                return Group::make([
                    ModalToggle::make('')
                        ->icon('bs.eye')
                        ->modal('showToken')
                        ->modalTitle('Просмотр токена ' . $token->name)
                        ->asyncParameters([
                            'token' => $token->id
                        ])
                        ->class('btn btn-primary text-center rounded-2')
                        ->style($this->styleButton),
                    ModalToggle::make('')
                        ->icon('bs.pencil')
                        ->modal('editToken')
                        ->method('createOrUpdate')
                        ->modalTitle('Редактирование токена ' . $token->name)
                        ->asyncParameters([
                            'token' => $token->id
                        ])
                        ->class('btn btn-warning text-center rounded-2')
                        ->style($this->styleButton),
                    Button::make('')
                        ->icon('trash')
                        ->method('delete')
                        ->confirm('Вы уверены, что хотите удалить токен?')
                        ->parameters([
                            'token' => $token->id,
                        ])
                        ->class('btn btn-danger text-center rounded-2')
                        ->style($this->styleButton),
                ]);
            })->width('200px'),
        ];
    }
}