<li class="nav-item">
    <a class="nav-link" href="{{ url('/home') }}">
        Dashboard
    </a>
</li>

<li class="nav-item">
    <a class="nav-link contabilidad-link" href="{{ url('/contabilidad/cxc-aging') }}">
        Contabilidad
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="{{ route('contabilidad.reportes') }}">
        Contabilidad y Reportes
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="{{ route('reparaciones-contables.index') }}">
        Reparaciones Contables
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="{{ route('asientos.index') }}">
        Asientos
    </a>
</li>

<style>
/* franja anaranjada debajo del link Contabilidad */
.contabilidad-link{
    position: relative;
    display: inline-block;
}
.contabilidad-link::after{
    content: "";
    position: absolute;
    left: 0;
    right: 0;
    bottom: -8px;
    height: 4px;
    background: #ff9800;
    border-radius: 2px;
}
</style>