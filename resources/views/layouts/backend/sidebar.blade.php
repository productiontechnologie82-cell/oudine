<div class="backend-sidebar sidebar">
    <a href="{{ route('dashboard') }}"
        class="navbar-brand text-light d-block mx-auto text-center py-3 mb-4 bottom-border">
        <img src="{{ asset('backend/img/Logo.jpg') }}" width="100">
    </a>

    <div class="bottom-border pb-3 text-center">
        <img src="{{ asset('backend/img/profile.jpg') }}" width="50" class="rounded-circle">
        <p class="text-light mt-2">{{ Auth::user()->name }}</p>
    </div>

    <ul class="navbar-nav flex-column mt-5">

        <li class="nav-item">
            <a href="{{ route('dashboard') }}" class="nav-link text-light p-3 mb-2 sidebar-link">
                <i class="fa fa-home mr-3"></i> Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('products.index') }}"
   class="nav-link text-light p-3 mb-2 sidebar-link {{ request()->routeIs('products.index') ? 'current' : '' }}">
                <i class="fa fa-database mr-3"></i> Tous les produits
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('products.create') }}"
   class="nav-link text-light p-3 mb-2 sidebar-link {{ request()->routeIs('products.create') ? 'current' : '' }}">
   <i class="fa fa-plus-circle mr-3"></i> Ajouter produit
</a>
        </li>
        
        <li class="nav-item">
            <a href="#" class="nav-link text-light p-3 mb-2 sidebar-link">
                <i class="fa fa-cogs text-light fa-lg mr-3"></i>Paramètres
            </a>
        </li>

    </ul>
</div>