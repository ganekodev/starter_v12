<script src="{{asset('../js/jquery/jquery-3.5.1.js')}}"></script>
<script src="{{asset('../js/datatables/datatables.min.js')}}"></script>
<script src="{{asset('../js/sweetalert2/sweetalert2.min.js')}}"></script>
<script src="{{asset('../js/momentjs/moment.min.js')}}"></script>
<script src="{{asset('../js/momentjs/moment-with-locales.min.js')}}"></script>
<script>
    $(document).on('click', '#btn_sidebar_toggler', function() {
        $('#navbar_brand').toggleClass('hide-sidebar');
        $('#navbar_brand').toggleClass('show-sidebar');
        $('#sidebarMenu').toggleClass('hide-sidebar');
        $('#sidebarMenu').toggleClass('show-sidebar');
        $('#main-app').toggleClass('shrink-main-content');
        $('#main-app').toggleClass('stretch-main-content');
        $('.fixed-bottom').toggleClass('shrink-main-content');
        $('.fixed-bottom').toggleClass('stretch-main-content');
    });
    function result_direction(input_text, result_ul, btn_wrapper) {
        let input_top       = $('#'+input_text).position().top;
        let ul_top          = $('#'+result_ul).position().top;
        let ul_height       = $('#'+result_ul).height();
        let direction       = input_top - ul_height - 2.5;

        let result_height   = ul_top + ul_height + 60;
        let btn_wrapper_top = $('#'+btn_wrapper).position().top;

        if(result_height >= btn_wrapper_top) {
            $('#'+result_ul).css('top', direction+'px');
            $('#'+btn_wrapper).addClass('dropup');
        }
    }
</script>

