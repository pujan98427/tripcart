<script setup>
</script>

<template>
<div class="flex items-center justify-center min-h-screen overflow-hidden" >
    <!-- <spinner-svg1/> -->
     <div class="relative">
         <!-- <div class="loader"></div>  -->
         <div class="max-w-40">
            <img src="/images/loader.gif" alt="">
         </div>

     </div>
</div>

</template>
<style >

/* .loader {
  height: 15px;
  aspect-ratio: 6;
  display: flex;
}
.loader:before,
.loader:after {
  content: "";
  flex: 1;
  padding-left: calc(100%/6);
  background: radial-gradient(closest-side at calc(100%/3) 50%,#2A85FF 90%,#0000) 0/75% 100% content-box;
  animation: l21 2s infinite;
}
.loader:after {
  --_s:-1;
}
@keyframes l21 {
    0%       {transform:scale(var(--_s,1)) translate(0)    rotate(0)}
    25%      {transform:scale(var(--_s,1)) translate(-25%) rotate(0)}
    50%      {transform:scale(var(--_s,1)) translate(-25%) rotate(1turn)}
    75%,100% {transform:scale(var(--_s,1)) translate(0)    rotate(1turn)}
} */

/* second loader */

/* .loader2 {
  --w:10ch;
  font-weight: bold;
  font-family: monospace;
  font-size: 30px;
  line-height: 1.4em;
  letter-spacing: var(--w);
  width: var(--w);
  overflow: hidden;
  white-space: nowrap;
  color: #2A85FF;
  text-shadow: 
        calc( 0*var(--w)) 0 #2A85FF,calc(-1*var(--w)) 0 #2A85FF,calc(-2*var(--w)) 0 #2A85FF,calc(-3*var(--w)) 0 #2A85FF,calc(-4*var(--w)) 0 #2A85FF, 
        calc(-5*var(--w)) 0 #2A85FF,calc(-6*var(--w)) 0 #2A85FF,calc(-7*var(--w)) 0 #2A85FF,calc(-8*var(--w)) 0 #2A85FF,calc(-9*var(--w)) 0 #2A85FF;
  animation: l20 2s infinite linear;
}
.loader2:before {
  content:"Tripcart";
}

@keyframes l20 {
  9.09% {text-shadow: 
        calc( 0*var(--w)) -10px #2A85FF,calc(-1*var(--w)) 0 #2A85FF,calc(-2*var(--w)) 0 #2A85FF,calc(-3*var(--w)) 0 #2A85FF,calc(-4*var(--w)) 0 #2A85FF, 
        calc(-5*var(--w)) 0 #2A85FF,calc(-6*var(--w)) 0 #2A85FF,calc(-7*var(--w)) 0 #2A85FF,calc(-8*var(--w)) 0 #2A85FF,calc(-9*var(--w)) 0 #2A85FF}
  18.18% {text-shadow: 
        calc( 0*var(--w)) 0 #2A85FF,calc(-1*var(--w)) -10px #2A85FF,calc(-2*var(--w)) 0 #2A85FF,calc(-3*var(--w)) 0 #2A85FF,calc(-4*var(--w)) 0 #2A85FF, 
        calc(-5*var(--w)) 0 #2A85FF,calc(-6*var(--w)) 0 #2A85FF,calc(-7*var(--w)) 0 #2A85FF,calc(-8*var(--w)) 0 #2A85FF,calc(-9*var(--w)) 0 #2A85FF}
  27.27% {text-shadow: 
        calc( 0*var(--w)) 0 #2A85FF,calc(-1*var(--w)) 0 #2A85FF,calc(-2*var(--w)) -10px #2A85FF,calc(-3*var(--w)) 0 #2A85FF,calc(-4*var(--w)) 0 #2A85FF, 
        calc(-5*var(--w)) 0 #2A85FF,calc(-6*var(--w)) 0 #2A85FF,calc(-7*var(--w)) 0 #2A85FF,calc(-8*var(--w)) 0 #2A85FF,calc(-9*var(--w)) 0 #2A85FF}
  36.36% {text-shadow: 
        calc( 0*var(--w)) 0 #2A85FF,calc(-1*var(--w)) 0 #2A85FF,calc(-2*var(--w)) 0 #2A85FF,calc(-3*var(--w)) -10px #2A85FF,calc(-4*var(--w)) 0 #2A85FF, 
        calc(-5*var(--w)) 0 #2A85FF,calc(-6*var(--w)) 0 #2A85FF,calc(-7*var(--w)) 0 #2A85FF,calc(-8*var(--w)) 0 #2A85FF,calc(-9*var(--w)) 0 #2A85FF}
  45.45% {text-shadow: 
        calc( 0*var(--w)) 0 #2A85FF,calc(-1*var(--w)) 0 #2A85FF,calc(-2*var(--w)) 0 #2A85FF,calc(-3*var(--w)) 0 #2A85FF,calc(-4*var(--w)) -10px #2A85FF, 
        calc(-5*var(--w)) 0 #2A85FF,calc(-6*var(--w)) 0 #2A85FF,calc(-7*var(--w)) 0 #2A85FF,calc(-8*var(--w)) 0 #2A85FF,calc(-9*var(--w)) 0 #2A85FF}
  54.54% {text-shadow: 
        calc( 0*var(--w)) 0 #2A85FF,calc(-1*var(--w)) 0 #2A85FF,calc(-2*var(--w)) 0 #2A85FF,calc(-3*var(--w)) 0 #2A85FF,calc(-4*var(--w)) 0 #2A85FF, 
        calc(-5*var(--w)) -10px #2A85FF,calc(-6*var(--w)) 0 #2A85FF,calc(-7*var(--w)) 0 #2A85FF,calc(-8*var(--w)) 0 #2A85FF,calc(-9*var(--w)) 0 #2A85FF}
  63.63% {text-shadow: 
        calc( 0*var(--w)) 0 #2A85FF,calc(-1*var(--w)) 0 #2A85FF,calc(-2*var(--w)) 0 #2A85FF,calc(-3*var(--w)) 0 #2A85FF,calc(-4*var(--w)) 0 #2A85FF, 
        calc(-5*var(--w)) 0 #2A85FF,calc(-6*var(--w)) -10px #2A85FF,calc(-7*var(--w)) 0 #2A85FF,calc(-8*var(--w)) 0 #2A85FF,calc(-9*var(--w)) 0 #2A85FF}
  72.72% {text-shadow: 
        calc( 0*var(--w)) 0 #2A85FF,calc(-1*var(--w)) 0 #2A85FF,calc(-2*var(--w)) 0 #2A85FF,calc(-3*var(--w)) 0 #2A85FF,calc(-4*var(--w)) 0 #2A85FF, 
        calc(-5*var(--w)) 0 #2A85FF,calc(-6*var(--w)) 0 #2A85FF,calc(-7*var(--w)) -10px #2A85FF,calc(-8*var(--w)) 0 #2A85FF,calc(-9*var(--w)) 0 #2A85FF}
  81.81% {text-shadow: 
        calc( 0*var(--w)) 0 #2A85FF,calc(-1*var(--w)) 0 #2A85FF,calc(-2*var(--w)) 0 #2A85FF,calc(-3*var(--w)) 0 #2A85FF,calc(-4*var(--w)) 0 #2A85FF, 
        calc(-5*var(--w)) 0 #2A85FF,calc(-6*var(--w)) 0 #2A85FF,calc(-7*var(--w)) 0 #2A85FF,calc(-8*var(--w)) -10px #2A85FF,calc(-9*var(--w)) 0 #2A85FF}
  90.90% {text-shadow: 
        calc( 0*var(--w)) 0 #2A85FF,calc(-1*var(--w)) 0 #2A85FF,calc(-2*var(--w)) 0 #2A85FF,calc(-3*var(--w)) 0 #2A85FF,calc(-4*var(--w)) 0 #2A85FF, 
        calc(-5*var(--w)) 0 #2A85FF,calc(-6*var(--w)) 0 #2A85FF,calc(-7*var(--w)) 0 #2A85FF,calc(-8*var(--w)) 0 #2A85FF,calc(-9*var(--w)) -10px #2A85FF}
} */
</style>
