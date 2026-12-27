<div class="utente">
<img src="{{ asset('images/clinico/clin_pic.png') }}" alt="clinico-profilePic">
    <h3>{{ Auth::user()->name }} {{ Auth::user()->surname }}</h3>
</div>
<div class="side-opt">
    <ul>
        <li><a href="{{ route('clin_iTuoiDati') }}"><i class="fa-solid fa-id-card"></i><span class="opt">I tuoi dati</span></a></li>
        <li><a href="{{ route('clin_pazienti') }}"><i class="fa-solid fa-hospital-user"></i><span class="opt">Pazienti</span></a></li>
        <li><a href="{{ route('clin_messaggi') }}"><i class="fa-solid fa-message"></i><span class="opt">Messaggi</span></a></li>
    </ul>
</div>



        