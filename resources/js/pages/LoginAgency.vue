<script setup lang="ts">
import AuthContainer from "@/components/auth/AuthContainer.vue";
import Card from "@/components/auth/Card.vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import useAuthHelper from '@/composables/useAuthHelper';
import SocialButton from "@/components/auth/SocialButton.vue";
import SelectField from "@/components/SelectField.vue";
const {redirectIfAuthenticated} = useAuthHelper();


</script>

<template>
    <AuthContainer>
        
        <Card title="What would you like to name your agency?" subTitle="You can always change this later on">
          <form class=" mt-10" @submit.prevent="loginSubmit">
                <div class="login-form__item ">
                    <label class="text-[#344054] text-sm font-medium">Your Agency Name <span class="text-[#E93D3D]">*</span></label>
                    <Input type="text" class="mt-1.5" placeholder="eg: Explore Himalaya"  />
                </div>
                <div class="login-form__item mt-4 ">
                    <label class="text-[#344054] text-sm font-medium">Travel Category <span class="text-[#E93D3D]">*</span></label>
                    <SelectField  class="mt-1.5" />
                </div>
              
                <div class="login-form__item text-right mt-14">
                    <Button 
                        buttonType="submit"
                        classes="py-[11px] px-6 "
                    >
                        Next
                    </Button>
                </div>
                
            </form>
             
        </Card>
    </AuthContainer>
</template>
