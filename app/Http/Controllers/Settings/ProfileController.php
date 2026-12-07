<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\ProfileDeleteRequest;
use App\Http\Requests\Settings\ProfileUpdateRequest;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;

class ProfileController extends Controller
{
    /**
     * Show the user's profile settings page.
     */
    public function edit(Request $request): Response
    {
        return Inertia::render('settings/Profile', [
            'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
            'status' => $request->session()->get('status'),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();
        unset($validated['avatar']);

        $user->fill($validated);

        $oldAvatarPath = null;
        if ($request->hasFile('avatar')) {
            $oldAvatarPath = $user->profile_picture_path;
            $contents = file_get_contents($request->file('avatar')->getRealPath());
            $image = $contents === false ? false : imagecreatefromstring($contents);

            if ($image === false) {
                throw ValidationException::withMessages([
                    'avatar' => __('The avatar must be a valid image.'),
                ]);
            }

            // Re-encode decoded pixels as PNG so appended PHP payloads and the uploaded filename are discarded.
            ob_start();
            $encoded = imagepng($image);
            $png = ob_get_clean();
            imagedestroy($image);

            if (! $encoded || ! is_string($png)) {
                throw new RuntimeException('Failed to encode profile picture.');
            }

            $avatarPath = "profile-pictures/{$user->id}/".Str::uuid().'.png';
            if (! Storage::disk('public')->put($avatarPath, $png)) {
                throw new RuntimeException('Failed to store profile picture.');
            }

            $user->profile_picture_path = $avatarPath;
        }

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        if ($oldAvatarPath !== null) {
            Storage::disk('public')->delete($oldAvatarPath);
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Profile updated.')]);

        return to_route('profile.edit');
    }

    /**
     * Delete the user's profile.
     */
    public function destroy(ProfileDeleteRequest $request): RedirectResponse
    {
        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
