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
            ['id' => 1,  'name' => 'Не подписан', 'slug' => 'not_signed'],

            ['id' => 2,  'name' => 'Отправлено на подписание', 'slug' => 'sent_for_signature'],
            ['id' => 3,  'name' => 'Переотправлен', 'slug' => 're_sent'],

            ['id' => 4,  'name' => 'Подписан компанией', 'slug' => 'signed_by_company'],
            ['id' => 5,  'name' => 'Подписан клиентом', 'slug' => 'signed_by_client'],
            ['id' => 6,  'name' => 'Полностью подписан', 'slug' => 'fully_signed'],

            ['id' => 7,  'name' => 'Отозван компанией', 'slug' => 'revoked_by_company'],
            ['id' => 8,  'name' => 'Клиент инициировал расторжение', 'slug' => 'revoked_by_client'],
            ['id' => 9,  'name' => 'Компания инициировала расторжение', 'slug' => 'company_initiated_termination'],

            ['id' => 10, 'name' => 'Клиент отказался от расторжения', 'slug' => 'client_refused_to_terminate'],
            ['id' => 11, 'name' => 'Клиент отказался подписывать договор', 'slug' => 'client_refused_to_sign_contract'],

            ['id' => 12, 'name' => 'Расторгнут', 'slug' => 'terminated'],
            ['id' => 13, 'name' => 'Истек срок действия', 'slug' => 'expired'],
        ]);


    }
}
