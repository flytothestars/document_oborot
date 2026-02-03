<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DocumentStatusTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('document_statuses')->insert([
            ['name' => 'Не подписан', 'slug' => 'not_signed'],
            ['name' => 'Подписан компанией', 'slug' => 'signed_by_company'],
            ['name' => 'Подписан клиентом', 'slug' => 'signed_by_client'],
            ['name' => 'Полностью подписан', 'slug' => 'fully_signed'],
            ['name' => 'Отозван компанией', 'slug' => 'revoked_by_company'],
            ['name' => 'Компания инициировала расторжение', 'slug' => 'revoked_by_company'],
            ['name' => 'Клиент инициировал расторжение', 'slug' => 'revoked_by_client'],
            ['name' => 'Клиент отказался от расторжения', 'slug' => 'client_refused_to_terminate'],
            ['name' => 'Расторгнут', 'slug' => 'terminated'],
            ['name' => 'Клиент отказался подписывать договор', 'slug' => 'client_refused_to_sign_contract'],
            ['name' => 'Переотправлен', 'slug' => 're_sent'],
            ['name' => 'Отправлено на подписание', 'slug' => 'sent_for_signature'],
            ['name' => 'Истек срок действия', 'slug' => 'expired'],
        ]);

    }
}
