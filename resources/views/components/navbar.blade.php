<nav style="position: fixed; top: 0; left: 0; right: 0; z-index: 1000; padding: 20px 0; transition: all 0.3s ease;" id="navbar">
    <div style="max-width: 1400px; margin: 0 auto; padding: 0 40px; display: flex; align-items: center; justify-content: space-between;">
        
        {{-- Logo --}}
        <a href="{{ route('home') }}" style="text-decoration: none; display: flex; align-items: center; gap: 10px;">
            <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #00f0ff, #7b2fff); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <span style="font-family: 'Orbitron', monospace; font-weight: 900; font-size: 14px; color: white;">BW</span>
            </div>
            <span style="font-family: 'Orbitron', monospace; font-weight: 700; font-size: 18px; background: linear-gradient(135deg, #00f0ff, #7b2fff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">BWM-HUB</span>
        </a>

        {{-- Nav Links --}}
        <div style="display: flex; align-items: center; gap: 40px;" id="nav-links">
            <a href="{{ route('home') }}" style="color: #94a3b8; text-decoration: none; font-family: 'Rajdhani', sans-serif; font-weight: 500; font-size: 15px; letter-spacing: 1px; text-transform: uppercase; transition: color 0.3s;" onmouseover="this.style.color='#00f0ff'" onmouseout="this.style.color='#94a3b8'">Home</a>
            <a href="{{ route('products.index') }}" style="color: #94a3b8; text-decoration: none; font-family: 'Rajdhani', sans-serif; font-weight: 500; font-size: 15px; letter-spacing: 1px; text-transform: uppercase; transition: color 0.3s;" onmouseover="this.style.color='#00f0ff'" onmouseout="this.style.color='#94a3b8'">Products</a>
            <a href="{{ route('services.index') }}" style="color: #94a3b8; text-decoration: none; font-family: 'Rajdhani', sans-serif; font-weight: 500; font-size: 15px; letter-spacing: 1px; text-transform: uppercase; transition: color 0.3s;" onmouseover="this.style.color='#00f0ff'" onmouseout="this.style.color='#94a3b8'">Services</a>
            <a href="#about" style="color: #94a3b8; text-decoration: none; font-family: 'Rajdhani', sans-serif; font-weight: 500; font-size: 15px; letter-spacing: 1px; text-transform: uppercase; transition: color 0.3s;" onmouseover="this.style.color='#00f0ff'" onmouseout="this.style.color='#94a3b8'">About</a>
        </div>

        {{-- Auth Buttons --}}
        <div style="display: flex; align-items: center; gap: 15px;">
            @auth
                <span style="color: #94a3b8; font-family: 'Rajdhani', sans-serif; font-size: 14px;">Hey, {{ auth()->user()->name }}!</span>
                <a href="{{ route('dashboard') }}" class="btn-outline" style="padding: 8px 20px; font-size: 11px;">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn-primary" style="padding: 8px 20px; font-size: 11px;">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-outline" style="padding: 8px 20px; font-size: 11px;">Login</a>
                <a href="{{ route('register') }}" class="btn-primary" style="padding: 8px 20px; font-size: 11px;">Register</a>
            @endauth
        </div>

        {{-- Mobile Menu Button --}}
        <button onclick="toggleMenu()" style="display: none; background: none; border: 1px solid rgba(0,240,255,0.3); color: #00f0ff; padding: 8px 12px; border-radius: 4px; cursor: pointer;" id="menu-btn">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    {{-- Mobile Menu --}}
    <div id="mobile-menu" style="display: none; padding: 20px 40px; background: rgba(5, 5, 16, 0.98); border-top: 1px solid rgba(0,240,255,0.1);">
        <a href="{{ route('home') }}" style="display: block; color: #94a3b8; text-decoration: none; padding: 12px 0; font-family: 'Rajdhani', sans-serif; font-size: 15px; letter-spacing: 1px; text-transform: uppercase; border-bottom: 1px solid rgba(255,255,255,0.05);">Home</a>
        <a href="{{ route('products.index') }}" style="display: block; color: #94a3b8; text-decoration: none; padding: 12px 0; font-family: 'Rajdhani', sans-serif; font-size: 15px; letter-spacing: 1px; text-transform: uppercase; border-bottom: 1px solid rgba(255,255,255,0.05);">Products</a>
        <a href="{{ route('services.index') }}" style="display: block; color: #94a3b8; text-decoration: none; padding: 12px 0; font-family: 'Rajdhani', sans-serif; font-size: 15px; letter-spacing: 1px; text-transform: uppercase; border-bottom: 1px solid rgba(255,255,255,0.05);">Services</a>
        <a href="#about" style="display: block; color: #94a3b8; text-decoration: none; padding: 12px 0; font-family: 'Rajdhani', sans-serif; font-size: 15px; letter-spacing: 1px; text-transform: uppercase;">About</a>
        <div style="display: flex; gap: 10px; margin-top: 20px;">
            @auth
                <a href="{{ route('dashboard') }}" class="btn-outline" style="padding: 8px 20px; font-size: 11px;">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn-outline" style="padding: 8px 20px; font-size: 11px;">Login</a>
                <a href="{{ route('register') }}" class="btn-primary" style="padding: 8px 20px; font-size: 11px;">Register</a>
            @endauth
        </div>
    </div>
</nav>

<script>
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.getElementById('navbar');
        if (window.scrollY > 50) {
            navbar.style.background = 'rgba(5, 5, 16, 0.95)';
            navbar.style.backdropFilter = 'blur(20px)';
            navbar.style.borderBottom = '1px solid rgba(0, 240, 255, 0.1)';
            navbar.style.padding = '12px 0';
        } else {
            navbar.style.background = 'transparent';
            navbar.style.backdropFilter = 'none';
            navbar.style.borderBottom = 'none';
            navbar.style.padding = '20px 0';
        }
    });

    // Mobile menu toggle
    function toggleMenu() {
        const menu = document.getElementById('mobile-menu');
        menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
    }

    // Responsive navbar
    function checkWidth() {
        const menuBtn = document.getElementById('menu-btn');
        const navLinks = document.getElementById('nav-links');
        if (window.innerWidth < 768) {
            menuBtn.style.display = 'block';
            navLinks.style.display = 'none';
        } else {
            menuBtn.style.display = 'none';
            navLinks.style.display = 'flex';
            document.getElementById('mobile-menu').style.display = 'none';
        }
    }
    window.addEventListener('resize', checkWidth);
    checkWidth();
</script>