<script setup lang="ts">
import AuthContainer from "@/components/auth/AuthContainer.vue";
import Card from "@/components/auth/Card.vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import SelectField from "@/components/SelectField.vue";
import { useRouter } from "vue-router";

const router = useRouter();
function redirectToPage(){
    
    router.push({ name: "dashboard" });
    
}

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
                        classes="py-[11px] px-6 "
                        @click="redirectToPage"
                    >
                        Next
                    </Button>
                </div>

                
            </form>
             <router-link
                 to="dashboard"
                    >
                        Next
            </router-link>
        </Card>
    </AuthContainer>
</template>
