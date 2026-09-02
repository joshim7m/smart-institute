<?php

namespace Database\Seeders;

use App\Models\Trade;
use App\Models\TrainerForm;
use Illuminate\Database\Seeder;

class TrainerFormSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the first trade ID as default fallback
        $defaultTradeId = Trade::value('id') ?? 1;

        $trainers = [
            [
                'trade_id'        => $defaultTradeId,
                'name'            => 'Shovon Adhikary',
                'phone'           => '01791033039',
                'email'           => null,
                'nsda_level'      => 'Plumbing Level-2, Road Binding Level-2, Masonry Level-2',
                'qualification'   => 'Diploma',
                'experience'      => null,
                'date_of_birth'   => '2003-10-05',
                'address'         => 'Goloknagor, Magura sador, Magura',
                'nid'             => '5568373111',
                'join_date'       => '2026-03-01',
                'photo_path'      => null,
                'nid_path'        => null,
                'signature_path'  => null,
                'status'          => 'approved',
            ],
            [
                'trade_id'        => $defaultTradeId,
                'name'            => 'MD. HABIBUR RAHMAN',
                'phone'           => '01724594813',
                'email'           => null,
                'nsda_level'      => 'Entrepreneurship Development Level 4',
                'qualification'   => 'BSC',
                'experience'      => null,
                'date_of_birth'   => '1997-05-15',
                'address'         => 'Kaligaon-khajura, Mougachi , Mohonpur, Rajshahi',
                'nid'             => '6929562830',
                'join_date'       => '2026-03-15',
                'photo_path'      => null,
                'nid_path'        => null,
                'signature_path'  => null,
                'status'          => 'approved',
            ],
            [
                'trade_id'        => $defaultTradeId,
                'name'            => 'Md Sabbir Hasan Rabby',
                'phone'           => '01790812200',
                'email'           => null,
                'nsda_level'      => 'Graphic Design for Freelancing Level 3',
                'qualification'   => 'BSC',
                'experience'      => null,
                'date_of_birth'   => '2004-10-19',
                'address'         => 'Vill: Bohuli, PO: Bohuli-6700, PS: Sirajganj Sadar, Dist: Sirajganj',
                'nid'             => '1968769511',
                'join_date'       => '2026-04-01',
                'photo_path'      => null,
                'nid_path'        => null,
                'signature_path'  => null,
                'status'          => 'approved',
            ],
            [
                'trade_id'        => $defaultTradeId,
                'name'            => 'Shehab Uddin Khan',
                'phone'           => '01933060425',
                'email'           => null,
                'nsda_level'      => 'Welding Level-02, Digital Marketing for Freelancing Level-03, English for Work Level-02',
                'qualification'   => 'Diploma',
                'experience'      => null,
                'date_of_birth'   => '2006-12-07',
                'address'         => 'Vill: Posurikathi, Post: Charhogla model, District: Barishal Sadar, Division: Barishal',
                'nid'             => '5118688505',
                'join_date'       => '2026-04-15',
                'photo_path'      => null,
                'nid_path'        => null,
                'signature_path'  => null,
                'status'          => 'approved',
            ],
        ];

        foreach ($trainers as $trainer) {
            TrainerForm::create($trainer);
        }
    }
}