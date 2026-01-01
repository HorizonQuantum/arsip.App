<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\ArchiveBook;
use App\Models\ArchiveType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class OperatorController extends Controller
{
    public function showArchive(Request $request)
    {
        $archiveBook = ArchiveBook::with('archiveType')
            ->whereNotIn('status', ['borrowed'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $searchTerm = $request->q;
                
                if (is_numeric($searchTerm)) {
                    $searchNumber = (int) $searchTerm;
                    
                    $query->where(function ($q) use ($searchNumber) {
                        $q->where('start_registration_number', '<=', $searchNumber)
                        ->where('end_registration_number', '>=', $searchNumber);
                    });
                } 

                else {
                    $query->where('number_book', 'like', '%' . $searchTerm . '%');
                }
            })
            ->when($request->filled('type'), function ($query) use ($request) {
                $query->where('archive_type_id', $request->type);
            })
            ->when($request->filled('year'), function ($query) use ($request) {
                $query->where('year', $request->year);
            })
            ->orderBy('start_registration_number', 'asc')
            ->paginate(15)
            ->withQueryString();

        $archiveTypes = ArchiveType::all();

        return view('operator.all-archive', compact('archiveBook', 'archiveTypes'));
    }

    public function showBorrowed(Request $request)
    {
        $archiveBook = ArchiveBook::with('archiveType')
            ->where('status', 'borrowed')
            ->when($request->filled('q'), function ($query) use ($request) {
                $searchTerm = $request->q;
                
                if (is_numeric($searchTerm)) {
                    $searchNumber = (int) $searchTerm;
                    
                    $query->where(function ($q) use ($searchNumber) {
                        $q->where('start_registration_number', '<=', $searchNumber)
                        ->where('end_registration_number', '>=', $searchNumber);
                    });
                } 

                else {
                    $query->where('number_book', 'like', '%' . $searchTerm . '%');
                }
            })
            ->when($request->filled('type'), function ($query) use ($request) {
                $query->where('archive_type_id', $request->type);
            })
            ->when($request->filled('year'), function ($query) use ($request) {
                $query->where('year', $request->year);
            })
            ->orderBy('start_registration_number', 'asc')
            ->paginate(15)
            ->withQueryString();

        $archiveTypes = ArchiveType::all();

        return view('operator.borrowed', compact('archiveBook', 'archiveTypes'));
    }

    public function showProfile()
    {
        $user = Auth::user();
        
        // Generate initial avatar jika tidak ada foto
        $initialAvatar = $this->generateInitialAvatar($user->name);
        return view('operator.profile', compact('user', 'initialAvatar'));
    }

        /**
     * Update data profile
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'nip' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Terjadi kesalahan validasi!');
        }

        try {
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'nip' => $request->nip,
            ]);

            return redirect()->route('operator.profile-old')
                ->with('success', 'Profile berhasil diperbarui!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui profile: ' . $e->getMessage());
        }
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->with('error', 'Terjadi kesalahan validasi!');
        }

        $user = Auth::user();

        // Cek password lama
        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()
                ->with('error', 'Password lama tidak sesuai!');
        }

        try {
            $user->update([
                'password' => Hash::make($request->password),
            ]);

            return redirect()->route('operator.profile-old')
                ->with('success', 'Password berhasil diubah!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal mengubah password: ' . $e->getMessage());
        }
    }

    /**
     * Update foto profile
     */
    public function updatePhoto(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120', // 5MB
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'File tidak valid! Harus gambar (JPEG, PNG, JPG, GIF) maksimal 5MB'
            ], 422);
        }

        $user = Auth::user();

        try {
            // Hapus foto lama jika ada
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }

            // Simpan foto baru
            $photo = $request->file('photo');
            $filename = 'profile_' . $user->id . '_' . time() . '.' . $photo->getClientOriginalExtension();
            
            // Upload langsung tanpa resize
            $path = $photo->storeAs('profile-photos', $filename, 'public');
            
            // Update database
            $user->update(['photo' => $path]);

            return response()->json([
                'success' => true,
                'message' => 'Foto profil berhasil diubah!',
                'photo_url' => Storage::url($path)
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupload foto: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate initial avatar dari nama
     */
    private function generateInitialAvatar($name)
    {
        $words = explode(' ', $name);
        $initial = '';
        
        foreach ($words as $word) {
            if (strlen($initial) < 2) {
                $initial .= strtoupper(substr($word, 0, 1));
            }
        }
        
        return $initial;
    }
}
