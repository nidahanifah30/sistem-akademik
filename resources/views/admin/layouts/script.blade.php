<script src="{{ asset('admin/plugins/apexcharts/apexcharts.min.js') }}"></script>
<script src="{{ asset('admin/pages/analytics-index.init.js') }}"></script>
<!-- App js -->
<script src="{{ asset('admin/js/app.js') }}"></script>

<!--Sweet Alert 2-->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- datatable js -->
<script src="{{ asset('admin/plugins/datatables/simple-datatables.js') }}"></script>
<script src="{{ asset('admin/pages/datatable.init.js') }}"></script>

<!-- ui-cards js -->
<script src="{{ asset('admin/plugins/prettify/run_prettify.js') }}"></script>
<script>
    var entityMap = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;',
        '/': '&#x2F;',
        '`': '&#x60;',
        '=': '&#x3D;'
    };
    function escapeHtml (string) {
        return String(string).replace(/[&<>"'`=\/]/g, function (s) {
        return entityMap[s];
        });
    }
        for (e of document.getElementsByClassName('escape')) {
            e.innerHTML = escapeHtml(e.innerHTML).trim();
        }
</script>


