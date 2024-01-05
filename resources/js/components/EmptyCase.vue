<script setup>
import { useRouter } from "vue-router";
import Button from '@/components/Button.vue';
const props = defineProps({
  title: {
    type: String,
    required: false,
  },
  actionLabel: {
    type: String,
    required: false,
  },
  actionTo: {
    type: [String, Object],
    required: false,
  },
  dangerIcon: {
    type: Boolean,
    required: false,
    default: false,
  },
  hasDescription: {
    type: String,
    required: false,
  },
});

const router = useRouter();

const occurAction = () => {
  if (props.actionTo) {
    router.push(props.actionTo);
  } else {
    emits("clicked");
  }
};
const emits = defineEmits(["clicked"]);
</script>

<template>
  <div class="text-center bg-white mt-8 py-16 px-8 rounded-2xl">
    <span
      class="inline-block p-2.5  rounded-full "
      :class="
        props.dangerIcon
          ? 'text-red-500 bg-red-200  pulse-alert shadow-[0_0_8px_8px_#fee2e2]'
          : 'text-primary-100 bg-primary-20 shadow-[0_0_8px_8px_#F3FAFA] pulse-primary'
      "
      ><svg
        width="38"
        height="38"
        viewBox="0 0 38 38"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
      >
        <path 
          d="M19 12.3333V19M19 25.6667H19.0167M35.6667 19C35.6667 28.2048 28.2048 35.6667 19 35.6667C9.7953 35.6667 2.33337 28.2048 2.33337 19C2.33337 9.79527 9.7953 2.33334 19 2.33334C28.2048 2.33334 35.6667 9.79527 35.6667 19Z"
          stroke="currentcolor"
          stroke-width="3"
          stroke-linecap="round"
          stroke-linejoin="round"
        />
      </svg>
    </span>
    <div class="max-w-[500px] mx-auto">
    <h3 class="text-2xl mt-7 leading-[1.5]" v-if="props.title">
      {{ props.title }}
    </h3>
    <p class="mt-4 max-w-[625px] mx-auto" v-if="props.hasDescription">
      {{ props.hasDescription }}
    </p>
    </div>
    
    <slot></slot>
    <Button
      classes="mt-6 py-3 px-10"
      @button-clicked="occurAction"
      v-if="props.actionLabel"
      >{{ props.actionLabel }}</Button
    >
  </div>
</template>
<style scoped>
.pulse-primary{
  -webkit-animation: pulse-shadow-primary 1.5s infinite;
}
@keyframes pulse-shadow-primary {
  0% {
    -moz-transform: scale(0.9);
    -ms-transform: scale(0.9);
    -webkit-transform: scale(0.9);
    transform: scale(0.9);
  }
  70% {
    -moz-transform: scale(1);
    -ms-transform: scale(1);
    -webkit-transform: scale(1);
    transform: scale(1);
    box-shadow: 0 0 0 20px #F2F7FC;
  }
  100% {
    -moz-transform: scale(0.9);
    -ms-transform: scale(0.9);
    -webkit-transform: scale(0.9);
    transform: scale(0.9);
    box-shadow: 0 0 0 0 #DCEAFC;
  }
}
.pulse-alert{
  -webkit-animation: pulse-shadow-alert 1.5s infinite;
}


@keyframes pulse-shadow-alert {
  0% {
    -moz-transform: scale(0.9);
    -ms-transform: scale(0.9);
    -webkit-transform: scale(0.9);
    transform: scale(0.9);
  }
  70% {
    -moz-transform: scale(1);
    -ms-transform: scale(1);
    -webkit-transform: scale(1);
    transform: scale(1);
    box-shadow: 0 0 0 20px #fef2f2;
  }
  100% {
    -moz-transform: scale(0.9);
    -ms-transform: scale(0.9);
    -webkit-transform: scale(0.9);
    transform: scale(0.9);
    box-shadow: 0 0 0 0 #fee2e2;
  }
}

</style>
