@csrf
<fieldset>
  <label>Name <input name="name" value="{{ old('name',$product->name) }}" required></label>
  <label>Description <textarea name="description">{{ old('description',$product->description) }}</textarea></label>
  <label>Price (cents) <input type="number" name="price_cents" value="{{ old('price_cents',$product->price_cents) }}" required></label>
  <label>Image URL <input name="image_url" value="{{ old('image_url',$product->image_url) }}"></label>
</fieldset>
<button type="submit">Save</button>
