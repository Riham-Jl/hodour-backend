<script setup lang="ts">
import { PerfectScrollbar } from 'vue3-perfect-scrollbar'
// eslint-disable-next-line @typescript-eslint/consistent-type-imports
import type { VForm } from 'vuetify/components/VForm'
import { useI18n } from "vue-i18n"


interface Emit {
  (e: 'update:isDrawerOpen', value: boolean): void
  (e: 'update:userId', value: boolean): void
  (e: 'userData', value: any): void
}

interface Props {
  isDrawerOpen: boolean,
  userId : any
}

const props = defineProps<Props>()
const emit = defineEmits<Emit>()

const isFormValid = ref(false)
const refForm = ref<VForm>()
const name = ref('')
const email = ref('')
const password = ref('')
const admin = ref(false)
// const isEditMode = ref(false)
const tafakkuds_count = ref('')
const members_count = ref('')
const {t} = useI18n()
const isEditMode = computed(() => {
  console.log("props.userId ",props.userId)
  return  !!props.userId
})
// Watch for changes in userId to fetch data when drawer is opened with a userId
watch(() => props.userId, async (newUserId) => {
  if (newUserId) {
   const { data: userData } = await useApi<any>(createUrl('users/user_info/'+newUserId))
    name.value = userData.value.data.name
    email.value = userData.value.data.email
    admin.value = userData.value.data.type=='admin' ? true : false;
    tafakkuds_count.value = userData.value.data.allowed_tafakkuds_count
    members_count.value = userData.value.data.allowed_members_count
  }else{
        refForm.value?.reset()
    refForm.value?.resetValidation()
  }
})


// 👉 drawer close
const closeNavigationDrawer = () => {
  emit('update:isDrawerOpen', false)

  nextTick(() => {
    // refForm.value?.reset()
    // refForm.value?.resetValidation()
  })
}

const onSubmit = () => {
  refForm.value?.validate().then(({ valid }) => {
    if (valid) {
      emit('userData', {
        name: name.value,
        email: email.value,
        password: password.value,
        password_confirmation: password.value,
        admin: admin.value,
        tafakkuds_count: tafakkuds_count.value,
        members_count: members_count.value,
      })
      emit('update:isDrawerOpen', false)
      nextTick(() => {
        // refForm.value?.reset()
        // refForm.value?.resetValidation()
      })
    }
  })
}

const handleDrawerModelValueUpdate = (val: boolean) => {
  emit('update:isDrawerOpen', val)
}
</script>

<template>
  <VNavigationDrawer temporary :width="400" location="end" class="scrollable-content" :model-value="props.isDrawerOpen"
    @update:model-value="handleDrawerModelValueUpdate">
    <!-- 👉 Title -->
    <AppDrawerHeaderSection :title="t('Users.labels.AddUser')" @cancel="closeNavigationDrawer" />

    <PerfectScrollbar :options="{ wheelPropagation: false }">
      <VCard flat>
        <VCardText>
          <!-- 👉 Form -->
          <VForm ref="refForm" v-model="isFormValid" @submit.prevent="onSubmit">
            <VRow>
              <!-- 👉 Full name -->
              <VCol cols="12">
                <AppTextField v-model="name" :rules="[requiredValidator]" :label="t('Users.fields.Name')" :placeholder="t('Users.fields.Name')" />
              </VCol>

              <!-- 👉 Email -->
              <VCol cols="12">
                <AppTextField v-model="email" :rules="[requiredValidator, emailValidator]" :label="t('Users.fields.Email')"
                  placeholder="example@email.com" />
              </VCol>

              <!-- 👉 Password -->
              <VCol cols="12">
                <AppTextField v-model="password" :rules="isEditMode ? [passwordValidator] : [requiredValidator,passwordValidator]" :label="t('Users.fields.Password')"
                  :placeholder="t('Users.fields.Password')" />
              </VCol>

              <!-- 👉 tafakkuds_count -->
              <VCol cols="12">
                <AppTextField v-model="tafakkuds_count" type="number" :rules="[requiredValidator]"
                  :label="t('Users.fields.TafakkudsCount')" :placeholder="t('Users.fields.TafakkudsCountPlaceholder')" />
              </VCol>
              <!-- 👉 members_count -->
              <VCol cols="12">
                <AppTextField v-model="members_count" type="number" :rules="[requiredValidator]" :label="t('Users.fields.MembersCount')"
                  :placeholder="t('Users.fields.MembersCount')" />
              </VCol>

              <!-- 👉 Admin -->
              <VCol cols="12">
                <VSwitch :model-value="admin" :label="t('Users.fields.Admin')"/>
              </VCol>

              <!-- 👉 Submit and Cancel -->
              <VCol cols="12">
                <VBtn type="submit" class="me-3">
                  {{t('Actions.Submit')}}
                </VBtn>
                <VBtn type="reset" variant="outlined" color="secondary" @click="closeNavigationDrawer">
                  {{t('Actions.Cancel')}}
                </VBtn>
              </VCol>
            </VRow>
          </VForm>
        </VCardText>
      </VCard>
    </PerfectScrollbar>
  </VNavigationDrawer>
</template>
