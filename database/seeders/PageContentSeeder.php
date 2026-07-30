<?php

namespace Database\Seeders;

use App\Models\PageContent;
use Illuminate\Database\Seeder;

class PageContentSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'page_key' => 'home',
                'label' => 'Beranda',
                'eyebrow' => 'Higienis · Terdokumentasi · Terukur',
                'heading' => 'Teknologi modern untuk susu kambing berkualitas.',
                'subheading' => null,
                'body' => 'NIG Dairy Manufacturing mengembangkan dan memproduksi produk berbasis susu kambing melalui proses yang terkendali, higienis, dan berorientasi pada konsistensi. Melalui NIG Milkworks, kami juga membantu brand owner membangun produk private label dari konsep hingga siap dipasarkan.',
                'cta_label' => 'Lihat Kapabilitas Produk',
                'cta_url' => '/produk',
            ],
            [
                'page_key' => 'company',
                'label' => 'Perusahaan',
                'eyebrow' => 'Tentang Perusahaan',
                'heading' => 'Dairy manufacturing yang dibangun untuk kepercayaan.',
                'subheading' => 'Corporate Manufacturing Brand',
                'body' => "PT Nusatama Indolacto Gemilang merupakan entitas legal yang menaungi NIG Dairy Manufacturing sebagai corporate manufacturing brand dan NIG Milkworks sebagai layanan private label serta maklon.\n\nKami memadukan disiplin produksi, pengendalian mutu, pengembangan formula, dan teknologi informasi agar setiap produk dapat diproses secara konsisten serta mudah ditelusuri.\n\nIdentitas manufaktur PT Nusatama Indolacto Gemilang dibangun untuk produksi susu kambing, pengendalian proses, quality system, dan kemitraan industri.",
                'cta_label' => 'Lihat Teknologi Produksi',
                'cta_url' => '/teknologi',
            ],
            [
                'page_key' => 'products',
                'label' => 'Produk',
                'eyebrow' => 'Kapabilitas Produk',
                'heading' => 'Portofolio produk yang dapat dikembangkan untuk berbagai pasar.',
                'subheading' => null,
                'body' => 'Contoh kategori berikut menggambarkan arah pengembangan produk. Formula, klaim, bentuk akhir, dan kemasan harus disesuaikan dengan kemampuan fasilitas serta persetujuan regulasi.',
                'cta_label' => 'Mulai Pengembangan Produk',
                'cta_url' => '/nig-milkworks',
            ],
            [
                'page_key' => 'technology',
                'label' => 'Teknologi',
                'eyebrow' => 'High-Technology Manufacturing',
                'heading' => 'Teknologi bukan sekadar mesin. Teknologi adalah sistem kendali.',
                'subheading' => null,
                'body' => 'NIG membangun kesan manufaktur modern melalui keterhubungan antara proses produksi, pengendalian mutu, sanitasi, dan dokumentasi batch. Setiap tahapan produksi terhubung satu sama lain sehingga status batch, hasil pemeriksaan, dan riwayat proses dapat ditelusuri kapan pun dibutuhkan.',
                'cta_label' => 'Ajukan Konsep Produk',
                'cta_url' => '/nig-milkworks',
            ],
            [
                'page_key' => 'milkworks',
                'label' => 'NIG Milkworks',
                'eyebrow' => 'Private Label & Maklon Dairy Services',
                'heading' => 'Kami produksi. Anda membangun mereknya.',
                'subheading' => 'Dari ide hingga produk siap pasar.',
                'body' => "Layanan maklon disusun agar calon pelanggan memahami proses pengembangan produk secara sederhana, profesional, dan transparan.\n\nNIG Milkworks membantu mengubah konsep bisnis menjadi spesifikasi produk yang dapat diproduksi. Diskusi dimulai dari target konsumen, rasa, bentuk produk, volume, harga, dan arah merek.",
                'cta_label' => 'Ajukan Konsep Produk',
                'cta_url' => '/kontak',
            ],
            [
                'page_key' => 'insight',
                'label' => 'Insight',
                'eyebrow' => 'Insight & Education',
                'heading' => 'Membangun kepercayaan melalui pengetahuan.',
                'subheading' => null,
                'body' => 'Ruang konten ini dapat diisi berita perusahaan, edukasi susu kambing, teknologi pabrik, kisah mitra, dan perkembangan layanan. Seluruh artikel dapat dikelola langsung dari dashboard.',
                'cta_label' => null,
                'cta_url' => null,
            ],
            [
                'page_key' => 'faq',
                'label' => 'FAQ',
                'eyebrow' => 'Pertanyaan Umum',
                'heading' => 'Informasi awal untuk calon mitra.',
                'subheading' => null,
                'body' => 'Berikut pertanyaan yang paling sering diajukan calon mitra sebelum memulai diskusi produksi maupun maklon bersama NIG.',
                'cta_label' => null,
                'cta_url' => null,
            ],
            [
                'page_key' => 'contact',
                'label' => 'Kontak',
                'eyebrow' => 'Partnership',
                'heading' => 'Bangun produk dairy Anda bersama NIG.',
                'subheading' => null,
                'body' => 'Sampaikan jenis produk, target konsumen, ukuran kemasan, estimasi volume awal, kisaran harga jual, dan target peluncuran untuk memulai diskusi.',
                'cta_label' => 'Kirim Permintaan Konsultasi',
                'cta_url' => '#contact-form',
            ],
        ];

        foreach ($pages as $page) {
            PageContent::query()->updateOrCreate(['page_key' => $page['page_key']], $page);
        }
    }
}
