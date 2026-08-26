import { router } from '@/plugins/1.router'
import { createFetch } from '@vueuse/core'
import { destr } from 'destr'

export const useApi = createFetch({
  baseUrl: import.meta.env.VITE_API_BASE_URL || '/webapi/',
  fetchOptions: {
    headers: {
      Accept: 'application/json',
    },
  },
  options: {
    refetch: true,
    async beforeFetch({ options }) {
      const accessToken = localStorage.getItem(TOKEN_KEY)

      if (accessToken) {
        options.headers = {
          ...options.headers,
          Authorization: `Bearer ${accessToken}`,

        }
      }

      return { options }
    },
   async afterFetch(ctx) {
      
      const { data, response } = ctx
      if (response.status === 401) {
        return { data: null, response };
      }
      let parsedData = null
      try {
        parsedData = destr(data)
      }
      catch (error) {
        console.error(error)
      }

      return { data: parsedData, response }
    },
    onFetchError(ctx) {

    const { data, response } = ctx
      if(response?.status==401){
        router.push({ name: 'login' })
      }
      let parsedData = null
      try {
        parsedData = destr(data)
      }
      catch (error) {
        console.error(error)
      }
     return { data: parsedData, response }

    },
  },
})

