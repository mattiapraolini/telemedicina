
<div class="utente">
    <img src="{{ asset('images/amministratore/amm_pic.png') }}" alt="amministratore-profilePic">
    <h3>{{ Auth::user()->name }} {{ Auth::user()->surname }}</h3>
</div>
<div class="side-opt">
    <ul>
        <li><a href="{{ route('amm_pazienti') }}"><i class="fa-solid fa-hospital-user"></i><span class="opt">Pazienti</span></a></li>
        <li><a href="{{ route('amm_clinici') }}"><i class="fa-solid fa-stethoscope"></i><span class="opt">Clinici</span></a></li>
        <li><a href="{{ route('amm_disturbi') }}"><i class='fas fa-heart-broken'></i><span class="opt">Disturbi</span></a></li>
        <li><a href="{{ route('amm_strumenti') }}"><i class="fa-solid fa-capsules"></i><span class="opt">Strumenti Terapeutici</span></a></li>
        <li><a href="{{ route('amm_faq') }}"><i class="fa-solid fa-circle-question"></i><span class="opt">FAQ</span></a></li>
        <li><a href="{{ route('amm_statistiche') }}"><i class="fa-solid fa-chart-simple"></i><span class="opt">Statistiche</span></a></li>
    </ul>
</div>

    