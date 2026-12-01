<?php

namespace Database\Seeders;

use App\Enums\FineStatus;
use App\Enums\LoanStatus;
use App\Enums\MembershipStatus;
use App\Enums\UserRole;
use App\Models\Book;
use App\Models\Category;
use App\Models\Fine;
use App\Models\LibraryVisit;
use App\Models\Loan;
use App\Models\Setting;
use App\Models\User;
use App\Models\UserFavoriteBook;
use App\Models\UserSavedBook;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new RuntimeException('DemoSeeder is restricted to local and testing environments.');
        }

        DB::transaction(function (): void {
            foreach (['fine_per_day' => '2000', 'loan_duration_days' => '7', 'max_books_per_loan' => '3', 'library_name' => 'Perpustakaan Cakrawala', 'library_address' => 'Alamat Demo', 'library_phone' => '0000000000', 'qris_image' => ''] as $key => $value) {
                Setting::query()->firstOrCreate(['key' => $key], ['value' => $value]);
            }

            $admin = User::query()->firstOrCreate(['email' => 'admin@demo.example.test'], [
                'name' => 'Admin Demo', 'password' => 'local-demo-only', 'password_changed_at' => now(),
                'role' => UserRole::Admin, 'membership_status' => MembershipStatus::Active,
            ]);
            $categories = collect(['Sains', 'Teknologi', 'Sastra', 'Sejarah', 'Matematika', 'Seni'])
                ->map(fn (string $name) => Category::query()->firstOrCreate(['name' => $name]));
            $titles = ['Jelajah Tata Surya', 'Dasar Pemrograman', 'Cerita dari Nusantara', 'Jejak Peradaban', 'Matematika Sehari-hari', 'Warna dan Bentuk', 'Mengenal Ekosistem', 'Robotika untuk Pemula', 'Petualangan di Perpustakaan', 'Sejarah Kota Kita', 'Logika dan Pola', 'Musik dan Irama'];
            $books = collect($titles)->map(fn (string $title, int $index) => Book::query()->firstOrCreate(
                ['code' => sprintf('DEMO-%03d', $index + 1)],
                ['title' => $title, 'author' => 'Penulis Demo', 'publisher' => 'Penerbit Demo', 'language' => 'Indonesia',
                    'description' => 'Buku contoh untuk katalog perpustakaan.', 'stock' => 10, 'available' => 8,
                    'category_id' => $categories[$index % $categories->count()]->id, 'location' => 'Rak '.chr(65 + $index % 6), 'year' => 2020 + $index % 6]
            ));
            $statuses = [LoanStatus::Pending, LoanStatus::Active, LoanStatus::Returned, LoanStatus::Rejected, LoanStatus::Cancelled, LoanStatus::Overdue];
            for ($i = 1; $i <= 24; $i++) {
                $student = User::query()->firstOrCreate(['email' => "student{$i}@demo.example.test"], [
                    'name' => sprintf('Siswa Demo %02d', $i), 'nis' => sprintf('900000%04d', $i),
                    'password' => 'local-demo-only', 'password_changed_at' => now(), 'role' => UserRole::Siswa,
                    'membership_status' => MembershipStatus::Active, 'grade' => 10 + $i % 3,
                    'class_name' => 'Kelas '.(1 + $i % 3), 'date_of_birth' => '2008-01-01',
                ]);
                $book = $books[($i - 1) % $books->count()];
                $status = $statuses[($i - 1) % count($statuses)];
                $started = $status === LoanStatus::Active ? now()->subDays(1 + $i % 3) : now()->subDays(15 + $i);
                $loan = Loan::query()->firstOrCreate(['user_id' => $student->id, 'book_id' => $book->id], [
                    'requested_at' => $started->copy()->subDay(), 'status' => $status === LoanStatus::Overdue ? LoanStatus::Active : $status,
                    'borrowed_at' => in_array($status, [LoanStatus::Active, LoanStatus::Overdue, LoanStatus::Returned]) ? $started : null,
                    'due_date' => in_array($status, [LoanStatus::Active, LoanStatus::Overdue, LoanStatus::Returned]) ? $started->copy()->addDays(7) : null,
                    'returned_at' => $status === LoanStatus::Returned ? $started->copy()->addDays(10) : null,
                    'confirmed_at' => in_array($status, [LoanStatus::Active, LoanStatus::Overdue, LoanStatus::Returned]) ? $started : null,
                    'confirmed_by' => in_array($status, [LoanStatus::Active, LoanStatus::Overdue, LoanStatus::Returned]) ? $admin->id : null,
                    'rejection_reason' => $status === LoanStatus::Rejected ? 'Buku sedang diperbaiki.' : null,
                    'cancellation_reason' => $status === LoanStatus::Cancelled ? 'Dibatalkan oleh siswa.' : null,
                ]);
                if ($status === LoanStatus::Returned) {
                    $fineStatus = [FineStatus::Unpaid, FineStatus::PendingVerification, FineStatus::Paid][intdiv($i - 1, 6) % 3];
                    $proof = null;
                    if ($fineStatus !== FineStatus::Unpaid) {
                        $proof = 'payment-proofs/demo-'.$loan->id.'.svg';
                        Storage::disk('public')->put($proof, '<svg xmlns="http://www.w3.org/2000/svg" width="400" height="200"><rect width="100%" height="100%" fill="#f3f4f6"/><text x="30" y="105" font-size="26" fill="#374151">DEMO PAYMENT PROOF</text></svg>');
                    }
                    Fine::query()->firstOrCreate(['loan_id' => $loan->id], [
                        'amount' => 6000, 'late_days' => 3, 'status' => $fineStatus,
                        'payment_proof' => $proof, 'submitted_at' => $proof ? now()->subDays(2) : null,
                        'verified_by' => $fineStatus === FineStatus::Paid ? $admin->id : null,
                        'verified_at' => $fineStatus === FineStatus::Paid ? now()->subDay() : null,
                    ]);
                }
                $visitDate = now()->subDays($i % 10)->toDateString();
                if (! LibraryVisit::query()->where('user_id', $student->id)->whereDate('visited_at', $visitDate)->exists()) {
                    LibraryVisit::query()->create(['user_id' => $student->id, 'visited_at' => $visitDate, 'notes' => 'Kunjungan demo']);
                }
                UserFavoriteBook::query()->firstOrCreate(['user_id' => $student->id, 'book_id' => $book->id]);
                UserSavedBook::query()->firstOrCreate(['user_id' => $student->id, 'book_id' => $books[$i % $books->count()]->id]);
            }
            foreach ($books as $book) {
                $borrowed = $book->loans()->whereIn('status', [LoanStatus::Active->value, LoanStatus::Overdue->value])->count();
                $book->update(['available' => max(0, $book->stock - $borrowed)]);
            }
        });
    }
}
