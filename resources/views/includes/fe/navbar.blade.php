<!-- Navigation-->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
    <div class="container">
        <a class="navbar-brand" href="#page-top">
            <img src="{{asset('template_admin/img/LogoPT2.png')}}" alt="Logo" />
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" 
            aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
            Menu
            <i class="fas fa-bars ms-1"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav text-uppercase ms-auto py-4 py-lg-0">
                <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="#portfolio">Portfolio</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#client">Client</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
            </ul>
        </div>
    </div>
</nav>

<style>
/* Navbar default: transparan */
#mainNav {
    background-color: #000000;
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
}

/* Navbar pas discroll > 50px */
#mainNav.navbar-scrolled {
    background-color: rgba(0, 0, 0, 0.9); /* hitam agak transparan */
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.4); /* biar ada depth */
}
</style>