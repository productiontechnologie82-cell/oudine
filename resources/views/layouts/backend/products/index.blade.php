@extends('layouts.backend')

@section('content')

    <div class="row pt-md-5 mt-md-5 mb-5">
        <div class="col-12">

            <h4 class="text-muted text-center mb-4">Tous les Produits</h4>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <table class="table bg-light table-striped text-center">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Nom</th>
                        <th>Description</th>
                        <th>Prix</th>
                        <th>Disponibilité</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>

                    @forelse($products as $product)

                        <tr>
                            <td class="align-middle">
                                {{ $loop->iteration + ($products->currentPage() - 1) * $products->perPage() }}
                            </td>

                            <td class="align-middle">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" width="70">
                                @else
                                    <span class="text-muted">Aucune image</span>
                                @endif
                            </td>

                            <td class="align-middle">{{ $product->name }}</td>
                            <td class="align-middle">{{ $product->description }}</td>
                            <td class="align-middle">{{ $product->price }} FCFA</td>

                            <td class="align-middle">

                                <form action="{{ route('products.toggle', $product) }}" method="POST">

                                    @csrf
                                    @method('PATCH')

                                    @if($product->is_available)
                                        <button type="submit" class="badge badge-success border-0" style="cursor:pointer;">
                                            Disponible
                                        </button>
                                    @else
                                        <button type="submit" class="badge badge-danger border-0" style="cursor:pointer;">
                                            Indisponible
                                        </button>
                                    @endif

                                </form>

                            </td>

                            <td class="align-middle d-flex justify-content-center">

                                <!-- Modifier -->
                                <a href="{{ route('products.edit', $product) }}" class="btn btn-warning btn-sm mr-2">
                                    <i class="fa fa-pencil"></i>
                                </a>

                                <!-- Supprimer -->
                                <form action="{{ route('products.destroy', $product) }}" method="POST"
                                    onsubmit="return confirm('Supprimer ce produit ?')">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6">Aucun produit trouvé</td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

            <div class="d-flex justify-content-center">
                {{ $products->links() }}
            </div>

        </div>
    </div>

@endsection