<style>
    .navbar{
        background-image: linear-gradient(to right, #1A66C1, #1679AB);
    }
    #navbar_brand{
        background:#1A66C1;
        border-bottom: 0.2px solid white;
        border-right: 1px solid yellow;
    }
    .nav-item .nav-link .logout button {
        color: whitesmoke;
    }
    .nav-item .nav-link .logout button:hover {
        color: red;
    }
    #btn_sidebar_toggler{
        background:#1A66C1 !important;
    }
    .shadow-none{
        box-shadow: none !important;margin-bottom:1rem;min-height:2rem;
    }
    /* tablet */
    @media(max-width: 758px){
        #navbar_brand,#btn_sidebar_toggler{
            display:none !important;
        }
        #btn_hamburger_menu{
            display:block !important;
        }
    }
    /* mobile phone*/
    @media(max-width: 450){
        html{
            font-size: 55%;
        }
    }
</style>
<nav class="navbar navbar-dark bg-dark sticky-top p-0 flex-md-nowrap shadow navbar-expand-lg">
    <a id="navbar_brand" class="navbar-brand col-md-3 col-lg-2 me-0 px-3 show-sidebar" href="{{route('home')}}">{{config('app.name', 'Laravel')}}</a>
    <button id="btn_sidebar_toggler" data-bs-target="#sidebar" data-bs-toggle="collapse" class="btn-outline-light bg-dark ms-3 borders rounded-3 p-1 text-white" style="border: 0"><i class="fa fa-bars fa-lg py-2 p-1"></i></button>
    <div class="d-flex justify-content-between flex-row-reverse w-100 h-100">
        <button id="btn_hamburger_menu" data-bs-target="#sidebar" class="btn-outline-light bg-dark ms-3 borders rounded-3 p-1 text-white" style="border:0;display:none; background:#1679AB !important;"><i class="fa fa-bars fa-lg py-2 p-1"></i></button>
        <div class="pt-1">
            <div class="nav-item h-100">
                <div class="nav-link d-flex align-items-center text-light" aria-expanded="false">
                    @can('cashiers-cost_notif-read')
                        <span class="fa fa-bell text-danger" id="cost_notif" style="display:none;cursor:pointer;"></span> &nbsp;
                    @endcan
                    <div class="text-decoration-none text-light" id="account-detail" style="cursor:pointer">
                        {{auth()->user()->full_name}}
                    </div>
                    <div class="vr mx-2" style="border: 1px solid white"></div>
                    <form action="{{ route('logout') }}" method="post" class="mb-1">
                        @csrf
                        <div class="logout">
                            <button class="btn btn-sm btn-link p-0 mt-1" type="submit" style="background:transparent; text-decoration:none;">Log out</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>
<div class="modal fade" id="notif-modal" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="notif-modal-title"><b>Operations Cost Notif</b></h6>
                <button type="button" class="btn btn-sm" data-bs-dismiss="modal" style="background: transparent">
                    <i class="fa fa-bullhorn text-secondary" style="font-size: 1.3rem"></i>
                </button>
            </div>
            <div class="modal-body">
                <p id="geser_notif" class="mb-n3" style="display:none"></p>
                <p id="jalan_notif" class="mb-n3" style="display:none"></p>
                <p id="standby_notif" class="mb-n3" style="display:none"></p>
                <p id="muat_notif" class="mb-n3" style="display:none"></p>
                <p id="bongkar_notif" class="mb-n3" style="display:none"></p>
                <p id="meal_notif" class="mb-n3" style="display:none"></p>
                <p id="ampera_notif" class="mb-n3" style="display:none"></p>
                <p id="tol_notif" class="mb-n3" style="display:none"></p>
                <p id="asdp_notif" class="mb-n3" style="display:none"></p>
                <p id="kawalan_notif" class="mb-n3" style="display:none"></p>
                <p id="other_notif" class="mb-n3" style="display:none"></p>
                <p id="maintenance_notif" class="mb-n3" style="display:none"></p>
            </div>
        </div>
    </div>
</div>
@if (Session::has('alert-success'))
    <script>
        Swal.fire({
            width               : '30em',
            icon                : 'success',
            text                : "{{Session('alert-success')}}",
            timer               : 5000,
            showConfirmButton   : false,
            showClass   : {
                popup   : 'toast-animation-show animate__fadeInRight',
            },
            hideClass   : {
                popup   : 'toast-animation-hide animate__fadeOutRight',
            },
            toast       : true,
            position    : 'bottom-end',
            timerProgressBar    : true,
            showCloseButton     : true,
        });
    </script>
@endif
@if (Session::has('alert-error'))
    <script>
        Swal.fire({
            width               : '30em',
            icon                : 'error',
            text                : "{{Session('alert-error')}}",
            timer               : 5000,
            showConfirmButton   : false,
            showClass   : {
                popup   : 'toast-animation-show animate__fadeInRight',
            },
            hideClass   : {
                popup   : 'toast-animation-hide animate__fadeOutRight',
            },
            toast       : true,
            position    : 'bottom-end',
            timerProgressBar    : true,
            showCloseButton     : true,
        });
    </script>
@endif
@if ($errors->any())
    <script>
        Swal.fire({
            width               : '30em',
            icon                : 'error',
            text                : "Upload data failed. Please check your data!!!",
            timer               : 5000,
            showConfirmButton   : false,
            showClass   : {
                popup   : 'toast-animation-show animate__fadeInRight',
            },
            hideClass   : {
                popup   : 'toast-animation-hide animate__fadeOutRight',
            },
            toast       : true,
            position    : 'bottom-end',
            timerProgressBar    : true,
            showCloseButton     : true,
        });
    </script>
@endif
@include('inc.library')
<script>
    $(document).ready(function() {
        $.ajaxSetup({
            headers:{
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    });
    //
    $('#account-detail').on('click', function(){
        $('#detail-account-modal').modal('show');
    });
    function showHide() {
        var old_pass        = document.getElementById('old_password');
        var new_pass        = document.getElementById('new_password');
        var conf_pass       = document.getElementById('confirm_password');
        //
        if (old_pass.type === "password" && new_pass.type === "password" && conf_pass.type === "password") {
            old_pass.type   = "text";
            new_pass.type   = "text";
            conf_pass.type  = "text";
        } else {
            old_pass.type   = "password";
            new_pass.type   = "password";
            conf_pass.type  = "password";
        }
    }
</script>
