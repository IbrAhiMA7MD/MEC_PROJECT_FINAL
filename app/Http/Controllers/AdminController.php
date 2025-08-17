<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StudentRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    //
    public function admin_dash(){
        return view('admin_dash');
    }

  public function user_action_view()
{

    $currentUserId = Auth::user()->id;

    // جلب كل الأدمن ماعدا المستخدم الحالي
    $students = User::where('role', 'admin')
                 ->where('id', '!=', $currentUserId)
                 ->get();


    return view('user_action', compact('students'));
}

     public function show($id){
   $user= User::findorfail($id);

return view('admin_show',compact('user'));
    }


    public function create(){
    return view('create');
    }


     public function store(StudentRequest $request){

     $data = $request->validated();

         User::create($data);
        return redirect()->route('user_action_view')->with('msg','student added successfully');
    }



    public function destroy($id){
        $students=User::findorfail($id);
        $students->delete();
        return redirect()->route('user_action_view')->with('msg','student deleted successfully');
    }

public function edit($id)
    {
        $students = User::findorFail($id);
        return view('edit', compact('students'));
    }

    public function update(Request $request, $id)
    {
        $students = User::findorFail($id);


        $request->validate([
            'full_name' => 'nullable|string|max:255',
            // 'username' => 'nullable|string|max:255',
            // 'email' => 'nullable|email',
              'username' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('users', 'username')->ignore($id)
            ],
            'email' => [
                'nullable',
                'email',
                Rule::unique('users', 'email')->ignore($id)
            ],
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'country' => 'nullable|string|max:2',
            'password' => 'nullable|string|min:6',
            'role' => 'nullable|string|in:admin,user',
        ],[
            'username.unique' => ' username is already in use',
            'email.unique' => ' email is already in use',
            'email.email'=>'invalid email'
        ]);

        $students->full_name = $request->full_name ?? $students->full_name;
        $students->username = $request->username ?? $students->username;
        $students->email = $request->email ?? $students->email;
        $students->phone = $request->phone ?? $students->phone;
        $students->date_of_birth = $request->date_of_birth ?? $students->date_of_birth;
        $students->country = $request->country ?? $students->country;
        $students->role = $request->role ?? $students->role;

        if ($request->filled('password')) {
            $students->password = bcrypt($request->password);
        }

        $students->save();

        return redirect()->route('user_action_view', $id)->with('success', 'Student updated successfully.');
    }


}
