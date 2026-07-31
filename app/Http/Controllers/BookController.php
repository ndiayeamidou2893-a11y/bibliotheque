<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Affiche la liste des livres.
     */
    public function index()
    {
        // On récupère les livres avec leur auteur associé pour optimiser les requêtes
        $books = Book::with('author')->get();
        return view('books.index', compact('books'));
    }

    /**
     * Affiche le formulaire de création d'un livre.
     */
    public function create()
    {
        // On récupère tous les auteurs pour les afficher dans la liste déroulante
        $authors = Author::all();
        return view('books.create', compact('authors'));
    }

    /**
     * Enregistre un nouveau livre dans la base de données.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author_id' => 'required|exists:authors,id',
            'isbn' => 'nullable|string|max:255',
            'published_year' => 'nullable|integer|min:1000|max:2100',
        ]);

        Book::create($request->all());

        return redirect()->route('books.index')->with('success', 'Livre ajouté avec succès !');
    }

    /**
     * Affiche le formulaire de modification d'un livre.
     */
    public function edit(Book $book)
    {
        $authors = Author::all();
        return view('books.edit', compact('book', 'authors'));
    }

    /**
     * Met à jour un livre existant.
     */
    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author_id' => 'required|exists:authors,id',
            'isbn' => 'nullable|string|max:255',
            'published_year' => 'nullable|integer|min:1000|max:2100',
        ]);

        $book->update($request->all());

        return redirect()->route('books.index')->with('success', 'Livre mis à jour avec succès !');
    }

    /**
     * Supprime un livre de la base de données.
     */
    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('books.index')->with('success', 'Livre supprimé avec succès !');
    }
}