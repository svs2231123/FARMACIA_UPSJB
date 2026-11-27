@extends('template.administrador')
@section('title', 'VENTAS')
@section('name_section', 'VENTAS')
@section('description', 'Nueva venta')
@section('item_section', 'Nuevo registro')
@section('section', 'Ventas')
@section('module', 'Gestión')
@section('content')
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="card bg-white border-0 shadow-sm border-5 border-top border-secondary">
        <div class="card-body">
            {{-- POST /sales → SaleController@store --}}
            <form action="{{ route('sales.store') }}" method="POST" id="saleForm">
                @csrf
                <div class="mb-3">
                    <label for="customer_id" class="form-label">Cliente</label>
                    <select name="customer_id" id="customer_id" required
                        class="form-select @error('customer_id') is-invalid @enderror">
                        <option value="">-- Seleccione --</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->idCliente }}"
                                {{ old('customer_id') == $customer->idCliente ? 'selected' : '' }}>
                                {{ $customer->name }} - DNI {{ $customer->dni }}
                            </option>
                        @endforeach
                    </select>
                    @error('customer_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Selector de producto: estos campos no tienen name, así que no se envían --}}
                <div class="row g-2 align-items-end mb-2">
                    <div class="col-12 col-md-7">
                        <label for="medicineSelect" class="form-label">Medicamento</label>
                        <select id="medicineSelect" class="form-select">
                            <option value="">-- Seleccione --</option>
                            @foreach ($medicines as $medicine)
                                <option value="{{ $medicine->id }}" data-name="{{ $medicine->name }}"
                                    data-price="{{ $medicine->price }}" data-stock="{{ $medicine->stock }}">
                                    {{ $medicine->name }} - S/ {{ number_format($medicine->price, 2) }}
                                    (Stock: {{ $medicine->stock }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <label for="quantityInput" class="form-label">Cantidad</label>
                        <input type="number" id="quantityInput" class="form-control" min="1" step="1" value="1">
                    </div>
                    <div class="col-6 col-md-2">
                        <button type="button" id="addItem" class="btn btn-outline-primary w-100">
                            <i class="bi bi-plus-lg me-1"></i>Agregar
                        </button>
                    </div>
                </div>
                <div id="itemError" class="text-danger small mb-2" role="alert"></div>

                <div class="table-responsive">
                    <table class="table table-sm table-hover w-100 bg-white">
                        <thead>
                            <tr>
                                <th class="text-start align-middle text-uppercase small">Medicamento</th>
                                <th class="text-center align-middle text-uppercase small">Cantidad</th>
                                <th class="text-end align-middle text-uppercase small">Precio</th>
                                <th class="text-end align-middle text-uppercase small">Subtotal</th>
                                <th class="text-center align-middle text-uppercase small">Quitar</th>
                            </tr>
                        </thead>
                        <tbody id="itemsBody"></tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end text-uppercase">Total a pagar</th>
                                <th class="text-end" id="saleTotal">S/ 0.00</th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <button type="submit" id="saveSale" class="btn btn-primary text-white" disabled>Guardar venta</button>
                <a href="{{ route('sales.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const select = document.getElementById('medicineSelect');
            const quantityInput = document.getElementById('quantityInput');
            const body = document.getElementById('itemsBody');
            const errorBox = document.getElementById('itemError');
            const saveButton = document.getElementById('saveSale');
            // Filas enviadas antes, para no perderlas si el servidor rechaza la venta
            const oldItems = @json(array_values((array) old('items', [])));
            // Carrito: id del medicamento => cantidad
            const cart = new Map();

            const findOption = (id) => Array.from(select.options).find((o) => o.value && o.value === String(id));
            const money = (cents) => 'S/ ' + (cents / 100).toFixed(2);

            function addCell(row, text, className) {
                const td = row.insertCell();
                td.textContent = text;
                td.className = 'align-middle ' + className;
                return td;
            }

            function hiddenInput(name, value) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = name;
                input.value = value;
                return input;
            }

            // Vuelve a dibujar la tabla y recalcula el total (en céntimos para no perder decimales)
            function render() {
                body.innerHTML = '';
                let total = 0;
                let index = 0;

                cart.forEach((quantity, id) => {
                    const option = findOption(id);
                    const price = Math.round(Number(option.dataset.price) * 100);
                    total += price * quantity;

                    const row = body.insertRow();
                    addCell(row, option.dataset.name, 'text-start').append(
                        hiddenInput(`items[${index}][medicine_id]`, id),
                        hiddenInput(`items[${index}][quantity]`, quantity)
                    );
                    addCell(row, quantity, 'text-center');
                    addCell(row, money(price), 'text-end');
                    addCell(row, money(price * quantity), 'text-end');

                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'btn btn-sm btn-outline-danger';
                    button.textContent = 'Quitar';
                    button.addEventListener('click', () => {
                        cart.delete(id);
                        render();
                    });
                    addCell(row, '', 'text-center').append(button);
                    index++;
                });

                if (cart.size === 0) {
                    addCell(body.insertRow(), 'Aún no hay productos agregados.', 'text-center text-muted').colSpan = 5;
                }

                document.getElementById('saleTotal').textContent = money(total);
                saveButton.disabled = cart.size === 0;
            }

            function addItem() {
                errorBox.textContent = '';
                const option = findOption(select.value);
                const quantity = Number(quantityInput.value);

                if (!option) {
                    errorBox.textContent = 'Seleccione un medicamento.';
                    return;
                }
                if (!Number.isInteger(quantity) || quantity < 1) {
                    errorBox.textContent = 'La cantidad debe ser un número entero mayor a 0.';
                    return;
                }
                // Si ya estaba en la tabla, se suman las cantidades
                const newQuantity = (cart.get(option.value) || 0) + quantity;
                if (newQuantity > Number(option.dataset.stock)) {
                    errorBox.textContent = `Stock insuficiente. Disponible: ${option.dataset.stock}.`;
                    return;
                }

                cart.set(option.value, newQuantity);
                select.value = '';
                quantityInput.value = 1;
                render();
            }

            document.getElementById('addItem').addEventListener('click', addItem);

            // Enter en la cantidad agrega el producto en lugar de guardar la venta
            quantityInput.addEventListener('keydown', (event) => {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    addItem();
                }
            });

            // Evita registrar la venta dos veces con un doble clic
            document.getElementById('saleForm').addEventListener('submit', () => {
                saveButton.disabled = true;
            });

            oldItems.forEach((item) => {
                if (findOption(item.medicine_id) && Number(item.quantity) > 0) {
                    cart.set(String(item.medicine_id), Number(item.quantity));
                }
            });
            render();
        })();
    </script>
@endsection
