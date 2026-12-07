**Adding 2FA (TOTP)**

Laravel provides the most value when you write things the way Laravel intended to be written and used with packages created and maintained by the Laravel core team.

Laravel Fortify is the best way to implement 2FA in Laravel applications.

New Laravel applications initiated with starter kits include Laravel fortify with TOTP that can be setup with 
- Google Authenticator
- Microsoft Authenticator
- Authy
- 1Password

To install Fortify on applications without the starter kit,

```
composer require laravel/fortify
php artisan fortify:install
php artisan migrate
```

Add TwoFactorAuthentication to Features

```
'features' => [
    Features::registration(),
    Features::resetPasswords(),
    Features::emailVerification(),

    Features::twoFactorAuthentication([
        'confirm' => true,
        'confirmPassword' => true,
    ]),
],
```

Add the trait to the User Model

```
use Laravel\Fortify\TwoFactorAuthenticatable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, TwoFactorAuthenticatable;
}

```




**Code Review**

```
public function updatePool(Request $request, $minerId)
{
    $miner = Miner::find($minerId);
    $miner->pool_url = $request->pool_url;
    $miner->worker = $request->worker;
    $miner->save();
    return back();
}
```

**Issues:**

- No validation, Empty values can be saved.
- Miner might not exist. Miner::find will return null if the minerId does not exist and accessing $miner->pool_url, $miner->worker, $miner->save() will cause an error.
- No authorization to block update of another miner's details.
- Authenticated user check should exist to prevent unauthorized access.
- Return should contain valid messages / feedback.
- Possible CSRF issue if @csrf is not used in the form.

```
public function updatePool(Request $request, $minerId)
{
    $validated = $request->validate([
        'pool_url' => 'required|url|max:255',
        'worker' => 'required|string|max:255',
    ]);

    $miner = Miner::findOrFail($minerId);

    $this->authorize('update', $miner);

    $miner->update($validated);

    return back()->with('success', 'Pool details updated successfully.');
}

```

**Route should be protected with auth**

```
Route::middleware(['auth'])->group(function () {
    Route::put('updatePool', [MinerController::class, 'updatePool'])->name('miners.update_pool');
});

```


```
public function avatar(Request $request)
{
    $file = $request->file('avatar');
    $file->move(public_path('uploads'), $file->getClientOriginalName());
    return back();
}
```
**Issues:**

- No file validation: The code accepts files without checking their type or size.
- No file existence check: If the user doesn't upload an avatar, $file will be null, causing an error.
- Original filename is unsafe: getClientOriginalName() uses a filename supplied by the client. This can lead to filename collisions and security issues.
- No file type restriction: Users could upload executable or malicious files.
- No file size restriction: Very large files could consume server storage.
- Public directory security risk: Saving uploaded files directly into public/uploads can expose them publicly. If executable files are served or executed by the server, this can create security vulnerabilities.
- No unique filename: Two users uploading files with the same name could overwrite each other's files.
- No exception handling: File storage failures are not handled.
- No success message: The user receives no confirmation.
- No CSRF protection guarantee: The upload form should include @csrf.

```
public function avatar(Request $request)
{
    $validated = $request->validate([
        'avatar' => 'required|image|mimes:jpeg,jpg,png,webp|max:2048',
    ]);

    $user = $request->user();

    $oldAvatarPath = $user->profile_picture_path;

    $file = $request->file('avatar');

    $contents = file_get_contents($file->getRealPath());

    $image = $contents === false
        ? false
        : @imagecreatefromstring($contents);

    if ($image === false) {
        throw ValidationException::withMessages([
            'avatar' => __('The avatar must be a valid image.'),
        ]);
    }

    try {
        ob_start();

        $encoded = imagepng($image);

        $png = ob_get_clean();

        if (! $encoded || ! is_string($png)) {
            throw new RuntimeException(
                'Failed to encode profile picture.'
            );
        }
    } catch (\Throwable $e) {
        if (ob_get_level() > 0) {
            ob_end_clean();
        }

        throw $e;
    } finally {
        imagedestroy($image);
    }

    $avatarPath = "profile-pictures/{$user->id}/"
        . Str::uuid() . '.png';

    if (! Storage::disk('public')->put($avatarPath, $png)) {
        throw new RuntimeException(
            'Failed to store profile picture.'
        );
    }

    try {
        $user->profile_picture_path = $avatarPath;
        $user->save();
    } catch (\Throwable $e) {
        Storage::disk('public')->delete($avatarPath);
        throw $e;
    }

    // Delete old avatar only after successfully saving the new one.
    if (
        $oldAvatarPath &&
        $oldAvatarPath !== $avatarPath &&
        Storage::disk('public')->exists($oldAvatarPath)
    ) {
        Storage::disk('public')->delete($oldAvatarPath);
    }

    return back()->with(
        'success',
        'Avatar uploaded successfully.'
    );
}
```
**Route should be protected with auth**
```
Route::middleware(['auth'])->group(function () {
    Route::put('avatar', [UserController::class, 'avatar'])->name('users.update_avatar');
});

```

**Deploy to Fresh Ubuntu Server**

Automating of installation on a new Uubntu server can be done using a shell script.

```
curl -fsSL https://mminternational.com/setup.sh | sh
```


```
#!/usr/bin/env bash

1) update && upgrade ubuntu

2) install nginx

3) install php, php-fpm

4) install php extensions for laravel
   apt install -y php8.5-{bcmath,bz2,intl,gd,mbstring,mysql,zip,soap,imagick,curl,json,xml}

5) clone the repo (Use PAT with Content Read Only permissions)
git clone https://pa-token@github.com/warrenfrias13/mmint.git staging

6) Run the laravel related commands
composer install, npm install, npm run prod,
create the .env
update storage folder permissions (775 or 664)
php artisan key:generate

7) Create config file in sites-available and symbolic link to sites-enabled. 

8) Run migrations if needed.

9) Install LetsEncrypt. Run certbot

10) Setting up firewall.
ufw default deny incoming
ufw default allow outgoing

ufw allow OpenSSH
ufw allow 80/tcp
ufw allow 443/tcp

ufw enable
ufw status verbose

11) Best to put the database on a different server or use a service like Google Cloud SQL or Amazon RDS

12) The web server must not have the credentials or permissions needed to read, modify, or delete existing backups
This can be achieved by creating a non-root user for deployment.

```

**How would you set up backups that someone with access to the web server cannot read or delete**

1) separate backup VPS / Compute Engine Instance / EC2 Instance
2) S3-compatible object storage with Object Lock in Compliance mode.
3) A separate cloud account for backup storage.
4) Encryption keys and cloud credentials held only by the backup infrastructure.
5) Monitor disk space, CPU, RAM, database health every 30 mins / hourly and SSL expiry.

**AI Workflow.**

I used Github Copilot for AI assisted development.
It was noticed that Copilot made errors with the AuditLog, front end vue templates for Miners Dashboard after adding new Miner which were corrected with prompts.




<img width="1913" height="895" alt="Miners" src="https://github.com/user-attachments/assets/7cf5bfe2-c51d-4204-a423-ebd6c7fb4595" />

<img width="1911" height="912" alt="Add Miner" src="https://github.com/user-attachments/assets/39a69fb5-aa75-4672-8d44-da78963fe4bd" />

<img width="1730" height="903" alt="Edit Miner with Audit Log" src="https://github.com/user-attachments/assets/54cee2c2-e672-4e41-b967-0a6450afbf62" />

<img width="1917" height="289" alt="Audit Logs" src="https://github.com/user-attachments/assets/3293b3c1-0c58-4ef6-bd1b-2525ea7c93cd" />

<img width="1889" height="888" alt="Profile Picture" src="https://github.com/user-attachments/assets/19307234-3919-44e2-8341-68771fd69ae5" />

<img width="1518" height="878" alt="Two Factor Authentication" src="https://github.com/user-attachments/assets/b7a3d165-fcc7-414c-9f88-b7afe746ac07" />
