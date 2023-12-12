<script setup lang="ts">
import Input from "../components/Input.vue";
import Button from "../components/Button.vue";
import AuthContainer from "../components/auth/AuthContainer.vue";
import EyeSvg from "@/svgs/EyeSvg.vue";
import Card from "@/components/auth/Card.vue";


</script>

<template>
    <AuthContainer>
        <Card title="Create Your Free Account  ">
        <!-- login form -->
        <form class="mt-10" >
          <!-- <div class=" mb-4">
                        <label class="font-medium text-sm mb-2 inline-block" for="">Email</label>
                        <Input inputType="email" placeholder="email" v-model="credentials.email"/>
                    </div> -->
          <div class="">
            <div class=" mb-4 md:w-2/4 md:pr-2 md:inline-block">
              <label class="font-medium text-sm mb-2 inline-block" for=""
                >First Name</label
              >
              <Input
                inputType="text"
                placeholder="John"
                autofocus
              />
              
            </div>

            <div
              class=" mb-4 md:w-2/4 md:pl-2 md:inline-block align-top"
            >
              <label class="font-medium text-sm mb-2 inline-block" for=""
                >Last Name</label
              >
              <Input
                inputType="text"
                placeholder="Doe"
              />
             
            </div>
          </div>

          <div class=" mb-4 pw-hide relative">
            <!--toggle: pw-show -->
            <label class="font-medium text-sm mb-2 inline-block" for=""
              >Password</label
            >
            <Input
              placeholder="*********"
            />
            <span
              class="pw-icon absolute right-4 bottom-4 cursor-pointer"
            >
              <EyeSvg />
            </span>
          </div>
          
          <div class=" mb-4 pw-hide relative">
            <!--toggle: pw-show -->
            <label class="font-medium text-sm mb-2 inline-block" for=""
              >Confirm Password</label
            >
            <Input
              placeholder="*********"
            />
            <span
              class="pw-icon absolute right-4 bottom-4 cursor-pointer"
            >
              <EyeSvg />
            </span>
           
          </div>

          <div class="">
            <Button buttonType="submit" classes="px-4 py-[15px]" grow>
              <span
                class="inline-block align-middle mr-2 h-5 w-5"
              >
                <SpinnerSvg class="animate-spin" />
              </span>
              Create an account
            </Button>
          </div>
        </form>

        <div class="mt-6">
          <p class="text-[#9A9FA5] text-sm">
            <span
              >By creating an account, you agree to our
              <a
                class="text-primary-400 font-semibold underline-offset-4 hover:underline-offset-[6px] underline"
                href=""
                target="_blank"
                rel="noopener noreferrer"
                >Terms and Conditions</a
              >
              and
              <a
                class="text-primary-400 font-semibold underline-offset-4 hover:underline-offset-[6px] underline"
                href=""
                target="_blank"
                rel="noopener noreferrer"
                >Privacy Policy</a
              >.
            </span>
          </p>
        </div>
   
        </Card>
    </AuthContainer>
</template>
