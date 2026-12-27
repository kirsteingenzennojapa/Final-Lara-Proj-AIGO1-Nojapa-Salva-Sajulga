@php($editing = isset($user))
<div>
    <label for="name" class="block text-sm font-medium text-slate-700">Name</label>
    <input id="name" name="name" value="{{ old('name', $editing ? $user->name : '') }}" required class="mt-1 block w-full rounded-md border-slate-300">
    @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
</div>
<div>
    <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
    <input id="email" type="email" name="email" value="{{ old('email', $editing ? $user->email : '') }}" required class="mt-1 block w-full rounded-md border-slate-300">
    @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
</div>
<div>
    <label for="role" class="block text-sm font-medium text-slate-700">Role</label>
    <select id="role" name="role" required class="mt-1 block w-full rounded-md border-slate-300">
        <option value="staff" @selected(old('role', $editing ? $user->role : 'staff') === 'staff')>Staff</option>
        <option value="admin" @selected(old('role', $editing ? $user->role : '') === 'admin')>Admin</option>
    </select>
    @error('role')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
</div>
<div>
    <label for="password" class="block text-sm font-medium text-slate-700">Password{{ $editing ? ' (leave blank to keep current)' : '' }}</label>
    <input id="password" type="password" name="password" @unless($editing) required @endunless class="mt-1 block w-full rounded-md border-slate-300">
    @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
</div>
<div>
    <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Confirm Password</label>
    <input id="password_confirmation" type="password" name="password_confirmation" @unless($editing) required @endunless class="mt-1 block w-full rounded-md border-slate-300">
</div>
