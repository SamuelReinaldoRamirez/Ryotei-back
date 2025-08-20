
<!-- JAVASCRIPT -->
<!-- Libs JS -->
<script src="{{asset_url('assetsweb/libs/jquery/dist/jquery.min.js')}}"></script>
<script src="{{asset_url('assetsweb/libs/%40fancyapps/fancybox/dist/jquery.fancybox.min.js')}}"></script>
<script src="{{asset_url('assetsweb/libs/bootstrap/dist/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{asset_url('assetsweb/libs/flickity/dist/flickity.pkgd.min.js')}}"></script>
<script src="{{asset_url('assetsweb/libs/highlightjs/highlight.pack.min.js')}}"></script>
<script src="{{asset_url('assetsweb/libs/jarallax/dist/jarallax.min.js')}}"></script>
<script src="{{asset_url('assetsweb/libs/list.js/dist/list.min.js')}}"></script>
<script src="{{asset_url('assetsweb/libs/simplebar/dist/simplebar.min.js')}}"></script>
<script src="{{asset_url('assetsweb/libs/smooth-scroll/dist/smooth-scroll.min.js')}}"></script>
<script src="{{asset_url('assetsweb/libs/flickity-fade/flickity-fade.js')}}"></script>
<script src="{{asset_url('assetsweb/libs/swiper/swiper.min.js')}}"></script>
<!-- Theme JS -->    
<script src="{{asset_url('assetsweb/js/theme.min.js')}}"></script>
<script src="{{asset_url('assetsweb/js/script.js')}}"></script>

<!-- Sweet-Alert  -->
<script src="{{asset_url('assets/vendor_components/sweetalert/sweetalert.min.js')}}"></script>
<script src="{{asset_url('assets/vendor_components/sweetalert/jquery.sweet-alert.custom.js')}}"></script>

<script>
    $(document).ready(function() {
        const urlParams = new URLSearchParams(window.location.search);
        const langParam = urlParams.get('lang');
        const defaultLang = 'fr';
        
        // Check if language is set and if we haven't already set it during this session
        if (!langParam && !localStorage.getItem('languageSet')) {
            // Redirect to set default language
            const url = "{{ route('change_language') }}";
            window.location.replace(url + "?lang=" + defaultLang);
            // Set a flag in localStorage to indicate the language has been set
            localStorage.setItem('languageSet', 'true');
        }

        // Language change on button click
        $('.changeLanguage').each(function() {
            $(this).on('click', function(event) {
                event.preventDefault();
                const lang = $(this).data('lang') || defaultLang;
                const url = "{{ route('change_language') }}";
                // Redirect to change language
                window.location.href = url + "?lang=" + lang;
            });
        });
    });
</script>