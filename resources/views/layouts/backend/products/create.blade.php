@extends('layouts.backend')

@section('content')

<div class="row pt-md-5 mt-md-5 mb-5">
    <div class="col-12">
        <div class="card">
            <div class="card-title text-center mt-3">
                <h3>Ajouter Produit</h3>
            </div>

            <div class="card-body">

                <form action="{{ route('products.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="form-group">
                        <label>Nom Produit</label>
                        <input type="text"
                               name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}">

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <input type="text"
                               name="description"
                               class="form-control @error('description') is-invalid @enderror"
                               value="{{ old('description') }}">

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Prix</label>
                        <input type="number"
                               name="price"
                               class="form-control @error('price') is-invalid @enderror"
                               value="{{ old('price') }}">

                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Image</label>
                        <input type="file"
                               name="image"
                               class="form-control-file">
                    </div>

                    <button class="btn btn-dark mt-3">
                        Ajouter Produit
                    </button>

                </form>

            </div>
        </div>
    </div>
</div>

@endsection