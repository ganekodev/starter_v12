<style>
    #sidebarMenu{
        background-image: linear-gradient(to bottom, #1A76D1, #1A76D1);
        border-top:1px solid white;
        border-right: 1px solid lightgray;
        margin-top:-5px;
    }
    #sidebarMenu .nav-link{
        font-style:bold;
        color:whitesmoke !important;
    }
    #sidebarMenu .text-light{
        color:yellow !important;
        text-shadow:1px 0px 0px yellow;
    }
    .setBackgroundNavLink {
        background-color: #858181;
    }
    .sidebar-scroller::-webkit-scrollbar {display: none} /* chrome */
    .sidebar-scroller {
        -ms-overflow-style: none;  /* IE and Edge */
        scrollbar-width: none;  /* Firefox */
    }
    .nav-item .collapse::-webkit-scrollbar {width: 7px;height:2vh}
    .nav-item .collapse::-webkit-scrollbar-track {background: #789; }
    .nav-item .collapse::-webkit-scrollbar-thumb {background: #789; }
    .nav-item .collapse::-webkit-scrollbar-thumb:hover {background: #fff; }
    .nav-item .collapse{position:relative; max-height:60vh; overflow-y:auto; overflow-x:hidden;}
</style>
<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse show-sidebar">
    <div class="position-sticky p-0 sidebar-scroller" style="max-height:88vh; overflow-y:auto;">
        <ul class="nav flex-column" id="main-menu">
            <!-- dashboard -->
            <li class="nav-item">
                <div class="">
                    <a class="{{ (request()->is('dashboard')) || (request()->is('dashboard/*')) ? 'active text-light' : '' }} nav-link" aria-current="page" href="{{route('dashboard')}}">
                    <i class="fa fa-tachometer" aria-hidden="true"></i>
                    Dashboard
                    </a>
                </div>
            </li>
            <!-- master -->
            @php
            $masters = [
                'user19', 'users', 'role', 'customer', 'vendor', 'fleet', 'driver', 'customer-pricelist', 'vendor-pricelist',
                'armada', 'armada-detail', 'bank', 'area', 'location', 'price-type', 'commodity', 'post-code', 'ba-source'
            ];
            @endphp
            @can('master-main')
                <li class="nav-item" style="border-top: 1px solid white">
                    <a href="#" class="{{ (request()->is('master')) || (request()->is('master/*')) ? 'active text-light' : '' }} nav-link collapsed"
                       data-bs-toggle="collapse" data-bs-target="#master-collapse" aria-expanded="true" role="button" aria-controls="master-collapse">
                        <div class="d-flex justify-content-between expanded-menu">
                            <div>
                                <i class="fa fa-database"></i>
                                Master
                            </div>
                            <i class="fa fa-caret-down caret mt-1"></i>
                        </div>
                    </a>
                    <div class="collapse @foreach($masters as $master) {{ request()->is('master/'.$master) || request()->is('master/'.$master.'/*') ? 'show' : '' }} @endforeach" id="master-collapse" data-bs-parent="#sidebarMenu">
                        <!-- users -->
                        @can('master-user-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{route('user')}}" class="nav-link px-4 {{ request()->is('master/user19') || request()->is('master/user19/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> User</a></li>
                            </ul>
                        @endcan
                        <!-- roles -->
                        @can('master-roles-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('role') }}" class="nav-link px-4 {{ request()->is('master/role') || request()->is('master/role/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Roles</a></li>
                            </ul>
                        @endcan
                        <!-- priviledge -->
                        @can('master-privileges-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{route('users')}}" class="nav-link px-4 {{ request()->is('master/users') || request()->is('master/users/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Privileges</a></li>
                            </ul>
                        @endcan
                        <!-- customers -->
                        @can('master-customer-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('customer') }}" class="nav-link px-4 {{ request()->is('master/customer') || request()->is('master/customer/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Customer</a></li>
                            </ul>
                        @endcan
                        <!-- customers pricelist-->
                        @can('master-customer_pricelist-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('customer-pricelist') }}" class="nav-link px-4 {{ request()->is('master/customer-pricelist') || request()->is('master/customer-pricelist/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Customer Pricelist</a></li>
                            </ul>
                        @endcan
                        <!-- vendors -->
                        @can('master-vendor-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('vendor') }}" class="nav-link px-4 {{ request()->is('master/vendor') || request()->is('master/vendor/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Vendor</a></li>
                            </ul>
                        @endcan
                        <!-- vendors pricelist-->
                        @can('master-vendor_pricelist-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('vendor-pricelist') }}" class="nav-link px-4 {{ request()->is('master/vendor-pricelist') || request()->is('master/vendor-pricelist/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Vendor Pricelist</a></li>
                            </ul>
                        @endcan
                        <!-- fleets -->
                        @can('master-fleet-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('fleet') }}" class="nav-link px-4 {{ request()->is('master/fleet') || request()->is('master/fleet/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Fleet</a></li>
                            </ul>
                        @endcan
                        <!-- drivers -->
                        @can('master-driver-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('driver') }}" class="nav-link px-4 {{ request()->is('master/driver') || request()->is('master/driver/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Driver</a></li>
                            </ul>
                        @endcan
                        <!-- armadas -->
                        @can('master-armada-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('armada') }}" class="nav-link px-4 {{ request()->is('master/armada') || request()->is('master/armada/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Armada</a></li>
                            </ul>
                        @endcan
                        <!-- armada details -->
                        @can('master-armada_detail-read')
                            <!-- <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('armada-detail') }}" class="nav-link px-4 {{ request()->is('master/armada-detail') || request()->is('master/armada-detail/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Armada Detail</a></li>
                            </ul> -->
                        @endcan
                        <!-- area list -->
                        @can('master-area_list-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('area') }}" class="nav-link px-4 {{ request()->is('master/area') || request()->is('master/area/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Area List</a></li>
                            </ul>
                        @endcan
                        <!-- location list -->
                        @can('master-location-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('location') }}" class="nav-link px-4 {{ request()->is('master/location') || request()->is('master/location/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Location List</a></li>
                            </ul>
                        @endcan
                        <!-- price type -->
                        @can('master-price_type-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('price-type') }}" class="nav-link px-4 {{ request()->is('master/price-type') || request()->is('master/price-type/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Price Type</a></li>
                            </ul>
                        @endcan
                        <!-- commodities -->
                        @can('master-commodities-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('commodity') }}" class="nav-link px-4 {{ request()->is('master/commodity') || request()->is('master/commodity/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Commodities</a></li>
                            </ul>
                        @endcan
                        <!-- banks -->
                        @can('master-banks-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('bank') }}" class="nav-link px-4 {{ request()->is('master/bank') || request()->is('master/bank/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Banks</a></li>
                            </ul>
                        @endcan
                        <!-- post codes -->
                        @can('master-postal_codes-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('post-code') }}" class="nav-link px-4 {{ request()->is('master/post-code') || request()->is('master/post-code/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Postal Codes</a></li>
                            </ul>
                        @endcan
                        <!-- Ba Sources -->
                        @can('master-ba_source-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('ba-source') }}" class="nav-link px-4 {{ request()->is('master/ba-source') || request()->is('master/ba-source/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Ba Source</a></li>
                            </ul>
                        @endcan
                    </div>
                </li>
            @endcan
            <!-- orders -->
            @php $orders = ['orders', 'cost-summaries']; @endphp
            @can('orders-main')
                <li class="nav-item" style="border-top: 1px solid white">
                    <a href="#" class="{{ (request()->is('orders')) || (request()->is('orders/*')) ? 'active text-light' : '' }} nav-link collapsed"
                       data-bs-toggle="collapse" data-bs-target="#order-collapse" aria-expanded="true" role="button" aria-controls="order-collapse">
                        <div class="d-flex justify-content-between expanded-menu">
                            <div>
                                <i class="fa fa-truck"></i>
                                Orders
                            </div>
                            <i class="fa fa-caret-down caret mt-1"></i>
                        </div>
                    </a>
                    <div class="collapse @foreach($orders as $order) {{ request()->is($order) || request()->is($order.'/*') ? 'show' : '' }} @endforeach" id="order-collapse" data-bs-parent="#sidebarMenu">
                        <!-- new -->
                        @can('orders-new-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('order-new') }}" class="nav-link px-4 {{ request()->is('orders/new') || request()->is('orders/new/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> New</a></li>
                            </ul>
                        @endcan
                        <!-- progress-->
                        @can('orders-progress-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('order-progress') }}" class="nav-link px-4 {{ request()->is('orders/progress') || request()->is('orders/progress/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Progress</a></li>
                            </ul>
                        @endcan
                        <!-- finish -->
                        @can('orders-finish-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('order-finish') }}" class="nav-link px-4 {{ request()->is('orders/finish') || request()->is('orders/finish/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Finish</a></li>
                            </ul>
                        @endcan
                        <!-- released-->
                        @can('orders-release-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('order-release') }}" class="nav-link px-4 {{ request()->is('orders/release') || request()->is('orders/release/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Release</a></li>
                            </ul>
                        @endcan
                        <!-- canceled -->
                        @can('orders-cancel-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('order-cancel') }}" class="nav-link px-4 {{ request()->is('orders/cancel') || request()->is('orders/cancel/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Cancel</a></li>
                            </ul>
                        @endcan
                        <!-- all -->
                        @can('orders-all-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('order-all') }}" class="nav-link px-4 {{ request()->is('orders/all') || request()->is('orders/all/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> All</a></li>
                            </ul>
                        @endcan
                        <!-- cost summaries -->
                        @can('orders-cost_summaries-read')
                            <!-- <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('order-cost-summaries') }}" class="nav-link px-4 {{ request()->is('orders/cost-summaries') || request()->is('orders/cost-summaries/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Cost Summaries</a></li>
                            </ul> -->
                        @endcan
                    </div>
                </li>
            @endcan
            <!-- operations -->
            @php $operations = ['cost-summaries','geser','jalan','standby','muat','bongkar','meal','ampera','tol','asdp','kawalan','other','maintenance','driver-kasbon','incentive']; @endphp
            @can('operations-main')
                <li class="nav-item" style="border-top: 1px solid white">
                    <a href="#" class="{{ (request()->is('operation')) || (request()->is('operation/*')) ? 'active text-light' : '' }} nav-link collapsed"
                       data-bs-toggle="collapse" data-bs-target="#operation-collapse" aria-expanded="true" role="button" aria-controls="operation-collapse">
                        <div class="d-flex justify-content-between expanded-menu">
                            <div>
                                <i class="fa fa-cog"></i>
                                Operations
                            </div>
                            <i class="fa fa-caret-down caret mt-1"></i>
                        </div>
                    </a>
                    <div class="collapse @foreach($operations as $operation) {{ request()->is('operation/'.$operation) || request()->is('operation/'.$operation.'/*') ? 'show' : '' }} @endforeach" id="operation-collapse" data-bs-parent="#sidebarMenu">
                        <!-- cost summaries -->
                        @can('operations-cost_summaries-read')
                            <!-- <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('operation-cost-summaries') }}" class="nav-link px-4 {{ request()->is('operation/cost-summaries') || request()->is('operation/cost-summaries/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Cost Summaries</a></li>
                            </ul> -->
                        @endcan
                        <!-- geser -->
                        @can('operations-geser_new-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('operation-geser-new') }}" class="nav-link px-4 {{ request()->is('operation/geser') || request()->is('operation/geser/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Geser</a></li>
                            </ul>
                        @endcan
                        <!-- jalan-->
                        @can('operations-jalan_new-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('operation-jalan-new') }}" class="nav-link px-4 {{ request()->is('operation/jalan') || request()->is('operation/jalan/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Jalan</a></li>
                            </ul>
                        @endcan
                        <!-- standby -->
                        @can('operations-standby_new-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('operation-standby-new')}}" class="nav-link px-4 {{ request()->is('operation/standby') || request()->is('operation/standby/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Standby</a></li>
                            </ul>
                        @endcan
                        <!-- muat-->
                        @can('operations-muat_new-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('operation-muat-new') }}" class="nav-link px-4 {{ request()->is('operation/muat') || request()->is('operation/muat/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Muat</a></li>
                            </ul>
                        @endcan
                        <!-- bongkar -->
                        @can('operations-bongkar_new-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('operation-bongkar-new') }}" class="nav-link px-4 {{ request()->is('operation/bongkar') || request()->is('operation/bongkar/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Bongkar</a></li>
                            </ul>
                        @endcan
                        <!-- meal -->
                        @can('operations-meal_new-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('operation-meal-new') }}" class="nav-link px-4 {{ request()->is('operation/meal') || request()->is('operation/meal/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Meal</a></li>
                            </ul>
                        @endcan
                        <!-- ampera -->
                        @can('operations-ampera_new-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('operation-ampera-new') }}" class="nav-link px-4 {{ request()->is('operation/ampera') || request()->is('operation/ampera/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Ampera</a></li>
                            </ul>
                        @endcan
                        <!-- tol -->
                        @can('operations-tol_new-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('operation-tol-new') }}" class="nav-link px-4 {{ request()->is('operation/tol') || request()->is('operation/tol/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Tol</a></li>
                            </ul>
                        @endcan
                        <!-- asdp -->
                        @can('operations-asdp_new-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('operation-asdp-new') }}" class="nav-link px-4 {{ request()->is('operation/asdp') || request()->is('operation/asdp/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Asdp</a></li>
                            </ul>
                        @endcan
                        <!-- kawalan -->
                        @can('operations-kawalan_new-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('operation-kawalan-new') }}" class="nav-link px-4 {{ request()->is('operation/kawalan') || request()->is('operation/kawalan/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Kawalan</a></li>
                            </ul>
                        @endcan
                        <!-- others -->
                        @can('operations-other_new-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('operation-other-new') }}" class="nav-link px-4 {{ request()->is('operation/other') || request()->is('operation/other/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Other</a></li>
                            </ul>
                        @endcan
                        <!-- maintenance -->
                        @can('operations-maintenance_new-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('operation-maintenance-new') }}" class="nav-link px-4 {{ request()->is('operation/maintenance') || request()->is('operation/maintenance/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Maintenance</a></li>
                            </ul>
                        @endcan
                        <!-- kasbon -->
                        @can('operations-driver_kasbon_new-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('operation-driver-kasbon-new') }}" class="nav-link px-4 {{ request()->is('operation/driver-kasbon') || request()->is('operation/driver-kasbon/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Driver Kasbon</a></li>
                            </ul>
                        @endcan
                        <!-- incentive -->
                        @can('operations-incentive_new-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('operation-incentive-new') }}" class="nav-link px-4 {{ request()->is('operation/incentive') || request()->is('operation/incentive/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Driver Incentive</a></li>
                            </ul>
                        @endcan
                    </div>
                </li>
            @endcan
            <!-- cashiers -->
            @php $cashiers = ['dashboard','cost-summaries','geser','jalan','standby','muat','bongkar','meal','ampera','tol','asdp','kawalan','other','maintenance','driver-kasbon','incentive']; @endphp
            @can('cashiers-main')
                <li class="nav-item" style="border-top: 1px solid white">
                    <a href="#" class="{{ (request()->is('cashier')) || (request()->is('cashier/*')) ? 'active text-light' : '' }} nav-link collapsed"
                       data-bs-toggle="collapse" data-bs-target="#cashier-collapse" aria-expanded="true" role="button" aria-controls="cashier-collapse">
                        <div class="d-flex justify-content-between expanded-menu">
                            <div>
                                <i class="fa fa-usd"></i>
                                Cashiers
                            </div>
                            <i class="fa fa-caret-down caret mt-1"></i>
                        </div>
                    </a>
                    <div class="collapse @foreach($cashiers as $cashier) {{ request()->is('cashier/'.$cashier) || request()->is('cashier/'.$cashier.'/*') ? 'show' : '' }} @endforeach" id="cashier-collapse" data-bs-parent="#sidebarMenu">
                        <!-- cost dashboard -->
                        @can('cashiers-cost_summaries-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('cashier-cost-dashboard') }}" class="nav-link px-4 {{ request()->is('cashier/dashboard') || request()->is('cashier/dashboard/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Dashboard</a></li>
                            </ul>
                        @endcan
                        <!-- cost summaries -->
                        @can('cashiers-cost_summaries-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('cashier-cost-summaries') }}" class="nav-link px-4 {{ request()->is('cashier/cost-summaries') || request()->is('cashier/cost-summaries/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Cost Summaries</a></li>
                            </ul>
                        @endcan
                        <!-- geser -->
                        @can('cashiers-geser_new-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('cashier-geser-new') }}" class="nav-link px-4 {{ request()->is('cashier/geser') || request()->is('cashier/geser/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Geser</a></li>
                            </ul>
                        @endcan
                        <!-- jalan-->
                        @can('cashiers-jalan_new-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('cashier-jalan-new') }}" class="nav-link px-4 {{ request()->is('cashier/jalan') || request()->is('cashier/jalan/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Jalan</a></li>
                            </ul>
                        @endcan
                        <!-- standby -->
                        @can('cashiers-standby_new-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('cashier-standby-new') }}" class="nav-link px-4 {{ request()->is('cashier/standby') || request()->is('cashier/standby/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Standby</a></li>
                            </ul>
                        @endcan
                        <!-- muat-->
                        @can('cashiers-muat_new-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('cashier-muat-new') }}" class="nav-link px-4 {{ request()->is('cashier/muat') || request()->is('cashier/muat/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Muat</a></li>
                            </ul>
                        @endcan
                        <!-- bongkar -->
                        @can('cashiers-bongkar_new-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('cashier-bongkar-new') }}" class="nav-link px-4 {{ request()->is('cashier/bongkar') || request()->is('cashier/bongkar/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Bongkar</a></li>
                            </ul>
                        @endcan
                        <!-- meal -->
                        @can('cashiers-meal_new-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('cashier-meal-new') }}" class="nav-link px-4 {{ request()->is('cashier/meal') || request()->is('cashier/meal/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Meal</a></li>
                            </ul>
                        @endcan
                        <!-- ampera -->
                        @can('cashiers-ampera_new-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('cashier-ampera-new') }}" class="nav-link px-4 {{ request()->is('cashier/ampera') || request()->is('cashier/ampera/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Ampera</a></li>
                            </ul>
                        @endcan
                        <!-- tol -->
                        @can('cashiers-tol_new-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('cashier-tol-new') }}" class="nav-link px-4 {{ request()->is('cashier/tol') || request()->is('cashier/tol/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Tol</a></li>
                            </ul>
                        @endcan
                        <!-- asdp -->
                        @can('cashiers-asdp_new-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('cashier-asdp-new') }}" class="nav-link px-4 {{ request()->is('cashier/asdp') || request()->is('cashier/asdp/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Asdp</a></li>
                            </ul>
                        @endcan
                        <!-- kawalan -->
                        @can('cashiers-kawalan_new-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('cashier-kawalan-new') }}" class="nav-link px-4 {{ request()->is('cashier/kawalan') || request()->is('cashier/kawalan/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Kawalan</a></li>
                            </ul>
                        @endcan
                        <!-- others -->
                        @can('cashiers-other_new-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('cashier-other-new') }}" class="nav-link px-4 {{ request()->is('cashier/other') || request()->is('cashier/other/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Other</a></li>
                            </ul>
                        @endcan
                        <!-- maintenance -->
                        @can('cashiers-maintenance_new-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('cashier-maintenance-new') }}" class="nav-link px-4 {{ request()->is('cashier/maintenance') || request()->is('cashier/maintenance/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Maintenace</a></li>
                            </ul>
                        @endcan
                        <!-- kasbon -->
                        @can('cashiers-driver_kasbon_new-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('cashier-driver-kasbon-new') }}" class="nav-link px-4 {{ request()->is('cashier/driver-kasbon') || request()->is('cashier/driver-kasbon/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Driver Kasbon</a></li>
                            </ul>
                        @endcan
                        <!-- incentive -->
                        @can('cashiers-incentive_new-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('cashier-incentive-new') }}" class="nav-link px-4 {{ request()->is('cashier/incentive') || request()->is('cashier/incentive/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Driver Incentive</a></li>
                            </ul>
                        @endcan
                    </div>
                </li>
            @endcan
            <!-- delivery issue -->
            @php $delivery_issues = ['outstanding','closed']; @endphp
            @can('delivery_issue-main')
                <li class="nav-item" style="border-top: 1px solid white">
                    <a href="#" class="{{ (request()->is('delivery-issue')) || (request()->is('delivery-issue/*')) ? 'active text-light' : '' }} nav-link collapsed"
                       data-bs-toggle="collapse" data-bs-target="#delivery_issue-collapse" aria-expanded="true" role="button" aria-controls="delivery_issue-collapse">
                        <div class="d-flex justify-content-between expanded-menu">
                            <div>
                                <i class="fa-solid fa-circle-exclamation"></i>
                                Delivery Issue
                            </div>
                            <i class="fa fa-caret-down caret mt-1"></i>
                        </div>
                    </a>
                    <div class="collapse @foreach($delivery_issues as $delivery_issue) {{ request()->is('delivery-issue/'.$delivery_issue) || request()->is('delivery-issue/'.$delivery_issue.'/*') ? 'show' : '' }} @endforeach" id="delivery_issue-collapse" data-bs-parent="#sidebarMenu">
                        @can('delivery_issue-outstanding-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('delivery-issue-outstanding') }}" class="nav-link px-4 {{ request()->is('delivery-issue/outstanding') || request()->is('delivery-issue/outstanding/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Outstanding</a></li>
                            </ul>
                        @endcan
                        @can('delivery_issue-closed-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('delivery-issue-closed') }}" class="nav-link px-4 {{ request()->is('delivery-issue/closed') || request()->is('delivery-issue/closed/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Closed</a></li>
                            </ul>
                        @endcan
                    </div>
                </li>
            @endcan
            <!-- pod -->
            @php $pods = ['pod']; @endphp
            @can('pod-main')
                <li class="nav-item" style="border-top: 1px solid white">
                    <a href="#" class="{{ (request()->is('pod')) || (request()->is('pod/*')) ? 'active text-light' : '' }} nav-link collapsed"
                       data-bs-toggle="collapse" data-bs-target="#pod-collapse" aria-expanded="true" role="button" aria-controls="pod-collapse">
                        <div class="d-flex justify-content-between expanded-menu">
                            <div>
                                <i class="fa fa-paperclip"></i>
                                POD
                            </div>
                            <i class="fa fa-caret-down caret mt-1"></i>
                        </div>
                    </a>
                    <div class="collapse @foreach($pods as $pod) {{ request()->is($pod) || request()->is($pod.'/*') ? 'show' : '' }} @endforeach" id="pod-collapse" data-bs-parent="#sidebarMenu">
                        <!-- issue (outstanding+closed)-->
                        <!-- <ul class="nav flex-column">
                            <li class="nav-item"><a href="{{ route('pod-delivery-issue') }}" class="nav-link px-4 {{ request()->is('pod/delivery-issue') || request()->is('pod/delivery-issue/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Delivery Issue</a></li>
                        </ul> -->
                        <!-- outstanding -->
                        @can('pod-outstanding-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('pod-outstanding') }}" class="nav-link px-4 {{ request()->is('pod/outstanding') || request()->is('pod/outstanding/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Outstanding</a></li>
                            </ul>
                        @endcan
                        <!-- closed-->
                        @can('pod-closed-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('pod-closed') }}" class="nav-link px-4 {{ request()->is('pod/closed') || request()->is('pod/closed/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Closed</a></li>
                            </ul>
                        @endcan
                        <!-- orders all -->
                        <!-- <ul class="nav flex-column">
                            <li class="nav-item"><a href="" class="nav-link px-4"><i class="fa fa-dot-circle" aria-hidden="true"></i> Orders</a></li>
                        </ul> -->
                    </div>
                </li>
            @endcan
            <!-- invoice -->
            @php $invoices = ['invoice']; @endphp
            @can('invoice-main')
                <li class="nav-item" style="border-top: 1px solid white">
                    <a href="#" class="nav-link collapsed" data-bs-toggle="collapse" data-bs-target="#invoice-collapse" aria-expanded="true" role="button" aria-controls="finance-collapse">
                        <div class="d-flex justify-content-between expanded-menu">
                            <div class="{{ request()->is('invoice/*') ? 'text-light' : '' }}">
                                <i class="fas fa-tags"></i>
                                Invoice
                            </div>
                            <i class="fa fa-caret-down caret mt-1"></i>
                        </div>
                    </a>
                    <div class="collapse {{ request()->is('invoice/*') ? 'show' : '' }}" id="invoice-collapse" data-bs-parent="#invoice-collapse">
                        <div class="nav-item" style="margin-left:5%">
                            <a href="#" class="{{ (request()->is('invoice/dp')) || (request()->is('invoice/dp/*')) ? 'active text-light' : '' }} nav-link collapsed"
                                data-bs-toggle="collapse" data-bs-target="#invoice-dp-collapse" aria-expanded="true" role="button" aria-controls="invoice-dp-collapse">
                                <div class="d-flex justify-content-between expanded-menu">
                                    <div>
                                        <i class="fa fa fa-bookmark"></i>
                                        DP
                                    </div>
                                    <i class="fa fa-caret-down caret mt-1"></i>
                                </div>
                            </a>
                            <div class="collapse {{ (request()->is('invoice/dp')) || (request()->is('invoice/dp/*')) ? 'show' : '' }}" id="invoice-dp-collapse" data-bs-parent="#invoice-collapse">
                                <ul class="nav flex-column">
                                    <li class="nav-item"><a href="{{route('dp-orders')}}" class="nav-link px-4 {{ request()->is('invoice/dp/orders') || request()->is('invoice/dp/orders/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Orders</a></li>
                                </ul>
                                <ul class="nav flex-column">
                                    <li class="nav-item"><a href="{{route('dp-internal-invoices')}}" class="nav-link px-4 {{ request()->is('invoice/dp/internal') || request()->is('invoice/dp/internal/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Internal</a></li>
                                </ul>
                                <ul class="nav flex-column">
                                    <li class="nav-item"><a href="{{route('dp-external-invoices')}}" class="nav-link px-4 {{ request()->is('invoice/dp/external') || request()->is('invoice/dp/external/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> External</a></li>
                                </ul>
                                <ul class="nav flex-column">
                                    <li class="nav-item"><a href="{{route('dp-paid-invoices')}}" class="nav-link px-4 {{ request()->is('invoice/dp/paid') || request()->is('invoice/dp/paid/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Paid</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="nav-item" style="margin-left:5%">
                            <a href="#" class="{{ (request()->is('invoice/settlement')) || (request()->is('invoice/settlement/*')) ? 'active text-light' : '' }} nav-link collapsed"
                                data-bs-toggle="collapse" data-bs-target="#invoice-settlement-collapse" aria-expanded="true" role="button" aria-controls="invoice-settlement-collapse">
                                <div class="d-flex justify-content-between expanded-menu">
                                    <div>
                                        <i class="fa fa-bookmark"></i>
                                        Settlement
                                    </div>
                                    <i class="fa fa-caret-down caret mt-1"></i>
                                </div>
                            </a>
                            <div class="collapse {{ (request()->is('invoice/settlement')) || (request()->is('invoice/settlement/*')) ? 'show' : '' }}" id="invoice-settlement-collapse" data-bs-parent="#invoice-collapse">
                                <!-- adjustment-->
                                @can('invoice-cost_adjustment-read')
                                    <ul class="nav flex-column">
                                        <li class="nav-item"><a href="{{ route('invoice-cost-adjustment') }}" class="nav-link px-4 {{ request()->is('invoice/settlement/cost/adjustment') || request()->is('invoice/settlement/cost/adjustment/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Cost Adjustment</a></li>
                                    </ul>
                                @endcan
                                <!-- pre-invoice -->
                                @can('invoice-pre_invoice-read')
                                    <ul class="nav flex-column">
                                        <li class="nav-item"><a href="{{ route('pre-invoice') }}" class="nav-link px-4 {{ request()->is('invoice/settlement/pre-invoice') || request()->is('invoice/settlement/pre-invoice/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Pre Invoice</a></li>
                                    </ul>
                                @endcan
                                <!-- internal-->
                                @can('invoice-internal-read')
                                    <ul class="nav flex-column">
                                        <li class="nav-item"><a href="{{ route('invoice-internal') }}" class="nav-link px-4 {{ request()->is('invoice/settlement/internal') || request()->is('invoice/settlement/internal/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Internal</a></li>
                                    </ul>
                                @endcan
                                <!-- external -->
                                @can('invoice-external-read')
                                    <ul class="nav flex-column">
                                        <li class="nav-item"><a href="{{ route('invoice-external') }}" class="nav-link px-4 {{ request()->is('invoice/settlement/external') || request()->is('invoice/settlement/external/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> External</a></li>
                                    </ul>
                                @endcan
                                <!-- paid -->
                                @can('invoice-paid-read')
                                    <ul class="nav flex-column">
                                        <li class="nav-item"><a href="{{ route('invoice-paid') }}" class="nav-link px-4 {{ request()->is('invoice/settlement/paid') || request()->is('invoice/settlement/paid/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Paid</a></li>
                                    </ul>
                                @endcan
                            </div>
                        </div>
                    </div>
                </li>
            @endcan
            <!-- vendor ap -->
            @php $vendor_aps = ['order','vendor-credit','cost-adjustment','pre-invoice','payment/outstanding','payment/paid']; @endphp
            @can('vendor_ap-main')
                <li class="nav-item" style="border-top: 1px solid white">
                    <a href="#" class="{{ (request()->is('vendor-ap')) || (request()->is('vendor-ap/*')) ? 'active text-light' : '' }} nav-link collapsed"
                       data-bs-toggle="collapse" data-bs-target="#vendor_ap-collapse" aria-expanded="true" role="button" aria-controls="ap-collapse">
                        <div class="d-flex justify-content-between expanded-menu">
                            <div>
                                <i class="fa fa-usd"></i>
                                Vendor AP
                            </div>
                            <i class="fa fa-caret-down caret mt-1"></i>
                        </div>
                    </a>
                    <div class="collapse @foreach($vendor_aps as $vendor_ap) {{ request()->is('vendor-ap/'.$vendor_ap) || request()->is('vendor-ap/'.$vendor_ap.'/*') ? 'show' : '' }} @endforeach" id="vendor_ap-collapse" data-bs-parent="#sidebarMenu">
                        <!-- vendor credit-->
                        @can('vendor_ap-vendor_credit-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('vap-vendor-credit') }}" class="nav-link px-4 {{ request()->is('vendor-ap/vendor-credit') || request()->is('vendor-ap/vendor-credit/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Vendor Credit</a></li>
                            </ul>
                        @endcan
                        <!-- order all -->
                        @can('vendor_ap-order-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('vap-order') }}" class="nav-link px-4 {{ request()->is('vendor-ap/order') || request()->is('vendor-ap/order/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Order</a></li>
                            </ul>
                        @endcan
                        <!-- cost adjustment-->
                        @can('vendor_ap-cost_adjustment-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('vap-cost-adjustment') }}" class="nav-link px-4 {{ request()->is('vendor-ap/cost-adjustment') || request()->is('vendor-ap/cost-adjustment/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Cost Adjustment</a></li>
                            </ul>
                        @endcan
                        <!-- pre invoice-->
                        @can('vendor_ap-pre_invoice-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('vap-pre-invoice') }}" class="nav-link px-4 {{ request()->is('vendor-ap/pre-invoice') || request()->is('vendor-ap/pre-invoice/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Pre Invoice</a></li>
                            </ul>
                        @endcan
                        <!-- payment outstanding  -->
                        @can('vendor_ap-payment_outstanding-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('vap-payment-outstanding') }}" class="nav-link px-4 {{ request()->is('vendor-ap/payment/outstanding') || request()->is('vendor-ap/payment/outstanding/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Payment Outstanding</a></li>
                            </ul>
                        @endcan
                        <!-- payment paid -->
                        @can('vendor_ap-payment_paid-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('vap-payment-paid') }}" class="nav-link px-4 {{ request()->is('vendor-ap/payment/paid') || request()->is('vendor-ap/payment/paid/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Payment Paid</a></li>
                            </ul>
                        @endcan
                        <!-- payment histories-->
                        <!-- <ul class="nav flex-column">
                            <li class="nav-item"><a href="" class="nav-link px-4"><i class="fa fa-dot-circle" aria-hidden="true"></i> Payment Histories</a></li>
                        </ul> -->
                    </div>
                </li>
            @endcan
            <!-- customer ar -->
            @php $customer_ars = ['customer-ar']; @endphp
            @can('customer_ar-main')
                <li class="nav-item" style="border-top: 1px solid white">
                    <a href="#" class="{{ (request()->is('customer-ar')) || (request()->is('customer-ar/*')) ? 'active text-light' : '' }} nav-link collapsed"
                       data-bs-toggle="collapse" data-bs-target="#customer_ar-collapse" aria-expanded="true" role="button" aria-controls="customer_ar-collapse">
                        <div class="d-flex justify-content-between expanded-menu">
                            <div>
                                <i class="fa fa-usd"></i>
                                Customer AR
                            </div>
                            <i class="fa fa-caret-down caret mt-1"></i>
                        </div>
                    </a>
                    <div class="collapse @foreach($customer_ars as $customer_ar) {{ request()->is($customer_ar) || request()->is($customer_ar.'/*') ? 'show' : '' }} @endforeach" id="customer_ar-collapse" data-bs-parent="#sidebarMenu">
                            <ul class="nav flex-column">
                            @can('customer_ar-outstanding-read')
                                <li class="nav-item"><a href="{{ route('customer-ar-outstanding') }}" class="nav-link px-4 {{ request()->is('customer-ar/outstanding') || request()->is('customer-ar/outstanding/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> AR Outstanding</a></li>
                            @endcan
                            </ul>
                            <ul class="nav flex-column">
                            @can('customer_ar-closed-read')
                                <li class="nav-item"><a href="{{ route('customer-ar-closed') }}" class="nav-link px-4 {{ request()->is('customer-ar/closed') || request()->is('customer-ar/closed/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> AR Closed</a></li>
                            @endcan
                            </ul>
                        <!-- endcan -->
                            <ul class="nav flex-column">
                            @can('customer_ar-payment-read')
                                <li class="nav-item"><a href="{{ route('customer-ar-payment-list') }}" class="nav-link px-4 {{ request()->is('customer-ar/received/payment/list') || request()->is('customer-ar/received/payment/list/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> AR Payment List</a></li>
                            @endcan
                            </ul>
                    </div>
                </li>
            @endcan
            <!-- payroll -->
            @php $payrolls = ['payroll']; @endphp
            @can('payroll-main')
                <li class="nav-item" style="border-top: 1px solid white">
                    <a href="#" class="{{ (request()->is('payroll')) || (request()->is('payroll/*')) ? 'active text-light' : '' }} nav-link collapsed"
                       data-bs-toggle="collapse" data-bs-target="#payroll-collapse" aria-expanded="true" role="button" aria-controls="payroll-collapse">
                        <div class="d-flex justify-content-between expanded-menu">
                            <div>
                                <i class="fa-brands fa-elementor"></i>
                                Payroll
                            </div>
                            <i class="fa fa-caret-down caret mt-1"></i>
                        </div>
                    </a>
                    <div class="collapse @foreach($payrolls as $payroll) {{ request()->is($payroll) || request()->is($payroll.'/*') ? 'show' : '' }} @endforeach" id="payroll-collapse" data-bs-parent="#sidebarMenu">
                        <!-- driver payroll -->

                        <ul class="nav flex-column">
                            <li class="nav-item"><a href="{{route('driver-insentif')}}" class="nav-link px-4 {{ request()->is('payroll/driver/insentif') || request()->is('payroll/driver/insentif/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Dashboard</a></li>
                        </ul>
                        @can('payroll-pre_payroll-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{route('hr-driver-pre-payroll')}}" class="nav-link px-4 {{ request()->is('payroll/driver/pre-payroll') || request()->is('payroll/driver/pre-payroll/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Pre Payroll</a></li>
                            </ul>
                        @endcan
                        @can('payroll-outstanding-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{route('hr-payroll-outstanding')}}" class="nav-link px-4 {{ request()->is('payroll/driver/payroll/outstanding') || request()->is('payroll/driver/payroll/outstanding/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Payroll Outstanding</a></li>
                            </ul>
                        @endcan
                        @can('payroll-closed-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{route('hr-payroll-closed')}}" class="nav-link px-4 {{ request()->is('payroll/driver/payroll/closed') || request()->is('payroll/driver/payroll/closed/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Payroll Closed</a></li>
                            </ul>
                        @endcan
                    </div>
                </li>
            @endif
            <!-- accountings -->
            @php $accountings = ['accounting']; @endphp
            @can('accounting-main')
                <li class="nav-item" style="border-top: 1px solid white; border-bottom: 1px solid white">
                    <a href="#" class="{{ (request()->is('accounting')) || (request()->is('accounting/*')) ? 'active text-light' : '' }} nav-link collapsed"
                       data-bs-toggle="collapse" data-bs-target="#accounting-collapse" aria-expanded="true" role="button" aria-controls="accounting-collapse">
                        <div class="d-flex justify-content-between expanded-menu">
                            <div>
                                <i class="far fa-money-bill-alt"></i>
                                Accounting
                            </div>
                            <i class="fa fa-caret-down caret mt-1"></i>
                        </div>
                    </a>
                    <div class="collapse @foreach($accountings as $accounting) {{ request()->is($accounting) || request()->is($accounting.'/*') ? 'show' : '' }} @endforeach" id="accounting-collapse" data-bs-parent="#sidebarMenu">
                        @can('accounting-trucking_revenue-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('trucking-revenue-accounting') }}" class="nav-link px-4 {{ request()->is('accounting/trucking-revenue') || request()->is('accounting/trucking-revenue/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Trucking Revenue</a></li>
                            </ul>
                        @endcan
                        @can('accounting-dpapv-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('trucking-dpapv-accounting') }}" class="nav-link px-4 {{ request()->is('accounting/trucking-dpapv') || request()->is('accounting/trucking-dpapv/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Trucking DP/Pelunasan</a></li>
                            </ul>
                        @endcan
                        <!-- <ul class="nav flex-column">
                            <li class="nav-item"><a href="{{ route('trucking-cost-accounting') }}" class="nav-link px-4 {{ request()->is('accounting/trucking-cost') || request()->is('accounting/trucking-cost/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Trucking Cost</a></li>
                        </ul> -->
                    </div>
                </li>
            @endif
            <!-- investor -->
            @php $investments = ['investment']; @endphp
            @can('investments-main')
                <li class="nav-item" style="border-top: 1px solid white; border-bottom: 1px solid white">
                    <a href="#" class="{{ (request()->is('investment')) || (request()->is('investment/*')) ? 'active text-light' : '' }} nav-link collapsed"
                    data-bs-toggle="collapse" data-bs-target="#investment-collapse" aria-expanded="true" role="button" aria-controls="investment-collapse">
                        <div class="d-flex justify-content-between expanded-menu">
                            <div>
                                <i class="far fa-money-bill-alt"></i>
                                Investment
                            </div>
                            <i class="fa fa-caret-down caret mt-1"></i>
                        </div>
                    </a>
                    <div class="collapse @foreach($investments as $investment) {{ request()->is($investment) || request()->is($investment.'/*') ? 'show' : '' }} @endforeach" id="investment-collapse" data-bs-parent="#sidebarMenu">
                        <ul class="nav flex-column">
                            <li class="nav-item"><a href="{{ route('investment-dashboard') }}" class="nav-link px-4 {{ request()->is('investment/dashboard') || request()->is('investment/dashboard/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Dashboard</a></li>
                        </ul>
                        @can('investments-investor')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('investor') }}" class="nav-link px-4 {{ request()->is('investment/investor') || request()->is('investment/investor/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Investor</a></li>
                            </ul>
                        @endcan
                        @can('investments-addfunds')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('balances') }}" class="nav-link px-4 {{ request()->is('investment/balances') || request()->is('investment/balances/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Addfunds</a></li>
                            </ul>
                        @endcan
                        @can('investments-pricelist')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('invest-price') }}" class="nav-link px-4 {{ request()->is('investment/price') || request()->is('investment/price/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Price List</a></li>
                            </ul>
                        @endcan
                        @can('investments-traction')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('traction') }}" class="nav-link px-4 {{ request()->is('investment/traction') || request()->is('investment/traction/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Traction</a></li>
                            </ul>
                        @endcan
                        @can('investments-witdraw')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('withdraw') }}" class="nav-link px-4 {{ request()->is('investment/withdraw') || request()->is('investment/withdraw/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Withdraw</a></li>
                            </ul>
                        @endcan
                        @can('investments-cashflow')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('investment-cashflow') }}" class="nav-link px-4 {{ request()->is('investment/cashflow') || request()->is('investment/cashflow/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Cahsflow</a></li>
                            </ul>
                        @endcan
                    </div>
                </li>
            @endcan
            <!-- reports -->
            @php $reports = ['report']; @endphp
            @can('report-main')
                <li class="nav-item" style="border-top: 1px solid white; border-bottom: 1px solid white">
                    <a href="#" class="{{ (request()->is('report')) || (request()->is('report/*')) ? 'active text-light' : '' }} nav-link collapsed"
                       data-bs-toggle="collapse" data-bs-target="#report-collapse" aria-expanded="true" role="button" aria-controls="report-collapse">
                        <div class="d-flex justify-content-between expanded-menu">
                            <div>
                                <i class="fa fa-line-chart"></i>
                                Report
                            </div>
                            <i class="fa fa-caret-down caret mt-1"></i>
                        </div>
                    </a>
                    <div class="collapse @foreach($reports as $report) {{ request()->is($report) || request()->is($report.'/*') ? 'show' : '' }} @endforeach" id="report-collapse" data-bs-parent="#sidebarMenu">
                        <!-- cost report -->
                        <!-- <ul class="nav flex-column">
                            <li class="nav-item"><a href="" class="nav-link px-4"><i class="fa fa-dot-circle" aria-hidden="true"></i> Cost Report</a></li>
                        </ul> -->
                        <!-- order report -->
                        @can('report-order-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('order-support-report') }}" class="nav-link px-4 {{ request()->is('report/order') || request()->is('report/order/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Order Report</a></li>
                            </ul>
                        @endcan
                        <!-- pod report-->
                        @can('report-pod-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('pod-ots-report') }}" class="nav-link px-4 {{ request()->is('report/pod') || request()->is('report/pod/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Pod Report</a></li>
                            </ul>
                        @endcan
                        <!-- invoice report -->
                        @can('report-invoice-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('invoice-ots-report') }}" class="nav-link px-4 {{ request()->is('report/invoice') || request()->is('report/invoice/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Invoice Report</a></li>
                            </ul>
                        @endcan
                        <!-- customer report -->
                        @can('report-customer-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('customer-report') }}" class="nav-link px-4 {{ request()->is('report/customer') || request()->is('report/customer/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Customer Report</a></li>
                            </ul>
                        @endcan
                        <!-- vendor report -->
                        @can('report-vendor-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('vendor-report') }}" class="nav-link px-4 {{ request()->is('report/vendor') || request()->is('report/vendor/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Vendor Report</a></li>
                            </ul>
                        @endcan
                        <!-- fleet report -->
                        @can('report-fleet-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('fleet-report') }}" class="nav-link px-4 {{ request()->is('report/fleet') || request()->is('report/fleet/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Fleet Report</a></li>
                            </ul>
                        @endcan
                        <!-- driver report -->
                        @can('report-driver-read')
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="{{ route('driver-report') }}" class="nav-link px-4 {{ request()->is('report/driver') || request()->is('report/driver/*') ? 'active text-light' : '' }}"><i class="fa fa-dot-circle" aria-hidden="true"></i> Driver Report</a></li>
                            </ul>
                        @endcan
                    </div>
                </li>
            @endcan
        </ul>
    </div>
</nav>
<script>
    $(document).ready(function() {
        let wrapper_height = $('.show').height();
        let li_height = $('.show ul').height();
        let li_index = $('.show a').index($('.active text-light'))+1;
        let max_content = Math.ceil(wrapper_height/li_height);
        if(li_index >= max_content) {
            $('.show').scrollTop(li_height*(li_index-3));
        }
    });
    $(document).on('click', 'a.nav-link', function() {
        $(this).find('.caret').toggleClass('fa-caret-down');
        $(this).find('.caret').toggleClass('fa-caret-up');
        // $('a.nav-link').removeClass('setBackgroundNavLink');
        // $('a.nav-link').css('color', '');
        // $(this).addClass('setBackgroundNavLink');
        // $(this).css('color', 'whitesmoke');
    });
</script>
