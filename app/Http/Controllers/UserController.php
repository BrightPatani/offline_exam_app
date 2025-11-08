<?php
// app/Http/Controllers/UserController.php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index()
    {
        $students = User::where('role', 'student')->latest()->get();
        return view('users.index', compact('students'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
        ]);

        $password = Str::random(8);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($password),
            'role' => 'student',
            'password_changed' => false,
        ]);

        return redirect()->route('teacher.users.show-credentials', $user->id)
            ->with('password', $password);
    }

    public function showCredentials(User $user)
    {
        if ($user->role !== 'student') {
            abort(403, 'Can only view credentials for student accounts.');
        }

        $password = session('password');
        
        if (!$password) {
            return redirect()->route('teacher.users.index')
                ->with('error', 'Credentials not available.');
        }

        return view('users.credentials', compact('user', 'password'));
    }

    public function bulkCreate()
    {
        return view('users.bulk-create');
    }

    public function bulkStore(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $file = $request->file('csv_file');
        $csvData = array_map('str_getcsv', file($file->getRealPath()));
        $header = array_shift($csvData);

        $credentials = [];

        foreach ($csvData as $row) {
            if (count($row) < 2) continue;

            $name = trim($row[0]);
            $email = trim($row[1]);

            if (empty($name) || empty($email)) continue;

            if (User::where('email', $email)->exists()) continue;

            $password = Str::random(8);

            User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
                'role' => 'student',
                'password_changed' => false,
            ]);

            $credentials[] = [
                'name' => $name,
                'email' => $email,
                'password' => $password,
            ];
        }

        return view('users.bulk-credentials', compact('credentials'));
    }

    public function destroy(User $user)
    {
        if ($user->role !== 'student') {
            return back()->with('error', 'Cannot delete non-student users.');
        }

        $user->delete();

        return redirect()->route('teacher.users.index')
            ->with('success', 'Student deleted successfully.');
    }
}