<script setup lang="ts">
import { VDataTableServer } from 'vuetify/labs/VDataTable'

import { useI18n } from "vue-i18n"


// 👉 Store
const isAddNewUserDrawerVisible = ref(false)
const selectedUserId = ref('')
const startDate = ref('')
const endDate = ref('')
const tafakkudsData = ref<any[]>([]);

const searchQuery = ref('')
const route = useRoute('tafakkuds-view-id')


// Data table options
const itemsPerPage = ref(10)
const page = ref(1)
const sortBy = ref()
const orderBy = ref()
const { t } = useI18n()
const isSnackbarVisible = ref(false)
const dateError = ref('')
// Update data table options

const updateOptions = (options: any) => {
    page.value = options.page
    sortBy.value = options.sortBy[0]?.key
    orderBy.value = options.sortBy[0]?.order
}

// Headers
const headers = [
    { title: t('Tafakkuds.fields.MemberName'), key: 'name' },
    { title: t('Tafakkuds.fields.Attendance'), key: 'attendance' },
    { title: t('Tafakkuds.fields.Percentage'), key: 'percentage' },
    //   { title: '', key: 'actions', sortable: false },
]

// 👉 Fetching users

const tafakkuds = computed(() => {
    return tafakkudsData.value;
});

const totalUsers = computed(() => {
    return tafakkudsData.value.length;
});

const totalPercentage = computed(() => {
    if (tafakkudsData.value.length === 0) return 0;
    const total = tafakkudsData.value.reduce((acc, member) => acc + parseFloat(member.percentage), 0);
    return total / tafakkudsData.value.length;
});

const totalAttendance = computed(() => {
    return tafakkudsData.value.filter(member => parseInt(member.attendance) === 1).length;
});

const totalAbsence = computed(() => {
    return tafakkudsData.value.filter(member => parseInt(member.attendance) === 0).length;
});

const widgetData = computed(() => [
    { title: t('Tafakkuds.fields.Members'), value: totalUsers.value, icon: 'tabler-users' },
    { title: t('Tafakkuds.fields.Percentage'), value: totalPercentage.value, icon: 'tabler-checkup-list' },
    { title: t('Tafakkuds.fields.Attendance'), value: totalAttendance.value, icon: 'tabler-user-check' },
    { title: t('Tafakkuds.fields.Absence'), value: totalAbsence.value, icon: 'tabler-user-off' },
]);
// 👉 Fetching users
const fetchData = async () => {
    if (new Date(startDate.value) > new Date(endDate.value)) {
        dateError.value = t('Messages.InvalidDateRange')
        return
    } else {
        dateError.value = ''
    }
    const { data } = await useApi<any>(createUrl('checking/get_members_check', {
        query: {
            tafakkud_id: route.params.id,
            start_date: startDate.value,
            end_date: endDate.value
        },
    }))
    if (data && data.value.data) {
        tafakkudsData.value = data.value.data
        console.log(tafakkudsData.value)

    } else {
        tafakkudsData.value = []
    }

}

// Watch for changes on startDate and endDate to validate and fetch data
watch([startDate, endDate], () => {
    fetchData()
})

// Fetch data on component mount
onMounted(() => {
    fetchData()
})


// 👉 Delete user
const deleteUser = async (id: number) => {
    await $api(`tafakkuds/${id}`, {
        method: 'DELETE',
    })

    fetchData()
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
const resolveAttendaceVariant = (percent: number) => {
    if (percent > 0)
        return 'error'
    if (percent === 0)
        return 'success'

    return 'primary'
}

const clearFilter= ()=>{
    startDate.value =''
    endDate.value =''
}
</script>

<template>
    <section>

        <VCard title="Filters" class="mb-6">
            <VCardText>
                <VRow>
                    <VCol cols="12" sm="4">
                        <AppDateTimePicker v-model="startDate" prepend-inner-icon="tabler-calendar" density="compact"
                            :placeholder="t('Tafakkuds.fields.StartDate')"
                            :config="$vuetify.display.smAndDown ? { position: 'auto center' } : { position: 'auto right' }" />
                    </VCol>
                    <VCol cols="12" sm="4">
                        <AppDateTimePicker v-model="endDate" prepend-inner-icon="tabler-calendar" density="compact"
                        :placeholder="t('Tafakkuds.fields.EndDate')"
                            :config="$vuetify.display.smAndDown ? { position: 'auto center' } : { position: 'auto right' }" />
                    </VCol>
                    <VCol cols="12" sm="4">
                        <IconBtn @click="clearFilter()">
                        <VIcon icon="tabler-trash" />
                    </IconBtn>
                    </VCol>

                    <VCol cols="12">
                        <VAlert border="start" border-color="error" class="text-error" v-if="dateError">{{ dateError }}
                        </VAlert>
                    </VCol>
                </VRow>
            </VCardText>
        </VCard>
        <VCard class="mb-6">
      <VCardText>
        <VRow>
          <template
            v-for="(data, id) in widgetData"
            :key="id"
          >
            <VCol
              cols="12"
              sm="6"
              md="3"
              class="px-6"
            >
              <div class="d-flex justify-space-between">
                <div class="d-flex flex-column gap-y-1">
                  <h4 class="text-h4 text-high-emphasis">
                    {{ data.value }}
                  </h4>
                  <div class="text-body-1 text-capitalize">
                    {{ data.title }}
                  </div>
                </div>

                <VAvatar
                  color="rgba(var(--v-theme-on-background), var(--v-hover-opacity))"
                  rounded
                  class="text-high-emphasis"
                  size="38"
                >
                  <VIcon
                    :icon="data.icon"
                    size="26"
                  />
                </VAvatar>
              </div>
            </VCol>
            <VDivider
              v-if="$vuetify.display.mdAndUp ? id !== widgetData.length - 1
                : $vuetify.display.smAndUp ? id % 2 === 0
                  : false"
              vertical
              inset
            />
          </template>
        </VRow>
      </VCardText>
    </VCard>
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


                <!-- 👉 Role -->
                <template #item.attendance="{ item }">
                    <VChip :color="resolveAttendaceVariant(Number.parseInt(item.all_days)-item.attendance)" size="small" label class="text-capitalize">
                        {{ item.all_days.toString()+'/'+item.attendance }}
                    </VChip>
                </template>

                <template #item.percentage="{ item }">
                    <div class="d-flex align-center gap-x-4" style="max-inline-size: 240px;">
                        <div class="w-100">
                            <VProgressLinear :model-value="item.percentage" rounded color="primary" :height="8" />
                        </div>
                        <div>
                            {{ item.percentage }}%
                        </div>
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
                                <VListItem :to="{ name: 'users-view-id', params: { id: item.id } }">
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
