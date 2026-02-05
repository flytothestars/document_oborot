<?php

namespace App\Orchid\Screens\Document;

use App\Models\Documents;
use Orchid\Screen\Screen;
use Orchid\Screen\Layouts\Modal;
use Orchid\Support\Facades\Layout;
use App\Orchid\Layouts\Document\Show;
use App\Orchid\Layouts\Document\ListTable;

class DocumentScreen extends Screen
{
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        return [
            'documents' => Documents::orderBy('id', 'desc')->paginate(10),
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'Список документов';
    }

    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return [];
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
            // Layout::view('welcome'),
            Layout::modal('showDocument', Layout::view('admin.show_document'))   
                ->title('Просмотр документа')
                ->async('asyncGetDocument')
                ->size(Modal::SIZE_XL)
                ->withoutApplyButton(),
        ];
    }

    public function asyncGetDocument(Documents $document): array
    {
        return [
            'document'  => $document,
            'files'     => $document->files,
            'signers'   => $document->signers
        ];
    }
}
