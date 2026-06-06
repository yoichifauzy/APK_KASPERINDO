</div>
<!--   Core JS Files   -->
<script src="../assets/js/core/jquery-3.7.1.min.js"></script>
<script src="../assets/js/core/popper.min.js"></script>
<script src="../assets/js/core/bootstrap.min.js"></script>

<!-- jQuery Scrollbar -->
<script src="../assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

<!-- Chart JS -->
<script src="../assets/js/plugin/chart.js/chart.min.js"></script>

<!-- jQuery Sparkline -->
<script src="../assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

<!-- Chart Circle -->
<script src="../assets/js/plugin/chart-circle/circles.min.js"></script>

<!-- Datatables -->
<script src="../assets/js/plugin/datatables/datatables.min.js"></script>

<!-- Bootstrap Notify -->
<script src="../assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>

<!-- Sweet Alert -->
<script src="../assets/js/plugin/sweetalert/sweetalert.min.js"></script>

<!-- Hide hosting-injected footer branding/ad -->
<link rel="stylesheet" href="../assets/css/hide-branding.css" />

<!-- Kaiadmin JS -->
<script src="../assets/js/kaiadmin.min.js"></script>

<!-- Removed demo/vector scripts to prevent null-reference errors on pages without demo elements -->
<script>
    $("#lineChart").sparkline([102, 109, 120, 99, 110, 105, 115], {
        type: 'line',
        height: '70',
        width: '100%',
        lineWidth: '2',
        lineColor: '#177dff',
        fillColor: 'rgba(23, 125, 255, 0.14)'
    });

    $("#lineChart2").sparkline([99, 125, 122, 105, 110, 124, 115], {
        type: 'line',
        height: '70',
        width: '100%',
        lineWidth: '2',
        lineColor: '#f3545d',
        fillColor: 'rgba(243, 84, 93, .14)'
    });

    $("#lineChart3").sparkline([105, 103, 123, 100, 95, 105, 115], {
        type: 'line',
        height: '70',
        width: '100%',
        lineWidth: '2',
        lineColor: '#ffa534',
        fillColor: 'rgba(255, 165, 52, .14)'
    });
</script>
<!-- Sidebar behavior moved from sidebar include: logout confirm, mobile close, and fallback bindings -->
<script>
    (function() {
        if (typeof jQuery === 'undefined') return;
        var $ = jQuery;

        // Mobile-friendly sidebar behavior and fallback bindings
        function closeMobileSidebar() {
            $('html').removeClass('sidenav-toggled topbar-toggled');
            $('body').removeClass('sidebar_minimize');
        }

        $('.sidebar .nav a').on('click', function() {
            if ($(window).width() < 992) closeMobileSidebar();
        });
        $(document).on('click touchstart', function(e) {
            if ($(window).width() >= 992) return;
            var $t = $(e.target);
            if ($t.closest('.sidebar').length === 0 && $t.closest('.nav-toggle').length === 0 && $t.closest('.btn-toggle').length === 0) {
                closeMobileSidebar();
            }
        });

        $('.btn-toggle.toggle-sidebar').off('click.fallback').on('click.fallback', function() {
            $('body').toggleClass('sidebar_minimize');
        });
        $('.btn-toggle.sidenav-toggler').off('click.fallback').on('click.fallback', function() {
            $('html').toggleClass('sidenav-toggled');
        });
        $('.topbar-toggler.more').off('click.fallback').on('click.fallback', function() {
            $('html').toggleClass('topbar-toggled');
        });

        try {
            if ($.fn.scrollbar) {
                $('.sidebar-wrapper.scrollbar, .sidebar-wrapper.scrollbar-inner').scrollbar();
            }
        } catch (e) {}
    })();
</script>
</body>

</html>