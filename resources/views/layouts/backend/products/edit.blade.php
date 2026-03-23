@extends('layouts.backend')

@section('content')

<div class="row pt-md-5 mt-md-5 mb-5">
    <div class="col-12">
        <div class="card">
            <div class="card-title text-center mt-3">
                <h3>Modifier Produit</h3>
            </div>

            <div class="card-body">

                <form action="{{ route('products.update', $product) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Nom Produit</label>
                        <input type="text"
                               name="name"
                               value="{{ old('name', $product->name) }}"
                               class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description"
                                  class="form-control">{{ old('description', $product->description) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Prix</label>
                        <input type="number"
                               name="price"
                               value="{{ old('price', $product->price) }}"
                               class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Image actuelle :</label><br>
                        @if($product->image)
                            <img src="{{ asset('storage/'.$product->image) }}"
                                 width="100"
                                 class="mb-2">
                        @endif
                    </div>

                    <div class="form-group">
                        <label>Changer Image</label>
                        <input type="file" name="image" class="form-control-file">
                    </div>

                    <div class="form-check mb-3">
                        <input type="checkbox"
                               name="is_available"
                               class="form-check-input"
                               {{ $product->is_available ? 'checked' : '' }}>
                        <label class="form-check-label">
                            Disponible
                        </label>
                    </div>

                    <button class="btn btn-dark">
                        Mettre à jour
                    </button>

                </form>

            </div>
        </div>
    </div>
</div>

@endsection