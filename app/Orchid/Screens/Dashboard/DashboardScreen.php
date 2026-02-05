<?php

namespace App\Orchid\Screens\Dashboard;

use App\Models\DocumentFiles;
use App\Models\Documents;
use App\Helpers\FileSizeHelper;
use App\Enums\DocumentStatusEnum;
use App\Models\DocumentSigners;
use App\Enums\SignerStatusEnum;

use App\Orchid\Layouts\Examples\ChartBarExample;
use App\Orchid\Layouts\Examples\ChartLineExample;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Components\Cells\Currency;
use Orchid\Screen\Components\Cells\DateTimeSplit;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Repository;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use PhpParser\Comment\Doc;

class DashboardScreen extends Screen
{
    /**
     * Fish text for the table.
     */
    public const TEXT_EXAMPLE = 'Lorem ipsum at sed ad fusce faucibus primis, potenti inceptos ad taciti nisi tristique
    urna etiam, primis ut lacus habitasse malesuada ut. Lectus aptent malesuada mattis ut etiam fusce nec sed viverra,
    semper mattis viverra malesuada quam metus vulputate torquent magna, lobortis nec nostra nibh sollicitudin
    erat in luctus.';

    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        return [
            'charts'  => [
                // [
                //     'name'   => 'Some Data',
                //     'values' => [25, 40, 30, 35, 8, 52, 17],
                //     'labels' => ['12am-3am', '3am-6am', '6am-9am', '9am-12pm', '12pm-3pm', '3pm-6pm', '6pm-9pm'],
                // ],
                // [
                //     'name'   => 'Another Set',
                //     'values' => [25, 50, -10, 15, 18, 32, 27],
                //     'labels' => ['12am-3am', '3am-6am', '6am-9am', '9am-12pm', '12pm-3pm', '3pm-6pm', '6pm-9pm'],
                // ],
                // [
                //     'name'   => 'Yet Another',
                //     'values' => [15, 20, -3, -15, 58, 12, -17],
                //     'labels' => ['12am-3am', '3am-6am', '6am-9am', '9am-12pm', '12pm-3pm', '3pm-6pm', '6pm-9pm'],
                // ],
                // [
                //     'name'   => 'And Last',
                //     'values' => [10, 33, -8, -3, 70, 20, -34],
                //     'labels' => ['12am-3am', '3am-6am', '6am-9am', '9am-12pm', '12pm-3pm', '3pm-6pm', '6pm-9pm'],
                // ],
                Documents::getChartMetrics(),
            ],
            'table'   => [
                new Repository(['id' => 100, 'name' => self::TEXT_EXAMPLE, 'price' => 10.24, 'created_at' => '01.01.2020']),
                new Repository(['id' => 200, 'name' => self::TEXT_EXAMPLE, 'price' => 65.9, 'created_at' => '01.01.2020']),
                new Repository(['id' => 300, 'name' => self::TEXT_EXAMPLE, 'price' => 754.2, 'created_at' => '01.01.2020']),
                new Repository(['id' => 400, 'name' => self::TEXT_EXAMPLE, 'price' => 0.1, 'created_at' => '01.01.2020']),
                new Repository(['id' => 500, 'name' => self::TEXT_EXAMPLE, 'price' => 0.15, 'created_at' => '01.01.2020']),

            ],
            'metrics' => [
                'documents' => [
                    'all_documents'     => ['value' => Documents::count()],
                    'size_documents'    => ['value' => FileSizeHelper::getSizeHumanAttribute(DocumentFiles::sum('file_size'))],
                    'in_process_sign'   => ['value' => Documents::whereNotIn('status_id', [
                            DocumentStatusEnum::FULLY_SIGNED
                        ])->count()],
                    'all_signed'        => ['value' => Documents::whereIn('status_id', [
                            DocumentStatusEnum::FULLY_SIGNED
                        ])->count()],
                    'revoked' => 0,
                    'expired' => 0,
                ],
                'signers' => [
                    'all_signers'        => ['value' => DocumentSigners::count()],
                    'waiting_sign'       => ['value' => DocumentSigners::whereNotIn('status_id', [
                            SignerStatusEnum::SIGNED->value
                        ])->count()],
                    'already_signed'     => ['value' => DocumentSigners::whereIn('status_id', [
                            SignerStatusEnum::SIGNED->value
                        ])->count()],
                    'refused'            => ['value' => DocumentSigners::whereIn('status_id', [
                            SignerStatusEnum::REJECTED->value,
                            SignerStatusEnum::REVOKED->value
                        ])->count()],
                ],
            ]
        ];
    }

    /**
     * The name of the screen displayed in the header.
     */
    public function name(): ?string
    {
        return 'Dashboard';
    }

    /**
     * Display header description.
     */
    public function description(): ?string
    {
        return 'Статистика и общая информация';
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
     * @return string[]|\Orchid\Screen\Layout[]
     */
    public function layout(): iterable
    {
        return [
            Layout::metrics([
                '📄 Всего документов'    => 'metrics.documents.all_documents',
                '💾 Объём' => 'metrics.documents.size_documents',
                '⏳ В процессе подписания' => 'metrics.documents.in_process_sign',
                '✅ Полностью подписаны' => 'metrics.documents.all_signed',
                '❌ Отозваны / отклонены' => 'metrics.documents.revoked',
                '⏰ Просрочены' => 'metrics.documents.expired',
            ]),

            Layout::metrics([
                '👤 Всего подписантов'    => 'metrics.signers.all_signers',
                '⏳ Ожидают подписания' => 'metrics.signers.waiting_sign',
                '✅ Уже подписали' => 'metrics.signers.already_signed',
                '❌ Отказались' => 'metrics.signers.refused',
            ]),

            Layout::columns([
                // ChartLineExample::make('charts', 'Скорость подписания')
                //     ->description('Среднее время от отправки → полной подписи'),

                ChartBarExample::make('charts', 'Документы')
                    ->description('Количество документов, отправленных в определённые периоды времени'),
            ]),

            // Layout::table('table', [
            //     TD::make('id', 'ID')
            //         ->width('100')
            //         ->render(fn (Repository $model) => // Please use view('path')
            //         "<img src='https://loremflickr.com/500/300?random={$model->get('id')}'
            //                   alt='sample'
            //                   class='mw-100 d-block img-fluid rounded-1 w-100'>
            //                 <span class='small text-muted mt-1 mb-0'># {$model->get('id')}</span>"),

            //     TD::make('name', 'Последний документ')
            //         ->width('450')
            //         ->render(fn (Repository $model) => Str::limit($model->get('name'), 200)),

            //     TD::make('price', 'Статус')
            //         ->width('100')
            //         ->usingComponent(Currency::class, before: '$')
            //         ->align(TD::ALIGN_RIGHT),

            //     TD::make('created_at', 'Создан')
            //         ->width('100')
            //         ->usingComponent(DateTimeSplit::class)
            //         ->align(TD::ALIGN_RIGHT),
            // ]),

            // Layout::modal('exampleModal', Layout::rows([
            //     Input::make('toast')
            //         ->title('Messages to display')
            //         ->placeholder('Hello world!')
            //         ->help('The entered text will be displayed on the right side as a toast.')
            //         ->required(),
            // ]))->title('Create your own toast message'),
        ];
    }

    public function showToast(Request $request): void
    {
        Toast::warning($request->get('toast', 'Hello, world! This is a toast message.'));
    }
}
