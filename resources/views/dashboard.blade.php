@extends('layouts.backend')

@section('content')

<div class="row pt-md-5 mt-md-3 mb-5">

    <div class="col-sm-6 col-xl-3 p-2">
        <div class="card cstm-card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <i class="fa fa-shopping-cart fa-4x text-danger"></i>
                    <div class="text-right text-secondary">
                        <h5>Produits</h5>
                        <h3>{{ $productsCount }}</h3>
                    </div>
                </div>
            </div>
            <div class="card-footer text-secondary">
                <i class="fa fa-refresh mr-3"></i>
                <span>Mise à jour</span>
            </div>
        </div>
    </div>

</div>

@endsection