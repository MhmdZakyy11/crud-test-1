<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        @auth
        <a class="navbar-brand" href="/dashboard">crud simple bae</a>
        
        <!-- Tombol hamburger untuk mobile -->
        <button class="navbar-toggler" type="button" 
                data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
                <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item px-2">
                    <a class="nav-link btn btn-outline-primary" href="/dashboard">Home</a>
                </li>
                <li class="nav-item px-2">
                    <a class="nav-link btn btn-outline-primary" href="/produk">Produk</a>
                </li>
                <li class="nav-item px-2">
                    <form action="/logout" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger">Logout</button>
                    </form>
                </li>
                @endauth
                
            </ul>
        </div>
    </div>
</nav>