<nav>
    <a href="/" class="{{ request()->is('/') ? 'active' : '' }}"> Willkommen </a>
    <a href="/kontakt" class="{{ request()->is('kontakt') ? 'active' : '' }}">Kontakt</a>
    <a href="/pinguine" class="{{ request()->is('pinguine') ? 'active' : '' }}">Pinguine</a>
    <a href="/impressum" class="{{ request()->is('impressum') ? 'active' : '' }}">Impressum</a>
</nav>    