<?php

declare(strict_types=1);

namespace App\Orchid\Layouts\User;

use Orchid\Screen\Field;
use App\Models\Organizations;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Fields\Select;
use Orchid\Platform\Models\Role;
use Orchid\Screen\Fields\CheckBox;

class UserRoleLayout extends Rows
{
    /**
     * The screen's layout elements.
     *
     * @return Field[]
     */
    public function fields(): array
    {
        return [
            Select::make('user.roles.')
                ->fromModel(Role::class, 'name')
                ->multiple()
                ->title('Роль')
                ->help('Укажите, к каким группам должна принадлежать эта учетная запись'),
            Select::make('user.organization_id')
                ->fromModel(Organizations::class, 'name')
                ->title('Организация'),
            CheckBox::make('user.is_boss')->sendTrueOrFalse()->title('Представитель организации'),

        ];
    }
}
