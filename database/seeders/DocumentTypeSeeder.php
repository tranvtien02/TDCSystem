<?php

namespace Database\Seeders;

use App\Models\DocumentType;
use Illuminate\Database\Seeder;

class DocumentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $documentTypes = [
            [
                'code' => 'XNSV',
                'name' => 'Xác nhận sinh viên',
                'description' => 'Đơn đề nghị xác nhận đang là sinh viên của trường.',
                'processing_days' => 3,
                'is_active' => true,
            ],
            [
                'code' => 'XNHT',
                'name' => 'Xác nhận học tập',
                'description' => 'Đơn đề nghị xác nhận quá trình học tập.',
                'processing_days' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($documentTypes as $documentType) {
            DocumentType::firstOrCreate(['code' => $documentType['code']], $documentType);
        }
    }
}
