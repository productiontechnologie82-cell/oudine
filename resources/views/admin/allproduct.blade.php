@extends('admin.layout')

@section('title','Tous les Produits')

@section('css')
<link rel="stylesheet" href="//cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
@endsection

@section('content')

<!-- Ton tableau ici -->

@endsection

@section('js')
<script src="//cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function(){
        $('#allproduct').DataTable();
    });
</script>
@endsection