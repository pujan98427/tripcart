<script setup lang="ts">
import Input from "@/components/Input.vue";
import { Quill, QuillEditor } from "@vueup/vue-quill";
import "@vueup/vue-quill/dist/vue-quill.snow.css";
import { storeToRefs } from "pinia";
import { customFormStore } from "@/store/customFormStore";
import VSelect from "vue-select";
import smartTags from "@/helpers/customFormSmartTags";
import ValidationError from "@/components/ValidationError.vue";
import HelpToolSvg from "../../svgs/HelpToolSvg.vue";
import ToolTip from "../../components/ToolTip.vue";
import { ref, nextTick, watch } from "vue";

const formStore = customFormStore();
const { formSettingTabs, formSettingCurrentTab, customForm, fromAddresses } = storeToRefs(formStore);
const typedEmail = ref("");
const emailSelect = ref(null);
const adminEmails = ref(
    customForm.value.form_settings.admin_notification_to_address
        ? customForm.value.form_settings.admin_notification_to_address.split(",").map(email => email.trim()).filter(email => email)
        : []
);
const selectedEmails = ref(adminEmails.value);
const addSmartTagQuill = (text_to_add) => {
    let div = document.getElementById("editorquill");
    let quill_instance = Quill.find(div);
    var caret = quill_instance.getSelection(true);
    quill_instance.insertText(caret, text_to_add);
};

const addSmartTag = (text_to_add, element) => {
    let input = document.getElementById(element);
    let start_position = input.selectionStart;
    let end_position = input.selectionEnd;
    input.value = `${input.value.substring(
        0,
        start_position
    )}${text_to_add}${input.value.substring(end_position, input.value.length)}`;
    input.focus();
    input.dispatchEvent(new Event("input", { bubbles: true }));
};



const onSearch = (search) => {
    typedEmail.value = search;
};

const addEmailAddress = () => {
    if (typedEmail.value && typedEmail.value.trim()) {
        const email = typedEmail.value.trim();
        // Add to adminEmails if not already present
        if (!adminEmails.value.includes(email)) {
            adminEmails.value.push(email);
        }

        // Add to selectedEmails if not already present
        if (!selectedEmails.value.includes(email)) {
            selectedEmails.value.push(email);
        }
        
        // Ensure form_settings exists and is properly structured
        if (!customForm.value.form_settings) {
            customForm.value.form_settings = {};
        }
        
        // Use Vue's reactive system properly
        customForm.value.form_settings = {
            ...customForm.value.form_settings,
            admin_notification_to_address: selectedEmails.value.join(", ")
        };
        
        typedEmail.value = "";
        console.log(typedEmail.value);
        // Focus the input after adding email
        nextTick(() => {
            if (emailSelect.value) {
                emailSelect.value.search = "";
                // emailSelect.value.$refs.search.focus();
            }
        });
    }
    typedEmail.value = "";
};

watch(selectedEmails, (newVal) => {
    // Ensure form_settings exists and is properly structured
    if (!customForm.value.form_settings) {
        customForm.value.form_settings = {};
    }
    
    // Use Vue's reactive system properly
    customForm.value.form_settings = {
        ...customForm.value.form_settings,
        admin_notification_to_address: newVal.join(", ")
    };
});

</script>

<template>
    <h2 class="text-3xl">Settings</h2>
    <div class="border-b border-base-30 my-6">
        <nav aria-label="Tabs" class="-mb-px flex space-x-5">
            <button
                v-for="(item) in formSettingTabs"
                :key="item.label"
                :class="[
                    formSettingCurrentTab === item.current
                        ? 'border-primary-100 text-primary-100'
                        : ' border-base-30 hover:border-primary-100 hover:text-primary-100 text-base-50',
                    'inline-flex items-center border-b text-sm px-3 pb-3 text-This is whatsm font-medium',
                ]"
                @click.prevent="formStore.toggleFormSettingTabHandler(item.current)"
            >
                {{ item.label }}
            </button>
        </nav>
    </div>
    <!-- "formSettingCurrentTab=='email_notifications'" -->
    <transition
        enter-active-class="transition ease-out duration-100"
        enter-from-class="transform opacity-0 scale-95"
        enter-to-class="transform opacity-100 scale-100"
        leave-active-class="transition ease-in duration-75"
        leave-from-class="transform opacity-100 scale-100"
        leave-to-class="transform opacity-0 scale-95"
    >
    <div v-if="formSettingCurrentTab == 'general_settings'" class="space-y-6">
        <div class="flex flex-col tablet-md:flex-row gap-4">
            <div class="basis-[200px] inline-flex items-center gap-1.5">
                <label class="text-sm font-semibold text-base-100" for="email_address"> Button Label</label>
            </div>
            <div class="flex-1">
                <Input v-model="customForm.button_label" class="w-full" placeholder="Button Label" type="text"/>
            </div>
        </div>        
    </div>
    </transition>
    <transition
        enter-active-class="transition ease-out duration-100"
        enter-from-class="transform opacity-0 scale-95"
        enter-to-class="transform opacity-100 scale-100"
        leave-active-class="transition ease-in duration-75"
        leave-from-class="transform opacity-100 scale-100"
        leave-to-class="transform opacity-0 scale-95"
    >
    <div v-if="formSettingCurrentTab == 'email_notifications'" class="space-y-6">
        <div class="border border-base-30 rounded-lg pt-4 px-6 pb-6">
            <h3 class="text-xl">Admin Notification</h3>
            <div class="border-b border-base-30 mt-4 mb-6"></div>
            <div class="flex flex-col tablet-md:flex-row gap-4">
                <div class="basis-[200px] inline-flex items-center gap-1.5">
                    <label class="text-sm font-semibold text-base-100" for="email_address"> To Address </label>
                </div>
                <div class="flex-1">
                    <!-- <Input v-model="customForm.form_settings.admin_notification_to_address" class="w-full" placeholder="Email address" type="email"/> -->
                    <v-select
                        ref="emailSelect"
                        v-model="selectedEmails"
                        class="w-full text-sm"
                        :options="adminEmails"
                        select-on-tab
                        clearable
                        multiple
                        @search="onSearch"
                        @keyup.enter="addEmailAddress"
                    />
                </div>
            </div>
            <div>
                <div class="flex justify-end space-x-2 mt-2">
                    <select
                        id="smart_tag_for_admin_subject"
                        class="sass-ui !bg-base-20 min-w-[210px] inline-block py-1.5 text-sm rounded-lg px-4 font-semibold text-base-400 mb-2"
                        @change="
                        addSmartTag(
                            (
                                $event.target as HTMLSelectElement
                            ).value, 'admin_notification_subject'
                        )
                    "
                    >
                        <!-- use select 2 -->
                        <option value="" selected disabled>
                            Personalization
                        </option>
                        <option
                            v-for="(
                            tag, index
                        ) in smartTags.subject"
                            :key="index"
                            :value="tag"
                        >
                            {{ tag }}
                        </option>
                    </select>
                </div>
                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[200px] inline-flex items-center gap-1.5">
                        <label class="text-sm font-semibold text-base-100" for="admin_notification_subject">Subject</label>
                    </div>
                    <div class="flex-1">
                        <Input id="admin_notification_subject" v-model="customForm.form_settings.admin_notification_subject" class="w-full" type="text"/>
                    </div>
                </div>
            </div>
        </div>
        <div class="border border-base-30 rounded-lg pt-4 px-6 pb-6">
            <h3 class="text-xl">Customer Notification</h3>
            <div class="border-b border-base-30 mt-4 mb-6"></div>
            <div class="space-y-4">
                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[200px] inline-flex items-center gap-1.5">
                        <label class="text-sm font-semibold text-base-100" for="email_address"> From Name </label>
                    </div>
                    <div class="flex-1">
                        <Input v-model="customForm.form_settings.from_name" class="w-full" placeholder="company name" type="text"/>
                    </div>
                </div>
                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[200px] inline-flex items-center gap-1.5">
                        <label class="text-sm font-semibold text-base-100" for="email_address"> From Email </label>
                        <span
                            class="align-middle inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                        >
                                                <HelpToolSvg />
                                                <ToolTip
                                                    class="max-w-[200px!important] !z-[99999]"
                                                    :centerMode="true"
                                                >
                                                    If you want to add a custom email you can do so by going to Email Notifications > Settings and choose other option and fill correct details.
                                                </ToolTip>
                                            </span>
                    </div>
                    <div class="flex-1">
                      <v-select
                        v-model="customForm.form_settings.from_address"
                        class="w-full text-sm"
                        :options="fromAddresses"
                        clearable
                        select-on-tab
                        :reduce="from_address => from_address.id">
                        placeholder="%admin_email%"
                        >
                        <template #no-options>
                          <span></span>
                        </template>
                      </v-select>
<!--                        <Input v-model="customForm.form_settings.from_address" class="w-full" placeholder="%admin_email% " type="email"/>-->
                    </div>
                </div>
                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[200px] inline-flex items-center gap-1.5">
                        <label class="text-sm font-semibold text-base-100" for="email_address"> Reply To </label>
                    </div>
                    <div class="flex-1">
                        <Input v-model="customForm.form_settings.reply_to" class="w-full" placeholder="%field_id='%'" type="email"/>
                    </div>
                </div>
<!--                <div class="flex flex-col tablet-md:flex-row gap-4">-->
<!--                    <div class="basis-[200px] inline-flex items-center gap-1.5">-->
<!--                        <label class="text-sm font-semibold text-base-100" for="email_address"> Email Subject </label>-->
<!--                    </div>-->
<!--                    <div class="flex-1">-->
<!--                        <Input v-model="customForm.form_settings.email_subject" class="w-full" placeholder="General Inquiry Form" type="text"/>-->
<!--                    </div>-->
<!--                </div>-->

                <div class="">
                    <div class="flex justify-end space-x-2">
                        <select
                            id="smart_tag_for_subject"
                            class="sass-ui !bg-base-20 min-w-[210px] inline-block py-1.5 text-sm rounded-lg px-4 font-semibold text-base-400 mb-2"
                            @change="
                            addSmartTag(
                                (
                                    $event.target as HTMLSelectElement
                                ).value, 'notification_subject'
                            )
                        "
                        >
                            <!-- use select 2 -->
                            <option value="" selected disabled>
                                Personalization
                            </option>
                            <option
                                v-for="(
                                tag, index
                            ) in smartTags.subject"
                                :key="index"
                                :value="tag"
                            >
                                {{ tag }}
                            </option>
                        </select>
                    </div>
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div class="basis-[200px] inline-flex items-center gap-1.5">
                            <label
                                class="text-sm font-semibold text-base-100"
                                for="notification_subject"
                            >
                                Subject</label
                            >
                        </div>
                        <div class="flex-1">
                            <Input
                                id="notification_subject"
                                v-model="customForm.form_settings.email_subject"
                                class="w-full"
                                type="text"
                            />
                        </div>
                    </div>
                </div>


              <div class="">
                <div class="flex items-center justify-between">
                  <label
                    for="enable_breadcrumb"
                    class="text-sm font-semibold text-base-100"
                  >
                    Email Content
                  </label>
                  <div class="space-x-2">
                    <select
                      class="sass-ui !bg-base-20 min-w-[210px] inline-block py-1.5 text-sm rounded-lg  px-4 font-semibold text-base-400"
                      @change="
                                addSmartTagQuill(
                                    (
                                        $event.target as HTMLSelectElement
                                    ).value
                                )
                            "
                    >
                      <!-- use select 2 -->
                      <option value="" selected disabled>
                        Personalization
                      </option>
                      <option
                        v-for="(
                                    tag, index
                                ) in smartTags.content"
                        :key="index"
                        :value="tag"
                      >
                        {{ tag }}
                      </option>
                    </select>
                  </div>
                </div>

                <div class="mt-4">
                  <QuillEditor
                    id="editorquill"
                    v-model:content="customForm.form_settings.email_message"
                    theme="snow"
                    toolbar="essential"
                    content-type="html"
                    style="min-height: 150px;font-size:14px !important; font-family: inherit;"
                  />
                </div>
              </div>

            </div>
        </div>
    </div>
    </transition>
    <!-- "formSettingCurrentTab=='confirmations'" -->
    <transition
        enter-active-class="transition ease-out duration-100"
        enter-from-class="transform opacity-0 scale-95"
        enter-to-class="transform opacity-100 scale-100"
        leave-active-class="transition ease-in duration-75"
        leave-from-class="transform opacity-100 scale-100"
        leave-to-class="transform opacity-0 scale-95"
    >
    <div v-if="formSettingCurrentTab == 'confirmation'" class="space-y-6">
        <div class="">
            <label class="text-sm font-semibold text-base-100" for="email_address"> Successful form submission message </label>
            <textarea v-model="customForm.form_settings.confirmation_message" class="w-full mt-1.5 h-32 border border-base-30 rounded p-4 min-h-[140px]" placeholder="Your text here..."></textarea>
        </div>
    </div>
    </transition>
</template>
