@extends('templates.layoutApp')
@push('style')
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/css/tabulator_bootstrap5.min.css"
      crossorigin="anonymous"
    />
@endpush
@section('content')
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Products List</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Products</li>
                  </ol>
                </nav>
              </div>
            </div>
          </div>
        </div>
        <div class="app-content">
          <div class="container-fluid">
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createProductModal">
                      <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>
                      PRODUCT
                    </button>

                    <div class="card-tools">
                      <div class="input-group input-group-sm">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input id="table-filter" type="text" class="form-control" placeholder="Filter rows...">
                      </div>
                    </div>
                  </div>
                  <div class="card-body">
                <div class="d-flex gap-2 mb-3">
                  <button id="export-csv" type="button" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-filetype-csv me-1" aria-hidden="true"></i>
                    Export CSV
                  </button>
                  <button id="export-json" type="button" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-filetype-json me-1" aria-hidden="true"></i>
                    Export JSON
                  </button>
                  <button id="print-table" type="button" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-printer me-1" aria-hidden="true"></i>
                    Print
                  </button>
                </div>
                <div id="product-table" aria-label="Products"></div>
                <div
                  id="table-pagination"
                  class="d-flex flex-wrap gap-2 justify-content-end mt-2"
                ></div>
              </div>
                  <div class="card-footer">The footer of the card</div>
                </div>
              </div>
            </div>
          </div>
        </div>
@endsection

@section('modal')
  @include('products.modal')
@endsection

@push('script')
    <script
      src="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/js/tabulator.min.js"
      crossorigin="anonymous"
    ></script>
    <script>
      let table;

      function deleteProduct(id) {
        if (confirm('Yakin ingin menghapus produk ini?')) {
          fetch("{{ url('products') }}/" + id, {
            method: 'DELETE',
            headers: {
              'X-CSRF-TOKEN': '{{ csrf_token() }}',
              'Content-Type': 'application/json',
              'Accept': 'application/json'
            }
          })
          .then(res => res.json())
          .then(data => {
            if (data.success) {
              if (table) {
                table.setData("{{ route('products.api') }}");
              }
            } else {
              alert('Gagal menghapus data.');
            }
          })
          .catch(err => {
            console.error(err);
            alert('Terjadi kesalahan saat menghapus data.');
          });
        }
      }

      document.addEventListener('DOMContentLoaded', () => {

        table = new Tabulator('#product-table', {
          ajaxURL: "{{ route('products.api') }}",
          layout: "fitColumns",
          filterMode: "local",
          pagination: "local",
          paginationElement: document.getElementById('table-pagination'),
          paginationSize: 10,
          paginationSizeSelector: [10, 25, 50, 100],
          movableColumns: true,
          columns: [{
              title: 'ID',
              field: 'id',
              width: 80,
              headerSort: true
            },
            {
              title: 'Product Name',
              field: 'name',
            },
            {
              title: 'Price',
              field: 'price',
            },
            {
              title: 'Stock',
              field: 'stock',
              width: 120,
            },
            {
              title: 'Aksi',
              field: 'id',
              formatter: function(cell) {
                var id = cell.getValue();
                var editUrl = "{{ url('products') }}/" + id + "/edit";

                return `
                  <a href="${editUrl}" class="btn btn-sm btn-success">Edit</a>
                  <button type="button" onclick="deleteProduct(${id})" class="btn btn-sm btn-danger">Hapus</button>
                `;
              },
              headerSort: false,
              borderless: true,
              width: 200,
              hozAlign: 'center',
            },
          ],
        });

        table.on('tableBuilt', () => {
          const grid = document.getElementById('product-table');
          grid.removeAttribute('aria-owns');
          grid.querySelector('.tabulator-tableholder').setAttribute('role', 'rowgroup');
          grid.querySelector('.tabulator-table').setAttribute('role', 'presentation');
        });

        table.on('renderComplete', () => {
          document.querySelectorAll('#table-pagination button').forEach((button) => {
            button.classList.add('btn', 'btn-sm', 'btn-outline-secondary');
          });
        });

        document.getElementById('table-filter').addEventListener('input', (e) => {
          const value = e.target.value;
          if (value) {
            table.setFilter([
              {
                field: 'name',
                type: 'like',
                value: value
              },
            ]);
          } else {
            table.clearFilter();
          }
        });

        document
          .getElementById('export-csv')
          .addEventListener('click', () => table.download('csv', 'products.csv'));
        document
          .getElementById('export-json')
          .addEventListener('click', () => table.download('json', 'products.json'));
        document
          .getElementById('print-table')
          .addEventListener('click', () => table.print(false, true));
      });
    </script>
@endpush
