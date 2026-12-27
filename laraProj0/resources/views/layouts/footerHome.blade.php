<div id="top-footer">
    <div id="contact-info">
        <div id="logo-container">
            <img src="{{ asset('images/home/logo.png') }}" alt="logo-telemedicina" id="logo-foot">
        </div>
        <div id="social-container">
            <p><img src="{{ asset('images/home/locationadress-icon.png') }}" alt="address-icon">
                Via Brecce Bianche, 12,<br>
                60131 Ancona AN
            </p>
            <a class="icon-link" href="https://www.facebook.com/UNIVPM/">
                <img src="{{ asset('images/home/facebook.png') }}" alt="facebook-icon" class="social">
            </a>
            <a class="icon-link" href="https://www.instagram.com/univpm?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==">
                <img src="{{ asset('images/home/instagram.png') }}" alt="instagram-icon" class="social">
            </a>
            <a class="icon-link" href="https://x.com/UnivPoliMarche">
                <img src="{{ asset('images/home/twitter.png') }}" alt="twitter-icon" class="social">
            </a>
        </div>
    </div>
    <div id="quick-links">
        <h2>Quick Links</h2>
        <ul>
            <li><a href="{{ route('servizi') }}"  title="I nostri servizi">Servizi</a></li>
            <li><a href="{{ route('chiSiamo') }}" title="Chi siamo">Chi Siamo</a></li>
            <li><a href="{{ route('doveSiamo') }}" title="Dove ci trovi">Dove Siamo</a></li>
            <li><a href="{{ route('FAQ') }}" title="Domande">FAQ</a></li>
            <li><a href="#" title="Accedi">Login</a></li>
        </ul>
    </div>
</div>
<div id="copyright-container">
@include('layouts/copyright')
</div>

