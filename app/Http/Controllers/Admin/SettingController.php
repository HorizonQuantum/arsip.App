<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class SettingController extends Controller
{
    /**
     * Display settings index page.
     */
    public function index()
    {
        $user = Auth::user();
        return view('admin.settings.index', compact('user'));
    }
    
    /**
     * Update admin profile.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator, 'profile')
                ->withInput()
                ->with('error', 'Terdapat kesalahan dalam pengisian form profil.');
        }
        
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);
        
        return redirect()->route('admin.settings.index')
            ->with('success', 'Profil berhasil diperbarui.');
    }
    
    /**
     * Update admin password.
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();
        
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'new_password' => 'required|string|min:8|confirmed',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator, 'password')
                ->withInput()
                ->with('error', 'Terdapat kesalahan dalam pengisian form password.');
        }
        
        // Verify current password
        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()
                ->withErrors(['current_password' => 'Password saat ini salah.'], 'password')
                ->withInput()
                ->with('error', 'Password saat ini salah.');
        }
        
        // Update password
        $user->update([
            'password' => Hash::make($request->new_password)
        ]);
        
        return redirect()->route('admin.settings.index')
            ->with('success', 'Password berhasil diubah.');
    }
    
    /**
     * Update system settings.
     */
    public function updateSystem(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'app_name' => 'nullable|string|max:255',
            'institution_name' => 'nullable|string|max:255',
            'institution_address' => 'nullable|string|max:500',
            'institution_phone' => 'nullable|string|max:20',
            'whatsapp_notifications' => 'nullable|boolean',
            'max_borrowing_days' => 'nullable|integer|min:1|max:30',
            'auto_logout_minutes' => 'nullable|integer|min:5|max:480',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator, 'system')
                ->withInput()
                ->with('error', 'Terdapat kesalahan dalam pengisian pengaturan sistem.');
        }
        
        // Update system settings in database or config file
        $systemSettings = [
            'whatsapp_notifications' => $request->boolean('whatsapp_notifications', false),
            'max_borrowing_days' => $request->input('max_borrowing_days', 7),
            'auto_logout_minutes' => $request->input('auto_logout_minutes', 30),
        ];
        
        // Store in session (temporary)
        session(['system_settings' => $systemSettings]);
        
        return redirect()->route('admin.settings.index')
            ->with('success', 'Pengaturan sistem berhasil diperbarui.');
    }
    
    /**
     * Update foto profile dengan AJAX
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
            
            // Upload ke storage
            $path = $photo->storeAs('profile-photos', $filename, 'public');
            
            // Update database
            $user->update(['photo' => $path]);

            return response()->json([
                'success' => true,
                'message' => 'Foto profil berhasil diubah!',
                'photo_url' => Storage::url($path) . '?t=' . time() // Tambah timestamp untuk cache busting
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Photo upload error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupload foto: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Update foto profile dengan resize menggunakan GD library
     */
    public function updatePhotoWithResize(Request $request)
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

            // Simpan foto baru dengan resize
            $photo = $request->file('photo');
            $filename = 'profile_' . $user->id . '_' . time() . '.jpg'; // Simpan sebagai JPG untuk konsistensi
            
            // Path untuk menyimpan
            $path = 'profile-photos/' . $filename;
            
            // Resize dan compress gambar menggunakan GD
            $this->resizeAndSaveImage($photo, $path);
            
            // Update database
            $user->update(['photo' => $path]);

            return response()->json([
                'success' => true,
                'message' => 'Foto profil berhasil diubah!',
                'photo_url' => Storage::url($path) . '?t=' . time()
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Photo upload error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupload foto: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Resize and save image using GD library
     */
    private function resizeAndSaveImage($photo, $savePath, $maxWidth = 800, $maxHeight = 800, $quality = 85)
    {
        // Get image info
        $imageInfo = getimagesize($photo->getPathname());
        $mimeType = $imageInfo['mime'];
        
        // Create image from file based on mime type
        switch ($mimeType) {
            case 'image/jpeg':
                $sourceImage = imagecreatefromjpeg($photo->getPathname());
                break;
            case 'image/png':
                $sourceImage = imagecreatefrompng($photo->getPathname());
                break;
            case 'image/gif':
                $sourceImage = imagecreatefromgif($photo->getPathname());
                break;
            default:
                throw new \Exception('Unsupported image format');
        }
        
        // Get original dimensions
        $originalWidth = imagesx($sourceImage);
        $originalHeight = imagesy($sourceImage);
        
        // Calculate new dimensions
        $ratio = $originalWidth / $originalHeight;
        
        if ($originalWidth > $originalHeight) {
            $newWidth = min($maxWidth, $originalWidth);
            $newHeight = $newWidth / $ratio;
        } else {
            $newHeight = min($maxHeight, $originalHeight);
            $newWidth = $newHeight * $ratio;
        }
        
        // Create new image
        $newImage = imagecreatetruecolor($newWidth, $newHeight);
        
        // Preserve transparency for PNG and GIF
        if ($mimeType == 'image/png' || $mimeType == 'image/gif') {
            imagecolortransparent($newImage, imagecolorallocatealpha($newImage, 0, 0, 0, 127));
            imagealphablending($newImage, false);
            imagesavealpha($newImage, true);
        }
        
        // Resize image
        imagecopyresampled($newImage, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $originalWidth, $originalHeight);
        
        // Save image to storage (always save as JPEG for consistency and compression)
        $tempPath = tempnam(sys_get_temp_dir(), 'img') . '.jpg';
        imagejpeg($newImage, $tempPath, $quality);
        
        // Store to public disk
        Storage::disk('public')->put($savePath, file_get_contents($tempPath));
        
        // Clean up
        imagedestroy($sourceImage);
        imagedestroy($newImage);
        unlink($tempPath);
    }
    
    /**
     * Delete profile photo dengan AJAX
     */
    public function deletePhoto()
    {
        $user = Auth::user();
        
        try {
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
                
                $user->update(['photo' => null]);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Foto profil berhasil dihapus.',
                    'photo_url' => $user->photo_url // Akan menggunakan foto default
                ]);
            }
            
            return response()->json([
                'success' => false,
                'message' => 'Foto profil tidak ditemukan.'
            ], 404);
            
        } catch (\Exception $e) {
            \Log::error('Photo delete error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus foto: ' . $e->getMessage()
            ], 500);
        }
    }
}