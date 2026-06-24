<!--
  menu-items.blade.php — resources/views/menu/items.blade.php

  SETUP
  ─────
  1. Copy this file to: resources/views/menu/items.blade.php

  2. Add to routes/web.php:
       use App\Http\Controllers\MenuItemController;
       Route::get('/menu',      [MenuItemController::class, 'index']);
       Route::put('/menu/{id}', [MenuItemController::class, 'update']);

  3. Create app/Http/Controllers/MenuItemController.php with:

       namespace App\Http\Controllers;
       use Illuminate\Http\Request;

       class MenuItemController extends Controller
       {
           private function sampleItems(): array
           {
               return [
                   ['id' => 1, 'name' => 'Margherita Pizza', 'price' => 12.99, 'category' => 'food'],
                   ['id' => 2, 'name' => 'Caesar Salad',      'price' =>  9.49, 'category' => 'food'],
                   ['id' => 3, 'name' => 'Iced Americano',    'price' =>  4.50, 'category' => 'beverage'],
                   ['id' => 4, 'name' => 'Mango Smoothie',    'price' =>  5.99, 'category' => 'beverage'],
                   ['id' => 5, 'name' => 'Truffle Fries',     'price' =>  7.25, 'category' => 'food'],
                   ['id' => 6, 'name' => 'Sriracha Sauce',    'price' =>  1.00, 'category' => 'condiment'],
                   ['id' => 7, 'name' => 'Garlic Aioli',      'price' =>  0.75, 'category' => 'condiment'],
                   ['id' => 8, 'name' => 'Sparkling Water',   'price' =>  2.50, 'category' => 'beverage'],
               ];
           }

           public function index()
           {
               return view('menu.items', ['menuItems' => $this->sampleItems()]);
           }

           public function update(Request $request, int $id)
           {
               $validated = $request->validate([
                   'name'     => 'required|string|max:120',
                   'price'    => 'required|numeric|min:0',
                   'category' => 'required|in:food,beverage,condiment',
               ]);
               // MenuItem::findOrFail($id)->update($validated);
               return response()->json(['success' => true, 'item' => array_merge(['id' => $id], $validated)]);
           }
       }
-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>Menu Items</title>

    <!-- Bootstrap 5 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    />
    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    />

    <style>
        /* ── Page chrome ──────────────────────────────────────────── */
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        .page-header {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 60%, #0f3460 100%);
            color: #fff;
            padding: 2rem 0 1.6rem;
            margin-bottom: 2rem;
        }

        .page-header h1 {
            font-size: 1.75rem;
            font-weight: 700;
            letter-spacing: -.3px;
            margin-bottom: .25rem;
        }

        .page-header p {
            font-size: .9rem;
            color: rgba(255,255,255,.6);
            margin: 0;
        }

        /* ── Card / table ─────────────────────────────────────────── */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 16px rgba(0,0,0,.08);
        }

        .table thead th {
            background-color: #1a1a2e;
            color: #e0e0e0;
            font-size: .78rem;
            font-weight: 600;
            letter-spacing: .06em;
            text-transform: uppercase;
            border: none;
            padding: .85rem 1rem;
        }

        .table tbody tr {
            cursor: pointer;
            transition: background-color .15s, transform .1s;
            border-bottom: 1px solid #eef0f2;
        }

        .table tbody tr:last-child {
            border-bottom: none;
        }

        .table tbody tr:hover {
            background-color: #eef3ff;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(0,0,0,.06);
            position: relative;
            z-index: 1;
        }

        .table tbody td {
            vertical-align: middle;
            padding: .85rem 1rem;
            font-size: .92rem;
            color: #2d2d2d;
        }

        .id-badge {
            display: inline-block;
            background: #e9ecef;
            color: #495057;
            border-radius: 6px;
            padding: .15rem .55rem;
            font-size: .78rem;
            font-weight: 600;
            font-family: 'Courier New', monospace;
        }

        /* ── Category pills ───────────────────────────────────────── */
        .category-pill {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            border-radius: 20px;
            padding: .25rem .75rem;
            font-size: .78rem;
            font-weight: 600;
            letter-spacing: .02em;
        }

        .pill-food      { background: #d1fae5; color: #065f46; }
        .pill-beverage  { background: #dbeafe; color: #1e40af; }
        .pill-condiment { background: #fef3c7; color: #92400e; }

        /* ── Edit hint ────────────────────────────────────────────── */
        .edit-hint {
            color: #adb5bd;
            font-size: .8rem;
        }

        /* ── Modal ────────────────────────────────────────────────── */
        .modal-header {
            background: linear-gradient(135deg, #1a1a2e, #0f3460);
            color: #fff;
            border-radius: 10px 10px 0 0;
        }

        .modal-header .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }

        .modal-title {
            font-weight: 700;
            font-size: 1.05rem;
        }

        .modal-content {
            border: none;
            border-radius: 12px;
            overflow: hidden;
        }

        .form-label {
            font-weight: 600;
            font-size: .85rem;
            color: #374151;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #0f3460;
            box-shadow: 0 0 0 .2rem rgba(15,52,96,.2);
        }

        .btn-save {
            background: linear-gradient(135deg, #1a1a2e, #0f3460);
            color: #fff;
            border: none;
            font-weight: 600;
        }

        .btn-save:hover {
            background: linear-gradient(135deg, #0f3460, #1a1a2e);
            color: #fff;
        }

        /* ── Toast ────────────────────────────────────────────────── */
        #toast-container {
            position: fixed;
            bottom: 1.5rem;
            right: 1.5rem;
            z-index: 1100;
        }

        /* ── Search bar ───────────────────────────────────────────── */
        .search-wrapper {
            position: relative;
        }

        .search-wrapper .bi-search {
            position: absolute;
            left: .85rem;
            top: 50%;
            transform: translateY(-50%);
            color: #adb5bd;
        }

        .search-wrapper input {
            padding-left: 2.25rem;
        }
    </style>
</head>
<body>

    {{-- ── Page header ─────────────────────────────────────────────────── --}}
    <div class="page-header">
        <div class="container">
            <h1><i class="bi bi-journal-richtext me-2"></i>Menu Items</h1>
            <p>Click any row to edit the item's details.</p>
        </div>
    </div>

    {{-- ── Main content ────────────────────────────────────────────────── --}}
    <div class="container mb-5">

        {{-- Toolbar --}}
        <div class="d-flex justify-content-between align-items-center mb-3 gap-2 flex-wrap">
            <div class="search-wrapper flex-grow-1" style="max-width:320px">
                <i class="bi bi-search"></i>
                <input
                    type="text"
                    id="searchInput"
                    class="form-control form-control-sm"
                    placeholder="Search items…"
                />
            </div>
            <div class="text-muted small">
                <span id="rowCount">{{ count($menuItems) }}</span> items
            </div>
        </div>

        {{-- Table card --}}
        <div class="card">
            <div class="table-responsive">
                <table class="table mb-0" id="menuTable">
                    <thead>
                        <tr>
                            <th style="width:90px">ID</th>
                            <th>Item Name</th>
                            <th style="width:120px">Price</th>
                            <th style="width:150px">Category</th>
                            <th style="width:60px" class="text-center edit-hint">Edit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($menuItems as $item)
                        <tr
                            class="menu-row"
                            data-id="{{ $item->id }}"
                            data-name="{{ $item->name }}"
                            data-price="{{ $item->price }}"
                            data-category="{{ $item->category }}"
                            title="Click to edit"
                        >
                            <td><span class="id-badge">#{{ $item->id }}</span></td>
                            <td class="fw-semibold item-name">{{ $item->name }}</td>
                            <td class="item-price">₱{{ number_format($item->price, 2) }}</td>
                            <td>
                                @php
                                    $pillClass = match($item->category) {
                                        'food'      => 'pill-food',
                                        'beverage'  => 'pill-beverage',
                                        'condiment' => 'pill-condiment',
                                        default     => '',
                                    };
                                    $pillIcon = match($item->category) {
                                        'food'      => 'bi-egg-fried',
                                        'beverage'  => 'bi-cup-straw',
                                        'condiment' => 'bi-droplet-half',
                                        default     => 'bi-tag',
                                    };
                                @endphp
                                <span class="category-pill {{ $pillClass }} item-category-display" data-raw="{{ $item->category }}">
                                    <i class="bi {{ $pillIcon }}"></i>
                                    {{ ucfirst($item->category) }}
                                </span>
                            </td>
                            <td class="text-center edit-hint">
                                <i class="bi bi-pencil-square"></i>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- ── Edit Modal ───────────────────────────────────────────────────── --}}
    <div
        class="modal fade"
        id="editModal"
        tabindex="-1"
        aria-labelledby="editModalLabel"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">
                        <i class="bi bi-pencil-square me-2"></i>Edit Menu Item
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4">
                    <input type="hidden" id="editId" />

                    <div class="mb-3">
                        <label for="editName" class="form-label">Item Name</label>
                        <input
                            type="text"
                            class="form-control"
                            id="editName"
                            placeholder="e.g. Margherita Pizza"
                            maxlength="120"
                            required
                        />
                        <div class="invalid-feedback">Name is required.</div>
                    </div>

                    <div class="mb-3">
                        <label for="editPrice" class="form-label">Price (₱)</label>
                        <div class="input-group">
                            <span class="input-group-text">₱</span>
                            <input
                                type="number"
                                class="form-control"
                                id="editPrice"
                                step="0.01"
                                min="0"
                                placeholder="0.00"
                                required
                            />
                        </div>
                        <div class="invalid-feedback">Enter a valid price (≥ 0).</div>
                    </div>

                    <div class="mb-1">
                        <label for="editCategory" class="form-label">Category</label>
                        <select class="form-select" id="editCategory" required>
                            <option value="" disabled>Select a category…</option>
                            <option value="food">🍳 Food</option>
                            <option value="beverage">🥤 Beverage</option>
                            <option value="condiment">🫙 Condiment</option>
                        </select>
                        <div class="invalid-feedback">Please select a category.</div>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-save px-4" id="saveBtn">
                        <span id="saveBtnSpinner" class="spinner-border spinner-border-sm me-1 d-none" role="status"></span>
                        Save Changes
                    </button>
                </div>

            </div>
        </div>
    </div>

    {{-- ── Toast ────────────────────────────────────────────────────────── --}}
    <div id="toast-container">
        <div
            id="saveToast"
            class="toast align-items-center text-bg-success border-0"
            role="alert"
            aria-live="assertive"
            aria-atomic="true"
        >
            <div class="d-flex">
                <div class="toast-body fw-semibold">
                    <i class="bi bi-check-circle-fill me-1"></i>
                    <span id="toastMsg">Item saved successfully.</span>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>

    {{-- Bootstrap 5 JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    (() => {
        'use strict';

        // ── Category helpers ──────────────────────────────────────────────
        const PILL_CLASSES = {
            food:      'pill-food',
            beverage:  'pill-beverage',
            condiment: 'pill-condiment',
        };
        const PILL_ICONS = {
            food:      'bi-egg-fried',
            beverage:  'bi-cup-straw',
            condiment: 'bi-droplet-half',
        };

        // ── DOM refs ──────────────────────────────────────────────────────
        const editModal   = new bootstrap.Modal(document.getElementById('editModal'));
        const saveToast   = new bootstrap.Toast(document.getElementById('saveToast'), { delay: 3000 });
        const editId      = document.getElementById('editId');
        const editName    = document.getElementById('editName');
        const editPrice   = document.getElementById('editPrice');
        const editCategory= document.getElementById('editCategory');
        const saveBtn     = document.getElementById('saveBtn');
        const spinner     = document.getElementById('saveBtnSpinner');
        const searchInput = document.getElementById('searchInput');
        const rowCount    = document.getElementById('rowCount');

        // ── Open modal on row click ───────────────────────────────────────
        document.querySelectorAll('.menu-row').forEach(row => {
            row.addEventListener('click', () => {
                editId.value        = row.dataset.id;
                editName.value      = row.dataset.name;
                editPrice.value     = row.dataset.price;
                editCategory.value  = row.dataset.category;

                // Clear any previous validation state
                [editName, editPrice, editCategory].forEach(el => el.classList.remove('is-invalid'));

                document.getElementById('editModalLabel').innerHTML =
                    `<i class="bi bi-pencil-square me-2"></i>Edit — ${row.dataset.name}`;

                editModal.show();
            });
        });

        // ── Validate ──────────────────────────────────────────────────────
        function validate() {
            let ok = true;

            if (!editName.value.trim()) {
                editName.classList.add('is-invalid'); ok = false;
            } else {
                editName.classList.remove('is-invalid');
            }

            const price = parseFloat(editPrice.value);
            if (isNaN(price) || price < 0) {
                editPrice.classList.add('is-invalid'); ok = false;
            } else {
                editPrice.classList.remove('is-invalid');
            }

            if (!editCategory.value) {
                editCategory.classList.add('is-invalid'); ok = false;
            } else {
                editCategory.classList.remove('is-invalid');
            }

            return ok;
        }

        // ── Save ──────────────────────────────────────────────────────────
        saveBtn.addEventListener('click', async () => {
            if (!validate()) return;

            const id       = editId.value;
            const name     = editName.value.trim();
            const price    = parseFloat(editPrice.value);
            const category = editCategory.value;

            // Show spinner
            spinner.classList.remove('d-none');
            saveBtn.disabled = true;

            try {
                const response = await fetch(`/menu/${id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type':  'application/json',
                        'Accept':        'application/json',
                        'X-CSRF-TOKEN':  document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ name, price, category }),
                });

                if (!response.ok) throw new Error(`Server error: ${response.status}`);

                // ── Update the table row in-place ─────────────────────────
                const row = document.querySelector(`.menu-row[data-id="${id}"]`);
                row.dataset.name     = name;
                row.dataset.price    = price;
                row.dataset.category = category;

                row.querySelector('.item-name').textContent  = name;
                row.querySelector('.item-price').textContent =
                    '₱' + price.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');

                const pill = row.querySelector('.item-category-display');
                pill.className = `category-pill ${PILL_CLASSES[category]} item-category-display`;
                pill.dataset.raw = category;
                pill.innerHTML =
                    `<i class="bi ${PILL_ICONS[category]}"></i> ${category.charAt(0).toUpperCase() + category.slice(1)}`;

                // ── Toast + close modal ───────────────────────────────────
                document.getElementById('toastMsg').textContent = `"${name}" saved successfully.`;
                saveToast.show();
                editModal.hide();

            } catch (err) {
                console.error(err);

                // Graceful offline fallback: still update the UI
                const row = document.querySelector(`.menu-row[data-id="${id}"]`);
                if (row) {
                    row.dataset.name     = name;
                    row.dataset.price    = price;
                    row.dataset.category = category;
                    row.querySelector('.item-name').textContent  = name;
                    row.querySelector('.item-price').textContent = '₱' + price.toFixed(2);
                    const pill = row.querySelector('.item-category-display');
                    pill.className = `category-pill ${PILL_CLASSES[category]} item-category-display`;
                    pill.innerHTML = `<i class="bi ${PILL_ICONS[category]}"></i> ${category.charAt(0).toUpperCase() + category.slice(1)}`;
                }
                document.getElementById('toastMsg').textContent = `"${name}" updated (offline mode).`;
                document.getElementById('saveToast').classList.replace('text-bg-success', 'text-bg-warning');
                saveToast.show();
                editModal.hide();
            } finally {
                spinner.classList.add('d-none');
                saveBtn.disabled = false;
            }
        });

        // ── Search / filter ───────────────────────────────────────────────
        searchInput.addEventListener('input', () => {
            const query = searchInput.value.toLowerCase();
            let visible = 0;
            document.querySelectorAll('.menu-row').forEach(row => {
                const match =
                    row.dataset.name.toLowerCase().includes(query) ||
                    row.dataset.category.toLowerCase().includes(query) ||
                    row.dataset.id.includes(query);
                row.style.display = match ? '' : 'none';
                if (match) visible++;
            });
            rowCount.textContent = visible;
        });
    })();
    </script>

</body>
</html>