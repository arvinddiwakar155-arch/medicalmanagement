<div class="container mt-4">

    <div class="card p-4">

        <h4 class="fw-bold mb-4">Update Medicine Category</h4>

        <form action="{{ route('categoriesupdate', $category->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Category Name</label>
                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name', $category->name) }}"
                       required>
                @error('name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Icon Type</label>
                <select name="icontype" class="form-select" required>
                    @foreach(['fa-tablets', 'fa-capsules', 'fa-syringe', 'fa-prescription-bottle'] as $icon)
                        <option value="{{ $icon }}"
                            {{ old('icontype', $category->icontype) == $icon ? 'selected' : '' }}>
                            {{ $icon }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Product Count</label>
                <input type="number"
                       name="productcount"
                       class="form-control"
                       value="{{ old('productcount', $category->productcount) }}"
                       min="0" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Stock Value</label>
                <input type="number"
                       name="stock"
                       class="form-control"
                       value="{{ old('stock', $category->stock) }}"
                       min="0" step="0.01" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="desc"
                          class="form-control"
                          rows="3"
                          required>{{ old('desc', $category->desc) }}</textarea>
            </div>

            <button type="submit" class="btn btn-success">
                Update Category
            </button>

            <a href="{{ route('categories') }}"
               class="btn btn-secondary">
                Back
            </a>

        </form>

    </div>

</div>


