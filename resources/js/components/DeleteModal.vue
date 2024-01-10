<script setup>
import { ref, computed } from "vue";
import Input from "@/components/Input.vue";
import DeleteAlertSvg from "@/svgs/DeleteAlertSvg.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";

const props = defineProps({
  title: {
    type: String,
    required: true,
  },
  client_delete: {
    type: Boolean,
    required: false,
    default: false,
  },
  client_email: {
    type: String,
    required: false,
    default: "",
  },
});

</script>

<template>
  <div class="fixed z-[9999] top-0 left-0 bottom-0 right-0">
    <div
      class="overlay absolute z-0 top-0 left-0 right-0 bottom-0 bg-primary-900 opacity-30"
    ></div>
    <div class="flex justify-center items-center h-full w-full p-4">
      <div
        class="z-1 w-full"
        :class="props.client_delete ? 'max-w-[504px]' : 'max-w-[450px]'"
      >
        <!-- 504 -->
        <div class="bg-white relative rounded-2xl p-8">
          <span class="inline-block p-2.5  rounded-full text-red-500 bg-red-200  pulse-alert shadow-[0_0_8px_8px_#fee2e2]">
            <DeleteAlertSvg />
          </span>
          <h2 class="text-2xl text-base-500 mt-6">
            Delete this {{ props.title }}
          </h2>
          <div class="text-sm mt-4" >
            <p class="">
              Are you sure? This will permanently delete the client and all of
              their information.
            </p>
            <p class="text-alert-red mt-3">This cannot be reversed!</p>
            <p class="mt-3">
              If you want to continue, please enter your client's
              <span class="font-medium">{{ props.client_email }}</span> in the
              field below.
            </p>
            <div class="mt-6">
              <label
                class="text-sm text-base-500 font-medium mb-1.5 inline-block"
                for=""
                >Your Client Email</label
              >
              <Input
                inputType="email"
                placeholder="Enter your client's email address"
              />
            </div>
          </div>
          <p class="mt-2 text-sm" >
            Are you sure you want to delete this {{ props.title }}? This action
            cannot be undone.
          </p>

          <div class="mt-6 space-x-4">
            <!-- <Button classes="py-3.5 px-10">No, Cancel</Button> -->
            <button
              class="rounded-lg py-3.5 px-10 text-center border shadow-1 border-base-20 bg-white cursor-pointer text-base-20 font-semibold hover:bg-primary-100 hover:border-primary-100 hover:text-white"
             
            >
              No, Cancel
            </button>
            <ButtonOutline class="py-[7px] px-6"
            > No, Cancel</ButtonOutline>
            <button
              class="rounded-lg py-3.5 px-10 border shadow-1 bg-transparent text-alert-red border-alert-red cursor-pointer font-semibold text-alert-red hover:bg-alert-red text-center hover:text-white"
              
            >
              Yes, Delete
            </button>
          </div>
        </div>
      </div>
    </div>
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
    box-shadow: 0 0 0 20px #F3FAFA;
  }
  100% {
    -moz-transform: scale(0.9);
    -ms-transform: scale(0.9);
    -webkit-transform: scale(0.9);
    transform: scale(0.9);
    box-shadow: 0 0 0 0 #E9F5F5;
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