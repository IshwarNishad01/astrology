   @php
       $logo = \App\Models\Setting::where('key', 'logo')->value('value');
       $darkLogo = \App\Models\Setting::where('key', 'dark_logo')->value('value');
       $appName = \App\Models\Setting::where('key', 'app_name')->value('value');
   @endphp
   <!-- Left Sidebar Start -->
   <div class="app-sidebar-menu">
       <div class="h-100" data-simplebar="">

           <!--- Sidemenu -->
           <div id="sidebar-menu">

               <div class="logo-box">
                   <a class="logo logo-light" href="{{ url('/') }}">
                       <span class="logo-sm">
                           <img src="{{ $logo ? custom_asset('storage/' . $logo) : custom_asset('admin/assets/images/logo-sm.png') }}"
                               alt="Logo" height="32">
                       </span>
                       <span class="logo-lg">
                           <img src="{{ $logo ? custom_asset('storage/' . $logo) : custom_asset('admin/assets/images/logo-light.png') }}"
                               alt="Logo" style="max-height: 44px; width: auto; max-width: 180px; object-fit: contain;">
                       </span>
                   </a>

                   <a class="logo logo-dark" href="{{ url('/') }}">
                       <span class="logo-sm">
                           <img src="{{ $logo ? custom_asset('storage/' . $logo) : custom_asset('admin/assets/images/logo-sm.png') }}"
                               alt="Logo" height="32">
                       </span>
                       <span class="logo-lg">
                           <img src="{{ $darkLogo ? custom_asset('storage/' . $darkLogo) : custom_asset('storage/' . $logo) }}"
                               alt="Dark Logo" style="max-height: 44px; width: auto; max-width: 180px; object-fit: contain;">
                       </span>
                   </a>
               </div>
               <br>
               <ul id="side-menu">

                   <li class="menu-title">Menu</li>

                   <li>
                       <a class="tp-link" href="{{ route('admin.dashboard') }}">
                           <span class="nav-icon">
                               <iconify-icon icon="solar:home-2-bold-duotone"></iconify-icon>
                           </span>
                           <span>Dashboard</span>
                       </a>
                   </li>
                   <li>
                       <a class="tp-link {{ request()->routeIs('admin.consultations.*') ? 'active' : '' }}" href="{{ route('admin.consultations.index') }}">
                           <span class="nav-icon">
                               <iconify-icon icon="solar:calendar-mark-bold-duotone"></iconify-icon>
                           </span>
                           <span>Consultation Bookings</span>
                           @php
                               $unreadChatCount = \App\Models\ConsultationMessage::where('sender_type', 'client')->where('is_read', false)->count();
                           @endphp
                           @if ($unreadChatCount > 0)
                               <span class="badge bg-danger ms-auto">{{ $unreadChatCount }}</span>
                           @endif
                       </a>
                   </li>

                   {{-- <li>
                       <a href="#sidebarServices" data-bs-toggle="collapse" class="{{ request()->routeIs('admin.services.*') ? '' : 'collapsed' }}" aria-expanded="{{ request()->routeIs('admin.services.*') ? 'true' : 'false' }}">
                           <span class="nav-icon">
                               <iconify-icon icon="solar:star-fall-bold-duotone"></iconify-icon>
                           </span>
                           <span> Services </span>
                           <span class="menu-arrow"></span>
                       </a>
                       <div class="collapse {{ request()->routeIs('admin.services.*') ? 'show' : '' }}" id="sidebarServices">
                           <ul class="nav-second-level">
                               <li>
                                   <a class="tp-link {{ request()->routeIs('admin.services.index') || request()->routeIs('admin.services.create') || request()->routeIs('admin.services.edit') ? 'active' : '' }}" href="{{ route('admin.services.index') }}">All Services</a>
                               </li>
                               <li>
                                   <a class="tp-link {{ request()->routeIs('admin.services.slots') ? 'active' : '' }}" href="{{ route('admin.services.slots') }}">Timing &amp; Slot Settings</a>
                               </li>
                           </ul>
                       </div>
                   </li> --}}
                   {{-- <li>
                       <a class="tp-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}"
                           href="{{ route('admin.bookings.index') }}">
                           <span class="nav-icon">
                               <iconify-icon icon="solar:clipboard-check-bold-duotone"></iconify-icon>
                           </span>
                           <span> Bookings</span>
                       </a>
                   </li> --}}
                   {{-- <li>
                       <a href="#sidebarProducts" data-bs-toggle="collapse" class="{{ request()->routeIs('admin.products.*') || request()->routeIs('admin.product-categories.*') ? '' : 'collapsed' }}" aria-expanded="{{ request()->routeIs('admin.products.*') || request()->routeIs('admin.product-categories.*') ? 'true' : 'false' }}">
                           <span class="nav-icon">
                               <iconify-icon icon="solar:box-bold-duotone"></iconify-icon>
                           </span>
                           <span> Products </span>
                           <span class="menu-arrow"></span>
                       </a>
                       <div class="collapse {{ request()->routeIs('admin.products.*') || request()->routeIs('admin.product-categories.*') ? 'show' : '' }}" id="sidebarProducts">
                           <ul class="nav-second-level">
                               <li>
                                   <a class="tp-link {{ request()->routeIs('admin.product-categories.*') ? 'active' : '' }}" href="{{ route('admin.product-categories.index') }}">Categories</a>
                               </li>
                               <li>
                                   <a class="tp-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">All Products</a>
                               </li>
                           </ul>
                       </div>
                   </li> --}}
                   <li>
                       <a class="tp-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                           href="{{ route('admin.users.index') }}">
                           <span class="nav-icon">
                               <iconify-icon icon="solar:users-group-rounded-bold-duotone"></iconify-icon>
                           </span>
                           <span> Users </span>
                       </a>
                   </li>
                   <li>
                       <a href="#sidebarBlogs" data-bs-toggle="collapse" class="{{ request()->routeIs('admin.blogs.*') || request()->routeIs('admin.blog-categories.*') ? '' : 'collapsed' }}" aria-expanded="{{ request()->routeIs('admin.blogs.*') || request()->routeIs('admin.blog-categories.*') ? 'true' : 'false' }}">
                           <span class="nav-icon">
                               <iconify-icon icon="solar:document-text-bold-duotone"></iconify-icon>
                           </span>
                           <span> Blogs </span>
                           <span class="menu-arrow"></span>
                       </a>
                       <div class="collapse {{ request()->routeIs('admin.blogs.*') || request()->routeIs('admin.blog-categories.*') ? 'show' : '' }}" id="sidebarBlogs">
                           <ul class="nav-second-level">
                               <li>
                                   <a class="tp-link {{ request()->routeIs('admin.blog-categories.*') ? 'active' : '' }}" href="{{ route('admin.blog-categories.index') }}">Categories</a>
                               </li>
                               <li>
                                   <a class="tp-link {{ request()->routeIs('admin.blogs.*') ? 'active' : '' }}" href="{{ route('admin.blogs.index') }}">All Blogs</a>
                               </li>
                           </ul>
                       </div>
                   </li>
                   <li>
                       <a href="{{ route('admin.reviews.index') }}" class="{{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                           <span class="nav-icon">
                               <iconify-icon icon="solar:star-bold-duotone"></iconify-icon>
                           </span>
                           <span>Reviews & Testimonials</span>
                       </a>
                   </li>

                   <li>
                       <a class="tp-link" href="{{ route('admin.transcations') }}">
                           <span class="nav-icon">
                               <iconify-icon icon="solar:card-send-bold-duotone"></iconify-icon>
                           </span>
                           <span> Payment Transcations </span>
                       </a>
                   </li>

                   <li>
                       <a class="tp-link {{ request()->routeIs('admin.veda-scores.*') ? 'active' : '' }}"
                           href="{{ route('admin.veda-scores.index') }}">
                           <span class="nav-icon">
                               <iconify-icon icon="solar:chart-square-bold-duotone"></iconify-icon>
                           </span>
                           <span>Veda Score Leads</span>
                           @php
                               $vedaScoreCount = \App\Models\VedaScore::where('is_read', false)->count();
                           @endphp
                           @if ($vedaScoreCount > 0)
                               <span class="badge bg-primary ms-auto">{{ $vedaScoreCount }}</span>
                           @endif
                       </a>
                   </li>

                   <li>
                       <a class="tp-link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}"
                           href="{{ route('admin.contacts.index') }}">
                           <span class="nav-icon"><iconify-icon
                                   icon="solar:shield-user-bold-duotone"></iconify-icon></span>
                           <span> Contact Inquiries </span>
                       </a>
                   </li>

                   <li>
                       <a class="tp-link {{ request()->routeIs('admin.support-tickets.*') ? 'active' : '' }}"
                           href="{{ route('admin.support-tickets.index') }}">
                           <span class="nav-icon"><iconify-icon
                                   icon="solar:chat-round-dots-bold-duotone"></iconify-icon></span>
                           <span> Support Tickets </span>
                           @php
                               $openTicketsCount = \App\Models\SupportTicket::where('status', 'open')->count();
                           @endphp
                           @if ($openTicketsCount > 0)
                               <span class="badge bg-warning ms-auto">{{ $openTicketsCount }}</span>
                           @endif
                       </a>
                   </li>

                   <li>
                       <a href="#sidebarSystemSettings" data-bs-toggle="collapse">
                           <span class="nav-icon">
                               <iconify-icon icon="solar:settings-bold-duotone"></iconify-icon>
                           </span>
                           <span> System Settings </span>
                           <span class="menu-arrow"></span>
                       </a>

                       <div class="collapse" id="sidebarSystemSettings">
                           <ul class="nav-second-level">
                               <li>
                                   <a class="tp-link" href="{{ route('admin.settings.general') }}">General Settings</a>
                               </li>
                               {{-- <li>
                                   <a class="tp-link" href="{{ route('admin.settings.payment') }}">Payment Settings</a>
                               </li> --}}
                               {{-- <li>
                                   <a class="tp-link" href="{{ route('admin.settings.referral') }}">Referral
                                       Settings</a>
                               </li> --}}
                               {{-- <li>
                                   <a class="tp-link" href="{{ route('admin.settings.notification') }}">Notification
                                       Settings</a>
                               </li> --}}
                               <li>
                                   <a class="tp-link" href="{{ route('admin.settings.social') }}">Social Links</a>
                               </li>
                               {{-- <li>
                                   <a class="tp-link" href="{{ route('admin.settings.seo') }}">Seo Settings</a>
                               </li>
                               <li>
                                   <a class="tp-link" href="{{ route('admin.settings.smtp') }}">SMTP Settings</a>
                               </li> --}}
                           </ul>
                       </div>
                   </li>

               </ul>
           </div>
           <!-- End Sidebar -->

           <div class="clearfix"></div>

       </div>
   </div>
   <!-- Left Sidebar End -->
