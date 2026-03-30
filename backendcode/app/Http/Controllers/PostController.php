<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Posts;
use App\Models\User;

class PostController extends Controller
{
    public function store(Request $request)
    {
        $input = $request->all();

        // Check if the 'textpost' key exists in the $input array
        if (isset($input['textpost'])) {
            // If it exists, create the post
            Posts::create([
                'textpost' => $input['textpost'],
                'name' => $input['imagename'] ?? null,
                'path' => $input['imagepath'] ?? null,
                'user_id' => auth()->user()->id,
                // 'user_id_fname' => auth()->user()->fname,
            ]);

            return response()->json(['status' => true, 'message' => "Post Successfully"]);
        }
        // else {
        //     // If 'textpost' key is not present in the $input array, return an error response
        //     return response()->json(['status' => false, 'message' => "Textpost is missing"], 400);
        // }

        $request->validate([
            'file' => 'required|mimes:jpeg,png,jpg,gif,mp4,mov,avi,doc,docx,pdf|max:2048000',
        ]);

        if ($request->file()) {
            $file_name = time() . '_' . $request->file->getClientOriginalName();
            $file_path = $request->file('file')->storeAs('uploads', $file_name, 'public');

            $posts = new Posts;
            $posts->imagename = $file_name;
            $posts->imagepath =  $file_path;
            $posts->user_id = auth()->user()->id;
            $posts->save();


            return response()->json(['success' => 'File Upload Successfully']);
        }
    }



    public function index()
    {
        $posts = Posts::latest()->get();
        return response()->json($posts);
    }
}
