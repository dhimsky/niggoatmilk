<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'category' => 'Manufacturing',
                'title' => 'Mengapa ketertelusuran batch penting dalam industri dairy?',
                'excerpt' => 'Batch record membantu perusahaan menghubungkan bahan baku, proses, hasil mutu, dan produk jadi.',
                'content' => "Dalam industri pengolahan susu, satu batch produksi dapat melibatkan puluhan variabel: sumber bahan baku, waktu penerimaan, suhu proses, personel yang bertugas, hingga hasil pemeriksaan mutu. Tanpa pencatatan yang rapi, informasi ini mudah terputus satu sama lain.\n\nBatch record atau catatan batch berfungsi sebagai jembatan yang menghubungkan seluruh variabel tersebut menjadi satu kesatuan yang dapat ditelusuri. Ketika terjadi pertanyaan dari mitra maupun kebutuhan audit internal, tim produksi dapat menunjukkan riwayat lengkap suatu batch, mulai dari bahan baku yang digunakan hingga kondisi saat produk dilepas ke tahap berikutnya.\n\nBagi NIG Dairy Manufacturing, ketertelusuran bukan sekadar formalitas dokumen. Sistem ini menjadi dasar bagi pengendalian mutu yang konsisten, terutama karena produk berbasis susu kambing menuntut kehati-hatian ekstra pada setiap tahap penanganan bahan baku hingga pengemasan akhir.\n\nDengan pencatatan yang terstruktur, evaluasi juga menjadi lebih objektif. Tim dapat mengidentifikasi pola, menemukan area perbaikan, dan menjaga agar setiap batch baru tetap berada pada standar yang sama dengan batch-batch sebelumnya.",
                'published_at' => now()->subDays(12),
            ],
            [
                'category' => 'Goat Milk',
                'title' => 'Membangun produk susu kambing yang relevan dengan pasar.',
                'excerpt' => 'Produk yang baik dimulai dari target konsumen, proposisi nilai, dan formula yang tepat.',
                'content' => "Mengembangkan produk berbasis susu kambing tidak cukup hanya bermodalkan bahan baku berkualitas. Diperlukan pemahaman yang jelas tentang siapa target konsumen, kebutuhan apa yang ingin dipenuhi, dan bagaimana produk tersebut akan bersaing dengan pilihan lain di pasar.\n\nLangkah pertama biasanya dimulai dari menentukan proposisi nilai: apakah produk diposisikan sebagai solusi kesehatan, kebutuhan nutrisi keluarga, atau produk gaya hidup premium. Setiap arah ini akan memengaruhi keputusan formula, tekstur, rasa, hingga desain kemasan.\n\nSetelah proposisi nilai ditetapkan, tahap formulasi menjadi kunci berikutnya. Rasa khas susu kambing perlu diseimbangkan agar dapat diterima oleh target pasar yang dituju, tanpa mengorbankan manfaat nutrisi yang menjadi daya tarik utamanya.\n\nNIG Dairy Manufacturing membantu proses ini melalui diskusi awal yang mendalam bersama calon mitra, sebelum masuk ke tahap pengembangan formula dan produksi sampel.",
                'published_at' => now()->subDays(7),
            ],
            [
                'category' => 'Private Label',
                'title' => 'Lima data yang perlu disiapkan sebelum memulai maklon.',
                'excerpt' => 'Konsep, target harga, volume, kemasan, dan waktu peluncuran menjadi dasar diskusi awal.',
                'content' => "Sebelum memulai diskusi maklon bersama NIG Milkworks, ada beberapa data awal yang sebaiknya sudah dipikirkan oleh calon mitra agar proses pengembangan produk berjalan lebih efisien.\n\nPertama, konsep produk. Gambaran umum tentang jenis produk, target konsumen, dan posisi produk di pasar akan membantu tim formulasi memahami arah pengembangan.\n\nKedua, target harga jual. Kisaran harga di tingkat konsumen maupun distributor akan memengaruhi keputusan bahan baku, kemasan, dan skala produksi yang paling relevan.\n\nKetiga, estimasi volume produksi awal. Volume ini menjadi dasar perhitungan efisiensi mesin serta simulasi minimum order.\n\nKeempat, preferensi kemasan. Ukuran, bentuk, dan material kemasan yang diinginkan akan disesuaikan dengan kapasitas fasilitas produksi.\n\nKelima, target waktu peluncuran. Linimasa ini membantu menyusun jadwal pengembangan formula, produksi sampel, hingga produksi massal.\n\nDengan lima data awal ini, diskusi pengembangan produk bersama NIG Milkworks dapat berjalan lebih terarah sejak pertemuan pertama.",
                'published_at' => now()->subDays(2),
            ],
        ];

        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['title' => $post['title']],
                $post + ['is_published' => true]
            );
        }
    }
}
