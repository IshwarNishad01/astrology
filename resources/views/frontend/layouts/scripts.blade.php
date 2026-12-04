  <!-- javascript -->
    <script src="{{ custom_asset('assets/js/jquery.js') }}"></script>
    <script src="{{ custom_asset('assets/js/bootstrap.js') }}"></script>
    <script type="text/javascript" src="{{ custom_asset('assets/js/plugin/slick/slick.min.js') }}"></script>
    <script type="text/javascript" src="{{ custom_asset('assets/js/plugin/select2/select2.min.js') }}"></script>
    <script type="text/javascript" src="{{ custom_asset('assets/js/plugin/countto/jquery.countTo.js') }}"></script>
    <script type="text/javascript" src="{{ custom_asset('assets/js/plugin/airdatepicker/datepicker.min.js') }}"></script>
    <script type="text/javascript" src="{{ custom_asset('assets/js/plugin/airdatepicker/i18n/datepicker.en.js') }}"></script>
    <script src="{{ custom_asset('assets/js/custom.js') }}"></script>
    <script src="{{ custom_asset('assets/js/premium.js') }}"></script>
    <script>
        // Bootstrap 3 -> Bootstrap 5 JS Compatibility
        document.addEventListener('click', function(e) {
            var dismissBtn = e.target.closest('[data-dismiss="modal"]');
            if (dismissBtn) {
                var modalEl = dismissBtn.closest('.modal');
                if (modalEl && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                    bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                }
            }
            var toggleBtn = e.target.closest('[data-toggle="modal"]');
            if (toggleBtn) {
                var targetSelector = toggleBtn.getAttribute('data-target') || toggleBtn.getAttribute('href');
                if (targetSelector && targetSelector.startsWith('#')) {
                    var targetModal = document.querySelector(targetSelector);
                    if (targetModal && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                        e.preventDefault();
                        bootstrap.Modal.getOrCreateInstance(targetModal).show();
                    }
                }
            }
        });
    </script>
    <!-- Slide Up (Back to Top) Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var scrollTopBtn = document.getElementById('asScrollTopBtn');
            if (scrollTopBtn) {
                var toggleScrollBtn = function () {
                    if (window.pageYOffset > 250) {
                        scrollTopBtn.classList.add('show');
                    } else {
                        scrollTopBtn.classList.remove('show');
                    }
                };
                window.addEventListener('scroll', toggleScrollBtn, { passive: true });
                toggleScrollBtn();

                scrollTopBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                });
            }
        });
    </script>
