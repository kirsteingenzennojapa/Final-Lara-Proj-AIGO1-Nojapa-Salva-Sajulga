@php($editing = isset($user))
<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label for="name" class="block text-sm font-medium text-slate-700">Full name</label>
        <input id="name" name="name" value="{{ old('name', $editing ? $user->name : '') }}" required autocomplete="name"
               class="mt-1.5 block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-teal-700 focus:ring-teal-700">
        @error('name')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="email" class="block text-sm font-medium text-slate-700">Email address</label>
        <input id="email" type="email" name="email" value="{{ old('email', $editing ? $user->email : '') }}" placeholder="name@cams.test" required autocomplete="email"
               class="mt-1.5 block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-teal-700 focus:ring-teal-700">
        <p class="mt-1.5 text-xs text-slate-500">CAMS Staff and Administrator accounts must use @cams.test.</p>
        @error('email')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="role" class="block text-sm font-medium text-slate-700">Role</label>
        <select id="role" name="role" required class="mt-1.5 block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-teal-700 focus:ring-teal-700">
            <option value="staff" @selected(old('role', $editing ? $user->role : 'staff') === 'staff')>Staff</option>
            <option value="admin" @selected(old('role', $editing ? $user->role : '') === 'admin')>Admin</option>
        </select>
        @error('role')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
        @if ($editing && $user->role === 'admin' && $adminCount <= 1)
            <p class="mt-1.5 text-xs text-slate-500">The last administrator cannot be demoted.</p>
        @endif
    </div>
    <div class="hidden sm:block"></div>
    <div>
        <label for="password" class="block text-sm font-medium text-slate-700">Password{{ $editing ? ' (optional)' : '' }}</label>
        <input id="password" type="password" name="password" @unless($editing) required @endunless autocomplete="new-password"
               class="mt-1.5 block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-teal-700 focus:ring-teal-700">
        @if ($editing)<p class="mt-1.5 text-xs text-slate-500">Leave blank to keep the current password.</p>@endif
        @error('password')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Confirm password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" @unless($editing) required @endunless autocomplete="new-password"
               class="mt-1.5 block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-teal-700 focus:ring-teal-700">
        @error('password_confirmation')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
</div>
