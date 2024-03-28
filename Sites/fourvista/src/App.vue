<template>
  <header>
    <TopHdr />
  </header>

  <main></main>

  <footer></footer>
</template>

<script lang="ts">
import { defineComponent } from 'vue'
import TopHdr from './components/lib/TopHdr.vue'

export default defineComponent({
  name: 'App',

  components: {
    TopHdr
  }
})
</script>

<style></style>
