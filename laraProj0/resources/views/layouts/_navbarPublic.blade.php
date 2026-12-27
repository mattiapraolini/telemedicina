<div id="logo-container">
      <img src="{{ asset('images/home/logo.png') }}" alt="logo-telemedicina" id="logo-nav">
</div>
<div id="menu-public-nav">
  <ul>
    <li><a href="{{ route('home') }}" title="Home">Home</a></li>
    <li><a href="{{ route('servizi') }}"  title="I nostri servizi">Servizi</a></li>
    <li><a href="{{ route('chiSiamo') }}"title="Chi siamo">Chi Siamo</a></li>
    <li><a href="{{ route('doveSiamo') }}" title="Dove ci trovi">Dove Siamo</a></li>
    <li><a href="{{ route('FAQ') }}" title="Domande">FAQ</a></li>
  </ul>
</div>

<div id="auth-container">
@auth
  <a href="" title="Esci dal sito" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
  <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
      {{ csrf_field() }}
  </form>
    <div class="button">
      Logout
    </div> 
  </a>

  @can('isAmministratore')
  <a href="{{ route('amministratore') }}" title="Home Amministratore">
  @endcan
  @can('isClinico')
  <a href="{{ route('clinico') }}" title="Home Clinico">
  @endcan
  @can('isPaziente')
  <a href="{{ route('paziente') }}" title="Home Paziente">
  @endcan
  <div class="button">Home utente</div></a>
@endauth 
@guest
  <a href="{{ route('login') }}"> 
    <div class="button">
      Login
    </div> 
  </a>
@endguest 
</div>


  