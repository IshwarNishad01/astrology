      <!-- Footer Start -->
      @php
          $appName = \App\Models\Setting::where('key', 'app_name')->value('value');
          $copyright = \App\Models\Setting::where('key', 'copyright')->value('value');
      @endphp

      <footer class="footer">
          <div class="container-fluid">
              <div class="row">
                  <div class="col fs-13 text-muted text-center">

                      &copy; {{ date('Y') }}
                      {{ $copyright ?: $appName ?? config('app.name') }}.
                      All Rights Reserved.

                  </div>
              </div>
          </div>
      </footer>
      <!-- end Footer -->
      <!-- Vendor -->
      <script src="{{ custom_asset('admin/assets/libs/jquery/jquery.min.js') }}"></script>

      <script src="{{ custom_asset('admin/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
      <script src="{{ custom_asset('admin/assets/libs/iconify-icon/iconify-icon.min.js') }}"></script>
      <script src="{{ custom_asset('admin/assets/libs/simplebar/simplebar.min.js') }}"></script>
      <script src="{{ custom_asset('admin/assets/libs/node-waves/waves.min.js') }}"></script>
      <script src="{{ custom_asset('admin/assets/libs/waypoints/lib/jquery.waypoints.min.js') }}"></script>
      <script src="{{ custom_asset('admin/assets/libs/jquery.counterup/jquery.counterup.min.js') }}"></script>
      <script src="{{ custom_asset('admin/assets/libs/feather-icons/feather.min.js') }}"></script>

      <!-- Datatables js -->
      <script src="{{ custom_asset('admin/assets/libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>
      <script src="{{ custom_asset('admin/assets/libs/datatables.net-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
      <script src="{{ custom_asset('admin/assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
      <script src="{{ custom_asset('admin/assets/libs/datatables.net-responsive-bs5/js/responsive.bootstrap5.min.js') }}"></script>

      <!-- Apexcharts JS -->
      <script src="{{ custom_asset('admin/assets/libs/apexcharts/apexcharts.min.js') }}"></script>

      <!-- Vector map -->
      <script src="{{ custom_asset('admin/assets/libs/jsvectormap/js/jsvectormap.min.js') }}"></script>
      <script src="{{ custom_asset('admin/assets/libs/jsvectormap/maps/world-merc.js') }}"></script>

      <!-- Widgets Init Js -->
      <script src="{{ custom_asset('admin/assets/js/pages/crm-dashboard.init.js') }}"></script>

      <!-- App js -->
      <script src="{{ custom_asset('admin/assets/js/app.js') }}"></script>
