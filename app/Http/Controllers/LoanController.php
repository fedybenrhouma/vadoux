<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Student;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class LoanController extends Controller
{
    /**
     * Display a listing of all loans (including ongoing loans).
     */
    public function index(): View
    {
        $loans = Loan::with(['student', 'book'])->paginate(10);
        return view('loans.index', compact('loans'));
    }

    /**
     * Show the form for creating a new loan.
     */
    public function create(): View
    {
        $students = Student::all();
        $books = Book::where('is_available', true)->get();
        return view('loans.create', compact('students', 'books'));
    }

    /**
     * Store a newly created loan in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validation
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'student_id' => 'required|exists:students,id',
        ]);

        // 2. Verification de disponibilite
        $book = Book::find($request->book_id);
        if (!$book->is_available) {
            return back()->withErrors('Ce livre est déjà emprunté !');
        }

        // 3. Creation de l'emprunt
        Loan::create([
            'book_id' => $request->book_id,
            'student_id' => $request->student_id,
            'loan_date' => now()->toDateString(),
        ]);

        // 4. Mise a jour du livre
        $book->update(['is_available' => false]);

        return redirect()->route('loans.index')
            ->with('success', 'Emprunt validé !');
    }

    /**
     * Return a borrowed book (mark it as returned).
     */
    public function return(Loan $loan): RedirectResponse
    {
        // Verification que le livre n'a pas deja ete rendu
        if (!is_null($loan->return_date)) {
            return back()->with('error', 'Ce livre a déjà été retourné !');
        }

        // Mise a jour de l'emprunt
        $loan->update(['return_date' => now()->toDateString()]);

        // Mise a jour de la disponibilite du livre
        $loan->book->update(['is_available' => true]);

        return redirect()->route('loans.index')
            ->with('success', 'Livre restitué avec succès !');
    }
}
