   <header class="app-header bg-white border-bottom shadow-sm d-flex align-items-center px-3 px-lg-4 gap-3">

      <button class="btn btn-sm btn-outline-secondary border-0 sidebar-toggle-btn"
              data-sidebar-toggle
              aria-label="Alternar menú lateral">
        <i class="bi bi-list fs-5"></i>
      </button>

      <h1 class="h5 fw-bold mb-0 me-auto">@yield('name_section')</h1>

      <div class="d-flex align-items-center gap-2">

        <div class="dropdown">
          <button class="btn btn-sm btn-outline-secondary border-0 position-relative rounded-3"
                  type="button"
                  data-bs-toggle="dropdown"
                  aria-expanded="false"
                  aria-label="Notificaciones">
            <i class="bi bi-bell fs-5"></i>
            @if ($totalNotifications > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary"
                  style="font-size:.58rem;padding:.28em .45em">{{ $totalNotifications }}</span>
            @endif
          </button>
          <ul class="dropdown-menu dropdown-menu-end shadow border" style="min-width:290px">
            <li><h6 class="dropdown-header">Notificaciones</h6></li>
            @foreach ($lowStockNotifications as $med)
            <li>
              <a class="dropdown-item py-2" href="{{ route('medicines.edit', $med->id) }}">
                <div class="d-flex align-items-start gap-2">
                  <i class="bi bi-exclamation-triangle text-danger mt-1 flex-shrink-0"></i>
                  <div>
                    <div class="small fw-medium">Stock bajo: {{ $med->name }}</div>
                    <div class="text-secondary" style="font-size:.72rem">{{ $med->stock == 0 ? 'Agotado (0 unidades)' : "Quedan {$med->stock} unidades" }}</div>
                  </div>
                </div>
              </a>
            </li>
            @endforeach
            @foreach ($recentSalesNotifications as $sale)
            <li>
              <a class="dropdown-item py-2" href="{{ route('sales.show', $sale->id) }}">
                <div class="d-flex align-items-start gap-2">
                  <i class="bi bi-check-circle text-success mt-1 flex-shrink-0"></i>
                  <div>
                    <div class="small fw-medium">Venta #{{ $sale->id }} completada</div>
                    <div class="text-secondary" style="font-size:.72rem">Total: S/ {{ number_format($sale->total, 2) }}</div>
                  </div>
                </div>
              </a>
            </li>
            @endforeach
            @if ($totalNotifications === 0)
            <li><span class="dropdown-item-text text-center text-secondary small py-2">No hay notificaciones nuevas</span></li>
            @endif
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item text-center small text-primary fw-medium py-2" href="{{ route('notifications.index') }}">
                Ver todas las notificaciones
              </a>
            </li>
          </ul>
        </div>

      </div>
    </header>