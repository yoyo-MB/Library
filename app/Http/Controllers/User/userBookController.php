<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class userBookController extends Controller
{
   public function index(){
    $books=Book::orderBy('created_at','desc')->paginate('12');
    return view('User.book.index',compact('books'));
}
public function search(Request $request){
    $query=Book::query();
    if($request->has('titel')){
        $query->where('titel','LIKE',$request->titel.'%');
    }
    $books=$query->get();
    return view('User.book.index',compact('books'));

}
}   