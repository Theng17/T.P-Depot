<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Cashier;
use App\Models\StockKeeper;
use App\Models\Tax;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

class SettingController extends Controller
{
    public function index()
    {
        $users = User::whereIn('role', ['cashier', 'stock_keeper'])
            ->with('creator')->latest()->get()
            ->map(fn($u) => [
                'id' => $u->id,
                'name' => $u->name,
                'email' => $u->email,
                'phone' => $u->phone ?? '-',
                'role' => $u->role,
                'role_label' => $u->role === 'cashier' ? 'Cashier' : 'Stock Keeper',
                'is_active' => $u->is_active,
                'is_locked' => $u->isLocked(),
                'created_by' => $u->creator->name ?? 'System',
            ]);

        $tax = Tax::where('is_active', true)->first();

        return view('settings', [
            'users' => $users,
            'tax' => $tax,
        ]);
    }

    // ===== Create user (cashier / stock_keeper) =====
    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'role' => ['required', 'in:cashier,stock_keeper'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'role' => $data['role'],
                'password' => $data['password'],
                'is_active' => true,
                'created_by' => auth()->id(),
            ]);

            if ($data['role'] === 'cashier') {
                Cashier::create([
                    'user_id' => $user->id,
                    'cashier_code' => 'CASH-' . str_pad($user->id, 3, '0', STR_PAD_LEFT),
                    'commission_rate' => 0,
                ]);
            } else {
                StockKeeper::create([
                    'user_id' => $user->id,
                    'keeper_code' => 'KEEP-' . str_pad($user->id, 3, '0', STR_PAD_LEFT),
                    'warehouse_zone' => 'Main',
                ]);
            }

            return $user;
        });

        return response()->json([
            'success' => true,
            'message' => 'User ថ្មីត្រូវបានបង្កើត។',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone ?? '-',
                'role' => $user->role,
                'role_label' => $user->role === 'cashier' ? 'Cashier' : 'Stock Keeper',
                'is_active' => $user->is_active,
                'is_locked' => false,
                'created_by' => auth()->user()->name,
            ],
        ]);
    }

    public function destroyUser(User $user)
    {
        try {
            $user->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() === '23000') {
                return response()->json([
                    'success' => false,
                    'message' => 'មិនអាចលុបបានទេ — user នេះមានប្រវត្តិប្រតិបត្តិការ (stock/payment)។ សូម Deactivate ជំនួសវិញ។',
                ], 409);
            }

            throw $e;
        }

        return response()->json([
            'success' => true,
            'message' => 'User ត្រូវបានលុប។',
        ]);
    }

    public function toggleUser(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);

        return response()->json([
            'success' => true,
            'is_active' => $user->is_active,
        ]);
    }

    public function unlockUser(User $user)
    {
        $user->update(['locked_at' => null, 'failed_login_attempts' => 0]);

        return response()->json([
            'success' => true,
            'message' => 'គណនីត្រូវបានដោះសោ។',
        ]);
    }

    public function lockUser(User $user)
    {
        $user->update(['locked_at' => now()]);

        return response()->json([
            'success' => true,
            'message' => 'គណនីត្រូវបានចាក់សោ។',
        ]);
    }

    public function updateUser(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'password' => ['nullable', 'confirmed', Password::min(6)],
        ]);

        $user->name = $data['name'];
        if (!empty($data['password'])) {
            $user->password = $data['password'];
        }
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'ព័ត៌មាន User ត្រូវបានកែប្រែ។',
            'name' => $user->name,
        ]);
    }

    // ===== Update shop tax =====
    public function updateTax(Request $request)
    {
        $data = $request->validate([
            'tax_name' => ['required', 'string', 'max:50'],
            'tax_rate' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        Tax::updateOrCreate(
            ['is_active' => true],
            ['name' => $data['tax_name'], 'rate' => $data['tax_rate'], 'is_active' => true]
        );

        return redirect()->route('settings.index')->with('status', 'ពន្ធត្រូវបានកែប្រែ។')->withFragment('shop');
    }
}