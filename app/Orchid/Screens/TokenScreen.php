<?php

namespace App\Orchid\Screens;

use Orchid\Screen\Screen;
use Orchid\Support\Facades\Toast;
use App\Orchid\Layouts\Token\Show;
use Orchid\Support\Facades\Layout;
use App\Http\Requests\TokenRequest;
use App\Models\OrganizationApiToken;
use App\Orchid\Layouts\Token\Create;
use App\Orchid\Layouts\Token\Update;
use Orchid\Screen\Actions\ModalToggle;
use App\Orchid\Layouts\Token\ListTable;

class TokenScreen extends Screen
{
    private $organizationId;
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(int $organization): iterable
    {
        $this->organizationId = $organization;
        return [
            'organization_id' => $organization,
            'tokens' => OrganizationApiToken::where('organization_id', $organization)->paginate(10),
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'Токены организации';
    }

    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return [
            ModalToggle::make('Добавить токен')->modal('createToken')->method('createOrUpdate')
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
            Layout::modal('createToken', Create::class)
                ->title('Создать токен')
                ->applyButton('Создать'),
            Layout::modal('showToken', Show::class)
                ->title('Просмотр токена')
                ->async('asyncGetToken'),
            Layout::modal('editToken', Update::class)
                ->title('Редактировать токен')
                ->async('asyncGetToken'),
        ];
    }

    public function createOrUpdate(TokenRequest $request )
    {
        $validated = $request->validated();
        $tokenId = $request->input('token.id');
        // UPDATE
        if ($tokenId) {
            $token = OrganizationApiToken::findOrFail($tokenId);
            $token->update($validated['token']);
            Toast::info('Токен успешно обновлён');
            return;
        }

        // CREATE
        $tokenData = OrganizationApiToken::generateToken();
        OrganizationApiToken::create(array_merge(
            $validated['token'],
            [
                'hash' => $tokenData['hash'],
                'token' => $tokenData['plain_token'],
                'token_prefix' => $tokenData['prefix'],
            ]
        ));

        Toast::info('Токен успешно добавлен');
    }

    public function delete(OrganizationApiToken $token)
    {
        $token->delete();
        Toast::info('Токен успешно удален');
    }

    public function asyncGetToken(OrganizationApiToken $token): array
    {
        return [
            'token' => $token
        ];
    }
}
