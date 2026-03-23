<div class="cstm-header top-nav backend-topnav">
    <div class="row align-items-center p-2">

        <div class="col-lg-6">
            <h4 class="text-light">Dashboard</h4>
        </div>

        <div class="col-lg-6 text-right">

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline-light">
                    <i class="fa fa-sign-out"></i> Logout
                </button>
            </form>

        </div>

    </div>
</div>