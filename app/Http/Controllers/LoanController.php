<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use App\Models\Member;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['book', 'member'])->paginate(10);
        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        $books = Book::all();
        $members = Member::all();
        return view('loans.create', compact('books', 'members'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'member_id' => 'required|exists:members,id',
            'loan_date' => 'required|date',
            'return_date' => 'nullable|date|after_or_equal:loan_date',
        ]);

        Loan::create($request->all());
        return redirect()->route('loans.index')->with('success', 'Emprunt enregistré avec succès.');
    }

    public function show(Loan $loan)
    {
        return view('loans.show', compact('loan'));
    }

    public function edit(Loan $loan)
    {
        $books = Book::all();
        $members = Member::all();
        return view('loans.edit', compact('loan', 'books', 'members'));
    }

    public function update(Request $request, Loan $loan)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'member_id' => 'required|exists:members,id',
            'loan_date' => 'required|date',
            'return_date' => 'nullable|date|after_or_equal:loan_date',
        ]);

        $loan->update($request->all());
        return redirect()->route('loans.index')->with('success', 'Emprunt mis à jour avec succès.');
    }

    public function destroy(Loan $loan)
    {
        $loan->delete();
        return redirect()->route('loans.index')->with('success', 'Emprunt supprimé avec succès.');
    }

    // Méthode personnalisée pour marquer un livre comme retourné (route patch vue dans le projet)
    public function markAsReturned(Loan $loan)
    {
        $loan->update(['return_date' => now()]);
        return redirect()->route('loans.index')->with('success', 'Livre marqué comme retourné.');
    }
}