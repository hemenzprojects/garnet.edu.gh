<template>
  <!-- Card body for a member in the grid and carousel layouts; the parent supplies the clickable wrapper -->
  <div v-if="member.logo" class="aspect-square w-full mb-4 flex items-center justify-center bg-gray-50 rounded-lg overflow-hidden">
    <img
      :src="getImageUrl(member.logo)"
      :alt="member.name"
      :class="['max-w-full max-h-full object-contain p-4', { 'group-hover:scale-105 transition-transform duration-300': zoomLogo }]"
      loading="lazy"
    />
  </div>
  <h3 class="text-center font-semibold text-gray-900 group-hover:text-primary transition">
    {{ member.name }}
  </h3>
  <p v-if="member.type" class="text-center text-sm text-gray-500 mt-1 capitalize">
    {{ member.type.replace('_', ' ') }}
  </p>
  <p v-if="member.description" class="text-sm text-gray-600 mt-3 line-clamp-3 text-center">
    {{ member.description }}
  </p>
  <p v-if="member.location" class="flex items-center justify-center gap-1 text-xs text-gray-500 mt-3">
    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
    </svg>
    <span class="truncate">{{ member.location }}</span>
  </p>
  <span class="block text-center text-sm font-medium text-accent mt-3">View details →</span>
</template>

<script setup lang="ts">
defineProps<{
  member: any
  // Enlarge the logo slightly on hover
  zoomLogo?: boolean
}>()

const { getImageUrl } = useImageUrl()
</script>
