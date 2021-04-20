@csrf

<div class="form-grid">
    <div class="field">
        <label for="title">Title</label>
        <input id="title" name="title" value="{{ old('title', $book->title) }}" required>
        @error('title') <span class="error-text">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="author">Author</label>
        <input id="author" name="author" value="{{ old('author', $book->author) }}" required>
        @error('author') <span class="error-text">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="isbn">ISBN</label>
        <input id="isbn" name="isbn" value="{{ old('isbn', $book->isbn) }}">
        @error('isbn') <span class="error-text">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="category">Category</label>
        <input id="category" name="category" value="{{ old('category', $book->category) }}">
        @error('category') <span class="error-text">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="published_year">Published Year</label>
        <input id="published_year" type="number" name="published_year" min="1000" max="{{ now()->year }}" value="{{ old('published_year', $book->published_year) }}">
        @error('published_year') <span class="error-text">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="quantity">Total Copies</label>
        <input id="quantity" type="number" name="quantity" min="0" value="{{ old('quantity', $book->quantity ?? 1) }}" required>
        @error('quantity') <span class="error-text">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="available_copies">Available Copies</label>
        <input id="available_copies" type="number" name="available_copies" min="0" value="{{ old('available_copies', $book->available_copies ?? 1) }}" required>
        @error('available_copies') <span class="error-text">{{ $message }}</span> @enderror
    </div>

    <div class="field span-2">
        <label for="description">Description</label>
        <textarea id="description" name="description">{{ old('description', $book->description) }}</textarea>
        @error('description') <span class="error-text">{{ $message }}</span> @enderror
    </div>

    <div class="span-2 actions">
        <button class="btn primary" type="submit">{{ $button }}</button>
    </div>
</div>
