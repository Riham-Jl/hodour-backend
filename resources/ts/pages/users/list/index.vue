<script setup lang="ts">
import { VDataTableServer } from 'vuetify/labs/VDataTable'

import AddNewUserDrawer from '@/views/apps/user/list/AddNewUserDrawer.vue'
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
  { title: t('Users.fields.Name'), key: 'name' },
  { title: t('Users.fields.Email'), key: 'email' },
  { title: t('Users.fields.TafakkudsCount'), key: 'allowed_tafakkuds_count' },
  { title: t('Users.fields.MembersCount'), key: 'allowed_members_count' },
  { title: t('Users.fields.Admin'), key: 'admin' },
  { title: '', key: 'actions', sortable: false },
]

// 👉 Fetching users
const { data: usersData, execute: fetchUsers } = await useApi<any>(createUrl('users', {
  query: {
    search_query: searchQuery,
    per_page: itemsPerPage,
    page,
    order: sortBy,
    order_by: orderBy,
  },
}))

const users = computed(() => {
  try {
    return usersData.value.data.data
  }
  catch {
    console.log(usersData.value)
    return []
  }
})
const totalUsers = computed(() => {
  try {
    return usersData.value.data.total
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

  return { color: 'primary', icon: 'tabler-user' }
}



const isAddNewUserDrawerVisible = ref(false)
const selectedUserId = ref('')

// 👉 Add new user
const addOrEditUser = async (userData: any) => {
  if (selectedUserId.value) {
    !userData.password ? delete userData.password : null
    let res = await $api('users/' + selectedUserId.value, {
      method: 'PUT',
      body: userData,
      params: {
        _method: 'PUT'
      },
    })
    if (res.status == "Success") {
      isSnackbarVisible.value = true
    }
  } else {
    let res = await $api('users', {
      method: 'POST',
      body: userData,
    })
    if (res.status == "Success") {
      isSnackbarVisible.value = true
    }
  }


  // refetch User
  fetchUsers()
}

// 👉 Delete user
const deleteUser = async (id: number) => {
  await $api(`/apps/users/${id}`, {
    method: 'DELETE',
  })

  fetchUsers()
}


const openEdit = (id: any) => {
  selectedUserId.value = id
  isAddNewUserDrawerVisible.value = true
}
const openAdd = () => {
  selectedUserId.value = ''
  isAddNewUserDrawerVisible.value = true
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


    <!-- <VCard
      title="Filters"
      class="mb-6"
    >
      <VCardText>
        <VRow>
          <VCol
            cols="12"
            sm="4"
          >
            <AppSelect
              v-model="selectedRole"
              label="Select Role"
              placeholder="Select Role"
              :items="roles"
              clearable
              clear-icon="tabler-x"
            />
          </VCol>
          <VCol
            cols="12"
            sm="4"
          >
            <AppSelect
              v-model="selectedPlan"
              label="Select Plan"
              placeholder="Select Plan"
              :items="plans"
              clearable
              clear-icon="tabler-x"
            />
          </VCol>
          <VCol
            cols="12"
            sm="4"
          >
            <AppSelect
              v-model="selectedStatus"
              label="Select Status"
              placeholder="Select Status"
              :items="status"
              clearable
              clear-icon="tabler-x"
            />
          </VCol>
        </VRow>
      </VCardText>
    </VCard> -->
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

          <!-- 👉 Add user button -->
          <VBtn prepend-icon="tabler-plus" @click="openAdd">
            {{ t('Actions.AddNewUser') }}
          </VBtn>
        </div>
      </VCardText>

      <VDivider />

      <!-- SECTION datatable -->
      <VDataTableServer v-model:items-per-page="itemsPerPage" v-model:page="page" :items="users"
        :items-length="totalUsers" :headers="headers" class="text-no-wrap" @update:options="updateOptions">
        <!-- User -->
        <template #item.name="{ item }">
          <div class="d-flex align-center">
            <VAvatar size="34" :variant="!item.avatar ? 'tonal' : undefined"
              :color="!item.avatar ? resolveUserRoleVariant(item.type).color : undefined" class="me-3">
              <VImg v-if="item.avatar" :src="item.avatar" />
              <span v-else>{{ avatarText(item.name) }}</span>
            </VAvatar>
            <div class="d-flex flex-column">
              <h6 class="text-base">
                <RouterLink :to="{ name: 'users-view-id', params: { id: item.id } }"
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

          <IconBtn @click="openEdit(item.id)">
            <VIcon icon="tabler-edit" />
          </IconBtn>

          <VBtn icon variant="text" size="small" color="medium-emphasis">
            <VIcon size="24" icon="tabler-dots-vertical" />
            <VMenu activator="parent">
              <VList>
                <VListItem :to="{ name: 'users-view-id', params: { id: item.id } }">
                  <template #prepend>
                    <VIcon icon="tabler-eye" />
                  </template>

                  <VListItemTitle>{{ t('Actions.View') }}</VListItemTitle>
                </VListItem>

                <VListItem link @click="openEdit(item.id)">
                  <template #prepend>
                    <VIcon icon="tabler-pencil" />
                  </template>
                  <VListItemTitle>{{ t('Actions.Edit') }}</VListItemTitle>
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
    <!-- 👉 Add New User -->
    <AddNewUserDrawer v-model:isDrawerOpen="isAddNewUserDrawerVisible" v-model:user-id="selectedUserId"
      @user-data="addOrEditUser" />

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
