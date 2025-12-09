<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Student;
use App\Models\Loan;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create books
        $books = [
            ['title' => 'Clean Code', 'author' => 'Robert C. Martin', 'genre' => 'Informatique', 'publication_year' => 2008, 'is_available' => true],
            ['title' => 'Design Patterns', 'author' => 'Gang of Four', 'genre' => 'Informatique', 'publication_year' => 1994, 'is_available' => true],
            ['title' => 'The Pragmatic Programmer', 'author' => 'Dave Thomas', 'genre' => 'Informatique', 'publication_year' => 1999, 'is_available' => false],
            ['title' => 'Le Seigneur des Anneaux', 'author' => 'J.R.R. Tolkien', 'genre' => 'Fantasy', 'publication_year' => 1954, 'is_available' => true],
            ['title' => '1984', 'author' => 'George Orwell', 'genre' => 'Dystopie', 'publication_year' => 1949, 'is_available' => true],
            ['title' => 'Fondation', 'author' => 'Isaac Asimov', 'genre' => 'Science-Fiction', 'publication_year' => 1951, 'is_available' => false],
            ['title' => 'Sapiens', 'author' => 'Yuval Noah Harari', 'genre' => 'Essai', 'publication_year' => 2011, 'is_available' => true],
            ['title' => 'Atomic Habits', 'author' => 'James Clear', 'genre' => 'Développement Personnel', 'publication_year' => 2018, 'is_available' => true],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }

        // Create students
        $students = [
            ['name' => 'Alice Dupont', 'email' => 'alice.dupont@university.fr'],
            ['name' => 'Bob Martin', 'email' => 'bob.martin@university.fr'],
            ['name' => 'Cécile Laurent', 'email' => 'cecile.laurent@university.fr'],
            ['name' => 'David Petit', 'email' => 'david.petit@university.fr'],
            ['name' => 'Emma Lefevre', 'email' => 'emma.lefevre@university.fr'],
        ];

        foreach ($students as $student) {
            Student::create($student);
        }

        // Create some loans
        Loan::create([
            'book_id' => 3,
            'student_id' => 1,
            'loan_date' => now()->subDays(5),
            'return_date' => null,
        ]);

        Loan::create([
            'book_id' => 6,
            'student_id' => 2,
            'loan_date' => now()->subDays(10),
            'return_date' => null,
        ]);

        Loan::create([
            'book_id' => 1,
            'student_id' => 3,
            'loan_date' => now()->subDays(15),
            'return_date' => now()->subDays(2),
        ]);
    }
}
