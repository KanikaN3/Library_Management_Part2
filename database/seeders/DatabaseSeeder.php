<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 7 real books (same as the homework screenshot)
        $books = [
            ['978-0-13-468599-1', 'Clean Code', 'Robert C. Martin', 'Computer Science', 2008, 3, 'A-01'],
            ['978-1-4919-1889-0', 'Learning PHP, MySQL & JavaScript', 'Robin Nixon', 'Computer Science', 2021, 2, 'A-02'],
            ['978-0-262-03384-8', 'Introduction to Algorithms', 'Thomas H. Cormen', 'Computer Science', 2009, 0, 'A-03'],
            ['978-0-07-338309-4', 'Engineering Mechanics', 'Russell C. Hibbeler', 'Engineering', 2016, 4, 'B-01'],
            ['978-1-118-96059-2', 'Calculus: Early Transcendentals', 'James Stewart', 'Mathematics', 2015, 5, 'B-02'],
            ['978-9-99-635712-4', 'Tum Teav', 'Preah Botumthera Som', 'Khmer Literature', 2005, 6, 'C-01'],
            ['978-0-19-431251-3', 'Oxford Practice Grammar', 'John Eastwood', 'English', 2019, 0, 'C-02'],
        ];
        foreach ($books as [$isbn, $title, $author, $category, $year, $copies, $shelf]) {
            Book::create(compact('isbn', 'title', 'author', 'category', 'year', 'copies', 'shelf'));
        }
        Book::factory(23)->create();   // total 30

        // 5 real members
        $members = [
            ['MEM-0001', 'Sok Dara', 'dara.sok@student.rupp.edu.kh', '012 345 678', '2026-09-15'],
            ['MEM-0002', 'Chan Sophea', 'sophea.chan@student.rupp.edu.kh', '097 221 908', '2026-09-15'],
            ['MEM-0003', 'Kim Lida', null, '088 765 432', '2026-10-02'],
            ['MEM-0004', 'Heng Rithy', 'rithy.heng@student.rupp.edu.kh', null, '2026-10-10'],
            ['MEM-0005', 'Ly Bopha', 'bopha.ly@student.rupp.edu.kh', '016 554 320', '2026-10-21'],
        ];
        foreach ($members as [$code, $name, $email, $phone, $joined_at]) {
            Member::create(compact('code', 'name', 'email', 'phone', 'joined_at'));
        }
        Member::factory(15)
            ->sequence(fn ($s) => ['code' => 'MEM-' . str_pad($s->index + 6, 4, '0', STR_PAD_LEFT)])
            ->create();                // total 20

        // 10 sample borrowings
        for ($i = 0; $i < 10; $i++) {
            $date = now()->subDays(rand(1, 30));
            Borrowing::create([
                'book_id'     => Book::inRandomOrder()->value('id'),
                'member_id'   => Member::inRandomOrder()->value('id'),
                'borrowed_at' => $date,
                'due_at'      => $date->copy()->addDays(14),
            ]);
        }
    }
}