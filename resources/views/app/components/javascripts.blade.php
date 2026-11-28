<!-- Core -->
<script src="https://code.jquery.com/jquery-4.1.0.min.js"
    integrity="sha384-UGSi5euAzE1p4sK41+yKs3vtdPcidmaW6fY2NUITZkjIPyMVUUYB/BV4A5Oa8uu2" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
<script src="{{ asset('vendor/sb-admin-2/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
<script src="{{ asset('vendor/sb-admin-2/js/sb-admin-2.min.js') }}"></script>

<!-- Charts -->
<script src="{{ asset('vendor/sb-admin-2/vendor/chart.js/Chart.min.js') }}"></script>

<!-- DataTables -->
<script src="https://cdn.jsdelivr.net/npm/moment@2.31.0/min/moment.min.js"
    integrity="sha384-BNUDfwW0tJtM81jZSBjQbvwu8Q9HIkAkYK8a/s2cAwKv0A4ys7sbOlFY+zQda78e" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net@3.1.6/js/dataTables.min.js"
    integrity="sha384-rVfYp8STHLI/DT3kKVVklJV5zZ6ftcylQbUjoULxlqrbHGJeZe9YcPLFMm10o2iM" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-bs5@3.1.6/js/dataTables.bootstrap5.min.js"
    integrity="sha384-2JCJ65zPWIsFF9Flk2ZSwukEbtRkZygX6+sTerFFqbL7dwPDVsMf2FR3r3XDAub0" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-fixedcolumns@6.1.2/js/dataTables.fixedColumns.min.js"
    integrity="sha384-K73Pb6/XuYR4gsywYV6gAVqwNP1LvyOlzcoaACz361Pn6kawa9OI8hwiewowx0Hy" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-datetime@2.2.0/dist/dataTables.dateTime.min.js"
    integrity="sha384-RFMxP2UJLN1fbJMfxN0960aqY1vdak17RbFPTvieorooofNY4aGwvYps5+n6CACE" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/jszip@3.10.2/dist/jszip.min.js"
    integrity="sha384-DdGlNq+wVXAn83gXqwyeFHB7iyXy6L0rLrNzgDmhKWPjiJLg9vj6qosYmZmkMfQ+" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/pdfmake@0.3.15/build/pdfmake.min.js"
    integrity="sha384-lJjkNYQHjhYWjPQ1J+VRmUWLHQmI3rSWm4a1O5DgTZE9pnOWGEIZrB1+6CPiCBO4" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/pdfmake@0.3.15/build/vfs_fonts.js"
    integrity="sha384-9S7Ilxk6Bury0z1E97Cu5/6L5cbtrw+G107/510IFVp+yr3HL03mhYwvDqMVryit" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-buttons@4.1.4/js/dataTables.buttons.min.js"
    integrity="sha384-RlrRYdhbKJjszH4xMfbJwGszbO+bM6ptOYW1lqORYh+g2JZaxA8D+CwxSVq/zyi+" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-buttons-bs5@4.1.4/js/buttons.bootstrap5.min.js"
    integrity="sha384-hHInxvsn5D3K6vnAgjuiSpnXcnLKxNnMDzSqfgEIbLWrwbx+hG5C+wBEGARfUeSU" crossorigin="anonymous"></script>

<!-- SweetAlert 2 (validation messages & delete confirmation) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.26.26/dist/sweetalert2.all.min.js"
    integrity="sha384-YSynQEAHJheMtXcWX0UbcX9moVoO5lqUapIunmQ0nJIYuYW3CdpHh4ckF/Loiasx" crossorigin="anonymous"></script>
<script>
    // Konfirmasi hapus: tombol .btn-delete berada di dalam form DELETE (CSRF-protected).
    $(document).on('click', '.btn-delete', function (event) {
        event.preventDefault();
        const form = $(this).closest('form');
        Swal.fire({
            title: 'Anda yakin?',
            text: 'Data akan dihapus permanen!',
            icon: 'warning',
            showCancelButton: true,
            cancelButtonText: 'Batal',
            confirmButtonText: 'Hapus'
        }).then((result) => {
            if (result.isConfirmed) {
                form.trigger('submit');
            }
        });
    });
</script>
@yield('javascript')
