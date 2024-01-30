@props([
  'text' => 'Copyright © Travel Engine. All Rights Reserved.',
])


<footer class=" absolute bottom-0 left-0 right-0">
    <div class="bg-base-70 text-white text-center py-6 px-4 mt-3">
        <p>{{$text}}</p>
    </div>
    
</footer>
<script>
    const injectFooterHeight = {
        init:function() {
            const footerHeight = document.querySelector('footer');
            window.addEventListener('load', ()=>{this.calcHeight(footerHeight)}); 
        },
        calcHeight: function(footerHeight) {
            document.documentElement.style.setProperty(
          "--footer-height",`${footerHeight.offsetHeight}px`
        );
        }
    }
    injectFooterHeight.init();
</script>