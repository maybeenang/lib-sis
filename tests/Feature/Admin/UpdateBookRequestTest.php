<?php

use App\Models\Book;
use App\Models\Category;
use App\Models\User;

beforeEach(function () {
    $admin = User::factory()->admin()->create();
    $this->actingAs($admin);
});

it('updates a book while keeping its own unique code', function () {
    $category = Category::factory()->create();
    $book = Book::factory()->withCategory($category)->create([
        'code' => 'B001',
        'stock' => 5,
        'available' => 4,
    ]);

    $this->put(route('admin.books.update', $book), [
        'title' => 'Judul Baru',
        'code' => 'B001',
        'author' => 'Penulis',
        'publisher' => 'Penerbit',
        'category_id' => $category->id,
        'language' => 'Indonesia',
        'description' => null,
        'isbn' => null,
        'location' => 'Rak A1',
        'year' => 2019,
        'stock' => 5,
    ])->assertRedirect(route('admin.books.index'));

    $book->refresh();

    expect($book->title)->toBe('Judul Baru')
        ->and($book->available)->toBe(4);
});

it('updates a book with a new unique code', function () {
    $category = Category::factory()->create();
    $book = Book::factory()->withCategory($category)->create(['code' => 'B001']);

    $this->put(route('admin.books.update', $book), [
        'title' => 'Judul Baru',
        'code' => 'B002',
        'author' => 'Penulis',
        'publisher' => 'Penerbit',
        'category_id' => $category->id,
        'language' => 'Indonesia',
        'stock' => 5,
    ])->assertRedirect(route('admin.books.index'));

    expect($book->refresh()->code)->toBe('B002');
});

it('rejects a code that belongs to another book', function () {
    $category = Category::factory()->create();
    $existing = Book::factory()->withCategory($category)->create(['code' => 'B999']);
    $book = Book::factory()->withCategory($category)->create(['code' => 'B001']);

    $this->put(route('admin.books.update', $book), [
        'title' => 'Judul Baru',
        'code' => 'B999',
        'author' => 'Penulis',
        'publisher' => 'Penerbit',
        'category_id' => $category->id,
        'language' => 'Indonesia',
        'stock' => 5,
    ])->assertSessionHasErrors('code');
});
