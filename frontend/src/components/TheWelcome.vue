<script setup>
import WelcomeItem from './WelcomeItem.vue'
import { ref } from 'vue'

const count = ref(0)
</script>

<template>
  <WelcomeItem>
    <template #heading>
      <svg width="50" height="50" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
        <circle cx="25" cy="25" r="25" fill="#7cc84d"/>
        <path d="M15 25L22 32L35 19" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>

      You did it!
    </template>

    <template #icon>
      <svg width="50" height="50" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
        <circle cx="25" cy="25" r="25" fill="#64CEAA"/>
        <path d="M15 25L22 32L35 19" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </template>

    <template #default>
      <div class="description">
        <p>Vue 3 + Vite + Docker</p>
        <p>Connected to Laravel backend</p>
      </div>
    </template>
  </WelcomeItem>

  <WelcomeItem>
    <template #heading>Counter</template>

    <template #icon>
      <svg width="50" height="50" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
        <circle cx="25" cy="25" r="25" fill="#4FC08D"/>
        <path d="M15 25L22 32L35 19" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </template>

    <template #default>
      <div class="description">
        <p>Count: {{ count }}</p>
        <button @click="count++" class="button">Increment</button>
      </div>
    </template>
  </WelcomeItem>
</template>