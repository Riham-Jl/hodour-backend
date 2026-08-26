<script setup lang="ts">
import { VDataTableServer } from 'vuetify/labs/VDataTable'

import { useI18n } from "vue-i18n"

// 👉 Store
const searchQuery = ref('')


// Data table options
const itemsPerPage = ref(10)
const page = ref(1)
const sortBy = ref()
const orderBy = ref()
const { t } = useI18n()
const isSnackbarVisible = ref(false)
// Update data table options
const updateOptions = (options: any) => {
  page.value = options.page
  sortBy.value = options.sortBy[0]?.key
  orderBy.value = options.sortBy[0]?.order
}

// Headers
const headers = [
  { title: t('Tafakkuds.fields.Name'), key: 'name' },
  { title: t('Tafakkuds.fields.Description'), key: 'description' },
  { title: t('Tafakkuds.fields.OwnerName'), key: 'owner_name' },
  { title: t('Tafakkuds.fields.MembersCount'), key: 'members_count' },
  { title: t('Tafakkuds.fields.DaysCount'), key: 'days_count' },
  { title: t('Tafakkuds.fields.UsersCount'), key: 'users_count' },
  { title: '', key: 'actions', sortable: false },
]

// 👉 Fetching users
const { data: tafakkudsData, execute: fetchUsers } = await useApi<any>(createUrl('tafakkuds', {
  query: {
    search_query: searchQuery,
    per_page: itemsPerPage,
    page,
    order: sortBy,
    order_by: orderBy,
  },
}))

console.log(tafakkudsData.value)
const tafakkuds = computed(() => {
  try {
    return tafakkudsData.value.data.data
  }
  catch {
    console.log(tafakkudsData.value)
    return []
  }
})
const totalUsers = computed(() => {
  try {
    return tafakkudsData.value.data.total
  }
  catch {
    return 0
  }
})

// 👉 search filters

const resolveUserRoleVariant = (role: string) => {
  const roleLowerCase = role.toLowerCase()

  if (roleLowerCase === 'subscriber')
    return { color: 'warning', icon: 'tabler-circle-check' }
  if (roleLowerCase === 'author')
    return { color: 'success', icon: 'tabler-user' }
  if (roleLowerCase === 'maintainer')
    return { color: 'primary', icon: 'tabler-chart-pie-2' }
  if (roleLowerCase === 'editor')
    return { color: 'info', icon: 'tabler-edit' }
  if (roleLowerCase === 'admin')
    return { color: 'secondary', icon: 'tabler-device-laptop' }

  return { color: 'primary', icon: 'tabler-note-book' }
}



const isAddNewUserDrawerVisible = ref(false)
const selectedUserId = ref('')



// 👉 Delete user
const deleteUser = async (id: number) => {
  await $api(`tafakkuds/${id}`, {
    method: 'DELETE',
  })

  fetchUsers()
}




const exportList = async () => {

  // await useApi<any>(createUrl('users', {
  //   query: {
  //     search_query: searchQuery,
  //     per_page: itemsPerPage,
  //     page,
  //     order: sortBy,
  //     order_by: orderBy,
  //     export: true,
  //     headers: {
  //       'Content-Disposition':
  //         'attachment; filename=users.xlsx',
  //       'Content-Type':
  //         'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
  //     },
  //     responseType: 'arraybuffer'
  //   },
  // })).then((res: any) => {
  //   const blob = new Blob([res.data.value])
  //   const link = document.createElement('a')
  //   link.href = URL.createObjectURL(blob)
  //   link.download = 'users.xlsx'
  //   link.click()
  //   URL.revokeObjectURL(link.href)
  // })

}
</script>

<template>
  <section>


    
    <VCard>
      <VCardText class="d-flex flex-wrap py-4 gap-4">
        <div class="me-3 d-flex gap-3">
          <AppSelect :model-value="itemsPerPage" :items="[
            { value: 10, title: '10' },
            { value: 25, title: '25' },
            { value: 50, title: '50' },
            { value: 100, title: '100' },
            { value: -1, title: 'All' },
          ]" style="inline-size: 6.25rem;" @update:model-value="itemsPerPage = parseInt($event, 10)" />
        </div>
        <VSpacer />

        <div class="app-user-search-filter d-flex align-center flex-wrap gap-4">
          <!-- 👉 Search  -->
          <div style="inline-size: 10rem;">
            <AppTextField v-model="searchQuery" placeholder="Search" density="compact" />
          </div>

          <!-- 👉 Export button -->
          <VBtn variant="tonal" color="secondary" prepend-icon="tabler-screen-share" @click="exportList">
            {{ t('Actions.Export') }}
          </VBtn>

        </div>
      </VCardText>

      <VDivider />

      <!-- SECTION datatable -->
      <VDataTableServer v-model:items-per-page="itemsPerPage" v-model:page="page" :items="tafakkuds"
        :items-length="totalUsers" :headers="headers" class="text-no-wrap" @update:options="updateOptions">
        <!-- User -->
        <template #item.name="{ item }">
          <div class="d-flex align-center">
            <VAvatar size="34" :variant="!item.image ? 'tonal' : undefined"
              :color="!item.image ? resolveUserRoleVariant(item.name).color : undefined" class="me-3">
              <VImg v-if="item.image" :src="item.image" />
              <span v-else>{{ avatarText(item.name) }}</span>
            </VAvatar>
            <div class="d-flex flex-column">
              <h6 class="text-base">
                <RouterLink :to="{ name: 'tafakkuds-view-id', params: { id: item.id } }"
                  class="font-weight-medium text-link">
                  {{ item.name }}
                </RouterLink>
              </h6>
              <!-- <span class="text-sm text-medium-emphasis">{{ item.email }}</span> -->
            </div>
          </div>
        </template>

        <!-- 👉 Role -->
        <template #item.admin="{ item }">
          <div class="d-flex align-center gap-4">
            <VAvatar :size="30" :color="resolveUserRoleVariant(item.type).color" variant="tonal">
              <VIcon :size="20" :icon="resolveUserRoleVariant(item.type).icon" />
            </VAvatar>
            <span class="text-capitalize">{{ item.type }}</span>
          </div>
        </template>

        <template #item.actions="{ item }">
          <IconBtn @click="deleteUser(item.id)">
            <VIcon icon="tabler-trash" />
          </IconBtn>


          <VBtn icon variant="text" size="small" color="medium-emphasis">
            <VIcon size="24" icon="tabler-dots-vertical" />
            <VMenu activator="parent">
              <VList>
                <VListItem :to="{ name: 'tafakkuds-view-id', params: { id: item.id } }">
                  <template #prepend>
                    <VIcon icon="tabler-eye" />
                  </template>

                  <VListItemTitle>{{ t('Actions.View') }}</VListItemTitle>
                </VListItem>


                <VListItem @click="deleteUser(item.id)">
                  <template #prepend>
                    <VIcon icon="tabler-trash" />
                  </template>
                  <VListItemTitle>{{ t('Actions.Delete') }}</VListItemTitle>
                </VListItem>
              </VList>
            </VMenu>
          </VBtn>
        </template>

        <!-- pagination -->
        <template #bottom>
          <VDivider />
          <div class="d-flex align-center justify-sm-space-between justify-center flex-wrap gap-3 pa-5 pt-3">
            <p class="text-sm text-disabled mb-0">
              <!-- {{ paginationMeta({ page, itemsPerPage }, totalUsers) }} -->
            </p>

            <VPagination v-model="page" :length="Math.ceil(totalUsers / itemsPerPage)"
              :total-visible="$vuetify.display.xs ? 1 : Math.ceil(totalUsers / itemsPerPage)">
              <template #prev="slotProps">
                <VBtn variant="tonal" color="default" v-bind="slotProps" :icon="false">
                  {{ t('Actions.Previous') }}
                </VBtn>
              </template>

              <template #next="slotProps">
                <VBtn variant="tonal" color="default" v-bind="slotProps" :icon="false">
                  {{ t('Actions.Next') }}
                </VBtn>
              </template>
            </VPagination>
          </div>
        </template>
      </VDataTableServer>
      <!-- SECTION -->
    </VCard>


  </section>
  <VSnackbar v-model="isSnackbarVisible" :timeout="2000">
    {{ t(selectedUserId ? 'Messages.EditedSuccessfully' : 'Messages.AddedSuccessfully') }}
    <template #actions>
      <VBtn color="error" @click="isSnackbarVisible = false">
        {{ t('Actions.Close') }}
      </VBtn>
    </template>
  </VSnackbar>
</template>
