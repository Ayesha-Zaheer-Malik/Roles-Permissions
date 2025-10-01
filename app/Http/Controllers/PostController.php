<?php

namespace App\Http\Controllers;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function loginform()
    {
        return view('login');
    }

    public function login(Request $request)
    {
     // dd("entered in login funct");
        $cred = [
            'email' => $request->email,
            'password' => $request->password
        ];
        
        

        if (Auth::attempt($cred)) {
            //dd("entered in Auth::attempt..");
            $request->session()->regenerate();
            if (Auth::user()->roles->flatMap->permissions->pluck('name')->contains('Manage User')) {




                //dd("entered in can manage user...");
                return redirect('manage');
            } else if (
                Auth::user()
                    ->roles
                    ->flatMap->permissions
                    ->pluck('name')
                    ->contains(function ($permission) {
                        return in_array($permission, ['Edit Post', 'Create Post', 'View Post']);
                    })
            ) {
                return redirect('index');
            }



             else
                  return redirect('posts.show'); 

            }
        }


public function index()
{
    
    $posts = Post::with('user')->latest()->get();

    return view('index', compact('posts'));
}





    public function manage()
{
    $users = User::with('roles')->get(); 
    return view('manage', compact('users'));
}
    


    public function create()
    {

        return view('create');
    }

   public function store(Request $request)
{
    //dd('entered in tore funct');
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'body' => 'required|string',
        'file' => 'nullable|file'
    ]);

    
    $filePath = null;
    
    // Check if file exists and is valid
    if ($request->hasFile('file') && $request->file('file')->isValid()) {
        $filePath = $request->file('file')->store('uploads', 'public');
    }


   
   $check= auth()->user()->posts()->create([
        'name' => $validated['title'],
        'body' => $validated['body'],
        'file' => $filePath
    ]);
    
    return redirect('index')->with('success', 'Post created successfully!');
}

public function view($id)
{
    $post = Post::with('user')->findOrFail($id);
    return view('view', compact('post'));
}


    public function edit($id)
{
    
    $post = Post::findOrFail($id);
    
    
    if (auth()->user()->type === 'admin' || auth()->user()->id === $post->user_id) {
        return view('.editPost', compact('post'));
    }
    
    
    return redirect()->back()->with('error', 'You are not authorized to edit this post.');
}



public function update(Request $request, $id)
{
    $post = Post::findOrFail($id);
    
    
    if (auth()->user()->type === 'admin' || auth()->user()->id === $post->user_id) {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string'
        ]);
        
        $post->update([
            'name' => $validated['title'],
            'body' => $validated['body']
        ]);
        
        return redirect()->route('index');
    }
    
    return redirect()->back()->with('error', 'You are not authorized to update this post.');
}

   public function destroy($id)
{
    
    $user = User::findOrFail($id);
    


    $user->delete();
    
    return redirect()->route('manage');
}
}








 
