<div class="utente">
<img src="{{ asset('images/paziente/pazi_pic.png') }}" alt="paziente-profilePic">
    <h3>{{ Auth::user()->name }} {{ Auth::user()->surname }}</h3>
</div>
<div class="side-opt">
    <ul>
        <li><a href="{{ route('paz_iTuoiDati') }}"><i class="fa-solid fa-id-card"></i><span class="opt">I tuoi dati</span></a></li>
        <li><a href="{{ route('paz_cartellaClinica') }}"><i class="fa-solid fa-file-medical"></i><span class="opt">Cartella clinica</span></a></li>
        <li><a href="{{ route('paz_eventi') }}"><i class='fas fa-heart-broken'></i><span class="opt">Eventi di disturbo</span></a></li>
        <li><a href="{{ route('paz_messaggi') }}"><i class="fa-solid fa-message"></i><span class="opt">Messaggi</span></a></li>
    </ul>
</div>




        