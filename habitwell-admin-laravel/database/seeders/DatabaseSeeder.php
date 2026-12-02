<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Achievement;
use App\Models\Content;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminPassword = (string) env('HABITWELL_ADMIN_PASSWORD', '');
        if (
            strlen($adminPassword) < 8
            || ! preg_match('/[a-z]/', $adminPassword)
            || ! preg_match('/[A-Z]/', $adminPassword)
            || ! preg_match('/\d/', $adminPassword)
            || ! preg_match('/[^\w\s]/', $adminPassword)
        ) {
            throw new \RuntimeException('Set a strong HABITWELL_ADMIN_PASSWORD in .env before seeding.');
        }

        Admin::query()->updateOrCreate(
            ['email' => strtolower(env('HABITWELL_ADMIN_EMAIL', 'admin@habitwell.id'))],
            [
                'name' => env('HABITWELL_ADMIN_NAME', 'HabitWell Admin'),
                'password' => bcrypt($adminPassword),
                'role' => 'Super Admin',
                'uid' => 'HW-ADM-0089',
                'since' => '2024-01-15',
            ]
        );

        foreach ([
            ['Hidrasi & Nutrisi', 'hydration-nutrition', 'Aktif', 'droplet', 1420, 'Membantu melacak asupan cairan, konsumsi buah, sayur, serta pola makan seimbang setiap hari.'],
            ['Olahraga & Kebugaran', 'sports-fitness', 'Aktif', 'dumbbell', 940, 'Aktivitas kardio, latihan kekuatan, peregangan otot, dan mobilitas tubuh harian.'],
            ['Mindfulness & Meditasi', 'mindfulness-meditation', 'Aktif', 'flower-2', 650, 'Kesehatan mental, pernapasan sadar, refleksi diri teratur, dan jurnal syukur harian.'],
            ['Literasi & Produktivitas', 'literacy-productivity', 'Aktif', 'book-open', 280, 'Membaca buku non-fiksi, fokus kerja terstruktur, pembelajaran keterampilan baru.'],
            ['Kualitas Tidur', 'sleep-quality', 'Aktif', 'moon', 130, 'Menjaga ritme sirkadian tubuh, ritual malam bebas layar gadget, dan waktu tidur teratur.'],
            ['Kesehatan Finansial', 'financial-health', 'Nonaktif', 'wallet', 0, 'Pencatatan pengeluaran harian dan menyisihkan tabungan darurat secara disiplin bulanan.'],
            ['Sosial & Komunitas', 'social-empathy', 'Nonaktif', 'users', 0, 'Menghubungkan keluarga tercinta, keterlibatan sukarelawan, dan memberikan apresiasi sosial.'],
        ] as [$name, $slug, $status, $icon, $habits, $description]) {
            Category::query()->updateOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'status' => $status, 'icon' => $icon, 'habits' => $habits, 'description' => $description]
            );
        }

        foreach ([
            ['Langkah Pertama', 'Selesaikan 1 kebiasaan pertama untuk membuka langkah awal petualangan.', 50, 'flag'],
            ['Konsisten 7 Hari', 'Pertahankan streak kebiasaan berturut-turut selama 7 hari tanpa jeda.', 150, 'flame'],
            ['Master Hidrasi', 'Minum air 8 gelas setiap hari selama 14 hari penuh.', 250, 'droplet'],
            ['Penenang Pikiran', 'Selesaikan 10 sesi relaksasi audio atau meditasi terpandu.', 180, 'flower-2'],
            ['Pembaca Setia', 'Membaca minimal 15 halaman buku selama 30 hari berturut-turut.', 300, 'book-open'],
            ['Juara Konsistensi', 'Capai rekor kebiasaan 30 hari tanpa terputus untuk kedisiplinan tertinggi.', 500, 'trophy'],
        ] as [$name, $description, $xp, $icon]) {
            Achievement::query()->updateOrCreate(
                ['name' => $name],
                ['description' => $description, 'xp' => $xp, 'icon' => $icon, 'status' => 'Aktif']
            );
        }

        foreach ([
            ['Kutipan Inspirasi', 'Fokus pada Langkah Kecil Setiap Hari', 'Tim HabitWell', 'Diterbitkan', 'Perubahan yang bertahan lama sering dimulai dari kebiasaan kecil yang dilakukan dengan konsisten.'],
            ['Artikel Wellness', 'Seni Membangun Kebiasaan Pagi yang Tenang', 'Tim Editorial HabitWell', 'Diterbitkan', 'Mulailah pagi dengan rutinitas sederhana yang sesuai kebutuhan: persiapkan hari, bergerak ringan, dan sisihkan waktu untuk diri sendiri.'],
            ['Tips Kesehatan', 'Manfaat Menjaga Keseimbangan Hidrasi Tubuh', 'Tim Editorial HabitWell', 'Diterbitkan', 'Jadikan minum air sebagai pengingat rutin. Kebutuhan cairan setiap orang dapat berbeda, sesuaikan dengan kondisi dan anjuran tenaga kesehatan.'],
            ['Artikel Edukasi', 'Teknik Manajemen Stres di Tempat Kerja', 'Tim Editorial HabitWell', 'Draf', 'Ambil jeda singkat, pecah pekerjaan menjadi langkah yang realistis, dan cari dukungan bila diperlukan.'],
        ] as [$type, $title, $author, $status, $body]) {
            Content::query()->updateOrCreate(
                ['title' => $title],
                ['type' => $type, 'author' => $author, 'date' => now()->toDateString(), 'status' => $status, 'body' => $body]
            );
        }

        $activities = [
            ['pernapasan-teratur', 'Pernapasan Teratur', 'Relaksasi', 'Latihan pernapasan sederhana untuk mengambil jeda.', 'Duduk dengan nyaman dan tarik serta hembuskan napas perlahan sesuai kemampuan selama sesi.', 3, 'Mudah', 'Memberi waktu untuk beristirahat dan mengambil jeda singkat dari rutinitas.', 'Suara Alami Hutan Tropis', true, false],
            ['peregangan-ringan', 'Peregangan Ringan', 'Aktivitas Fisik', 'Gerakan peregangan ringan untuk jeda aktivitas.', 'Lakukan peregangan ringan dengan nyaman dan jangan memaksakan tubuh.', 5, 'Mudah', 'Memberi jeda dari posisi diam dan kesempatan untuk menggerakkan tubuh.', null, false, false],
            ['jeda-mindfulness', 'Jeda Mindfulness', 'Mindfulness', 'Luangkan waktu untuk memperhatikan momen saat ini.', 'Ambil jeda sejenak, duduk nyaman, dan arahkan perhatian pada napas serta keadaan sekitar.', 5, 'Mudah', 'Memberi ruang untuk berhenti sejenak dari kesibukan.', 'Suara Alam', false, false],
            ['jurnal-harian', 'Jurnal Harian', 'Jurnal', 'Tuliskan pengalaman atau hal yang disyukuri hari ini.', 'Catat pengalaman, pikiran, atau hal yang ingin diingat pada hari ini.', 10, 'Mudah', 'Membantu mendokumentasikan refleksi pribadi.', null, false, true],
            ['jalan-santai', 'Jalan Santai', 'Aktivitas Fisik', 'Aktivitas berjalan santai sesuai kemampuan.', 'Berjalan santai di tempat yang aman dan sesuaikan durasi dengan kondisi diri.', 10, 'Mudah', 'Memberi kesempatan untuk bergerak dan mengambil udara segar.', null, false, false],
        ];

        foreach ($activities as [$slug, $title, $category, $shortDescription, $description, $duration, $difficulty, $benefits, $audioTitle, $recommended, $premium]) {
            DB::table('wellness_activities')->updateOrInsert(
                ['slug' => $slug],
                [
                    'title' => $title,
                    'category' => $category,
                    'short_description' => $shortDescription,
                    'description' => $description,
                    'duration_minutes' => $duration,
                    'difficulty' => $difficulty,
                    'benefits' => $benefits,
                    'audio_title' => $audioTitle,
                    'is_recommended' => $recommended,
                    'is_premium' => $premium,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        $activityId = DB::table('wellness_activities')->where('slug', 'pernapasan-teratur')->value('id');
        foreach ([
            [1, 'Pilih posisi nyaman', 'Duduk dengan nyaman dan rileks.', 30],
            [2, 'Tarik napas perlahan', 'Tarik napas lewat hidung secara perlahan, tanpa memaksakan ritme.', 4],
            [3, 'Hembuskan napas', 'Hembuskan napas secara perlahan dan nyaman.', 4],
            [4, 'Ulangi dengan nyaman', 'Lanjutkan sesuai kenyamanan hingga sesi berakhir.', null],
        ] as [$step, $title, $instruction, $seconds]) {
            DB::table('wellness_steps')->updateOrInsert(
                ['activity_id' => $activityId, 'step_number' => $step],
                ['title' => $title, 'instruction' => $instruction, 'duration_seconds' => $seconds, 'created_at' => now(), 'updated_at' => now()]
            );
        }

        foreach ([
            ['FREE', 'HabitWell Free', 'free', 0, null, null, 0, 5, false, false, false, false, false],
            ['PREMIUM_MONTHLY', 'HabitWell Premium Bulanan', 'monthly', 19000, 30, 19000, 0, null, true, true, true, true, true],
            ['PREMIUM_YEARLY', 'HabitWell Premium Tahunan', 'yearly', 149000, 365, 228000, 79000, null, true, true, true, true, true],
        ] as [$code, $name, $period, $price, $days, $original, $discount, $limit, $ai, $catalog, $cloud, $reminders, $adFree]) {
            DB::table('subscription_plans')->updateOrInsert(
                ['plan_code' => $code],
                [
                    'name' => $name,
                    'billing_period' => $period,
                    'price' => $price,
                    'currency' => 'IDR',
                    'duration_days' => $days,
                    'original_price' => $original,
                    'discount_amount' => $discount,
                    'habit_limit' => $limit,
                    'includes_ai_analysis' => $ai,
                    'includes_full_wellness_catalog' => $catalog,
                    'includes_cloud_sync' => $cloud,
                    'includes_adaptive_reminders' => $reminders,
                    'ad_free' => $adFree,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
