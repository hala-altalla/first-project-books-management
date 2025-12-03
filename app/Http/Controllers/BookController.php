<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    //
    public function index()
    {
        $books = Book::query()->get();
        return response()->json(["all books " => $books]);
    }
    public function store1(Request $request)
    {
        $request->validate([
            'title' =>'required|string',
            'author'=> 'required|string',
            'published_year'=>'required|integer|min:1900|max:2100',
            'is_available'=>'nullable|boolean'

        ]);
        $book=Book::create([
            'title'=> $request->title,
            'author'=> $request->author,
            'published_year'=> $request->published_year,
            'is_available'=> $request->is_available
        ]);
        return response()->json(['new book added'=>$book]);
    }
    public function update1(Request $request , $id)
    {
        $request->validate([
            'title' =>'required|string',
            'author'=> 'required|string',
            'published_year'=>'required|integer|min:1900|max:2100',
            'is_available'=>'nullable|boolean'

        ]);
        $book = Book::findorfail($id);
        if(! $book)
        {
            return response()->json("this book not exists",404);

        }
        $book->title = $request->title;
        $book->author = $request->author ;
        $book->published_year = $request->published_year;
        $book->is_available = $request->is_available;
        return response()->json([" book edit successfully"=>$book],200);

    }
    public function show($id)
    {
        $book=Book::findorfail($id);

        return response()->json([" this book"=>$book],200);

    }
    public function destroy($id)
    {
        $book=Book::findorfail($id)->delete();
        return response()->json(["the book deleted successfully"],200);

    }


    public function store(StoreBookRequest $request)
    {
        $book=Book::create($request->validated());
        return (new BookResource($book))->additional(['message'=>'book created'])->response();
    }
    public function update(UpdateBookRequest  $request , $id )
    {
        $book=Book::find($id);
        if(! $book)
        {
            return response()->json("this book not exists",404);

        }
        $book->update($request->validated());
        return (new BookResource($book))->additional(['message'=>'book updated'])->response();
    }
}
