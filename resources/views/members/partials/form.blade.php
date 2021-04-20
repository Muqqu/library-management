@csrf

<div class="form-grid">
    <div class="field">
        <label for="name">Name</label>
        <input id="name" name="name" value="{{ old('name', $member->name) }}" required>
        @error('name') <span class="error-text">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $member->email) }}">
        @error('email') <span class="error-text">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="phone">Phone</label>
        <input id="phone" name="phone" value="{{ old('phone', $member->phone) }}">
        @error('phone') <span class="error-text">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="joined_at">Joined Date</label>
        <input id="joined_at" type="date" name="joined_at" value="{{ old('joined_at', $member->joined_at?->format('Y-m-d')) }}">
        @error('joined_at') <span class="error-text">{{ $message }}</span> @enderror
    </div>

    <div class="field span-2">
        <label for="address">Address</label>
        <textarea id="address" name="address">{{ old('address', $member->address) }}</textarea>
        @error('address') <span class="error-text">{{ $message }}</span> @enderror
    </div>

    <div class="span-2 actions">
        <button class="btn primary" type="submit">{{ $button }}</button>
    </div>
</div>
