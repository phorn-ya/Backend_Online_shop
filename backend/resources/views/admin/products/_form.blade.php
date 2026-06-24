@csrf
<div class="form-grid">
    <div class="form-group">
        <label class="form-label" for="name">Name</label>
        <input class="form-control" id="name" name="name" value="{{ old('name', $product->name ?? '') }}" required>
    </div>
    <div class="form-group">
        <label class="form-label" for="category_id">Category</label>
        <select class="form-control" id="category_id" name="category_id" required>
            <option value="">Choose category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id ?? '') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label class="form-label" for="price">Price</label>
        <input class="form-control" id="price" name="price" type="number" min="0" step="0.01" value="{{ old('price', $product->price ?? '') }}" required>
    </div>
    <div class="form-group">
        <label class="form-label" for="stock">Stock</label>
        <input class="form-control" id="stock" name="stock" type="number" min="0" value="{{ old('stock', $product->stock ?? 0) }}" required>
    </div>
</div>
<div class="form-group">
    <label class="form-label" for="description">Description</label>
    <textarea class="form-control" id="description" name="description" rows="6" required>{{ old('description', $product->description ?? '') }}</textarea>
</div>
<div class="form-group">
    <label class="form-label" for="image">Image</label>
    <input class="form-control" id="image" name="image" type="file" accept="image/*">
    @if (isset($product) && $product->image)
        <img class="thumb mt-2" src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">
    @endif
</div>
<div class="d-flex gap-2">
    <button class="btn btn-primary" type="submit">{{ $buttonText }}</button>
    <a class="btn btn-outline" href="{{ route('admin.products.index') }}">Cancel</a>
</div>
