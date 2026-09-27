  <nav class="navbar navbar-dark bg-primary shadow-sm mb-4">
        <div class="container">
            <a href="#" class="navbar-brand fw-bold">UNPAM - Profil Mahasiswa</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
</button>
<div class="collaps navbar-collapse" id="navbarNav">
    <ul class="navbar-nav ms-auto">
        <li class="nav-item">
            <a class="nav-link" href="{{ url('/')}}">Home</a>
</li>
<li class="nav-item">
            <a class="nav-link" href="{{ url('/profile')}}">Profile</a>
</li>
<li class="nav-item">
            <a class="nav-link" href="{{ url('/about')}}">About</a>
</li>
</ul>
        </div>
    </nav>