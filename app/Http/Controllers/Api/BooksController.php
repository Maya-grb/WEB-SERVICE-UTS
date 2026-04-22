<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Books;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class BooksController extends Controller
{
    // GET /api/books
    public function index()
    {
        try {
            $books = Books::all();
            
            if ($books->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Belum ada data buku',
                    'data' => null
                ], 404);
            }
            
            return response()->json([
                'status' => true,
                'message' => 'Data buku berhasil diambil',
                'data' => $books
            ], 200);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }

    // GET /api/books/{id}
    public function show($id)
    {
        try {
            // Validasi ID harus numeric
            if (!is_numeric($id)) {
                return response()->json([
                    'status' => false,
                    'message' => 'ID harus berupa angka',
                    'data' => null
                ], 400);
            }
            
            $book = Books::find($id);
            
            if (!$book) {
                return response()->json([
                    'status' => false,
                    'message' => 'Data tidak ditemukan',
                    'data' => null
                ], 404);
            }
            
            return response()->json([
                'status' => true,
                'message' => 'Data buku berhasil diambil',
                'data' => $book
            ], 200);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }

    // POST /api/books
    public function store(Request $request)
    {
        try {
            // Validasi input
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'author' => 'required|string|max:255',
                'year' => 'required|integer|min:1900|max:' . date('Y'),
                'stock' => 'required|integer|min:0'
            ]);
            
            // Cek apakah buku dengan judul yang sama sudah ada (opsional)
            $existingBook = Books::where('title', $validated['title'])
                                ->where('author', $validated['author'])
                                ->first();
            
            if ($existingBook) {
                return response()->json([
                    'status' => false,
                    'message' => 'Buku dengan judul dan pengarang yang sama sudah ada',
                    'data' => null
                ], 409);
            }
            
            $book = Books::create($validated);
            
            return response()->json([
                'status' => true,
                'message' => 'Buku berhasil ditambahkan',
                'data' => $book
            ], 201);
            
        } catch (ValidationException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi gagal',
                'data' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }

    // PUT /api/books/{id}
    public function update(Request $request, $id)
    {
        try {
            // Validasi ID harus numeric
            if (!is_numeric($id)) {
                return response()->json([
                    'status' => false,
                    'message' => 'ID harus berupa angka',
                    'data' => null
                ], 400);
            }
            
            $book = Books::find($id);
            
            if (!$book) {
                return response()->json([
                    'status' => false,
                    'message' => 'Data tidak ditemukan',
                    'data' => null
                ], 404);
            }
            
            // Validasi input
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'author' => 'required|string|max:255',
                'year' => 'required|integer|min:1900|max:' . date('Y'),
                'stock' => 'required|integer|min:0'
            ]);
            
            // Cek apakah data berubah
            if ($book->title == $validated['title'] && 
                $book->author == $validated['author'] && 
                $book->year == $validated['year'] && 
                $book->stock == $validated['stock']) {
                return response()->json([
                    'status' => false,
                    'message' => 'Tidak ada perubahan data',
                    'data' => null
                ], 400);
            }
            
            $book->update($validated);
            
            return response()->json([
                'status' => true,
                'message' => 'Buku berhasil diperbarui',
                'data' => $book
            ], 200);
            
        } catch (ValidationException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi gagal',
                'data' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }

    // DELETE /api/books/{id}
    public function destroy($id)
    {
        try {
            // Validasi ID harus numeric
            if (!is_numeric($id)) {
                return response()->json([
                    'status' => false,
                    'message' => 'ID harus berupa angka',
                    'data' => null
                ], 400);
            }
            
            $book = Books::find($id);
            
            if (!$book) {
                return response()->json([
                    'status' => false,
                    'message' => 'Data tidak ditemukan',
                    'data' => null
                ], 404);
            }
            
            $book->delete();
            
            return response()->json([
                'status' => true,
                'message' => 'Buku berhasil dihapus',
                'data' => null
            ], 200);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }
}