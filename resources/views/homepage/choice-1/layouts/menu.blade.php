<nav>
    <ul id="navigation" class="main-menu">
        <li><a href="{{ route('choice-1.index') }}">Beranda</a></li>
        <li><a href="{{ route('choice-1.index') }}">Tentang Kami</a></li>
        <x-mega-menu />
        <li class="menu-item-has-children">
            <a href="shop-category.html">Literasi <i class="fas fa-caret-down"></i></a>
            <ul class="sub-menu">
                <li><a href="shop-cart.html">Artikel</a></li>
                <li><a href="shop-checkout.html">Berita</a></li>
            </ul>
        </li>
        <li><a href="about.html">Laporan Bulanan</a></li>
        <li><a href="about.html">Konten Sosmed</a></li>
        <li><a href="about.html">Hubungin Kami</a></li>
    </ul>
</nav>
