<div class="homepage1-body">
    <div class="vl-offcanvas">
        <div class="vl-offcanvas-wrapper">
            <div class="vl-offcanvas-header d-flex justify-content-between align-items-center mb-90">
                <div class="vl-offcanvas-logo">
                    <a href="index.html">
                        <img src="{{asset('assets/img/logo/logo1.png')}}" alt="">
                    </a>
                </div>
                <div class="vl-offcanvas-close">
                    <button class="vl-offcanvas-close-toggle">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            </div>
            <div class="vl-offcanvas-menu d-lg-none mb-40">
                <nav class="vl-mobile-menu-active"></nav>
            </div>
            <div class="vl-offcanvas-auth mt-4">
                @auth
                    <p class="text-white">Halo, {{ auth()->user()->name }}</p>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="vl-btn1 w-100">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="vl-btn1 w-100 d-block text-center">
                        Login Sekarang
                    </a>
                @endauth
            </div>
            <div class="space20"></div>
            <div class="vl-offcanvas-info">
                <h3 class="vl-offcanvas-sm-title">Contact Us</h3>
                <div class="space20"></div>
                <span>
                    <a href="#">
                        <i class="fa-regular fa-envelope"></i>
                        +57 9954 6476
                    </a>
                </span>
                <span>
                    <a href="#">
                        <i class="fa-solid fa-phone"></i>
                        hello@exdos.com
                    </a>
                </span>
                <span>
                    <a href="#">
                        <i class="fa-solid fa-location-dot"></i>
                        Bhemeara,Kushtia
                    </a>
                </span>
            </div>
            <div class="space20"></div>
            <div class="vl-offcanvas-social">
                <h3 class="vl-offcanvas-sm-title">Follow Us</h3>
                <div class="space20"></div>
                <a href="#">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="#">
                    <i class="fab fa-twitter"></i>
                </a>
                <a href="#">
                    <i class="fab fa-linkedin-in"></i>
                </a>
                <a href="#">
                    <i class="fab fa-instagram"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="vl-offcanvas-overlay"></div>
</div>
