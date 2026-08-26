import { ofetch } from 'ofetch'

export const $api = ofetch.create({
  baseURL: import.meta.env.VITE_API_BASE_URL || '/webapi/',
  async onRequest({ options }) {
    const accessToken = localStorage.getItem(TOKEN_KEY)
    if (accessToken) {
      options.headers = {
        ...options.headers,
        Authorization: `Bearer ${accessToken}`,
      }
    }
  },
})
// General API functions
export async function get(url: string, params?: any) {
  return $api(url, { method: 'GET', params });
}

export async function post(url: string, data: any) {
  return $api(url, { method: 'POST', body: data });
}

export async function put(url: string, data: any) {
  return $api(url, { method: 'PUT', body: data });
}

export async function del(url: string) {
  return $api(url, { method: 'DELETE' });
}