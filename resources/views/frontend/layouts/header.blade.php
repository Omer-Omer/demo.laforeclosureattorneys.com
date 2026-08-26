<header class="site-header bg-white sticky-top shadow-sm">
    <div class="topline text-center py-2">Los Angeles County Foreclosure Information &amp; Attorney Access</div>
    <nav class="navbar navbar-expand-lg bg-white py-3">
        <div class="container">
            <a class="navbar-brand brand me-lg-4" href="{{ route('home') }}" aria-label="LA Foreclosure Attorneys home">
                <img src="{{ asset('images/logo.jpg') }}" alt="LA Foreclosure Attorneys" onerror="this.hidden=true;this.nextElementSibling.hidden=false">
                <span class="brand-fallback" hidden><b>LFA</b><span>LA Foreclosure Attorneys<small>Los Angeles foreclosure law and information</small></span></span>
            </a>
            <button class="navbar-toggler rounded-0" type="button" data-bs-toggle="collapse" data-bs-target="#main-nav" aria-controls="main-nav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div id="main-nav" class="collapse navbar-collapse justify-content-end">
                <ul class="navbar-nav gap-lg-3">
                    <li class="nav-item"><a class="nav-link" href="#process">Foreclosure Process</a></li>
                    <li class="nav-item"><a class="nav-link" href="#notices">Notices Explained</a></li>
                    <li class="nav-item"><a class="nav-link" href="#attorneys">Attorney Access</a></li>
                    <li class="nav-item"><a class="nav-link" href="#resources">Resources</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="helpbar border-top border-bottom">
        <div class="container">
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-0">
                <a class="col d-flex align-items-center justify-content-center gap-3 text-decoration-none border-end px-3 py-3" href="#notices"><i class="bi bi-file-earmark-text fs-4"></i><span><b class="d-block section-title h6 mb-0">Received a Notice?</b><small class="text-secondary">Understand what to do.</small></span></a>
                <a class="col d-flex align-items-center justify-content-center gap-3 text-decoration-none border-end px-3 py-3" href="#contact"><i class="bi bi-calendar3 fs-4"></i><span><b class="d-block section-title h6 mb-0">Sale Date Scheduled?</b><small class="text-secondary">Know your timeline.</small></span></a>
                <a class="col d-flex align-items-center justify-content-center gap-3 text-decoration-none border-end px-3 py-3" href="#faq"><i class="bi bi-chat-dots fs-4"></i><span><b class="d-block section-title h6 mb-0">Questions About Your Servicer?</b><small class="text-secondary">Get clear answers.</small></span></a>
                <a class="col d-flex align-items-center justify-content-center gap-3 text-decoration-none px-3 py-3" href="#attorneys"><i class="bi bi-people fs-4"></i><span><b class="d-block section-title h6 mb-0">Need an Attorney?</b><small class="text-secondary">Connect with local help.</small></span></a>
            </div>
        </div>
    </div>
</header>
