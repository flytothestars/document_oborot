<?php

namespace App\Orchid\Screens\Organization;

use Orchid\Screen\Screen;
use App\Models\Organizations;
use Orchid\Support\Facades\Toast;
use Orchid\Support\Facades\Layout;
use Orchid\Screen\Actions\ModalToggle;
use App\Http\Requests\OrganizationRequest;
use App\Orchid\Layouts\Organization\Create;
use App\Orchid\Layouts\Organization\ListTable;
use App\Orchid\Layouts\Organization\Update;

class OrganizationScreen extends Screen
{
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        return [
            'organizations' => Organizations::paginate(10),
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'Организация';
    }

    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return [
            ModalToggle::make('Добавить')->modal('createOrganization')->method('createOrUpdate')
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [
            ListTable::class,
            Layout::modal('createOrganization', Create::class)
                ->title('Создать организацию')
                ->applyButton('Создать'),
            Layout::modal('editOrganization', Update::class)
                ->title('Редактировать организацию')
                ->async('asyncGetOrganization'),
        ];
    }

    public function createOrUpdate(OrganizationRequest $request )
    {
        // dd($request->all());
        $validated = $request->validated();
        $organizationId = $request->input('organization.id');
        Organizations::updateOrCreate([
            'id' => $organizationId
        ], $validated['organization']);
        
        is_null($organizationId) ? Toast::info('Организация успешно добавлена') : Toast::info('Организация успешно обновлена');

    }

    public function delete(Organizations $organization)
    {
        $organization->delete();
        Toast::info('Организация успешно удалена');
    }

    public function asyncGetOrganization(Organizations $organization): array
    {
        return [
            'organization' => $organization
        ];
    }
}
