<?php

namespace App\Http\Controllers;

use App\Models\Books;
use Illuminate\Http\Request;

class DropzoneController extends Controller
{
    public function index()
    {
        return view('backend.book.create');
    }
    public function store(Request $request)
    {
        if($request->file('file')){
            $img=$request->file('file');
            $bookid=$request->id;
            $imageName=strtotime(now()).rand(11111,99999).'.'.$img->getClientOriginalExtension();
            $book_image=new Books();
            $original_name=$img->getClientOriginalName();
            $book_image->image=$imageName;
            if(!is_dir(public_path().'home/img/productimage/')){
                mkdir(public_path().'home/img/productimage/',0777,true);
            }
        };
        $request->file('file')->move(public_path().'home/img/productimage/'.$imageName);
        $book_image->where('id',$bookid)->update(['image'=>$imageName]);
        return response()->json(['status'=>"success","imgdata"=>$original_name,'id'=>$bookid]);
    }
}

