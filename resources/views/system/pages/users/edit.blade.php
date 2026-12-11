<div class="row g-2">
    <input type="hidden" name="user_id" id="editingUserId" value="{{ $user->id }}" readonly>
    <div class="col-6 mb-3">
        <label for="fname" class="form-label">First Name <code>**</code></label>
        <input name="fname" type="text" id="fname" value="{{ $user?->fname }}" class="form-control" required>
    </div>
    <div class="col-6 mb-3">
        <label for="lname" class="form-label">Last Name <code>**</code></label>
        <input name="lname" type="text" id="lname" value="{{ $user?->lname }}" class="form-control" required>
    </div>
    <div class="col-6 mb-3">
        <label for="email" class="form-label">Email <code>**</code></label>
        <input name="email" type="email" id="email" value="{{ $user?->email }}" class="form-control" required>
    </div>
    <div class="col-6 mb-3">
        <label for="phone" class="form-label">Phone <code>**</code></label>
        <input name="phone" type="tel" id="phone"  value="{{ $user?->phone }}" class="form-control" placeholder="eg 07xxxxxxxx" required>
    </div>
    <div class="col-12 mb-3">
        <label for="role_id" class="form-label">Role <code>**</code></label>
        <select name="role_id" id="role_id" class="form-control single-select role_id" required>
            <option value="">-- select role --</option>
            @if($roles->count())
                @foreach($roles as $role)
                    <option value="{{ $role->id }}" @selected($user?->role_id === $role->id)>{{ $role?->name }}</option>
                @endforeach
            @endif
        </select>
    </div>
</div>
