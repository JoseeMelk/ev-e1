@extends('layouts.app')

@section('title', 'Gestión de Productos')

@section('content')

    {{-- Navbar --}}
    <nav class="navbar navbar-dark bg-primary px-3">
        <span class="navbar-brand mb-0 h1">
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                class="me-2" style="vertical-align:-.2em">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M20 7H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 3H8a2 2 0 00-2 2v2h12V5a2 2 0 00-2-2z" />
            </svg>
            Panel de Productos
        </span>
    </nav>

    <div class="container-xl py-4">

        {{-- Flash banners --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                        clip-rule="evenodd" />
                </svg>
                {{ session('success') }}
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Stats --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted small text-uppercase fw-semibold mb-1"
                            style="font-size:.7rem;letter-spacing:.05em">Total Productos</p>
                        <p class="fs-3 fw-bold text-primary mb-0">{{ $products->count() }}</p>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted small text-uppercase fw-semibold mb-1"
                            style="font-size:.7rem;letter-spacing:.05em">Activos</p>
                        <p class="fs-3 fw-bold text-success mb-0">{{ $products->where('activo', true)->count() }}</p>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted small text-uppercase fw-semibold mb-1"
                            style="font-size:.7rem;letter-spacing:.05em">Stock Bajo (≤5)</p>
                        <p class="fs-3 fw-bold text-warning mb-0">{{ $products->where('stock', '<=', 5)->count() }}</p>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted small text-uppercase fw-semibold mb-1"
                            style="font-size:.7rem;letter-spacing:.05em">Categorías</p>
                        <p class="fs-3 fw-bold text-secondary mb-0">{{ $products->pluck('categoria')->unique()->count() }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Toolbar --}}
        <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
            <div class="input-group" style="max-width:320px">
                <span class="input-group-text bg-white">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.35-4.35" />
                    </svg>
                </span>
                <input type="text" id="searchInput" class="form-control" placeholder="Buscar nombre, SKU, categoría…">
            </div>

            <select id="filterCategoria" class="form-select" style="max-width:200px">
                <option value="">Todas las categorías</option>
                @foreach ($products->pluck('categoria')->unique()->sort() as $cat)
                    <option value="{{ strtolower($cat) }}">{{ $cat }}</option>
                @endforeach
            </select>

            <select id="filterActivo" class="form-select" style="max-width:160px">
                <option value="">Todos los estados</option>
                <option value="1">Activo</option>
                <option value="0">Inactivo</option>
            </select>

            <div class="ms-auto d-flex gap-2">
                <button class="btn btn-outline-secondary" id="btnExport">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2" class="me-1">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Exportar
                </button>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreate">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2.5" class="me-1">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Nuevo Producto
                </button>
            </div>
        </div>

        {{-- Table --}}
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="sortable" data-col="nombre" style="cursor:pointer">Nombre <span
                                    class="sort-icon text-muted">↕</span></th>
                            <th class="sortable" data-col="sku" style="cursor:pointer">SKU <span
                                    class="sort-icon text-muted">↕</span></th>
                            <th class="sortable" data-col="categoria" style="cursor:pointer">Categoría <span
                                    class="sort-icon text-muted">↕</span></th>
                            <th class="sortable text-end" data-col="precio" style="cursor:pointer">Precio <span
                                    class="sort-icon text-muted">↕</span></th>
                            <th class="sortable text-end" data-col="stock" style="cursor:pointer">Stock <span
                                    class="sort-icon text-muted">↕</span></th>
                            <th class="sortable" data-col="activo" style="cursor:pointer">Estado <span
                                    class="sort-icon text-muted">↕</span></th>
                            <th class="sortable" data-col="fecha" style="cursor:pointer">Fecha <span
                                    class="sort-icon text-muted">↕</span></th>
                            <th class="text-center" style="width:90px">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        @forelse($products as $product)
                            <tr data-nombre="{{ strtolower($product->nombre) }}"
                                data-sku="{{ strtolower($product->sku) }}"
                                data-categoria="{{ strtolower($product->categoria) }}"
                                data-activo="{{ $product->activo ? '1' : '0' }}" data-precio="{{ $product->precio }}"
                                data-stock="{{ $product->stock }}"
                                data-fecha="{{ $product->fecha_registro?->format('Y-m-d') ?? '' }}">
                                <td class="fw-semibold">{{ $product->nombre }}</td>
                                <td><code class="text-secondary">{{ $product->sku }}</code></td>
                                <td><span
                                        class="badge text-bg-primary bg-opacity-10 text-primary fw-semibold">{{ $product->categoria }}</span>
                                </td>
                                <td class="text-end fw-semibold">${{ number_format($product->precio, 2) }}</td>
                                <td class="text-end">
                                    <span class="{{ $product->stock <= 5 ? 'text-warning fw-bold' : '' }}">
                                        {{ $product->stock }}
                                    </span>
                                </td>
                                <td>
                                    @if ($product->activo)
                                        <span class="badge text-bg-success">Activo</span>
                                    @else
                                        <span class="badge text-bg-danger">Inactivo</span>
                                    @endif
                                </td>
                                <td class="text-muted small">{{ $product->fecha_registro?->format('d/m/Y') ?? '—' }}</td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-primary me-1" title="Editar"
                                        onclick="openEdit({
                                    id:        {{ $product->id }},
                                    nombre:    '{{ addslashes($product->nombre) }}',
                                    sku:       '{{ addslashes($product->sku) }}',
                                    categoria: '{{ addslashes($product->categoria) }}',
                                    precio:    '{{ $product->precio }}',
                                    stock:     {{ $product->stock }},
                                    activo:    {{ $product->activo ? 'true' : 'false' }}
                                })">
                                        <svg width="13" height="13" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" title="Eliminar"
                                        onclick="confirmDelete({{ $product->id }}, '{{ addslashes($product->nombre) }}')">
                                        <svg width="13" height="13" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                    <form id="del-{{ $product->id }}"
                                        action="{{ route('products.destroy', $product) }}" method="POST"
                                        class="d-none">
                                        @csrf @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr id="staticEmpty">
                                <td colspan="8" class="text-center text-muted py-5">
                                    <svg width="40" height="40" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="1.5"
                                        class="d-block mx-auto mb-2 text-muted opacity-25">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M20 7H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M16 3H8a2 2 0 00-2 2v2h12V5a2 2 0 00-2-2z" />
                                    </svg>
                                    No hay productos registrados aún.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="card-footer bg-white d-flex align-items-center justify-content-between py-2">
                <span class="text-muted small" id="pag-info"></span>
                <nav>
                    <ul class="pagination pagination-sm mb-0" id="pag-btns"></ul>
                </nav>
            </div>
        </div>

    </div>{{-- /container --}}


    {{-- ══════════ MODAL CREAR ══════════ --}}
    <div class="modal fade" id="modalCreate" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Nuevo Producto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('products.store') }}" method="POST" novalidate id="formCreate">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold">Nombre <span class="text-danger">*</span></label>
                                <input type="text" name="nombre"
                                    class="form-control @error('nombre') is-invalid @enderror"
                                    placeholder="Ej. Laptop Dell XPS 13" maxlength="150" value="{{ old('nombre') }}">
                                @error('nombre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">SKU <span class="text-danger">*</span></label>
                                <input type="text" name="sku"
                                    class="form-control font-monospace @error('sku') is-invalid @enderror"
                                    placeholder="Ej. LAP-DELL-001" maxlength="50" value="{{ old('sku') }}">
                                @error('sku')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Categoría <span class="text-danger">*</span></label>
                                <input type="text" name="categoria"
                                    class="form-control @error('categoria') is-invalid @enderror"
                                    placeholder="Ej. Electrónica" maxlength="100" value="{{ old('categoria') }}"
                                    list="categorias-list">
                                <datalist id="categorias-list">
                                    @foreach ($products->pluck('categoria')->unique()->sort() as $cat)
                                        <option value="{{ $cat }}">
                                    @endforeach
                                </datalist>
                                @error('categoria')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Precio <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" name="precio" step="0.01" min="0" max="999999.99"
                                        class="form-control @error('precio') is-invalid @enderror" placeholder="0.00"
                                        value="{{ old('precio') }}">
                                    @error('precio')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Stock <span class="text-danger">*</span></label>
                                <input type="number" name="stock" min="0"
                                    class="form-control @error('stock') is-invalid @enderror" placeholder="0"
                                    value="{{ old('stock') }}">
                                @error('stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="activo" id="activo-create"
                                        value="1" {{ old('activo', true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="activo-create">Producto activo</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar Producto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    {{-- ══════════ MODAL EDITAR ══════════ --}}
    <div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Editar Producto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formEdit" method="POST" novalidate>
                    @csrf @method('PUT')
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold">Nombre</label>
                                <input type="text" name="nombre" id="edit-nombre" class="form-control"
                                    maxlength="150">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">SKU</label>
                                <input type="text" name="sku" id="edit-sku" class="form-control font-monospace"
                                    maxlength="50">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Categoría</label>
                                <input type="text" name="categoria" id="edit-categoria" class="form-control"
                                    maxlength="100" list="categorias-list">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Precio</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" name="precio" id="edit-precio" step="0.01" min="0"
                                        class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Stock</label>
                                <input type="number" name="stock" id="edit-stock" min="0"
                                    class="form-control">
                            </div>
                            <div class="col-12">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="activo" id="edit-activo"
                                        value="1">
                                    <label class="form-check-label" for="edit-activo">Producto activo</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        /* ── Edit modal ── */
        function openEdit(p) {
            document.getElementById('formEdit').action = `/products/${p.id}`;
            document.getElementById('edit-nombre').value = p.nombre;
            document.getElementById('edit-sku').value = p.sku;
            document.getElementById('edit-categoria').value = p.categoria;
            document.getElementById('edit-precio').value = p.precio;
            document.getElementById('edit-stock').value = p.stock;
            document.getElementById('edit-activo').checked = p.activo;
            new bootstrap.Modal(document.getElementById('modalEdit')).show();
        }

        /* ── Delete confirm ── */
        function confirmDelete(id, nombre) {
            Swal.fire({
                title: '¿Eliminar producto?',
                html: `Esta acción no se puede deshacer.<br><strong>${nombre}</strong> será eliminado permanentemente.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                reverseButtons: true,
            }).then(r => {
                if (r.isConfirmed) document.getElementById(`del-${id}`).submit();
            });
        }

        /* ── Flash SWALs ── */
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: '¡Listo!',
                text: '{{ session('success') }}',
                timer: 2500,
                showConfirmButton: false
            });
        @endif
        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: '{{ session('error') }}'
            });
        @endif

        /* ── Re-open create modal on validation error ── */
        @if ($errors->any())
            document.addEventListener('DOMContentLoaded', () => {
                new bootstrap.Modal(document.getElementById('modalCreate')).show();
            });
        @endif

        /* ── Table: search, filter, sort, pagination ── */
        const PAGE_SIZE = 10;
        let rows = [],
            sortCol = null,
            sortAsc = true,
            currentPage = 1;

        function getFiltered() {
            const s = document.getElementById('searchInput').value.toLowerCase().trim();
            const cat = document.getElementById('filterCategoria').value;
            const est = document.getElementById('filterActivo').value;
            return rows.filter(r =>
                (!s || r.dataset.nombre.includes(s) || r.dataset.sku.includes(s) || r.dataset.categoria.includes(s)) &&
                (!cat || r.dataset.categoria === cat) &&
                (est === '' || r.dataset.activo === est)
            );
        }

        function getSorted(list) {
            if (!sortCol) return list;
            return [...list].sort((a, b) => {
                let va = a.dataset[sortCol] ?? '',
                    vb = b.dataset[sortCol] ?? '';
                if (!isNaN(va) && !isNaN(vb)) {
                    va = parseFloat(va);
                    vb = parseFloat(vb);
                }
                return sortAsc ? (va < vb ? -1 : va > vb ? 1 : 0) : (va > vb ? -1 : va < vb ? 1 : 0);
            });
        }

        function renderPage() {
            const filtered = getSorted(getFiltered());
            const total = filtered.length;
            const pages = Math.max(1, Math.ceil(total / PAGE_SIZE));
            currentPage = Math.min(currentPage, pages);
            const start = (currentPage - 1) * PAGE_SIZE;

            rows.forEach(r => r.style.display = 'none');
            filtered.slice(start, start + PAGE_SIZE).forEach(r => r.style.display = '');

            // dynamic empty row
            let emptyRow = document.getElementById('dynEmpty');
            if (total === 0) {
                if (!emptyRow) {
                    emptyRow = document.createElement('tr');
                    emptyRow.id = 'dynEmpty';
                    emptyRow.innerHTML =
                        `<td colspan="8" class="text-center text-muted py-4">No se encontraron productos.</td>`;
                    document.getElementById('tableBody').appendChild(emptyRow);
                }
                emptyRow.style.display = '';
            } else {
                if (emptyRow) emptyRow.style.display = 'none';
            }

            // info text
            document.getElementById('pag-info').textContent =
                total === 0 ? 'Sin resultados' :
                `Mostrando ${start + 1}–${Math.min(start + PAGE_SIZE, total)} de ${total}`;

            // pagination
            const ul = document.getElementById('pag-btns');
            ul.innerHTML = '';

            const mkLi = (label, page, disabled, active) => {
                const li = document.createElement('li');
                li.className = `page-item${disabled ? ' disabled' : ''}${active ? ' active' : ''}`;
                const a = document.createElement('a');
                a.className = 'page-link';
                a.href = '#';
                a.innerHTML = label;
                if (!disabled) a.addEventListener('click', e => {
                    e.preventDefault();
                    currentPage = page;
                    renderPage();
                });
                li.appendChild(a);
                return li;
            };

            ul.appendChild(mkLi('&laquo;', currentPage - 1, currentPage === 1));

            let startP = Math.max(1, currentPage - 2);
            let endP = Math.min(pages, startP + 4);
            if (endP - startP < 4) startP = Math.max(1, endP - 4);
            for (let p = startP; p <= endP; p++) ul.appendChild(mkLi(p, p, false, p === currentPage));

            ul.appendChild(mkLi('&raquo;', currentPage + 1, currentPage === pages));
        }

        // Sorting
        document.querySelectorAll('th.sortable').forEach(th => {
            th.addEventListener('click', () => {
                const col = th.dataset.col;
                sortAsc = sortCol === col ? !sortAsc : true;
                sortCol = col;
                document.querySelectorAll('th.sortable .sort-icon').forEach(i => i.textContent = '↕');
                th.querySelector('.sort-icon').textContent = sortAsc ? '↑' : '↓';
                currentPage = 1;
                renderPage();
            });
        });

        // Filters
        ['searchInput', 'filterCategoria', 'filterActivo'].forEach(id =>
            document.getElementById(id).addEventListener('input', () => {
                currentPage = 1;
                renderPage();
            })
        );

        /* ── Export CSV ── */
        document.getElementById('btnExport').addEventListener('click', () => {
            const filtered = getSorted(getFiltered());
            if (!filtered.length) {
                Swal.fire({
                    icon: 'info',
                    title: 'Sin datos',
                    text: 'No hay productos para exportar con los filtros actuales.'
                });
                return;
            }
            const BOM = '\uFEFF';
            const heads = ['Nombre', 'SKU', 'Categoría', 'Precio', 'Stock', 'Estado', 'Fecha Registro'];
            const lines = [heads.join(',')];
            filtered.forEach(r => {
                const tds = r.querySelectorAll('td');
                lines.push([
                    `"${tds[0].innerText.trim().replace(/"/g,'""')}"`,
                    `"${tds[1].innerText.trim()}"`,
                    `"${tds[2].innerText.trim()}"`,
                    tds[3].innerText.replace('$', '').replace(/,/g, '').trim(),
                    tds[4].innerText.trim(),
                    `"${tds[5].innerText.trim()}"`,
                    tds[6].innerText.trim(),
                ].join(','));
            });
            const a = document.createElement('a');
            a.href = URL.createObjectURL(new Blob([BOM + lines.join('\n')], {
                type: 'text/csv;charset=utf-8;'
            }));
            a.download = `productos_${new Date().toISOString().slice(0,10)}.csv`;
            a.click();
            Swal.fire({
                icon: 'success',
                title: 'Exportado',
                text: `${filtered.length} productos exportados.`,
                timer: 2000,
                showConfirmButton: false
            });
        });

        /* ── Init ── */
        document.addEventListener('DOMContentLoaded', () => {
            rows = Array.from(document.querySelectorAll('#tableBody tr[data-nombre]'));
            renderPage();
        });
    </script>
@endpush
