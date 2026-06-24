@csrf
<div class="form-group">
    <label class="form-label" for="name">Name</label>
    <input class="form-control" id="name" name="name" value="{{ old('name', $category->name ?? '') }}" required>
</div>
<div class="form-group">
    <label class="form-label" for="description">Description</label>
    <textarea class="form-control" id="description" name="description" rows="5">{{ old('description', $category->description ?? '') }}</textarea>
</div>
<div class="d-flex gap-2">
    <button class="btn btn-primary" type="submit">{{ $buttonText }}</button>
    <a class="btn btn-outline" href="{{ route('admin.categories.index') }}">Cancel</a>
</div>
