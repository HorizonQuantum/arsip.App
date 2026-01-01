<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class OperatorController extends Controller
{
    /**
     * Display a listing of operators.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');
        
        $operators = User::where('role', 'operator')
            ->when($search, function($query) use ($search) {
                return $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('nip', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($status, function($query) use ($status) {
                if ($status === 'active') {
                    return $query->where('is_active', true);
                } elseif ($status === 'inactive') {
                    return $query->where('is_active', false);
                }
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();
        
        $totalOperators = User::where('role', 'operator')->count();
        $activeOperators = User::where('role', 'operator')->where('is_active', true)->count();
        $inactiveOperators = User::where('role', 'operator')->where('is_active', false)->count();
        
        return view('admin.operators.index', compact(
            'operators', 
            'search', 
            'status',
            'totalOperators',
            'activeOperators',
            'inactiveOperators'
        ));
    }
    
    /**
     * Show the form for creating a new operator.
     */
    public function create()
    {
        return view('admin.operators.create');
    }
    
    /**
     * Store a newly created operator in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'nip' => 'required|string|unique:users',
            'phone' => 'required|string|max:20',
            'department' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'password' => 'required|string|min:8|confirmed',
            'is_active' => 'boolean'
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Terdapat kesalahan dalam pengisian form.');
        }
        
        $operator = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'nip' => $request->nip,
            'phone' => $request->phone,
            'department' => $request->department,
            'position' => $request->position,
            'password' => Hash::make($request->password),
            'role' => 'operator',
            'is_active' => $request->boolean('is_active', true)
        ]);
        
        return redirect()->route('admin.operators.index')
            ->with('success', 'Operator berhasil ditambahkan.');
    }
    
    /**
     * Display the specified operator.
     */
    public function show($id)
    {
        $operator = User::where('role', 'operator')->findOrFail($id);
        
        // Get operator statistics
        $totalRequests = $operator->loanRequests()->count();
        $pendingRequests = $operator->loanRequests()->where('status', 'pending')->count();
        $approvedRequests = $operator->loanRequests()->where('status', 'approved')->count();
        $rejectedRequests = $operator->loanRequests()->where('status', 'rejected')->count();
        $returnedRequests = $operator->loanRequests()->where('status', 'returned')->count();
        
        // Recent activities
        $recentRequests = $operator->loanRequests()
            ->with(['archiveBook.archiveType'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        return view('admin.operators.show', compact(
            'operator',
            'totalRequests',
            'pendingRequests',
            'approvedRequests',
            'rejectedRequests',
            'returnedRequests',
            'recentRequests'
        ));
    }
    
    /**
     * Show the form for editing the specified operator.
     */
    public function edit($id)
    {
        $operator = User::where('role', 'operator')->findOrFail($id);
        
        return view('admin.operators.edit', compact('operator'));
    }
    
    /**
     * Update the specified operator in storage.
     */
    public function update(Request $request, $id)
    {
        $operator = User::where('role', 'operator')->findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($operator->id)
            ],
            'nip' => [
                'required',
                'string',
                Rule::unique('users')->ignore($operator->id)
            ],
            'phone' => 'required|string|max:20',
            'department' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'is_active' => 'boolean'
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Terdapat kesalahan dalam pengisian form.');
        }
        
        $operator->update([
            'name' => $request->name,
            'email' => $request->email,
            'nip' => $request->nip,
            'phone' => $request->phone,
            'department' => $request->department,
            'position' => $request->position,
            'is_active' => $request->boolean('is_active', $operator->is_active)
        ]);
        
        return redirect()->route('admin.operators.index')
            ->with('success', 'Data operator berhasil diperbarui.');
    }
    
    /**
     * Remove the specified operator from storage.
     */
    public function destroy($id)
    {
        $operator = User::where('role', 'operator')->findOrFail($id);
        
        // Check if operator has any loan requests
        if ($operator->loanRequests()->count() > 0) {
            return redirect()->route('admin.operators.index')
                ->with('error', 'Tidak dapat menghapus operator yang memiliki riwayat peminjaman.');
        }
        
        $operator->delete();
        
        return redirect()->route('admin.operators.index')
            ->with('success', 'Operator berhasil dihapus.');
    }
    
    /**
     * Toggle operator status (active/inactive).
     */
    public function toggleStatus(Request $request, $id)
    {
        $operator = User::where('role', 'operator')->findOrFail($id);
        
        $operator->update([
            'is_active' => !$operator->is_active
        ]);
        
        $status = $operator->is_active ? 'diaktifkan' : 'dinonaktifkan';
        
        return redirect()->route('admin.operators.index')
            ->with('success', "Operator berhasil {$status}.");
    }
    
    /**
     * Reset operator password.
     */
    public function resetPassword(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed'
        ]);
        
        $operator = User::where('role', 'operator')->findOrFail($id);
        
        $operator->update([
            'password' => Hash::make($request->password)
        ]);
        
        return redirect()->route('admin.operators.index')
            ->with('success', 'Password operator berhasil direset.');
    }
}