<script setup lang="ts">


const route = useRoute('users-view-id')

const userTab = ref(null)

const tabs = [
  { icon: 'tabler-user-check', title: 'Account' },
  { icon: 'tabler-lock', title: 'Security' },
  { icon: 'tabler-currency-dollar', title: 'Billing & Plan' },
  { icon: 'tabler-bell', title: 'Notifications' },
  { icon: 'tabler-link', title: 'Connections' },
]

const { data: userData } = await useApi<any>(`/apps/users/${route.params.id}`)
</script>

<template>
  <VRow v-if="userData">
    <VCol
      cols="12"
      md="5"
      lg="4"
    >
      <!-- <UserBioPanel :user-data="userData" /> -->
    </VCol>

    <VCol
      cols="12"
      md="7"
      lg="8"
    >
      <VTabs
        v-model="userTab"
        class="v-tabs-pill"
      >
        <VTab
          v-for="tab in tabs"
          :key="tab.icon"
        >
          <VIcon
            :size="18"
            :icon="tab.icon"
            class="me-1"
          />
          <span>{{ tab.title }}</span>
        </VTab>
      </VTabs>

      <VWindow
        v-model="userTab"
        class="mt-6 disable-tab-transition"
        :touch="false"
      >
        <VWindowItem>
          <!-- <UserTabAccount /> -->
        </VWindowItem>

        <VWindowItem>
          <!-- <UserTabSecurity /> -->
        </VWindowItem>

        <VWindowItem>
          <!-- <UserTabBillingsPlans /> -->
        </VWindowItem>

        <VWindowItem>
          <!-- <UserTabNotifications /> -->
        </VWindowItem>

        <VWindowItem>
          <!-- <UserTabConnections /> -->
        </VWindowItem>
      </VWindow>
    </VCol>
  </VRow>
  <VCard v-else>
    <VCardTitle class="text-center">
      No User Found
    </VCardTitle>
  </VCard>
</template>
