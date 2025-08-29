{{-- <header class="pc-header">
  <div class="header-wrapper"> <!-- [Mobile Media Block] start -->
    <div class="me-auto pc-mob-drp">
      <ul class="list-unstyled"> --}}
        <!-- ======= Menu collapse Icon ===== -->
        {{-- <li class="pc-h-item pc-sidebar-collapse">
          <a href="#" class="pc-head-link ms-0" id="sidebar-hide">
            <i class="ph ph-list"></i>
          </a>
        </li> --}}
        {{-- <li class="pc-h-item pc-sidebar-popup">
          <a href="#" class="pc-head-link ms-0" id="mobile-collapse">
            <i class="ph ph-list"></i>
          </a>
        </li>
      </ul>
    </div> --}}
    <!-- [Mobile Media Block end] -->
    {{-- <div class="ms-auto">
      <ul class="list-unstyled">
        <li class="dropdown pc-h-item header-user-profile">
          <a class="pc-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#" role="button"
            aria-haspopup="false" data-bs-auto-close="outside" aria-expanded="false">
            <img src="{{ asset( 'images/user/avatar-2.jpg' ) }}" alt="user-image" class="user-avtar" />
          </a>
          <div class="dropdown-menu dropdown-user-profile dropdown-menu-end pc-h-dropdown">
            <div class="dropdown-body">
              <div class="profile-notification-scroll position-relative" style="max-height: calc(100vh - 225px)">
                <ul class="list-group list-group-flush w-100">

                  <li class="list-group-item">
                    <a href="#" class="dropdown-item">
                      <span class="d-flex align-items-center">
                        <i class="ph ph-user-circle"></i>
                        <span>Edit profile</span>
                      </span>
                    </a>
                  </li>
                  <li class="list-group-item">
                    <form action="{{ route('admin.logout') }}" method="POST" class="m-0">
                      @csrf
                      <button type="submit" class="dropdown-item d-flex align-items-center justify-content-start">
                        <i class="ph ph-power me-2"></i>
                        <span>Logout</span>
                      </button>
                    </form>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </li>
      </ul>
    </div>
  </div>
</header> --}}

{{-- Header part --}}
<div class="container-fluid g-0">
  <div class="row">
    <div class="col-lg-12 p-0 ">
      <div class="header_iner d-flex justify-content-between align-items-center">
        <div class="sidebar_icon d-lg-none">
          <i class="ti-menu"></i>
        </div>
        <div class="line_icon open_miniSide d-none d-lg-block">
          <img src="{{asset('img/line_img.png')}}" alt="">
        </div>
        <div class="serach_field-area d-flex align-items-center">
          <div class="search_inner">
            <form action="#">
              <div class="search_field">
                <input type="text" placeholder="Search">
              </div>
              <button type="submit"> <img src="{{asset('img/icon/icon_search.svg')}}" alt=""> </button>
            </form>
          </div>
        </div>
        <div class="header_right d-flex justify-content-between align-items-center">
          <div class="header_notification_warp d-flex align-items-center">
            <li>
              <a class="bell_notification_clicker" href="#"> <img src="{{asset('img/icon/bell.svg')}}" alt="">
                <span>2</span>
              </a>
              <!-- Menu_NOtification_Wrap  -->
              <div class="Menu_NOtification_Wrap">
                <div class="notification_Header">
                  <h4>Notifications</h4>
                </div>
                <div class="Notification_body">
                  <!-- single_notify  -->
                  <div class="single_notify d-flex align-items-center">
                    <div class="notify_thumb">
                      <a href="#"><img src="{{asset('img/staf/2.png')}}" alt=""></a>
                    </div>
                    <div class="notify_content">
                      <a href="#">
                        <h5>Cool Marketing </h5>
                      </a>
                      <p>Lorem ipsum dolor sit amet</p>
                    </div>
                  </div>
                  <!-- single_notify  -->
                  <div class="single_notify d-flex align-items-center">
                    <div class="notify_thumb">
                      <a href="#"><img src="{{asset('img/staf/4.png')}}" alt=""></a>
                    </div>
                    <div class="notify_content">
                      <a href="#">
                        <h5>Awesome packages</h5>
                      </a>
                      <p>Lorem ipsum dolor sit amet</p>
                    </div>
                  </div>
                  <!-- single_notify  -->
                  <div class="single_notify d-flex align-items-center">
                    <div class="notify_thumb">
                      <a href="#"><img src="{{asset('img/staf/3.png')}}" alt=""></a>
                    </div>
                    <div class="notify_content">
                      <a href="#">
                        <h5>what a packages</h5>
                      </a>
                      <p>Lorem ipsum dolor sit amet</p>
                    </div>
                  </div>
                  <!-- single_notify  -->
                  <div class="single_notify d-flex align-items-center">
                    <div class="notify_thumb">
                      <a href="#"><img src="{{asset('img/staf/2.png')}}" alt=""></a>
                    </div>
                    <div class="notify_content">
                      <a href="#">
                        <h5>Cool Marketing </h5>
                      </a>
                      <p>Lorem ipsum dolor sit amet</p>
                    </div>
                  </div>
                  <!-- single_notify  -->
                  <div class="single_notify d-flex align-items-center">
                    <div class="notify_thumb">
                      <a href="#"><img src="{{asset('img/staf/4.png')}}" alt=""></a>
                    </div>
                    <div class="notify_content">
                      <a href="#">
                        <h5>Awesome packages</h5>
                      </a>
                      <p>Lorem ipsum dolor sit amet</p>
                    </div>
                  </div>
                  <!-- single_notify  -->
                  <div class="single_notify d-flex align-items-center">
                    <div class="notify_thumb">
                      <a href="#"><img src="{{asset('img/staf/3.png')}}" alt=""></a>
                    </div>
                    <div class="notify_content">
                      <a href="#">
                        <h5>what a packages</h5>
                      </a>
                      <p>Lorem ipsum dolor sit amet</p>
                    </div>
                  </div>
                </div>
                <div class="nofity_footer">
                  <div class="submit_button text-center pt_20">
                    <a href="#" class="btn_1">See More</a>
                  </div>
                </div>
              </div>
              <!--/ Menu_NOtification_Wrap  -->
            </li>
            <li>
              <a class="CHATBOX_open" href="#"> <img src="{{asset('img/icon/msg.svg')}}" alt=""> <span>2</span> </a>
            </li>
          </div>
          <div class="profile_info">
            <img src="{{asset('img/client_img.png')}}" alt="#">
            <div class="profile_info_iner">
              <div class="profile_author_name">
                <p>{{ auth()->user()->name }} </p>
              </div>
              <div class="profile_info_details">
                  <a href="{{ route('admin.view.profile') }}">My Profile</a>
                  <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                      @csrf
                      <button type="submit" class="btn p-0 border-0 bg-transparent">
                          Log Out
                      </button>
                  </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>