<nav class="navbar d-flex justify-content-between align-items-center px-4 py-3">
    <a class="navbar-brand" href="{{ url('/') }}">
        <img src="{{ asset('excell.jpg') }}" alt="EX-CELL" class="logo-img">
    </a>

    <div class="d-flex">
        <a href="{{ url('/') }}" class="btn btn-link">Home</a>
        <a href="{{ url('/produk') }}" class="btn btn-link">Produk</a>
    </div>

    <form action="#" method="GET" class="d-flex flex-grow-1 mx-4">
        <div class="input-group">
            <input type="text" 
                   class="form-control search-box" 
                   placeholder="Search products..."
                   name="q">
            <button class="btn btn-outline-primary" type="submit">
                <i class="bi bi-search"></i>
            </button>
        </div>
    </form>

    <div class="d-flex align-items-center">
        <a href="#" class="cart-icon mx-2">
            <i class="bi bi-cart-fill"></i>
        </a>
        <a href="#" class="btn btn-primary">Login</a>
    </div>
</nav>
