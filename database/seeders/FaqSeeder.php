<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            [
                'question' => 'Apakah NIG hanya memproduksi produk susu kambing?',
                'answer' => 'Susu kambing menjadi positioning utama. Cakupan produk lain tetap perlu disesuaikan dengan fasilitas, izin, bahan, formula, dan kemampuan produksi aktual.',
                'order' => 1,
            ],
            [
                'question' => 'Apakah pelanggan bisa memakai merek sendiri?',
                'answer' => 'Ya. NIG Milkworks diposisikan untuk private label dan maklon sehingga produk dapat dikembangkan menggunakan identitas merek pelanggan.',
                'order' => 2,
            ],
            [
                'question' => 'Bagaimana minimum order ditentukan?',
                'answer' => 'Minimum order dipengaruhi ukuran batch, jenis produk, bahan baku, formula, bentuk kemasan, dan efisiensi mesin. Nilainya ditetapkan setelah spesifikasi awal disepakati.',
                'order' => 3,
            ],
            [
                'question' => 'Apakah NIG membantu menghitung HPP?',
                'answer' => 'Simulasi biaya dapat menjadi bagian dari tahap pengembangan untuk membantu menetapkan target margin, harga distributor, dan harga konsumen.',
                'order' => 4,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::query()->updateOrCreate(
                ['question' => $faq['question']],
                $faq + ['is_active' => true]
            );
        }
    }
}
