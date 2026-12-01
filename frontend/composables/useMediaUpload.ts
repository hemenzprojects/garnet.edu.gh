// Uploads an image to the backend and returns its public URL.
// Page blocks must store URLs, not base64 data: embedding photos made the
// page save request exceed the server's 20MB limit after a few images.
export const MAX_UPLOAD_MB = 10

export const useMediaUpload = () => {
  const config = useRuntimeConfig()

  const uploadImage = async (file: File, type: 'hero' | 'card' | 'featured' | 'general' = 'general') => {
    if (!file.type.startsWith('image/')) {
      throw new Error(`${file.name} is not an image`)
    }
    if (file.size > MAX_UPLOAD_MB * 1024 * 1024) {
      throw new Error(`${file.name} is larger than ${MAX_UPLOAD_MB}MB`)
    }

    const formData = new FormData()
    formData.append('image', file)
    formData.append('type', type)

    try {
      const response = await $fetch<{ success: boolean; url: string }>(`${config.public.apiBase}/media/upload`, {
        method: 'POST',
        body: formData,
      })
      return response.url
    } catch (err: any) {
      throw new Error(err?.data?.message || `Could not upload ${file.name}`)
    }
  }

  return { uploadImage }
}
