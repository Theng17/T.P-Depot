<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Cashier;
use App\Models\StockKeeper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index()
    {
        $users = User::whereIn('role', ['cashier', 'stock_keeper'])
            ->with('creator')
            ->latest()
            ->get()
            ->map(fn($u) => [
                'id'         => $u->id,
                'name'       => $u->name,
                'email'      => $u->email,
                'phone'      => $u->phone ?? '-',
                'role'       => $u->role,
                'role_label' => $u->role === 'cashier' ? 'Cashier' : 'Stock Keeper',
                'is_active'  => $u->is_active,
                'created_by' => $u->creator->name ?? 'System',
                'created_at' => $u->created_at->format('d/m/Y'),
            ]);

        return view('users', ['users' => $users]);
    }

    public function create()
    {
        return view('user_form', ['user' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone'    => ['nullable', 'string', 'max:20'],
            'role'     => ['required', 'in:cashier,stock_keeper'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ]);

        DB::transaction(function () use ($data) {
            // 1. បង្កើត user
            $user = User::create([
                'name'       => $data['name'],
                'email'      => $data['email'],
                'phone'      => $data['phone'] ?? null,
                'role'       => $data['role'],
                'password'   => $data['password'],   // hashed by cast
                'is_active'  => true,
                'created_by' => auth()->id(),         // admin ណាបង្កើត
            ]);

            // 2. បង្កើត profile ត្រូវគ្នា
            if ($data['role'] === 'cashier') {
                Cashier::create([
                    'user_id'         => $user->id,
                    'cashier_code'    => 'CASH-' . str_pad($user->id, 3, '0', STR_PAD_LEFT),
                    'commission_rate' => 0,
                ]);
            } elseif ($data['role'] === 'stock_keeper') {
                StockKeeper::create([
                    'user_id'        => $user->id,
                    'keeper_code'    => 'KEEP-' . str_pad($user->id, 3, '0', STR_PAD_LEFT),
                    'warehouse_zone' => 'Main',
                ]);
            }
        });

        return redirect()->route('users.index')->with('status', 'User ថ្មីត្រូវបានបង្កើត។');
    }

    public function edit(User $user)
    {
        return view('user_form', ['user' => $user]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:150', 'unique:users,email,' . $user->id],
            'phone'    => ['nullable', 'string', 'max:20'],
            'role'     => ['required', 'in:cashier,stock_keeper'],
            'password' => ['nullable', 'confirmed', Password::min(6)],
            'is_active'=> ['nullable', 'boolean'],
        ]);

        $update = [
            'name'      => $data['name'],
            'email'     => $data['email'],
            'phone'     => $data['phone'] ?? null,
            'role'      => $data['role'],
            'is_active' => $request->has('is_active'),
        ];
        if (!empty($data['password'])) {
            $update['password'] = $data['password'];
        }
        $user->update($update);

        return redirect()->route('users.index')->with('status', 'User ត្រូវបានកែប្រែ។');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('status', 'User ត្រូវបានលុប។');
    }

    public function toggleActive(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        return back()->with('status', 'ស្ថានភាព user ត្រូវបានប្ដូរ។');
    }
}